@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
    <header class="page-heading">
        <div>
            <p class="eyebrow">Administración / Seguridad</p>
            <h1>Usuarios</h1>
            <p>Gestiona cuentas y asigna un rol a cada persona.</p>
        </div>
        <a class="button button-rust" href="{{ route('admin.users.create') }}">+ Nuevo usuario</a>
    </header>

    <div class="toolbar">
        <form class="filter-form" method="GET" action="{{ route('admin.users.index') }}">
            <div class="field search-field">
                <label for="user-search">Buscar usuario</label>
                <input id="user-search" type="search" name="search" value="{{ request('search') }}" placeholder="Nombre o correo">
            </div>
            <div class="filter-actions">
                <button class="button button-dark" type="submit">Buscar</button>
                @if (request()->filled('search'))<a class="button button-quiet" href="{{ route('admin.users.index') }}">Limpiar</a>@endif
            </div>
        </form>
    </div>

    <section class="panel">
        <div class="panel-heading"><h2>Usuarios registrados</h2><span class="badge">{{ $users->total() }} cuentas</span></div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th>Acciones</th></tr></thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->email }}</td>
                            <td>{{ ['admin' => 'Administradora', 'librarian' => 'Bibliotecario', 'member' => 'Lector'][$user->role->name] ?? $user->role->name }}</td>
                            <td class="status-cell"><span class="badge {{ $user->status === 'active' ? 'badge-active' : 'badge-inactive' }}">{{ $user->status === 'active' ? 'Activo' : 'Inactivo' }}</span></td>
                            <td><div class="table-actions">
                                <a class="button button-quiet button-small" href="{{ route('admin.users.edit', $user) }}">Editar</a>
                                @if (! $user->is(auth()->user()))
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('¿Eliminar esta cuenta?')">
                                        @csrf @method('DELETE')
                                        <button class="button button-danger button-small" type="submit">Eliminar</button>
                                    </form>
                                @endif
                            </div></td>
                        </tr>
                    @empty
                        <tr><td class="empty-state" colspan="5">No hay usuarios para mostrar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $users->links() }}</div>
    </section>
@endsection
