@extends('admin.layouts.app')
@section('title','Lotes')
@section('content')

<div class="card" x-data="{ search: '', filtro: '' }">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:8px">
        <h3 class="card-title">Control de Lotes</h3>
        <div class="d-flex flex-wrap" style="gap:8px">
            <input type="text" class="form-control form-control-sm" placeholder="Buscar código, producto..." x-model="search" style="min-width:200px">
            <select class="form-control form-control-sm" x-model="filtro" style="min-width:130px">
                <option value="">Todos</option><option value="vencido">Vencidos</option><option value="vigente">Vigentes</option>
            </select>
            <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalCrear"><i class="fas fa-plus mr-1"></i>Nuevo</button>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead><tr><th>Código</th><th>Producto</th><th>F. Fabricación</th><th>F. Vencimiento</th><th>Stock Ini.</th><th>Stock Act.</th><th>Estado</th><th>Acciones</th></tr></thead>
            <tbody>
                @forelse($lotes as $l)
                @php $vencido = \Carbon\Carbon::parse($l->fecha_vencimiento)->isPast(); @endphp
                <tr data-row data-search="{{ strtolower($l->codigo_lote.' '.($l->producto->nombre??'')) }}"
                    data-vencido="{{ $vencido?'vencido':'vigente' }}"
                    x-show="(search===''||$el.dataset.search.includes(search.toLowerCase()))&&(filtro===''||$el.dataset.vencido===filtro)">
                    <td><code>{{ $l->codigo_lote }}</code></td>
                    <td>{{ $l->producto->nombre ?? '-' }}</td>
                    <td>{{ $l->fecha_fabricacion ? \Carbon\Carbon::parse($l->fecha_fabricacion)->format('d/m/Y') : '-' }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($l->fecha_vencimiento)->format('d/m/Y') }}
                        @if($vencido)<span class="badge badge-danger ml-1">Vencido</span>@endif
                    </td>
                    <td>{{ $l->stock_inicial }}</td>
                    <td>{{ $l->stock_actual }}</td>
                    <td><span class="badge badge-{{ $l->estado?'success':'secondary' }}">{{ $l->estado?'Activo':'Inactivo' }}</span></td>
                    <td>
                        <button class="btn btn-xs btn-warning" data-toggle="modal" data-target="#modalEdit{{ $l->id }}"><i class="fas fa-edit"></i></button>
                        <form method="POST" action="{{ route('admin.lotes.destroy',$l->id) }}" class="d-inline" onsubmit="return confirm('¿Desactivar lote?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs btn-danger"><i class="fas fa-ban"></i></button>
                        </form>
                    </td>
                </tr>
                <div class="modal fade" id="modalEdit{{ $l->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg"><div class="modal-content modal-dark-fix">
                        <div class="modal-header"><h5 class="modal-title">Editar Lote</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
                        <form method="POST" action="{{ route('admin.lotes.update',$l->id) }}">
                            @csrf @method('PUT')
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-4 form-group"><label>Código Lote *</label><input type="text" name="codigo_lote" class="form-control" value="{{ $l->codigo_lote }}" required></div>
                                    <div class="col-md-4 form-group"><label>F. Fabricación</label><input type="date" name="fecha_fabricacion" class="form-control" value="{{ $l->fecha_fabricacion }}"></div>
                                    <div class="col-md-4 form-group"><label>F. Vencimiento *</label><input type="date" name="fecha_vencimiento" class="form-control" value="{{ $l->fecha_vencimiento }}" required></div>
                                    <div class="col-md-4 form-group"><label>Stock Actual</label><input type="number" name="stock_actual" class="form-control" value="{{ $l->stock_actual }}" min="0"></div>
                                    <div class="col-md-4 form-group"><label>Estado</label>
                                        <select name="estado" class="form-control"><option value="1" {{ $l->estado?'selected':'' }}>Activo</option><option value="0" {{ !$l->estado?'selected':'' }}>Inactivo</option></select>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer"><button class="btn btn-primary">Guardar</button><button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button></div>
                        </form>
                    </div></div>
                </div>
                @empty
                <tr><td colspan="8" class="text-center text-muted p-4">No hay lotes registrados</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalCrear" tabindex="-1">
    <div class="modal-dialog modal-lg"><div class="modal-content modal-dark-fix">
        <div class="modal-header"><h5 class="modal-title"><i class="fas fa-plus mr-2"></i>Nuevo Lote</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
        <form method="POST" action="{{ route('admin.lotes.store') }}">
            @csrf
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 form-group"><label>Producto *</label>
                        <select name="producto_id" class="form-control" required>
                            <option value="">— Seleccionar —</option>
                            @foreach($productos as $p)<option value="{{ $p->id }}">{{ $p->nombre }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-6 form-group"><label>Código Lote *</label><input type="text" name="codigo_lote" class="form-control" required></div>
                    <div class="col-md-4 form-group"><label>F. Fabricación</label><input type="date" name="fecha_fabricacion" class="form-control"></div>
                    <div class="col-md-4 form-group"><label>F. Vencimiento *</label><input type="date" name="fecha_vencimiento" class="form-control" required></div>
                    <div class="col-md-4 form-group"><label>Stock Inicial *</label><input type="number" name="stock_inicial" class="form-control" min="1" required></div>
                </div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary"><i class="fas fa-save mr-1"></i>Crear</button><button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button></div>
        </form>
    </div></div>
</div>
@endsection
