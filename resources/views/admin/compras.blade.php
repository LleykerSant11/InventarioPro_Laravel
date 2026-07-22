@extends('admin.layouts.app')
@section('title','Compras')
@section('content')

<div class="card" x-data="{ search: '', estado: '' }">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:8px">
        <h3 class="card-title">Registro de Compras</h3>
        <div class="d-flex flex-wrap align-items-center" style="gap:8px">
            <input type="text" class="form-control form-control-sm" placeholder="Buscar comprobante, proveedor..." x-model="search" style="min-width:200px">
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
                <tr><th>#</th><th>Comprobante</th><th>Proveedor</th><th>Usuario</th><th>Total</th><th>Estado</th><th>Fecha</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($compras as $c)
                <tr data-row
                    data-search="{{ strtolower($c->tipo_comprobante.' '.$c->serie_comprobante.'-'.$c->numero_comprobante.' '.($c->proveedor->razon_social ?? '')) }}"
                    data-estado="{{ strtolower($c->estado) }}"
                    x-show="
                        (search==='' || $el.dataset.search.includes(search.toLowerCase())) &&
                        (estado==='' || $el.dataset.estado.includes(estado))
                    ">
                    <td>{{ $c->id }}</td>
                    <td>{{ $c->tipo_comprobante }} {{ $c->serie_comprobante }}-{{ $c->numero_comprobante }}</td>
                    <td>{{ $c->proveedor->razon_social ?? '-' }}</td>
                    <td>{{ $c->usuario->name ?? '-' }}</td>
                    <td><strong>S/ {{ number_format($c->total,2) }}</strong></td>
                    <td><span class="badge badge-{{ $c->estado === 'Completada' ? 'success' : 'danger' }}">{{ $c->estado }}</span></td>
                    <td>{{ \Carbon\Carbon::parse($c->fecha_compra)->format('d/m/Y H:i') }}</td>
                    <td><a href="{{ route('admin.compras.show',$c->id) }}" class="btn btn-xs btn-info"><i class="fas fa-eye"></i></a></td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted p-4">No hay compras registradas</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer text-muted">Total: {{ $compras->count() }} compras</div>
</div>

@endsection
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
<script>
async function imprimirPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: 'landscape' });
    const startY = await pdfHeader(doc, 'Reporte de Compras', true);
    doc.autoTable({
        startY,
        head: [['#','Comprobante','Proveedor','Usuario','Total','Estado','Fecha']],
        body: Array.from(document.querySelectorAll('tbody tr[data-row]'))
            .filter(tr => tr.style.display !== 'none')
            .map(tr => Array.from(tr.querySelectorAll('td')).slice(0,7).map(td => td.innerText.trim())),
        styles: { fontSize: 8 },
        headStyles: { fillColor: [192,57,43] }
    });
    const fecha = new Date().toLocaleDateString('es-PE').replace(/\//g,'-');
    doc.save('compras-' + fecha + '.pdf');
}
</script>
@endpush
