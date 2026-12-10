<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'biblio.') — Biblioteca digital</title>
    <link rel="stylesheet" href="{{ asset('css/library.css') }}">
</head>
<body>
    <header class="site-header">
        <a class="site-brand" href="{{ route('home') }}">biblio<span>.</span></a>

        <nav class="main-nav" aria-label="Navegación principal">
            <a class="{{ request()->routeIs('home') ? 'is-active' : '' }}" href="{{ route('home') }}">Catálogo</a>
            @auth
                @if (auth()->user()->hasPermission('loans.create') || auth()->user()->hasPermission('loans.approve') || auth()->user()->hasPermission('loans.return'))
                    <a class="{{ request()->routeIs('loans.*') ? 'is-active' : '' }}" href="{{ route('loans.index') }}">Préstamos</a>
                @endif

                @if (auth()->user()->hasPermission('books.manage') || auth()->user()->hasPermission('categories.manage') || auth()->user()->hasPermission('users.manage') || auth()->user()->hasPermission('roles.manage'))
                    <span class="nav-divider" aria-hidden="true"></span>
                    @can('books.manage')
                        <a class="{{ request()->routeIs('admin.books.*') ? 'is-active' : '' }}" href="{{ route('admin.books.index') }}">Libros</a>
                    @endcan
                    @can('categories.manage')
                        <a class="{{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}" href="{{ route('admin.categories.index') }}">Categorías</a>
                    @endcan
                    @can('users.manage')
                        <a class="{{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}" href="{{ route('admin.users.index') }}">Usuarios</a>
                    @endcan
                    @can('roles.manage')
                        <a class="{{ request()->routeIs('admin.roles.*') ? 'is-active' : '' }}" href="{{ route('admin.roles.index') }}">Roles</a>
                    @endcan
                @endif

                @can('reports.view')
                    <a class="{{ request()->routeIs('admin.reports.*') ? 'is-active' : '' }}" href="{{ route('admin.reports.loans') }}">Reporte</a>
                @endcan
            @endauth
        </nav>

        <div class="account-actions">
            @auth
                <span class="account-name">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="button button-quiet button-small" type="submit">Cerrar sesión</button>
                </form>
            @else
                <a class="button button-dark button-small" href="{{ route('login') }}">Iniciar sesión</a>
            @endauth
        </div>
    </header>

    <main class="page-shell">
        @if (session('status'))
            <div class="notice notice-success" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="notice notice-error" role="alert">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <span>biblio. <span aria-hidden="true">/</span> Biblioteca digital</span>
        <span>Un libro abre otra historia.</span>
    </footer>
</body>
</html>
