@extends('layouts.app')

@section('title', 'Roles y permisos')

@section('content')
    <header class="page-heading">
        <div>
            <p class="eyebrow">Administración / Seguridad</p>
            <h1>Roles y permisos</h1>
            <p>Define qué acciones puede realizar cada tipo de usuario.</p>
        </div>
        <a class="button button-rust" href="{{ route('admin.roles.create') }}">+ Nuevo rol</a>
    </header>

    <section class="book-grid">
        @forelse ($roles as $role)
            <article class="book-card">
                <div class="book-card-top">
                    <span class="badge">{{ $role->users_count }} {{ $role->users_count === 1 ? 'usuario' : 'usuarios' }}</span>
                    <span class="badge">{{ $role->permissions->count() }} permisos</span>
                </div>
                <h2>{{ ['admin' => 'Administradora', 'librarian' => 'Bibliotecario', 'member' => 'Lector'][$role->name] ?? $role->name }}</h2>
                <p class="book-author">{{ $role->description ?: 'Sin descripción.' }}</p>
                <div class="book-meta">
                    @forelse ($role->permissions as $permission)
                        <span>{{ $permission->description ?: 'Permiso personalizado.' }}</span>
                    @empty
                        <span>Este rol no tiene permisos asignados.</span>
                    @endforelse
                </div>
                <div class="book-card-actions">
                        @if ($role->name === 'admin')
                            <span class="form-note">Rol fijo: no se puede editar ni eliminar.</span>
                        @else
                            <a class="button button-quiet" href="{{ route('admin.roles.edit', $role) }}">Editar permisos</a>
                            @if ($role->users_count === 0)
                                <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('¿Eliminar este rol?')">
                                    @csrf @method('DELETE')
                                    <button class="button button-danger" type="submit">Eliminar rol</button>
                                </form>
                            @endif
                    @endif
                </div>
            </article>
        @empty
            <div class="panel empty-state">No hay roles definidos.</div>
        @endforelse
    </section>
@endsection
