@extends('admin.layouts.app')
@section('title','Usuarios')
@section('content')

<div class="card" x-data="{ search: '' }">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:8px">
        <h3 class="card-title">Usuarios del sistema</h3>
        <div class="d-flex" style="gap:8px">
            <input type="text" class="form-control form-control-sm" placeholder="Buscar nombre, email..." x-model="search" style="min-width:200px">
            <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalCrear"><i class="fas fa-plus mr-1"></i>Nuevo</button>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead><tr><th>#</th><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th>Acciones</th></tr></thead>
            <tbody>
                @foreach($usuarios as $u)
                <tr x-show="search===''||'{{ strtolower($u->name) }}'.includes(search.toLowerCase())||'{{ strtolower($u->email) }}'.includes(search.toLowerCase())">
                    <td>{{ $u->id }}</td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td><span class="badge badge-{{ $u->rol==='admin'?'danger':($u->rol==='vendedor'?'primary':'info') }}">{{ ucfirst($u->rol) }}</span></td>
                    <td><span class="badge badge-{{ $u->estado?'success':'secondary' }}">{{ $u->estado?'Activo':'Inactivo' }}</span></td>
                    <td>
                        <button class="btn btn-xs btn-warning" data-toggle="modal" data-target="#modalEdit{{ $u->id }}"><i class="fas fa-edit"></i></button>
                        <form method="POST" action="{{ route('admin.users.destroy',$u->id) }}" class="d-inline" onsubmit="return confirm('¿Eliminar usuario?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs btn-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <div class="modal fade" id="modalEdit{{ $u->id }}" tabindex="-1">
                    <div class="modal-dialog"><div class="modal-content modal-dark-fix">
                        <div class="modal-header"><h5 class="modal-title">Editar Usuario</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
                        <form method="POST" action="{{ route('admin.users.update',$u->id) }}">
                            @csrf @method('PUT')
                            <div class="modal-body">
                                <div class="form-group"><label>Nombre *</label><input type="text" name="name" class="form-control" value="{{ $u->name }}" required></div>
                                <div class="form-group"><label>Email *</label><input type="email" name="email" class="form-control" value="{{ $u->email }}" required></div>
                                <div class="form-group"><label>Nueva contraseña <small class="text-muted">(dejar vacío para no cambiar)</small></label><input type="password" name="password" class="form-control"></div>
                                <div class="row">
                                    <div class="col-6 form-group"><label>Rol</label>
                                        <select name="rol" class="form-control">
                                            <option value="admin" {{ $u->rol==='admin'?'selected':'' }}>Admin</option>
                                            <option value="vendedor" {{ $u->rol==='vendedor'?'selected':'' }}>Vendedor</option>
                                            <option value="almacen" {{ $u->rol==='almacen'?'selected':'' }}>Almacén</option>
                                        </select>
                                    </div>
                                    <div class="col-6 form-group"><label>Estado</label>
                                        <select name="estado" class="form-control">
                                            <option value="1" {{ $u->estado?'selected':'' }}>Activo</option>
                                            <option value="0" {{ !$u->estado?'selected':'' }}>Inactivo</option>
                                        </select>
                                    </div>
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
        <div class="modal-header"><h5 class="modal-title"><i class="fas fa-plus mr-2"></i>Nuevo Usuario</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="modal-body">
                <div class="form-group"><label>Nombre *</label><input type="text" name="name" class="form-control" required></div>
                <div class="form-group"><label>Email *</label><input type="email" name="email" class="form-control" required></div>
                <div class="form-group"><label>Contraseña *</label><input type="password" name="password" class="form-control" required></div>
                <div class="form-group"><label>Rol</label>
                    <select name="rol" class="form-control">
                        <option value="vendedor">Vendedor</option>
                        <option value="admin">Admin</option>
                        <option value="almacen">Almacén</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary"><i class="fas fa-save mr-1"></i>Crear</button><button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button></div>
        </form>
    </div></div>
</div>
@endsection
