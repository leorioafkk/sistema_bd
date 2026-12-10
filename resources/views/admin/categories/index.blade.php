@extends('layouts.app')

@section('title', 'Categorías')

@section('content')
    <header class="page-heading">
        <div>
            <p class="eyebrow">Administración / Catálogo</p>
            <h1>Categorías</h1>
            <p>Organiza los libros en categorías fáciles de explorar.</p>
        </div>
        <a class="button button-rust" href="{{ route('admin.categories.create') }}">+ Nueva categoría</a>
    </header>

    <div class="toolbar">
        <form class="filter-form" method="GET" action="{{ route('admin.categories.index') }}">
            <div class="field search-field">
                <label for="category-search">Buscar categoría</label>
                <input id="category-search" type="search" name="search" value="{{ request('search') }}" placeholder="Nombre o descripción">
            </div>
            <div class="filter-actions">
                <button class="button button-dark" type="submit">Buscar</button>
                @if (request()->filled('search'))<a class="button button-quiet" href="{{ route('admin.categories.index') }}">Limpiar</a>@endif
            </div>
        </form>
    </div>

    <section class="panel">
        <div class="panel-heading"><h2>Categorías del catálogo</h2><span class="badge">{{ $categories->total() }} categorías</span></div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Nombre</th><th>Descripción</th><th>Libros</th><th>Estado</th><th>Acciones</th></tr></thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td><strong>{{ $category->name }}</strong></td>
                            <td>{{ $category->description ?: '—' }}</td>
                            <td>{{ $category->books_count }}</td>
                            <td class="status-cell"><span class="badge {{ $category->status === 'active' ? 'badge-active' : 'badge-inactive' }}">{{ $category->status === 'active' ? 'Activa' : 'Inactiva' }}</span></td>
                            <td><div class="table-actions">
                                <a class="button button-quiet button-small" href="{{ route('admin.categories.edit', $category) }}">Editar</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('¿Eliminar esta categoría?')">
                                    @csrf @method('DELETE')
                                    <button class="button button-danger button-small" type="submit">Eliminar</button>
                                </form>
                            </div></td>
                        </tr>
                    @empty
                        <tr><td class="empty-state" colspan="5">Aún no hay categorías registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $categories->links() }}</div>
    </section>
@endsection
