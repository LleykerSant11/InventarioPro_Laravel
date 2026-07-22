@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('content')

{{-- Tarjetas --}}
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner"><h3>{{ $totalProductos }}</h3><p>Productos activos</p></div>
            <div class="icon"><i class="fas fa-boxes"></i></div>
            <a href="{{ route('admin.productos') }}" class="small-box-footer">Ver <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner"><h3>{{ $totalCategorias }}</h3><p>Categorías</p></div>
            <div class="icon"><i class="fas fa-tags"></i></div>
            <a href="#" class="small-box-footer">Ver <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner"><h3>{{ $totalProveedores }}</h3><p>Proveedores</p></div>
            <div class="icon"><i class="fas fa-truck"></i></div>
            <a href="#" class="small-box-footer">Ver <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner"><h3>{{ $totalUsuarios }}</h3><p>Usuarios</p></div>
            <div class="icon"><i class="fas fa-users"></i></div>
            <a href="{{ route('admin.users') }}" class="small-box-footer">Ver <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<div class="row">
    {{-- Gráfico stock por categoría --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Productos por Categoría</h3></div>
            <div class="card-body">
                <canvas id="chartCategorias" height="120"></canvas>
            </div>
        </div>
    </div>

    {{-- Productos con stock bajo --}}
    <div class="col-lg-5">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-exclamation-triangle mr-1"></i> Stock Bajo</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Producto</th><th>Stock</th><th>Mín.</th></tr></thead>
                    <tbody>
                        @forelse($stockBajo as $p)
                        <tr>
                            <td>{{ Str::limit($p->nombre, 25) }}</td>
                            <td><span class="badge badge-danger">{{ $p->stock_total }}</span></td>
                            <td>{{ $p->stock_minimo }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted p-3">Sin alertas de stock</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Últimos movimientos --}}
<div class="card">
    <div class="card-header"><h3 class="card-title">Últimos Movimientos de Inventario</h3></div>
    <div class="card-body p-0">
        <table class="table table-striped table-sm mb-0">
            <thead class="bg-dark text-white">
                <tr><th>Producto</th><th>Tipo</th><th>Cantidad</th><th>Saldo</th><th>Motivo</th><th>Fecha</th></tr>
            </thead>
            <tbody>
                @forelse($ultimosMovimientos as $m)
                <tr>
                    <td>{{ $m->producto->nombre ?? 'N/A' }}</td>
                    <td>
                        <span class="badge badge-{{ $m->tipo_movimiento === 'entrada' ? 'success' : ($m->tipo_movimiento === 'salida' ? 'danger' : 'warning') }}">
                            {{ ucfirst($m->tipo_movimiento) }}
                        </span>
                    </td>
                    <td>{{ $m->cantidad }}</td>
                    <td>{{ $m->saldo_actual }}</td>
                    <td>{{ $m->motivo }}</td>
                    <td>{{ \Carbon\Carbon::parse($m->fecha)->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted p-3">Sin movimientos registrados</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- AlpineJS: panel info --}}
<div class="card" x-data="{ open: false }">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Información del sistema</h3>
        <button class="btn btn-sm btn-secondary" @click="open = !open" x-text="open ? 'Ocultar' : 'Mostrar'">Mostrar</button>
    </div>
    <div class="card-body" x-show="open" x-transition>
        <p><i class="fas fa-database text-success mr-1"></i> Base de datos: <strong>bd_inventariopro</strong></p>
        <p><i class="fas fa-check-circle text-success mr-1"></i> Laravel {{ app()->version() }}</p>
        <p><i class="fas fa-check-circle text-success mr-1"></i> AdminLTE 3 + AlpineJS + VueJS</p>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    new Chart(document.getElementById('chartCategorias').getContext('2d'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($stockPorCategoria->pluck('nombre')) !!},
            datasets: [{
                label: 'Productos',
                data: {!! json_encode($stockPorCategoria->pluck('productos_count')) !!},
                backgroundColor: ['#007bff','#28a745','#ffc107','#dc3545','#17a2b8','#6f42c1','#fd7e14','#20c997','#e83e8c','#6c757d'],
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
    });
</script>
@endpush
