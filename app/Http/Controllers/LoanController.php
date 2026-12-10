<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoanController extends Controller
{
    private const PICKUP_LOCATIONS = [
        'Mostrador de la biblioteca',
        'Sala de lectura — Piso 2',
        'Casillero de retiro rápido',
    ];

    public function index(): View
    {
        $user = auth()->user();
        $canManageLoans = $user->hasPermission('loans.approve') || $user->hasPermission('loans.return');

        $loans = Loan::query()
            ->with(['book.category', 'user'])
            ->when(! $canManageLoans, fn (Builder $query): Builder => $query->where('user_id', $user->getKey()))
            ->orderByDesc('created_at')
            ->paginate(15);

        $books = Book::query()
            ->with('category')
            ->withCount([
                'loans as reserved_count' => fn (Builder $query): Builder => $query->whereIn(
                    'status',
                    ['pending', 'active'],
                ),
            ])
            ->where('stock', '>', 0)
            ->orderBy('title')
            ->get();

        $selectedBookId = request()->integer('book_id');

        return view('loans.index', compact('books', 'canManageLoans', 'loans', 'selectedBookId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'pickup_location' => ['required', Rule::in(self::PICKUP_LOCATIONS)],
        ]);

        DB::transaction(function () use ($validated): void {
            $book = Book::query()->whereKey($validated['book_id'])->lockForUpdate()->firstOrFail();
            $reservedCount = $book->loans()
                ->whereIn('status', ['pending', 'active'])
                ->count();

            if ($reservedCount >= $book->stock) {
                throw ValidationException::withMessages([
                    'book_id' => 'Ya no hay ejemplares disponibles de este libro.',
                ]);
            }

            Loan::query()->create([
                'user_id' => auth()->id(),
                'book_id' => $book->getKey(),
                'pickup_location' => $validated['pickup_location'],
                'loan_date' => today(),
                'due_date' => today()->addDays(14),
                'status' => 'pending',
            ]);
        });

        return redirect()->route('loans.index')->with('status', 'Solicitud de préstamo enviada.');
    }

    public function approve(Loan $loan): RedirectResponse
    {
        Gate::authorize('loans.approve');

        DB::transaction(function () use ($loan): void {
            $lockedLoan = Loan::query()->whereKey($loan->getKey())->lockForUpdate()->firstOrFail();

            if ($lockedLoan->status !== 'pending') {
                throw ValidationException::withMessages(['loan' => 'Solo se pueden aprobar solicitudes pendientes.']);
            }

            $book = Book::query()->whereKey($lockedLoan->book_id)->lockForUpdate()->firstOrFail();
            $activeCount = $book->loans()
                ->where('status', 'active')
                ->count();

            if ($activeCount >= $book->stock) {
                throw ValidationException::withMessages([
                    'loan' => 'No quedan ejemplares disponibles para aprobar esta solicitud.',
                ]);
            }

            $lockedLoan->update([
                'loan_date' => today(),
                'due_date' => today()->addDays(14),
                'status' => 'active',
            ]);
        });

        return redirect()->route('loans.index')->with('status', 'Préstamo aprobado por 14 días.');
    }

    public function returnBook(Loan $loan): RedirectResponse
    {
        Gate::authorize('loans.return');

        if ($loan->status !== 'active') {
            return back()->withErrors(['loan' => 'Solo se pueden registrar devoluciones de préstamos activos.']);
        }

        $loan->update([
            'return_date' => today(),
            'status' => 'returned',
        ]);

        return redirect()->route('loans.index')->with('status', 'Devolución registrada.');
    }
}
