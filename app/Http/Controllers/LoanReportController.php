<?php

namespace App\Http\Controllers;

use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LoanReportController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'status' => ['nullable', Rule::in(['pending', 'active', 'returned'])],
        ]);

        $loans = DB::table('loans')
            ->join('users', 'loans.user_id', '=', 'users.id')
            ->join('books', 'loans.book_id', '=', 'books.id')
            ->when($validated['status'] ?? null, fn (Builder $query, string $status): Builder => $query->where(
                'loans.status',
                $status,
            ))
            ->select([
                'loans.id',
                'users.name as user_name',
                'users.email as user_email',
                'books.title as book_title',
                'books.author as book_author',
                'loans.loan_date',
                'loans.due_date',
                'loans.return_date',
                'loans.status',
            ])
            ->orderByDesc('loans.loan_date')
            ->orderByDesc('loans.id')
            ->paginate(20)
            ->withQueryString();

        return view('reports.loans', compact('loans'));
    }
}
