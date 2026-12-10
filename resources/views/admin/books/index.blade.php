@extends('layouts.app')

@section('title', 'Libros')

@section('content')
    <header class="page-heading">
        <div>
            <p class="eyebrow">Administración / Catálogo</p>
            <h1>Libros registrados</h1>
            <p>Mantén al día los títulos y sus ejemplares.</p>
        </div>
        <a class="button button-rust" href="{{ route('admin.books.create') }}">+ Nuevo libro</a>
    </header>

    <div class="toolbar">
        <form class="filter-form" method="GET" action="{{ route('admin.books.index') }}">
            <div class="field search-field">
                <label for="book-search">Buscar libro</label>
                <input id="book-search" type="search" name="search" value="{{ request('search') }}" placeholder="Título, autor o ISBN">
            </div>
            <div class="filter-actions">
                <button class="button button-dark" type="submit">Buscar</button>
                @if (request()->filled('search'))
                    <a class="button button-quiet" href="{{ route('admin.books.index') }}">Limpiar</a>
                @endif
            </div>
        </form>
    </div>

    <section class="panel">
        <div class="panel-heading"><h2>Catálogo</h2><span class="badge">{{ $books->total() }} libros</span></div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Libro</th><th>Categoría</th><th>ISBN</th><th>Ejemplares</th><th>Disponibles</th><th>Acciones</th></tr></thead>
                <tbody>
                    @forelse ($books as $book)
                        <tr>
                            <td><strong>{{ $book->title }}</strong><br><small>{{ $book->author }}</small></td>
                            <td>{{ $book->category->name }}</td>
                            <td>{{ $book->isbn ?: '—' }}</td>
                            <td>{{ $book->stock }}</td>
                            <td>{{ max(0, $book->stock - $book->reserved_count) }}</td>
                            <td>
                                <div class="table-actions">
                                    <a class="button button-quiet button-small" href="{{ route('admin.books.edit', $book) }}">Editar</a>
                                    <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirm('¿Eliminar este libro?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button button-danger button-small" type="submit">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="empty-state" colspan="6">Aún no hay libros registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $books->links() }}</div>
    </section>
@endsection
