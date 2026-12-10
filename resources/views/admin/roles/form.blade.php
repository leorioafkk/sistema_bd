@extends('layouts.app')

@section('title', $role->exists ? 'Editar rol' : 'Nuevo rol')

@section('content')
    <header class="page-heading">
        <div>
            <p class="eyebrow">Administración / Seguridad</p>
            <h1>{{ $role->exists ? 'Editar rol' : 'Nuevo rol' }}</h1>
            <p>Marca los permisos que tendrá este rol.</p>
        </div>
    </header>

    @php($selectedPermissionIds = collect(old('permission_ids', $role->permissions->modelKeys())))

    <form class="form-card" method="POST" action="{{ $role->exists ? route('admin.roles.update', $role) : route('admin.roles.store') }}">
        @csrf
        @if ($role->exists) @method('PUT') @endif
        <div class="form-grid">
            <div class="field">
                <label for="name">Nombre del rol</label>
                <input id="name" name="name" value="{{ old('name', $role->name) }}" required maxlength="255">
                @error('name')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
                <label for="description">Descripción</label>
                <input id="description" name="description" value="{{ old('description', $role->description) }}" maxlength="2000">
                @error('description')<span class="error">{{ $message }}</span>@enderror
            </div>
            <div class="field span-2">
                <label>Permisos</label>
                <div class="checklist">
                    @foreach ($permissions as $permission)
                        <label class="check-row" for="permission-{{ $permission->id }}">
                            <input id="permission-{{ $permission->id }}" type="checkbox" name="permission_ids[]" value="{{ $permission->id }}" @checked($selectedPermissionIds->contains($permission->id))>
                            <span><strong>{{ $permission->description ?: 'Permiso personalizado.' }}</strong></span>
                        </label>
                    @endforeach
                </div>
                @error('permission_ids')<span class="error">{{ $message }}</span>@enderror
                @error('permission_ids.*')<span class="error">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="form-actions">
            <a class="button button-quiet" href="{{ route('admin.roles.index') }}">Cancelar</a>
            <button class="button button-rust" type="submit">{{ $role->exists ? 'Guardar permisos' : 'Crear rol' }}</button>
        </div>
    </form>
@endsection
