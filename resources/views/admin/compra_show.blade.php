@extends('admin.layouts.app')
@section('title','Detalle Compra #'.$compra->id)
@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title">Detalle de Compra</h3>
                <div style="gap:6px" class="d-flex">
                    <button onclick="imprimirPDF()" class="btn btn-sm btn-danger"><i class="fas fa-file-pdf mr-1"></i>PDF</button>
                    <a href="{{ route('admin.compras') }}" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="bg-dark text-white">
                        <tr><th>Producto</th><th>Cantidad</th><th>P. Unitario</th><th>Subtotal</th></tr>
                    </thead>
                    <tbody>
                        @foreach($compra->detalles as $d)
                        <tr>
                            <td>{{ $d->producto->nombre ?? '-' }}</td>
                            <td>{{ $d->cantidad }}</td>
                            <td>S/ {{ number_format($d->precio_unitario,2) }}</td>
                            <td><strong>S/ {{ number_format($d->subtotal,2) }}</strong></td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td colspan="3" class="text-right"><strong>TOTAL:</strong></td><td><strong class="text-primary">S/ {{ number_format($compra->total,2) }}</strong></td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Información</h3></div>
            <div class="card-body">
                <p><strong>Comprobante:</strong> {{ $compra->tipo_comprobante }} {{ $compra->serie_comprobante }}-{{ $compra->numero_comprobante }}</p>
                <p><strong>Proveedor:</strong> {{ $compra->proveedor->razon_social ?? '-' }}</p>
                <p><strong>Registrado por:</strong> {{ $compra->usuario->name ?? '-' }}</p>
                <p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($compra->fecha_compra)->format('d/m/Y H:i') }}</p>
                <p><strong>Estado:</strong> <span class="badge badge-{{ $compra->estado === 'Completada' ? 'success' : 'danger' }}">{{ $compra->estado }}</span></p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
<script>
async function imprimirPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    const startY = await pdfHeader(doc, 'Detalle de Compra #{{ $compra->id }}', false);

    doc.setFontSize(9);
    doc.text('Comprobante: {{ $compra->tipo_comprobante }} {{ $compra->serie_comprobante }}-{{ $compra->numero_comprobante }}', 14, startY);
    doc.text('Proveedor: {{ $compra->proveedor->razon_social ?? "-" }}', 14, startY+6);
    doc.text('Registrado por: {{ $compra->usuario->name ?? "-" }}', 14, startY+12);
    doc.text('Fecha: {{ \Carbon\Carbon::parse($compra->fecha_compra)->format("d/m/Y H:i") }}', 14, startY+18);
    doc.text('Estado: {{ $compra->estado }}', 14, startY+24);

    doc.autoTable({
        startY: startY + 30,
        head: [['Producto','Cantidad','P. Unitario','Subtotal']],
        body: Array.from(document.querySelectorAll('.card-body tbody tr')).map(tr =>
            Array.from(tr.querySelectorAll('td')).map(td => td.innerText.trim())
        ).filter(r => r.length === 4),
        styles: { fontSize: 9 },
        headStyles: { fillColor: [192,57,43] },
        foot: [['','','TOTAL:','S/ {{ number_format($compra->total,2) }}']],
        footStyles: { fontStyle: 'bold' }
    });

    const fecha = new Date().toLocaleDateString('es-PE').replace(/\//g,'-');
    doc.save('compra-{{ $compra->id }}-' + fecha + '.pdf');
}
</script>
@endpush
