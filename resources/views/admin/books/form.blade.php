@extends('layouts.app')

@section('title', $book->exists ? 'Editar libro' : 'Nuevo libro')

@section('content')
    <header class="page-heading">
        <div>
            <p class="eyebrow">Administración / Libros</p>
            <h1>{{ $book->exists ? 'Editar libro' : 'Nuevo libro' }}</h1>
            <p>Registra el título, su categoría y la cantidad de ejemplares.</p>
        </div>
    </header>

    <form class="form-card" method="POST" action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}">
        @csrf
        @if ($book->exists) @method('PUT') @endif
        <div class="form-grid">
            <div class="field span-2">
                <label for="title">Título</label>
                <input id="title" name="title" value="{{ old('title', $book->title) }}" required maxlength="255">
                @error('title')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="author">Autor</label>
                <input id="author" name="author" value="{{ old('author', $book->author) }}" required maxlength="255">
                @error('author')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="category_id">Categoría</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Selecciona una categoría</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $book->category_id) === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="isbn">ISBN</label>
                <input id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}" maxlength="255">
                @error('isbn')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="stock">Ejemplares totales</label>
                <input id="stock" name="stock" type="number" min="0" value="{{ old('stock', $book->stock ?? 0) }}" required>
                @error('stock')<span class="error">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="form-actions">
            <a class="button button-quiet" href="{{ route('admin.books.index') }}">Cancelar</a>
            <button class="button button-rust" type="submit">{{ $book->exists ? 'Guardar cambios' : 'Crear libro' }}</button>
        </div>
    </form>
@endsection
