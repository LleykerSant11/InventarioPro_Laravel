@extends('admin.layouts.app')
@section('title','Ventas')
@section('content')

<div class="card" x-data="{
    search: '',
    estado: '',
    get filas() {
        return document.querySelectorAll('tbody tr[data-row]');
    }
}">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:8px">
        <h3 class="card-title">Registro de Ventas</h3>
        <div class="d-flex flex-wrap align-items-center" style="gap:8px">
            <input type="text" class="form-control form-control-sm" placeholder="Buscar comprobante, cliente..." x-model="search" style="min-width:200px">
            <select class="form-control form-control-sm" x-model="estado" style="min-width:130px">
                <option value="">Todos los estados</option>
                <option value="completada">Completada</option>
                <option value="anulada">Anulada</option>
                <option value="pendiente">Pendiente</option>
            </select>
            <button onclick="imprimirPDF()" class="btn btn-sm btn-danger"><i class="fas fa-file-pdf mr-1"></i>PDF</button>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th><th>Comprobante</th><th>Cliente</th><th>Usuario</th>
                    <th>Total</th><th>Estado</th><th>Fecha</th><th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($ventas as $v)
                <tr data-row
                    data-search="{{ strtolower($v->tipo_comprobante.' '.$v->serie_comprobante.'-'.$v->numero_comprobante.' '.($v->cliente->nombre_razon_social ?? '')) }}"
                    data-estado="{{ strtolower($v->estado) }}"
                    x-show="
                        (search==='' || $el.dataset.search.includes(search.toLowerCase())) &&
                        (estado==='' || $el.dataset.estado.includes(estado))
                    ">
                    <td>{{ $v->id }}</td>
                    <td>{{ $v->tipo_comprobante }} {{ $v->serie_comprobante }}-{{ $v->numero_comprobante }}</td>
                    <td>{{ $v->cliente->nombre_razon_social ?? '-' }}</td>
                    <td>{{ $v->usuario->name ?? '-' }}</td>
                    <td><strong>S/ {{ number_format($v->total,2) }}</strong></td>
                    <td><span class="badge badge-{{ $v->estado === 'Completada' ? 'success' : 'danger' }}">{{ $v->estado }}</span></td>
                    <td>{{ \Carbon\Carbon::parse($v->fecha_venta)->format('d/m/Y H:i') }}</td>
                    <td><a href="{{ route('admin.ventas.show',$v->id) }}" class="btn btn-xs btn-info"><i class="fas fa-eye"></i></a></td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted p-4">No hay ventas registradas</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer text-muted">Total: {{ $ventas->count() }} ventas</div>
</div>

@endsection
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
<script>
async function imprimirPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: 'landscape' });
    const startY = await pdfHeader(doc, 'Reporte de Ventas', true);
    doc.autoTable({
        startY,
        head: [['#','Comprobante','Cliente','Usuario','Total','Estado','Fecha']],
        body: Array.from(document.querySelectorAll('tbody tr[data-row]'))
            .filter(tr => tr.style.display !== 'none')
            .map(tr => Array.from(tr.querySelectorAll('td')).slice(0,7).map(td => td.innerText.trim())),
        styles: { fontSize: 8 },
        headStyles: { fillColor: [192,57,43] }
    });
    const fecha = new Date().toLocaleDateString('es-PE').replace(/\//g,'-');
    doc.save('ventas-' + fecha + '.pdf');
}
</script>
@endpush
