<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $books = Book::query()
            ->with('category')
            ->withCount([
                'loans as reserved_count' => fn (Builder $query): Builder => $query->whereIn(
                    'status',
                    ['pending', 'active'],
                ),
            ])
            ->when($request->filled('search'), function (Builder $query) use ($request): void {
                $search = $request->string('search')->trim()->toString();

                $query->where(function (Builder $query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%");
                });
            })
            ->orderBy('title')
            ->paginate(15)
            ->withQueryString();

        return view('admin.books.index', compact('books'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $book = new Book;

        return view('admin.books.form', compact('book', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:255', 'unique:books,isbn'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        Book::query()->create($validated);

        return redirect()->route('admin.books.index')->with('status', 'Libro agregado al catálogo.');
    }

    public function edit(Book $book): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.books.form', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:255', Rule::unique('books', 'isbn')->ignore($book->getKey())],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $book->update($validated);

        return redirect()->route('admin.books.index')->with('status', 'Libro actualizado.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        if ($book->loans()->exists()) {
            return back()->withErrors(['book' => 'No se puede eliminar un libro que tiene préstamos registrados.']);
        }

        $book->delete();

        return redirect()->route('admin.books.index')->with('status', 'Libro eliminado.');
    }
}
