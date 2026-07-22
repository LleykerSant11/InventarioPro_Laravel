@extends('admin.layouts.app')
@section('title','Categorías')
@section('content')

<div class="card" x-data="{ search: '' }">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:8px">
        <h3 class="card-title">Categorías de Productos</h3>
        <div class="d-flex" style="gap:8px">
            <input type="text" class="form-control form-control-sm" placeholder="Buscar..." x-model="search" style="min-width:180px">
            <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalCrear">
                <i class="fas fa-plus mr-1"></i>Nueva
            </button>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead><tr><th>#</th><th>Nombre</th><th>Descripción</th><th>Productos</th><th>Acciones</th></tr></thead>
            <tbody>
                @foreach($categorias as $c)
                <tr x-show="search==='' || '{{ strtolower($c->nombre) }}'.includes(search.toLowerCase())">
                    <td>{{ $c->id }}</td>
                    <td><span class="badge badge-info">{{ $c->nombre }}</span></td>
                    <td>{{ $c->descripcion ?? '-' }}</td>
                    <td><span class="badge badge-secondary">{{ $c->productos_count }}</span></td>
                    <td>
                        <button class="btn btn-xs btn-warning" data-toggle="modal" data-target="#modalEdit{{ $c->id }}"><i class="fas fa-edit"></i></button>
                        <form method="POST" action="{{ route('admin.categorias.destroy',$c->id) }}" class="d-inline" onsubmit="return confirm('¿Eliminar categoría?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs btn-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                {{-- Modal Editar --}}
                <div class="modal fade" id="modalEdit{{ $c->id }}" tabindex="-1">
                    <div class="modal-dialog"><div class="modal-content modal-dark-fix">
                        <div class="modal-header"><h5 class="modal-title">Editar Categoría</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
                        <form method="POST" action="{{ route('admin.categorias.update',$c->id) }}">
                            @csrf @method('PUT')
                            <div class="modal-body">
                                <div class="form-group"><label>Nombre</label><input type="text" name="nombre" class="form-control" value="{{ $c->nombre }}" required></div>
                                <div class="form-group"><label>Descripción</label><textarea name="descripcion" class="form-control" rows="2">{{ $c->descripcion }}</textarea></div>
                            </div>
                            <div class="modal-footer"><button class="btn btn-primary">Guardar</button><button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button></div>
                        </form>
                    </div></div>
                </div>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer text-muted">Total: {{ $categorias->count() }} categorías</div>
</div>

{{-- Modal Crear --}}
<div class="modal fade" id="modalCrear" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content modal-dark-fix">
        <div class="modal-header"><h5 class="modal-title"><i class="fas fa-plus mr-2"></i>Nueva Categoría</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
        <form method="POST" action="{{ route('admin.categorias.store') }}">
            @csrf
            <div class="modal-body">
                <div class="form-group"><label>Nombre *</label><input type="text" name="nombre" class="form-control" required></div>
                <div class="form-group"><label>Descripción</label><textarea name="descripcion" class="form-control" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary"><i class="fas fa-save mr-1"></i>Crear</button><button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button></div>
        </form>
    </div></div>
</div>
@endsection
