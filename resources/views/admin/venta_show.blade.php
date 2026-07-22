@extends('admin.layouts.app')
@section('title','Detalle Venta #'.$venta->id)
@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title">Detalle de Venta</h3>
                <div style="gap:6px" class="d-flex">
                    <button onclick="imprimirPDF()" class="btn btn-sm btn-danger"><i class="fas fa-file-pdf mr-1"></i>PDF</button>
                    <a href="{{ route('admin.ventas') }}" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="bg-dark text-white">
                        <tr><th>Producto</th><th>Cantidad</th><th>P. Unitario</th><th>Descuento</th><th>Subtotal</th></tr>
                    </thead>
                    <tbody>
                        @foreach($venta->detalles as $d)
                        <tr>
                            <td>{{ $d->producto->nombre ?? '-' }}</td>
                            <td>{{ $d->cantidad }}</td>
                            <td>S/ {{ number_format($d->precio_unitario,2) }}</td>
                            <td>S/ {{ number_format($d->descuento,2) }}</td>
                            <td><strong>S/ {{ number_format($d->subtotal,2) }}</strong></td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td colspan="4" class="text-right"><strong>Impuesto (IGV):</strong></td><td>S/ {{ number_format($venta->impuesto,2) }}</td></tr>
                        <tr><td colspan="4" class="text-right"><strong>TOTAL:</strong></td><td><strong class="text-success">S/ {{ number_format($venta->total,2) }}</strong></td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Información</h3></div>
            <div class="card-body">
                <p><strong>Comprobante:</strong> {{ $venta->tipo_comprobante }} {{ $venta->serie_comprobante }}-{{ $venta->numero_comprobante }}</p>
                <p><strong>Cliente:</strong> {{ $venta->cliente->nombre_razon_social ?? '-' }}</p>
                <p><strong>Vendedor:</strong> {{ $venta->usuario->name ?? '-' }}</p>
                <p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($venta->fecha_venta)->format('d/m/Y H:i') }}</p>
                <p><strong>Estado:</strong> <span class="badge badge-{{ $venta->estado === 'Completada' ? 'success' : 'danger' }}">{{ $venta->estado }}</span></p>
            </div>
        </div>
        @if($venta->pagos->count())
        <div class="card">
            <div class="card-header"><h3 class="card-title">Pagos</h3></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Método</th><th>Monto</th><th>Ref.</th></tr></thead>
                    <tbody>
                        @foreach($venta->pagos as $p)
                        <tr>
                            <td>{{ $p->metodoPago->nombre ?? '-' }}</td>
                            <td>S/ {{ number_format($p->monto,2) }}</td>
                            <td>{{ $p->referencia ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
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
    const startY = await pdfHeader(doc, 'Detalle de Venta #{{ $venta->id }}', false);

    doc.setFontSize(9);
    doc.text('Comprobante: {{ $venta->tipo_comprobante }} {{ $venta->serie_comprobante }}-{{ $venta->numero_comprobante }}', 14, startY);
    doc.text('Cliente: {{ $venta->cliente->nombre_razon_social ?? "-" }}', 14, startY+6);
    doc.text('Vendedor: {{ $venta->usuario->name ?? "-" }}', 14, startY+12);
    doc.text('Fecha: {{ \Carbon\Carbon::parse($venta->fecha_venta)->format("d/m/Y H:i") }}', 14, startY+18);
    doc.text('Estado: {{ $venta->estado }}', 14, startY+24);

    doc.autoTable({
        startY: startY + 30,
        head: [['Producto','Cantidad','P. Unitario','Descuento','Subtotal']],
        body: Array.from(document.querySelectorAll('.card-body tbody tr')).map(tr =>
            Array.from(tr.querySelectorAll('td')).map(td => td.innerText.trim())
        ).filter(r => r.length === 5),
        styles: { fontSize: 9 },
        headStyles: { fillColor: [192,57,43] },
        foot: [['','','','IGV:','S/ {{ number_format($venta->impuesto,2) }}'],
               ['','','','TOTAL:','S/ {{ number_format($venta->total,2) }}']],
        footStyles: { fontStyle: 'bold' }
    });

    const fecha = new Date().toLocaleDateString('es-PE').replace(/\//g,'-');
    doc.save('venta-{{ $venta->id }}-' + fecha + '.pdf');
}
</script>
@endpush
