@extends('admin.layouts.app')
@section('title','Proveedores')
@section('content')

<div class="card" x-data="{ search: '', estado: '' }">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:8px">
        <h3 class="card-title">Proveedores</h3>
        <div class="d-flex flex-wrap" style="gap:8px">
            <input type="text" class="form-control form-control-sm" placeholder="Buscar razón social, RUC..." x-model="search" style="min-width:200px">
            <select class="form-control form-control-sm" x-model="estado" style="min-width:110px">
                <option value="">Todos</option><option value="1">Activos</option><option value="0">Inactivos</option>
            </select>
            <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalCrear"><i class="fas fa-plus mr-1"></i>Nuevo</button>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead><tr><th>#</th><th>Tipo</th><th>RUC/Doc</th><th>Razón Social</th><th>Teléfono</th><th>Email</th><th>Estado</th><th>Acciones</th></tr></thead>
            <tbody>
                @foreach($proveedores as $p)
                <tr data-row data-search="{{ strtolower($p->razon_social.' '.$p->numero_documento) }}" data-estado="{{ $p->estado }}"
                    x-show="(search===''||$el.dataset.search.includes(search.toLowerCase()))&&(estado===''||$el.dataset.estado===estado)">
                    <td>{{ $p->id }}</td>
                    <td><span class="badge badge-secondary">{{ $p->tipo_documento }}</span></td>
                    <td><code>{{ $p->numero_documento }}</code></td>
                    <td>{{ $p->razon_social }}</td>
                    <td>{{ $p->telefono ?? '-' }}</td>
                    <td>{{ $p->email ?? '-' }}</td>
                    <td><span class="badge badge-{{ $p->estado?'success':'secondary' }}">{{ $p->estado?'Activo':'Inactivo' }}</span></td>
                    <td>
                        <button class="btn btn-xs btn-warning" data-toggle="modal" data-target="#modalEdit{{ $p->id }}"><i class="fas fa-edit"></i></button>
                        <form method="POST" action="{{ route('admin.proveedores.destroy',$p->id) }}" class="d-inline" onsubmit="return confirm('¿Desactivar proveedor?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs btn-danger"><i class="fas fa-ban"></i></button>
                        </form>
                    </td>
                </tr>
                <div class="modal fade" id="modalEdit{{ $p->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg"><div class="modal-content modal-dark-fix">
                        <div class="modal-header"><h5 class="modal-title">Editar Proveedor</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
                        <form method="POST" action="{{ route('admin.proveedores.update',$p->id) }}">
                            @csrf @method('PUT')
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-3 form-group"><label>Tipo Doc.</label>
                                        <select name="tipo_documento" class="form-control">
                                            <option {{ $p->tipo_documento=='DNI'?'selected':'' }}>DNI</option>
                                            <option {{ $p->tipo_documento=='RUC'?'selected':'' }}>RUC</option>
                                            <option {{ $p->tipo_documento=='Otro'?'selected':'' }}>Otro</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 form-group"><label>N° Documento *</label><input type="text" name="numero_documento" class="form-control" value="{{ $p->numero_documento }}" required></div>
                                    <div class="col-md-6 form-group"><label>Razón Social *</label><input type="text" name="razon_social" class="form-control" value="{{ $p->razon_social }}" required></div>
                                    <div class="col-md-4 form-group"><label>Teléfono</label><input type="text" name="telefono" class="form-control" value="{{ $p->telefono }}"></div>
                                    <div class="col-md-4 form-group"><label>Email</label><input type="email" name="email" class="form-control" value="{{ $p->email }}"></div>
                                    <div class="col-md-4 form-group"><label>Estado</label>
                                        <select name="estado" class="form-control"><option value="1" {{ $p->estado?'selected':'' }}>Activo</option><option value="0" {{ !$p->estado?'selected':'' }}>Inactivo</option></select>
                                    </div>
                                    <div class="col-12 form-group"><label>Dirección</label><input type="text" name="direccion" class="form-control" value="{{ $p->direccion }}"></div>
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
    <div class="card-footer text-muted">Total: {{ $proveedores->count() }} proveedores</div>
</div>

<div class="modal fade" id="modalCrear" tabindex="-1">
    <div class="modal-dialog modal-lg"><div class="modal-content modal-dark-fix">
        <div class="modal-header"><h5 class="modal-title"><i class="fas fa-plus mr-2"></i>Nuevo Proveedor</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
        <form method="POST" action="{{ route('admin.proveedores.store') }}">
            @csrf
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-3 form-group"><label>Tipo Doc.</label>
                        <select name="tipo_documento" class="form-control"><option>DNI</option><option selected>RUC</option><option>Otro</option></select>
                    </div>
                    <div class="col-md-3 form-group"><label>N° Documento *</label><input type="text" name="numero_documento" class="form-control" required></div>
                    <div class="col-md-6 form-group"><label>Razón Social *</label><input type="text" name="razon_social" class="form-control" required></div>
                    <div class="col-md-4 form-group"><label>Teléfono</label><input type="text" name="telefono" class="form-control"></div>
                    <div class="col-md-4 form-group"><label>Email</label><input type="email" name="email" class="form-control"></div>
                    <div class="col-md-4 form-group"><label>Dirección</label><input type="text" name="direccion" class="form-control"></div>
                </div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary"><i class="fas fa-save mr-1"></i>Crear</button><button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button></div>
        </form>
    </div></div>
</div>
@endsection
