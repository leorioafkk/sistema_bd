<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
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
            ->whereHas('category', fn (Builder $query): Builder => $query->where('status', 'active'))
            ->when($request->filled('search'), function (Builder $query) use ($request): void {
                $search = $request->string('search')->trim()->toString();

                $query->where(function (Builder $query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhereHas('category', fn (Builder $categoryQuery): Builder => $categoryQuery->where(
                            'name',
                            'like',
                            "%{$search}%",
                        ));
                });
            })
            ->when($request->filled('category'), fn (Builder $query): Builder => $query->where(
                'category_id',
                $request->integer('category'),
            ))
            ->orderBy('title')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('home.index', compact('books', 'categories'));
    }
}
