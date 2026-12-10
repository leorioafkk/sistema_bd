@extends('layouts.app')

@section('title', 'Catálogo')

@section('content')
    <section class="hero">
        <div>
            <p class="eyebrow">Tu biblioteca digital</p>
            <h1>Abre un libro.<br>Empieza otra historia.</h1>
            <p class="hero-copy">Explora el catálogo, descubre nuevas lecturas y solicita el libro que te acompañará estos días.</p>
        </div>
        <div class="hero-note">Busca por título, autor o categoría. La disponibilidad se actualiza con cada préstamo.</div>
    </section>

    <div class="page-heading">
        <div>
            <p class="eyebrow">Colección</p>
            <h1>Explorar el catálogo</h1>
        </div>
        @auth
            @can('loans.create')
                <a class="button button-dark" href="{{ route('loans.index') }}">Ver mis préstamos</a>
            @endcan
        @endauth
    </div>

    <div class="toolbar">
        <form class="filter-form" method="GET" action="{{ route('home') }}">
            <div class="field search-field">
                <label for="catalog-search">Buscar libros</label>
                <input id="catalog-search" type="search" name="search" value="{{ request('search') }}" placeholder="Título, autor o categoría">
            </div>
            <div class="field">
                <label for="catalog-category">Categoría</label>
                <select id="catalog-category" name="category">
                    <option value="">Todas las categorías</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-actions">
                <button class="button button-rust" type="submit">Buscar</button>
                @if (request()->hasAny(['search', 'category']))
                    <a class="button button-quiet" href="{{ route('home') }}">Limpiar</a>
                @endif
            </div>
        </form>
    </div>

    <section class="book-grid" aria-label="Libros del catálogo">
        @forelse ($books as $book)
            @php($available = max(0, $book->stock - $book->reserved_count))
            <article class="book-card">
                <div class="book-card-top">
                    <span class="badge">{{ $book->category->name }}</span>
                    <span class="badge {{ $available > 0 ? 'badge-active' : 'badge-inactive' }}">
                        {{ $available > 0 ? $available.' disponibles' : 'Sin ejemplares' }}
                    </span>
                </div>
                <h2>{{ $book->title }}</h2>
                <p class="book-author">{{ $book->author }}</p>
                <div class="book-meta">
                    @if ($book->isbn)
                        <span>ISBN {{ $book->isbn }}</span>
                    @endif
                    <span>{{ $book->stock }} {{ $book->stock === 1 ? 'ejemplar total' : 'ejemplares totales' }}</span>
                </div>
                @auth
                    @can('loans.create')
                        <div class="book-card-actions">
                            @if ($available > 0)
                                <a class="button button-dark" href="{{ route('loans.index', ['book_id' => $book->id]) }}">Solicitar préstamo</a>
                            @else
                                <button class="button button-quiet" type="button" disabled>Por ahora no disponible</button>
                            @endif
                        </div>
                    @endcan
                @else
                    <div class="book-card-actions">
                        <a class="button button-dark" href="{{ route('login') }}">Inicia sesión para solicitar</a>
                    </div>
                @endauth
            </article>
        @empty
            <div class="panel empty-state">No encontramos libros con esos filtros.</div>
        @endforelse
    </section>

    <div class="pagination-wrap">{{ $books->links() }}</div>
@endsection
