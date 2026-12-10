@extends('layouts.app')

@section('title', $user->exists ? 'Editar usuario' : 'Nuevo usuario')

@section('content')
    <header class="page-heading">
        <div>
            <p class="eyebrow">Administración / Seguridad</p>
            <h1>{{ $user->exists ? 'Editar usuario' : 'Nuevo usuario' }}</h1>
            <p>Asigna un rol y mantén el estado de la cuenta actualizado.</p>
        </div>
    </header>

    <form class="form-card" method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
        @csrf
        @if ($user->exists) @method('PUT') @endif
        <div class="form-grid">
            <div class="field">
                <label for="name">Nombre completo</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="255">
                @error('name')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="email">Correo electrónico</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email">
                @error('email')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="role_id">Rol asignado</label>
                <select id="role_id" name="role_id" required>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" @selected((string) old('role_id', $user->role_id) === (string) $role->id)>{{ ['admin' => 'Administradora', 'librarian' => 'Bibliotecario', 'member' => 'Lector'][$role->name] ?? $role->name }}</option>
                    @endforeach
                </select>
                @error('role_id')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="status">Estado</label>
                <select id="status" name="status" required>
                    <option value="active" @selected(old('status', $user->status ?? 'active') === 'active')>Activo</option>
                    <option value="inactive" @selected(old('status', $user->status) === 'inactive')>Inactivo</option>
                </select>
                @error('status')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field span-2">
                <label for="password">{{ $user->exists ? 'Nueva contraseña (opcional)' : 'Contraseña' }}</label>
                <input id="password" name="password" type="password" autocomplete="new-password" {{ $user->exists ? '' : 'required' }}>
                <p class="form-note">Debe tener al menos 8 caracteres. Al editar, déjala vacía para conservar la contraseña actual.</p>
                @error('password')<span class="error">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="form-actions">
            <a class="button button-quiet" href="{{ route('admin.users.index') }}">Cancelar</a>
            <button class="button button-rust" type="submit">{{ $user->exists ? 'Guardar cambios' : 'Crear usuario' }}</button>
        </div>
    </form>
@endsection
