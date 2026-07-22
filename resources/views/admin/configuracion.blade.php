@extends('admin.layouts.app')
@section('title', 'Configuración')
@section('content')

<div class="row">

    {{-- Datos de la empresa --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-building mr-2"></i>Empresa</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.configuracion.save') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label>Nombre de la empresa</label>
                        <input type="text" name="nombre_empresa" class="form-control"
                               value="{{ $config->nombre_empresa ?? '' }}" required>
                    </div>
                    <div class="form-group">
                        <label>Moneda</label>
                        <input type="text" name="moneda" class="form-control" maxlength="10"
                               value="{{ $config->moneda ?? 'PEN' }}">
                    </div>
                    <div class="form-group">
                        <label>Impuesto (%)</label>
                        <input type="number" name="impuesto" class="form-control" step="0.01" min="0" max="100"
                               value="{{ $config->impuesto ?? 18 }}">
                    </div>
                    <div class="form-group">
                        <label>Logo</label>
                        @if(!empty($config->logo_path))
                            <div class="mb-2">
                                <img src="{{ asset('storage/'.$config->logo_path) }}" height="50" alt="Logo">
                            </div>
                        @endif
                        <input type="file" name="logo" class="form-control-file" accept="image/*">
                    </div>
                    <button class="btn btn-primary"><i class="fas fa-save mr-1"></i>Guardar</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Métodos de pago --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-credit-card mr-2"></i>Métodos de Pago</h3></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="bg-dark text-white">
                        <tr><th>Nombre</th><th>Ref. requerida</th><th>Estado</th></tr>
                    </thead>
                    <tbody>
                        @forelse($metodosPago as $m)
                        <tr>
                            <td>{{ $m->nombre }}</td>
                            <td>{{ $m->requiere_referencia ? 'Sí' : 'No' }}</td>
                            <td><span class="badge badge-{{ $m->estado ? 'success' : 'secondary' }}">{{ $m->estado ? 'Activo' : 'Inactivo' }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted p-3">Sin métodos registrados</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Unidades de medida --}}
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-ruler mr-2"></i>Unidades de Medida</h3></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="bg-dark text-white"><tr><th>Nombre</th><th>Abreviatura</th></tr></thead>
                    <tbody>
                        @forelse($unidades as $u)
                        <tr><td>{{ $u->nombre }}</td><td>{{ $u->abreviatura }}</td></tr>
                        @empty
                        <tr><td colspan="2" class="text-center text-muted p-3">Sin unidades registradas</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Marcas --}}
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-tag mr-2"></i>Marcas</h3></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="bg-dark text-white"><tr><th>Nombre</th></tr></thead>
                    <tbody>
                        @forelse($marcas as $m)
                        <tr><td>{{ $m->nombre }}</td></tr>
                        @empty
                        <tr><td class="text-center text-muted p-3">Sin marcas registradas</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection
