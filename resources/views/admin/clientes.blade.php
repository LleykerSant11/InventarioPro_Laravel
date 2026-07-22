@extends('admin.layouts.app')
@section('title','Clientes')
@section('content')

<div class="card" x-data="{ search: '' }">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:8px">
        <h3 class="card-title">Clientes</h3>
        <div class="d-flex" style="gap:8px">
            <input type="text" class="form-control form-control-sm" placeholder="Buscar nombre, documento..." x-model="search" style="min-width:200px">
            <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalCrear"><i class="fas fa-plus mr-1"></i>Nuevo</button>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead><tr><th>#</th><th>Tipo</th><th>Documento</th><th>Nombre / Razón Social</th><th>Teléfono</th><th>Email</th><th>Acciones</th></tr></thead>
            <tbody>
                @foreach($clientes as $c)
                <tr x-show="search==='' || '{{ strtolower($c->nombre_razon_social) }}'.includes(search.toLowerCase()) || '{{ $c->numero_documento }}'.includes(search)">
                    <td>{{ $c->id }}</td>
                    <td><span class="badge badge-info">{{ $c->tipo_documento }}</span></td>
                    <td><code>{{ $c->numero_documento }}</code></td>
                    <td>{{ $c->nombre_razon_social }}</td>
                    <td>{{ $c->telefono ?? '-' }}</td>
                    <td>{{ $c->email ?? '-' }}</td>
                    <td>
                        <button class="btn btn-xs btn-warning" data-toggle="modal" data-target="#modalEdit{{ $c->id }}"><i class="fas fa-edit"></i></button>
                        <form method="POST" action="{{ route('admin.clientes.destroy',$c->id) }}" class="d-inline" onsubmit="return confirm('¿Eliminar cliente?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs btn-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <div class="modal fade" id="modalEdit{{ $c->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg"><div class="modal-content modal-dark-fix">
                        <div class="modal-header"><h5 class="modal-title">Editar Cliente</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
                        <form method="POST" action="{{ route('admin.clientes.update',$c->id) }}">
                            @csrf @method('PUT')
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-4 form-group"><label>Tipo Doc.</label>
                                        <select name="tipo_documento" class="form-control">
                                            <option {{ $c->tipo_documento=='DNI'?'selected':'' }}>DNI</option>
                                            <option {{ $c->tipo_documento=='RUC'?'selected':'' }}>RUC</option>
                                            <option {{ $c->tipo_documento=='Otro'?'selected':'' }}>Otro</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 form-group"><label>N° Documento *</label><input type="text" name="numero_documento" class="form-control" value="{{ $c->numero_documento }}" required></div>
                                    <div class="col-md-4 form-group"><label>Nombre / Razón Social *</label><input type="text" name="nombre_razon_social" class="form-control" value="{{ $c->nombre_razon_social }}" required></div>
                                    <div class="col-md-4 form-group"><label>Teléfono</label><input type="text" name="telefono" class="form-control" value="{{ $c->telefono }}"></div>
                                    <div class="col-md-4 form-group"><label>Email</label><input type="email" name="email" class="form-control" value="{{ $c->email }}"></div>
                                    <div class="col-md-4 form-group"><label>Dirección</label><input type="text" name="direccion" class="form-control" value="{{ $c->direccion }}"></div>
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
    <div class="card-footer text-muted">Total: {{ $clientes->count() }} clientes</div>
</div>

<div class="modal fade" id="modalCrear" tabindex="-1">
    <div class="modal-dialog modal-lg"><div class="modal-content modal-dark-fix">
        <div class="modal-header"><h5 class="modal-title"><i class="fas fa-plus mr-2"></i>Nuevo Cliente</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
        <form method="POST" action="{{ route('admin.clientes.store') }}">
            @csrf
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4 form-group"><label>Tipo Doc.</label>
                        <select name="tipo_documento" class="form-control"><option>DNI</option><option>RUC</option><option>Otro</option></select>
                    </div>
                    <div class="col-md-4 form-group"><label>N° Documento *</label><input type="text" name="numero_documento" class="form-control" required></div>
                    <div class="col-md-4 form-group"><label>Nombre / Razón Social *</label><input type="text" name="nombre_razon_social" class="form-control" required></div>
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
