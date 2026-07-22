@extends('admin.layouts.app')
@section('title','Kardex')
@section('content')

{{-- Filtros --}}
<div class="card card-outline card-primary mb-3">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-filter mr-1"></i>Filtros</h3></div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.kardex') }}" class="form-inline flex-wrap" style="gap:8px">
            <select name="producto_id" class="form-control form-control-sm">
                <option value="">Todos los productos</option>
                @foreach($productos as $p)
                <option value="{{ $p->id }}" {{ request('producto_id')==$p->id ? 'selected' : '' }}>{{ $p->nombre }}</option>
                @endforeach
            </select>
            <select name="tipo" class="form-control form-control-sm">
                <option value="">Todos los tipos</option>
                <option value="entrada"  {{ request('tipo')=='entrada'  ? 'selected' : '' }}>Entrada</option>
                <option value="salida"   {{ request('tipo')=='salida'   ? 'selected' : '' }}>Salida</option>
                <option value="ajuste"   {{ request('tipo')=='ajuste'   ? 'selected' : '' }}>Ajuste</option>
                <option value="transferencia" {{ request('tipo')=='transferencia' ? 'selected' : '' }}>Transferencia</option>
            </select>
            <select name="almacen_id" class="form-control form-control-sm">
                <option value="">Todos los almacenes</option>
                @foreach($almacenes as $a)
                <option value="{{ $a->id }}" {{ request('almacen_id')==$a->id ? 'selected' : '' }}>{{ $a->nombre }}</option>
                @endforeach
            </select>
            <input type="date" name="fecha_desde" class="form-control form-control-sm" value="{{ request('fecha_desde') }}" placeholder="Desde">
            <input type="date" name="fecha_hasta" class="form-control form-control-sm" value="{{ request('fecha_hasta') }}" placeholder="Hasta">
            <select name="orden" class="form-control form-control-sm">
                <option value="desc" {{ request('orden','desc')=='desc' ? 'selected' : '' }}>Más reciente primero</option>
                <option value="asc"  {{ request('orden')=='asc'  ? 'selected' : '' }}>Más antiguo primero</option>
            </select>
            <select name="por_pagina" class="form-control form-control-sm">
                <option value="20"  {{ request('por_pagina',20)==20  ? 'selected' : '' }}>20 por página</option>
                <option value="50"  {{ request('por_pagina')==50  ? 'selected' : '' }}>50 por página</option>
                <option value="100" {{ request('por_pagina')==100 ? 'selected' : '' }}>100 por página</option>
                <option value="999" {{ request('por_pagina')==999 ? 'selected' : '' }}>Mostrar todo</option>
            </select>
            <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-search mr-1"></i>Filtrar</button>
            <a href="{{ route('admin.kardex') }}" class="btn btn-sm btn-secondary"><i class="fas fa-times mr-1"></i>Limpiar</a>
            <button type="button" class="btn btn-sm btn-danger" onclick="exportarKardexPDF()">
                <i class="fas fa-file-pdf mr-1"></i>PDF
            </button>
        </form>
    </div>
</div>

{{-- Tabla --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Movimientos de Inventario (Kardex)</h3>
        <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#modalNuevoMovimiento">
            <i class="fas fa-plus mr-1"></i>Nuevo Movimiento
        </button>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-hover table-sm mb-0" id="tablaKardex">
            <thead class="bg-dark text-white">
                <tr>
                    <th>#</th>
                    <th>Producto</th>
                    <th>Almacén</th>
                    <th>Tipo</th>
                    <th>Cantidad</th>
                    <th>Saldo</th>
                    <th>Motivo</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movimientos as $m)
                <tr
                    data-producto="{{ $m->producto->nombre ?? '-' }}"
                    data-tipo="{{ $m->tipo_movimiento }}"
                    data-cantidad="{{ $m->cantidad }}"
                    data-saldo="{{ $m->saldo_actual }}"
                    data-motivo="{{ $m->motivo }}"
                    data-fecha="{{ \Carbon\Carbon::parse($m->fecha)->format('d/m/Y H:i') }}"
                >
                    <td>{{ $m->id }}</td>
                    <td>{{ $m->producto->nombre ?? '-' }}</td>
                    <td>{{ $m->almacen->nombre ?? '-' }}</td>
                    <td>
                        @php
                            $color = match($m->tipo_movimiento) {
                                'entrada'      => 'success',
                                'salida'       => 'danger',
                                'ajuste'       => 'warning',
                                'transferencia'=> 'info',
                                default        => 'secondary'
                            };
                        @endphp
                        <span class="badge badge-{{ $color }}">{{ ucfirst($m->tipo_movimiento) }}</span>
                    </td>
                    <td>{{ $m->cantidad }}</td>
                    <td><strong>{{ $m->saldo_actual }}</strong></td>
                    <td>{{ $m->motivo }}</td>
                    <td>{{ \Carbon\Carbon::parse($m->fecha)->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted p-4">No hay movimientos registrados</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer d-flex justify-content-between align-items-center">
        <span class="text-muted text-sm">Total: {{ $movimientos->total() }} movimientos</span>
        {{ $movimientos->appends(request()->query())->links() }}
    </div>
</div>

{{-- Modal Nuevo Movimiento --}}
<div class="modal fade" id="modalNuevoMovimiento" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title"><i class="fas fa-exchange-alt mr-2"></i>Registrar Movimiento</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.kardex.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Producto <span class="text-danger">*</span></label>
                        <select name="producto_id" class="form-control" required>
                            <option value="">-- Seleccionar --</option>
                            @foreach($productos as $p)
                            <option value="{{ $p->id }}">{{ $p->nombre }} ({{ $p->codigo_sku }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Almacén <span class="text-danger">*</span></label>
                        <select name="almacen_id" class="form-control" required>
                            <option value="">-- Seleccionar --</option>
                            @foreach($almacenes as $a)
                            <option value="{{ $a->id }}">{{ $a->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tipo de Movimiento <span class="text-danger">*</span></label>
                        <select name="tipo_movimiento" class="form-control" required>
                            <option value="entrada">Entrada</option>
                            <option value="salida">Salida</option>
                            <option value="ajuste">Ajuste</option>
                            <option value="transferencia">Transferencia</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Cantidad <span class="text-danger">*</span></label>
                        <input type="number" name="cantidad" class="form-control" min="1" required>
                    </div>
                    <div class="form-group">
                        <label>Motivo <span class="text-danger">*</span></label>
                        <input type="text" name="motivo" class="form-control" placeholder="Ej: Compra, Venta, Ajuste de inventario..." required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success"><i class="fas fa-save mr-1"></i>Registrar</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
<script>
function exportarKardexPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: 'landscape' });

    doc.setFontSize(16);
    doc.setTextColor(40);
    doc.text('Reporte Kardex - Movimientos de Inventario', 14, 18);
    doc.setFontSize(9);
    doc.setTextColor(120);
    doc.text('Generado: ' + new Date().toLocaleString('es-PE'), 14, 25);

    const cols = ['#', 'Producto', 'Tipo', 'Cantidad', 'Saldo', 'Motivo', 'Fecha'];
    const rows = [];

    document.querySelectorAll('#tablaKardex tbody tr').forEach(tr => {
        if (!tr.dataset.producto) return;
        rows.push([
            tr.cells[0].textContent.trim(),
            tr.dataset.producto,
            tr.dataset.tipo,
            tr.dataset.cantidad,
            tr.dataset.saldo,
            tr.dataset.motivo,
            tr.dataset.fecha,
        ]);
    });

    doc.autoTable({
        head: [cols],
        body: rows,
        startY: 30,
        styles: { fontSize: 8 },
        headStyles: { fillColor: [31, 31, 46] },
        alternateRowStyles: { fillColor: [245, 245, 255] },
    });

    doc.save('kardex.pdf');
}
</script>
@endpush
