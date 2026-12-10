@extends('layouts.app')

@section('title', $category->exists ? 'Editar categoría' : 'Nueva categoría')

@section('content')
    <header class="page-heading">
        <div>
            <p class="eyebrow">Administración / Catálogo</p>
            <h1>{{ $category->exists ? 'Editar categoría' : 'Nueva categoría' }}</h1>
            <p>El nombre y descripción aparecerán en el catálogo.</p>
        </div>
    </header>

    <form class="form-card" method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if ($category->exists) @method('PUT') @endif
        <div class="form-grid">
            <div class="field span-2">
                <label for="name">Nombre</label>
                <input id="name" name="name" value="{{ old('name', $category->name) }}" required maxlength="255">
                @error('name')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field span-2">
                <label for="description">Descripción</label>
                <textarea id="description" name="description" maxlength="2000">{{ old('description', $category->description) }}</textarea>
                @error('description')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="status">Estado</label>
                <select id="status" name="status" required>
                    <option value="active" @selected(old('status', $category->status ?? 'active') === 'active')>Activa</option>
                    <option value="inactive" @selected(old('status', $category->status) === 'inactive')>Inactiva</option>
                </select>
                @error('status')<span class="error">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="form-actions">
            <a class="button button-quiet" href="{{ route('admin.categories.index') }}">Cancelar</a>
            <button class="button button-rust" type="submit">{{ $category->exists ? 'Guardar cambios' : 'Crear categoría' }}</button>
        </div>
    </form>
@endsection
