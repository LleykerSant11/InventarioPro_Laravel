@extends('admin.layouts.app')
@section('title','Almacenes')
@section('content')

<div class="card" x-data="{ search: '', estado: '' }">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:8px">
        <h3 class="card-title">Almacenes</h3>
        <div class="d-flex flex-wrap" style="gap:8px">
            <input type="text" class="form-control form-control-sm" placeholder="Buscar almacén..." x-model="search" style="min-width:180px">
            <select class="form-control form-control-sm" x-model="estado" style="min-width:110px">
                <option value="">Todos</option><option value="1">Activos</option><option value="0">Inactivos</option>
            </select>
            <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalCrear"><i class="fas fa-plus mr-1"></i>Nuevo</button>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead><tr><th>#</th><th>Nombre</th><th>Dirección</th><th>Estado</th><th>Acciones</th></tr></thead>
            <tbody>
                @foreach($almacenes as $a)
                <tr data-row data-search="{{ strtolower($a->nombre.' '.($a->direccion??'')) }}" data-estado="{{ $a->estado }}"
                    x-show="(search===''||$el.dataset.search.includes(search.toLowerCase()))&&(estado===''||$el.dataset.estado===estado)">
                    <td>{{ $a->id }}</td>
                    <td><strong>{{ $a->nombre }}</strong></td>
                    <td>{{ $a->direccion ?? '-' }}</td>
                    <td><span class="badge badge-{{ $a->estado?'success':'secondary' }}">{{ $a->estado?'Activo':'Inactivo' }}</span></td>
                    <td>
                        <button class="btn btn-xs btn-warning" data-toggle="modal" data-target="#modalEdit{{ $a->id }}"><i class="fas fa-edit"></i></button>
                        <form method="POST" action="{{ route('admin.almacenes.destroy',$a->id) }}" class="d-inline" onsubmit="return confirm('¿Desactivar almacén?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs btn-danger"><i class="fas fa-ban"></i></button>
                        </form>
                    </td>
                </tr>
                <div class="modal fade" id="modalEdit{{ $a->id }}" tabindex="-1">
                    <div class="modal-dialog"><div class="modal-content modal-dark-fix">
                        <div class="modal-header"><h5 class="modal-title">Editar Almacén</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
                        <form method="POST" action="{{ route('admin.almacenes.update',$a->id) }}">
                            @csrf @method('PUT')
                            <div class="modal-body">
                                <div class="form-group"><label>Nombre *</label><input type="text" name="nombre" class="form-control" value="{{ $a->nombre }}" required></div>
                                <div class="form-group"><label>Dirección</label><input type="text" name="direccion" class="form-control" value="{{ $a->direccion }}"></div>
                                <div class="form-group"><label>Estado</label>
                                    <select name="estado" class="form-control"><option value="1" {{ $a->estado?'selected':'' }}>Activo</option><option value="0" {{ !$a->estado?'selected':'' }}>Inactivo</option></select>
                                </div>
                            </div>
                            <div class="modal-footer"><button class="btn btn-primary">Guardar</button><button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button></div>
                        </form>
                    </div></div>
                </div>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalCrear" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content modal-dark-fix">
        <div class="modal-header"><h5 class="modal-title"><i class="fas fa-plus mr-2"></i>Nuevo Almacén</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
        <form method="POST" action="{{ route('admin.almacenes.store') }}">
            @csrf
            <div class="modal-body">
                <div class="form-group"><label>Nombre *</label><input type="text" name="nombre" class="form-control" required></div>
                <div class="form-group"><label>Dirección</label><input type="text" name="direccion" class="form-control"></div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary"><i class="fas fa-save mr-1"></i>Crear</button><button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button></div>
        </form>
    </div></div>
</div>
@endsection
