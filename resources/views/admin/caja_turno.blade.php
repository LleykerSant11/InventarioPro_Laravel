@extends('admin.layouts.app')
@section('title', 'Mi Caja')
@section('content')

@php $usuario = session('usuario'); @endphp

{{-- ══ SIN CAJA ABIERTA ══ --}}
@if(!$cajaAbierta)
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header text-center">
                <h3 class="card-title">
                    <i class="fas fa-cash-register mr-2" style="color:var(--c-primary)"></i>
                    Abrir Caja
                </h3>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                         style="width:80px;height:80px;background:var(--c-bg2);border:3px solid var(--c-primary)">
                        <i class="fas fa-lock fa-2x" style="color:var(--c-primary)"></i>
                    </div>
                    <p class="text-muted">No tienes ninguna caja abierta.<br>Ingresa el monto de apertura para comenzar tu turno.</p>
                </div>
                <form method="POST" action="{{ route('admin.cajas.abrir') }}">
                    @csrf
                    <div class="form-group">
                        <label><i class="fas fa-coins mr-1"></i> Monto de Apertura (S/)</label>
                        <input type="number" name="monto_apertura" class="form-control form-control-lg text-center"
                               step="0.01" min="0" placeholder="0.00" required autofocus>
                    </div>
                    <button class="btn btn-primary btn-block btn-lg mt-3">
                        <i class="fas fa-lock-open mr-2"></i>Abrir Caja
                    </button>
                </form>
            </div>
        </div>

        {{-- Historial reciente --}}
        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-history mr-2"></i>Mis últimas cajas</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Apertura</th><th>Cierre</th><th>Monto Ap.</th><th>Monto Ci.</th><th>Estado</th></tr></thead>
                    <tbody>
                        @forelse($historial as $c)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($c->fecha_apertura)->format('d/m/Y H:i') }}</td>
                            <td>{{ $c->fecha_cierre ? \Carbon\Carbon::parse($c->fecha_cierre)->format('d/m/Y H:i') : '-' }}</td>
                            <td>S/ {{ number_format($c->monto_apertura,2) }}</td>
                            <td>{{ $c->monto_cierre ? 'S/ '.number_format($c->monto_cierre,2) : '-' }}</td>
                            <td><span class="badge badge-{{ $c->estado==='Abierta'?'success':'secondary' }}">{{ $c->estado }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted p-3">Sin historial</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ══ CAJA ABIERTA ══ --}}
@else

{{-- Tarjetas resumen --}}
<div class="row mb-3">
    <div class="col-6 col-lg-3">
        <div class="info-box shadow-sm">
            <span class="info-box-icon" style="background:var(--c-primary)"><i class="fas fa-lock-open text-white"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Apertura</span>
                <span class="info-box-number">S/ {{ number_format($cajaAbierta->monto_apertura,2) }}</span>
                <span class="progress-description text-muted" style="font-size:.75rem">
                    {{ \Carbon\Carbon::parse($cajaAbierta->fecha_apertura)->format('d/m/Y H:i') }}
                </span>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-success"><i class="fas fa-money-bill-wave text-white"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Ingresos turno</span>
                <span class="info-box-number">S/ {{ number_format($pagos->sum('monto'),2) }}</span>
                <span class="progress-description text-muted" style="font-size:.75rem">{{ $pagos->count() }} pagos</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-info"><i class="fas fa-receipt text-white"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Ventas hoy</span>
                <span class="info-box-number">{{ $ventas->count() }}</span>
                <span class="progress-description text-muted" style="font-size:.75rem">S/ {{ number_format($ventas->sum('total'),2) }}</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-warning"><i class="fas fa-wallet text-white"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total en caja</span>
                <span class="info-box-number">S/ {{ number_format($totalCaja,2) }}</span>
                <span class="progress-description text-muted" style="font-size:.75rem">Apertura + ingresos</span>
            </div>
        </div>
    </div>
</div>

<div class="row">

    {{-- Columna izquierda: pagos y ventas --}}
    <div class="col-lg-8">

        {{-- Resumen por método de pago --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fas fa-chart-pie mr-2"></i>Resumen por Método de Pago</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Método</th><th class="text-right">Total</th></tr></thead>
                    <tbody>
                        @forelse($resumen as $metodo => $monto)
                        <tr>
                            <td><i class="fas fa-circle mr-2" style="color:var(--c-primary)"></i>{{ $metodo }}</td>
                            <td class="text-right"><strong>S/ {{ number_format($monto,2) }}</strong></td>
                        </tr>
                        @empty
                        <tr><td colspan="2" class="text-center text-muted p-3">Sin pagos en este turno</td></tr>
                        @endforelse
                    </tbody>
                    @if($resumen->count())
                    <tfoot>
                        <tr>
                            <td><strong>TOTAL INGRESOS</strong></td>
                            <td class="text-right"><strong style="color:var(--c-primary)">S/ {{ number_format($pagos->sum('monto'),2) }}</strong></td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>

        {{-- Pagos del turno --}}
        <div class="card" x-data="{ search: '' }">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fas fa-list mr-2"></i>Pagos del Turno</h3>
                <input type="text" class="form-control form-control-sm" style="max-width:200px"
                       placeholder="Buscar cliente..." x-model="search">
            </div>
            <div class="card-body p-0">
                <table class="table table-striped table-sm mb-0">
                    <thead><tr><th>Hora</th><th>Cliente</th><th>Comprobante</th><th>Método</th><th>Referencia</th><th class="text-right">Monto</th></tr></thead>
                    <tbody>
                        @forelse($pagos as $p)
                        <tr x-show="search==='' || '{{ strtolower($p->venta->cliente->nombre_razon_social ?? '') }}'.includes(search.toLowerCase())">
                            <td>{{ \Carbon\Carbon::parse($p->created_at)->format('H:i') }}</td>
                            <td>{{ $p->venta->cliente->nombre_razon_social ?? '-' }}</td>
                            <td>
                                <a href="{{ route('admin.ventas.show', $p->venta_id) }}" class="text-info">
                                    {{ $p->venta->tipo_comprobante ?? '' }} {{ $p->venta->serie_comprobante ?? '' }}-{{ $p->venta->numero_comprobante ?? '' }}
                                </a>
                            </td>
                            <td><span class="badge badge-info">{{ $p->metodoPago->nombre ?? '-' }}</span></td>
                            <td>{{ $p->referencia ?? '-' }}</td>
                            <td class="text-right"><strong>S/ {{ number_format($p->monto,2) }}</strong></td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted p-3">Sin pagos registrados en este turno</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Ventas del día --}}
        <div class="card" x-data="{ search: '' }">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title"><i class="fas fa-shopping-cart mr-2"></i>Mis Ventas de Hoy</h3>
                <input type="text" class="form-control form-control-sm" style="max-width:200px"
                       placeholder="Buscar cliente..." x-model="search">
            </div>
            <div class="card-body p-0">
                <table class="table table-striped table-sm mb-0">
                    <thead><tr><th>Hora</th><th>Comprobante</th><th>Cliente</th><th>Estado</th><th class="text-right">Total</th><th></th></tr></thead>
                    <tbody>
                        @forelse($ventas as $v)
                        <tr x-show="search==='' || '{{ strtolower($v->cliente->nombre_razon_social ?? '') }}'.includes(search.toLowerCase())">
                            <td>{{ \Carbon\Carbon::parse($v->fecha_venta)->format('H:i') }}</td>
                            <td>{{ $v->tipo_comprobante }} {{ $v->serie_comprobante }}-{{ $v->numero_comprobante }}</td>
                            <td>{{ $v->cliente->nombre_razon_social ?? '-' }}</td>
                            <td><span class="badge badge-{{ $v->estado==='Completada'?'success':'danger' }}">{{ $v->estado }}</span></td>
                            <td class="text-right"><strong>S/ {{ number_format($v->total,2) }}</strong></td>
                            <td><a href="{{ route('admin.ventas.show',$v->id) }}" class="btn btn-xs btn-info"><i class="fas fa-eye"></i></a></td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted p-3">Sin ventas hoy</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- Columna derecha: info caja + cerrar --}}
    <div class="col-lg-4">

        {{-- Estado de la caja --}}
        <div class="card">
            <div class="card-header" style="border-left:4px solid var(--c-primary)">
                <h3 class="card-title"><i class="fas fa-cash-register mr-2"></i>Caja Activa</h3>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="text-muted">Cajero</td><td><strong>{{ $usuario->name }}</strong></td></tr>
                    <tr><td class="text-muted">Apertura</td><td>{{ \Carbon\Carbon::parse($cajaAbierta->fecha_apertura)->format('d/m/Y H:i') }}</td></tr>
                    <tr><td class="text-muted">Monto apertura</td><td><strong>S/ {{ number_format($cajaAbierta->monto_apertura,2) }}</strong></td></tr>
                    <tr><td class="text-muted">Ingresos</td><td><strong class="text-success">+ S/ {{ number_format($pagos->sum('monto'),2) }}</strong></td></tr>
                    <tr style="border-top:2px solid var(--c-border)">
                        <td><strong>Total en caja</strong></td>
                        <td><strong style="color:var(--c-primary);font-size:1.1rem">S/ {{ number_format($totalCaja,2) }}</strong></td>
                    </tr>
                </table>

                {{-- Tiempo abierta --}}
                <div class="text-center mt-3 p-2 rounded" style="background:var(--c-bg2)">
                    <small class="text-muted">Tiempo abierta</small>
                    <div id="timerCaja" style="font-size:1.4rem;font-weight:700;color:var(--c-primary)">--:--:--</div>
                </div>
            </div>
        </div>

        {{-- Cerrar caja --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-lock mr-2"></i>Cerrar Caja</h3>
            </div>
            <div class="card-body">
                <p class="text-muted small">Ingresa el monto físico contado en caja al momento del cierre.</p>
                <form method="POST" action="{{ route('admin.cajas.cerrar') }}"
                      onsubmit="return confirm('¿Confirmas el cierre de caja?')">
                    @csrf
                    <div class="form-group">
                        <label>Monto de Cierre (S/)</label>
                        <input type="number" name="monto_cierre" class="form-control text-center"
                               step="0.01" min="0"
                               value="{{ number_format($totalCaja,2,'.','') }}"
                               required>
                        <small class="text-muted">Sugerido: S/ {{ number_format($totalCaja,2) }}</small>
                    </div>
                    <button class="btn btn-danger btn-block">
                        <i class="fas fa-lock mr-2"></i>Cerrar Caja
                    </button>
                </form>
            </div>
        </div>

        {{-- Imprimir cierre --}}
        <div class="card">
            <div class="card-body text-center">
                <button onclick="imprimirResumen()" class="btn btn-outline-secondary btn-block">
                    <i class="fas fa-print mr-2"></i>Imprimir Resumen
                </button>
                <a href="{{ route('admin.cajas') }}" class="btn btn-outline-secondary btn-block mt-2">
                    <i class="fas fa-history mr-2"></i>Ver Historial
                </a>
            </div>
        </div>

    </div>
</div>
@endif

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
<script>
@if($cajaAbierta)
// Timer caja abierta
(function() {
    const apertura = new Date('{{ \Carbon\Carbon::parse($cajaAbierta->fecha_apertura)->toIso8601String() }}');
    function tick() {
        const diff = Math.floor((Date.now() - apertura) / 1000);
        const h = String(Math.floor(diff/3600)).padStart(2,'0');
        const m = String(Math.floor((diff%3600)/60)).padStart(2,'0');
        const s = String(diff%60).padStart(2,'0');
        const el = document.getElementById('timerCaja');
        if (el) el.textContent = h+':'+m+':'+s;
    }
    tick(); setInterval(tick, 1000);
})();

async function imprimirResumen() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    const startY = await pdfHeader(doc, 'Resumen de Caja - Turno', false);

    doc.setFontSize(9);
    doc.text('Cajero: {{ $usuario->name }}', 14, startY);
    doc.text('Apertura: {{ \Carbon\Carbon::parse($cajaAbierta->fecha_apertura)->format("d/m/Y H:i") }}', 14, startY+6);

    doc.setFontSize(11); doc.setFont(undefined,'bold');
    doc.text('Resumen por Método de Pago', 14, startY+16);
    doc.setFont(undefined,'normal');
    doc.autoTable({
        startY: startY+20,
        head: [['Método de Pago', 'Total']],
        body: [
            @foreach($resumen as $metodo => $monto)
            ['{{ $metodo }}', 'S/ {{ number_format($monto,2) }}'],
            @endforeach
        ],
        foot: [['TOTAL INGRESOS', 'S/ {{ number_format($pagos->sum("monto"),2) }}']],
        styles: { fontSize: 9 },
        headStyles: { fillColor: [192,57,43] },
        footStyles: { fontStyle: 'bold', fillColor: [240,240,240] }
    });

    const y = doc.lastAutoTable.finalY + 8;
    doc.setFontSize(10);
    doc.text('Monto Apertura : S/ {{ number_format($cajaAbierta->monto_apertura,2) }}', 14, y);
    doc.text('Total Ingresos : S/ {{ number_format($pagos->sum("monto"),2) }}', 14, y+7);
    doc.setFont(undefined,'bold');
    doc.text('Total en Caja  : S/ {{ number_format($totalCaja,2) }}', 14, y+14);

    doc.save('resumen-caja-{{ \Carbon\Carbon::parse($cajaAbierta->fecha_apertura)->format("Ymd-Hi") }}.pdf');
}
@endif
</script>
@endpush
