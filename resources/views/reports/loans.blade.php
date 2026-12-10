@extends('layouts.app')

@section('title', 'Reporte de préstamos')

@section('content')
    <header class="page-heading">
        <div>
            <p class="eyebrow">Administración / reportes</p>
            <h1>Reporte de préstamos</h1>
            <p>Consulta préstamos junto con el lector y el libro asociado.</p>
        </div>
    </header>

    <div class="toolbar">
        <form class="filter-form" method="GET" action="{{ route('admin.reports.loans') }}">
            <div class="field">
                <label for="status">Filtrar por estado</label>
                <select id="status" name="status">
                    <option value="">Todos los estados</option>
                    @foreach (['pending' => 'Pendiente', 'active' => 'Activo', 'returned' => 'Devuelto'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-actions"><button class="button button-dark" type="submit">Aplicar filtro</button>@if (request()->filled('status'))<a class="button button-quiet" href="{{ route('admin.reports.loans') }}">Limpiar</a>@endif</div>
        </form>
    </div>

    <section class="panel">
        <div class="panel-heading"><h2>Detalle de préstamos</h2><span class="badge">{{ $loans->total() }} registros</span></div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>ID</th><th>Lector</th><th>Libro</th><th>Fecha préstamo</th><th>Vencimiento</th><th>Devolución</th><th>Estado</th></tr></thead>
                <tbody>
                    @forelse ($loans as $loan)
                        <tr>
                            <td>#{{ $loan->id }}</td>
                            <td><div class="loan-details"><strong>{{ $loan->user_name }}</strong><small>{{ $loan->user_email }}</small></div></td>
                            <td><div class="loan-details"><strong>{{ $loan->book_title }}</strong><small>{{ $loan->book_author }}</small></div></td>
                            <td>{{ $loan->loan_date ? \Illuminate\Support\Carbon::parse($loan->loan_date)->format('d/m/Y') : '—' }}</td>
                            <td>{{ $loan->due_date ? \Illuminate\Support\Carbon::parse($loan->due_date)->format('d/m/Y') : '—' }}</td>
                            <td>{{ $loan->return_date ? \Illuminate\Support\Carbon::parse($loan->return_date)->format('d/m/Y') : '—' }}</td>
                            <td><span class="badge badge-{{ $loan->status }}">{{ ['pending' => 'Pendiente', 'active' => 'Activo', 'returned' => 'Devuelto'][$loan->status] ?? $loan->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td class="empty-state" colspan="7">No hay resultados con ese filtro.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $loans->links() }}</div>
    </section>
@endsection
