@extends('layouts.app')

@section('title', 'Préstamos')

@section('content')
    <header class="page-heading">
        <div>
            <p class="eyebrow">Biblioteca / circulación</p>
            <h1>Préstamos</h1>
            <p>{{ $canManageLoans ? 'Revisa solicitudes, aprueba préstamos y registra devoluciones.' : 'Solicita libros y revisa el estado de tus préstamos.' }}</p>
        </div>
    </header>

    @can('loans.create')
        <section class="panel loan-request-panel">
            <div class="panel-heading"><h2>Solicitar un préstamo</h2><span class="badge">Plazo: 14 días desde la aprobación</span></div>
            <form class="form-card loan-request-form" method="POST" action="{{ route('loans.store') }}">
                @csrf
                <div class="form-grid">
                    <div class="field span-2">
                        <label for="book_id">Libro</label>
                        <select id="book_id" name="book_id" required>
                            <option value="">Selecciona un libro</option>
                            @foreach ($books as $book)
                                @php($available = $book->stock - $book->reserved_count)
                                <option value="{{ $book->id }}" @selected(old('book_id', $selectedBookId) == $book->id) @disabled($available < 1)>
                                    {{ $book->title }} — {{ $book->author }} ({{ $available > 0 ? $available.' disponibles' : 'sin ejemplares disponibles' }})
                                </option>
                            @endforeach
                        </select>
                        @error('book_id')<span class="error">{{ $message }}</span>@enderror
                    </div>
                    <div class="field span-2">
                        <label for="pickup_location">Lugar de retiro</label>
                        <select id="pickup_location" name="pickup_location" required>
                            <option value="">Selecciona dónde retirar</option>
                            @foreach (['Mostrador de la biblioteca', 'Sala de lectura — Piso 2', 'Casillero de retiro rápido'] as $location)
                                <option value="{{ $location }}" @selected(old('pickup_location') === $location)>{{ $location }}</option>
                            @endforeach
                        </select>
                        @error('pickup_location')<span class="error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="form-actions"><button class="button button-rust" type="submit">Enviar solicitud</button></div>
            </form>
        </section>
    @endcan

    <section class="panel loan-list-panel">
        <div class="panel-heading"><h2>{{ $canManageLoans ? 'Solicitudes y préstamos' : 'Mis préstamos' }}</h2><span class="badge">{{ $loans->total() }} registros</span></div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr>@if ($canManageLoans)<th>Lector</th>@endif<th>Libro</th><th>Retiro</th><th>Fechas</th><th>Estado</th><th>Acciones</th></tr></thead>
                <tbody>
                    @forelse ($loans as $loan)
                        <tr>
                            @if ($canManageLoans)<td><div class="loan-details"><strong>{{ $loan->user->name }}</strong><small>{{ $loan->user->email }}</small></div></td>@endif
                            <td><div class="loan-details"><strong>{{ $loan->book->title }}</strong><small>{{ $loan->book->author }}</small></div></td>
                            <td>{{ $loan->pickup_location }}</td>
                            <td><div class="loan-details"><span>Préstamo: {{ $loan->loan_date?->format('d/m/Y') ?? 'Pendiente' }}</span><small>Vence: {{ $loan->due_date?->format('d/m/Y') ?? '—' }}</small>@if ($loan->return_date)<small>Devuelto: {{ $loan->return_date->format('d/m/Y') }}</small>@endif</div></td>
                            <td><span class="badge badge-{{ $loan->status }}">{{ ['pending' => 'Pendiente', 'active' => 'Activo', 'returned' => 'Devuelto'][$loan->status] }}</span></td>
                            <td><div class="table-actions">
                                @can('loans.approve')
                                    @if ($loan->status === 'pending')
                                        <form method="POST" action="{{ route('loans.approve', $loan) }}">@csrf<button class="button button-dark button-small" type="submit">Aprobar</button></form>
                                    @endif
                                @endcan
                                @can('loans.return')
                                    @if ($loan->status === 'active')
                                        <form method="POST" action="{{ route('loans.return', $loan) }}">@csrf<button class="button button-quiet button-small" type="submit">Registrar devolución</button></form>
                                    @endif
                                @endcan
                                @if ($loan->status === 'pending' && ! $canManageLoans)<span class="form-note">Esperando aprobación</span>@endif
                                @if ($loan->status === 'returned')<span class="form-note">Sin acciones pendientes</span>@endif
                            </div></td>
                        </tr>
                    @empty
                        <tr><td class="empty-state" colspan="{{ $canManageLoans ? 6 : 5 }}">Aún no hay préstamos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $loans->links() }}</div>
    </section>
@endsection
