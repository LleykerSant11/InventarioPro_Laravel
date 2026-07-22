@extends('admin.layouts.app')
@section('title', 'Reportes')
@section('content')

{{-- Botón PDF --}}
<div class="mb-3 text-right">
    <button onclick="imprimirPDF()" class="btn btn-danger"><i class="fas fa-file-pdf mr-1"></i>Exportar PDF</button>
</div>

{{-- Resumen por categoría --}}
<div class="row mb-4">
    @foreach($resumenCategorias as $cat)
    <div class="col-lg-2 col-4 mb-3">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-info"><i class="fas fa-tag"></i></span>
            <div class="info-box-content">
                <span class="info-box-text" style="font-size:0.75rem">{{ $cat->nombre }}</span>
                <span class="info-box-number">{{ $cat->productos_count }}</span>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Productos con stock bajo --}}
<div class="card card-danger">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-exclamation-triangle mr-1"></i> Productos con Stock Bajo</h3>
        <span class="badge badge-light ml-2">{{ $productosStockBajo->count() }} productos</span>
    </div>
    <div class="card-body p-0">
        <table class="table table-sm table-striped mb-0">
            <thead class="bg-dark text-white">
                <tr><th>Código</th><th>Producto</th><th>Categoría</th><th>Marca</th><th>Stock actual</th><th>Stock mínimo</th><th>P. Venta</th></tr>
            </thead>
            <tbody>
                @forelse($productosStockBajo as $p)
                <tr>
                    <td><code>{{ $p->codigo_sku }}</code></td>
                    <td>{{ $p->nombre }}</td>
                    <td>{{ $p->categoria->nombre ?? '-' }}</td>
                    <td>{{ $p->marca->nombre ?? '-' }}</td>
                    <td><span class="badge badge-danger">{{ $p->stock_total }}</span></td>
                    <td>{{ $p->stock_minimo }}</td>
                    <td>S/ {{ number_format($p->precio_venta, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted p-3">No hay productos con stock bajo</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Movimientos recientes --}}
<div class="card">
    <div class="card-header"><h3 class="card-title">Movimientos Recientes (Kardex)</h3></div>
    <div class="card-body p-0">
        <table class="table table-striped table-sm mb-0">
            <thead class="bg-dark text-white">
                <tr><th>Producto</th><th>Tipo</th><th>Cantidad</th><th>Saldo</th><th>Motivo</th><th>Fecha</th></tr>
            </thead>
            <tbody>
                @forelse($movimientos as $m)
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

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
<script>
async function imprimirPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: 'landscape' });
    const startY = await pdfHeader(doc, 'Reporte General de Inventario', true);

    doc.setFontSize(11); doc.setFont(undefined,'bold');
    doc.text('Productos con Stock Bajo', 14, startY);
    doc.setFont(undefined,'normal');
    doc.autoTable({
        startY: startY + 4,
        head: [['Código','Producto','Categoría','Marca','Stock','Mínimo','P.Venta']],
        body: Array.from(document.querySelectorAll('.card-danger tbody tr')).map(tr =>
            Array.from(tr.querySelectorAll('td')).map(td => td.innerText.trim())
        ).filter(r => r.length > 1),
        styles: { fontSize: 8 },
        headStyles: { fillColor: [192,57,43] }
    });

    const y2 = doc.lastAutoTable.finalY + 8;
    doc.setFontSize(11); doc.setFont(undefined,'bold');
    doc.text('Movimientos Recientes', 14, y2);
    doc.setFont(undefined,'normal');
    doc.autoTable({
        startY: y2 + 4,
        head: [['Producto','Tipo','Cantidad','Saldo','Motivo','Fecha']],
        body: Array.from(document.querySelectorAll('.card:last-of-type tbody tr')).map(tr =>
            Array.from(tr.querySelectorAll('td')).map(td => td.innerText.trim())
        ).filter(r => r.length > 1),
        styles: { fontSize: 8 },
        headStyles: { fillColor: [44,44,44] }
    });

    const fecha = new Date().toLocaleDateString('es-PE').replace(/\//g,'-');
    doc.save('reporte-general-' + fecha + '.pdf');
}
</script>
@endpush
