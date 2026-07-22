@extends('admin.layouts.app')
@section('title','Cajas')
@section('content')

<div class="card" x-data="{ search: '', estado: '' }">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:8px">
        <h3 class="card-title">Control de Cajas</h3>
        <div class="d-flex flex-wrap align-items-center" style="gap:8px">
            <input type="text" class="form-control form-control-sm" placeholder="Buscar usuario..." x-model="search" style="min-width:180px">
            <select class="form-control form-control-sm" x-model="estado" style="min-width:130px">
                <option value="">Todos los estados</option>
                <option value="abierta">Abierta</option>
                <option value="cerrada">Cerrada</option>
            </select>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr><th>#</th><th>Usuario</th><th>Monto Apertura</th><th>Monto Cierre</th><th>F. Apertura</th><th>F. Cierre</th><th>Estado</th></tr>
            </thead>
            <tbody>
                @forelse($cajas as $c)
                <tr data-row
                    data-search="{{ strtolower($c->usuario->name ?? '') }}"
                    data-estado="{{ strtolower($c->estado) }}"
                    x-show="
                        (search==='' || $el.dataset.search.includes(search.toLowerCase())) &&
                        (estado==='' || $el.dataset.estado === estado)
                    ">
                    <td>{{ $c->id }}</td>
                    <td>{{ $c->usuario->name ?? '-' }}</td>
                    <td>S/ {{ number_format($c->monto_apertura,2) }}</td>
                    <td>{{ $c->monto_cierre ? 'S/ '.number_format($c->monto_cierre,2) : '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($c->fecha_apertura)->format('d/m/Y H:i') }}</td>
                    <td>{{ $c->fecha_cierre ? \Carbon\Carbon::parse($c->fecha_cierre)->format('d/m/Y H:i') : '-' }}</td>
                    <td><span class="badge badge-{{ $c->estado === 'Abierta' ? 'success' : 'secondary' }}">{{ $c->estado }}</span></td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted p-4">No hay cajas registradas</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
