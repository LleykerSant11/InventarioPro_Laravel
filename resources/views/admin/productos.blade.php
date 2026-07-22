@extends('admin.layouts.app')
@section('title', 'Productos')
@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
@endif
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
@endif

<div class="card" x-data="{ search: '', categoria: '' }">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:8px">
        <h3 class="card-title">Inventario de Productos</h3>
        <div class="d-flex flex-wrap" style="gap:8px">
            <select class="form-control form-control-sm" x-model="categoria" style="min-width:160px">
                <option value="">Todas las categorías</option>
                @foreach($categorias as $cat)
                <option value="{{ strtolower($cat->nombre) }}">{{ $cat->nombre }}</option>
                @endforeach
            </select>
            <input type="text" class="form-control form-control-sm" placeholder="Buscar producto..." x-model="search" style="min-width:180px">
            <button class="btn btn-sm btn-danger" data-toggle="modal" data-target="#modalNuevo">
                <i class="fas fa-plus mr-1"></i>Nuevo Producto
            </button>
            <button class="btn btn-sm btn-outline-secondary" onclick="exportarPDF()">
                <i class="fas fa-file-pdf mr-1"></i>PDF
            </button>
        </div>
    </div>

    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0" id="tablaProductos">
            <thead class="thead-dark">
                <tr>
                    <th style="width:60px">Img</th>
                    <th>Código</th>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>Marca</th>
                    <th>P. Compra</th>
                    <th>P. Venta</th>
                    <th>Stock</th>
                    <th>Estado</th>
                    <th style="width:110px"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($productos as $p)
                <tr x-show="
                    (search === '' || '{{ strtolower($p->nombre) }}'.includes(search.toLowerCase()) || '{{ strtolower($p->codigo_sku) }}'.includes(search.toLowerCase())) &&
                    (categoria === '' || '{{ strtolower($p->categoria->nombre ?? '') }}'.includes(categoria))
                "
                data-nombre="{{ strtolower($p->nombre) }}"
                data-sku="{{ $p->codigo_sku }}"
                data-categoria="{{ $p->categoria->nombre ?? '' }}"
                data-marca="{{ $p->marca->nombre ?? '' }}"
                data-compra="{{ number_format($p->precio_compra,2) }}"
                data-venta="{{ number_format($p->precio_venta,2) }}"
                data-stock="{{ $p->stock_total }}"
                data-estado="{{ $p->estado ? 'Activo' : 'Inactivo' }}">
                    <td class="align-middle">
                        @if($p->imagen_url)
                            <img src="{{ asset('storage/'.$p->imagen_url) }}" alt="{{ $p->nombre }}"
                                 class="img-thumbnail" style="width:48px;height:48px;object-fit:cover;cursor:pointer;border-radius:6px"
                                 data-toggle="modal" data-target="#modalImagen{{ $p->id }}">
                        @else
                            <div class="d-flex align-items-center justify-content-center rounded"
                                 style="width:48px;height:48px;background:var(--c-bg2);border:1px dashed var(--c-border);cursor:pointer"
                                 data-toggle="modal" data-target="#modalImagen{{ $p->id }}" title="Subir imagen">
                                <i class="fas fa-camera" style="color:var(--c-text-muted)"></i>
                            </div>
                        @endif
                    </td>
                    <td class="align-middle"><code>{{ $p->codigo_sku }}</code></td>
                    <td class="align-middle">{{ $p->nombre }}</td>
                    <td class="align-middle"><span class="badge badge-info">{{ $p->categoria->nombre ?? '-' }}</span></td>
                    <td class="align-middle">{{ $p->marca->nombre ?? '-' }}</td>
                    <td class="align-middle">S/ {{ number_format($p->precio_compra, 2) }}</td>
                    <td class="align-middle">S/ {{ number_format($p->precio_venta, 2) }}</td>
                    <td class="align-middle">
                        @php $stock = $p->stock_total; @endphp
                        <span class="badge badge-{{ $stock <= $p->stock_minimo ? 'danger' : 'success' }}">{{ $stock }}</span>
                    </td>
                    <td class="align-middle">
                        <span class="badge badge-{{ $p->estado ? 'success' : 'secondary' }}">{{ $p->estado ? 'Activo' : 'Inactivo' }}</span>
                    </td>
                    <td class="align-middle">
                        <button class="btn btn-xs btn-outline-secondary" data-toggle="modal" data-target="#modalImagen{{ $p->id }}" title="Imagen">
                            <i class="fas fa-image"></i>
                        </button>
                        <button class="btn btn-xs btn-outline-primary" data-toggle="modal" data-target="#modalEditar{{ $p->id }}" title="Editar">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form method="POST" action="{{ route('admin.productos.destroy', $p->id) }}" class="d-inline"
                              onsubmit="return confirm('¿Desactivar producto {{ addslashes($p->nombre) }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs btn-outline-danger" title="Desactivar"><i class="fas fa-ban"></i></button>
                        </form>
                    </td>
                </tr>

                {{-- Modal Editar --}}
                <div class="modal fade" id="modalEditar{{ $p->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content modal-dark-fix">
                            <div class="modal-header">
                                <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Editar Producto</h5>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <form method="POST" action="{{ route('admin.productos.update', $p->id) }}">
                                @csrf @method('PUT')
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Código SKU <span class="text-danger">*</span></label>
                                                <input type="text" name="codigo_sku" class="form-control" value="{{ $p->codigo_sku }}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label>Nombre <span class="text-danger">*</span></label>
                                                <input type="text" name="nombre" class="form-control" value="{{ $p->nombre }}" required>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label>Descripción</label>
                                                <textarea name="descripcion" class="form-control" rows="2">{{ $p->descripcion }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Categoría</label>
                                                <select name="categoria_id" class="form-control">
                                                    <option value="">-- Sin categoría --</option>
                                                    @foreach($categorias as $cat)
                                                    <option value="{{ $cat->id }}" {{ $p->categoria_id == $cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Marca</label>
                                                <select name="marca_id" class="form-control">
                                                    <option value="">-- Sin marca --</option>
                                                    @foreach($marcas as $m)
                                                    <option value="{{ $m->id }}" {{ $p->marca_id == $m->id ? 'selected' : '' }}>{{ $m->nombre }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Unidad de Medida</label>
                                                <select name="unidad_medida_id" class="form-control">
                                                    <option value="">-- Sin unidad --</option>
                                                    @foreach($unidades as $u)
                                                    <option value="{{ $u->id }}" {{ $p->unidad_medida_id == $u->id ? 'selected' : '' }}>{{ $u->nombre }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Precio Compra <span class="text-danger">*</span></label>
                                                <input type="number" name="precio_compra" class="form-control" value="{{ $p->precio_compra }}" step="0.01" min="0" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Precio Venta <span class="text-danger">*</span></label>
                                                <input type="number" name="precio_venta" class="form-control" value="{{ $p->precio_venta }}" step="0.01" min="0" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>Stock Mínimo</label>
                                                <input type="number" name="stock_minimo" class="form-control" value="{{ $p->stock_minimo }}" min="0">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>Estado</label>
                                                <select name="estado" class="form-control">
                                                    <option value="1" {{ $p->estado ? 'selected' : '' }}>Activo</option>
                                                    <option value="0" {{ !$p->estado ? 'selected' : '' }}>Inactivo</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i>Guardar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Modal Imagen --}}
                <div class="modal fade" id="modalImagen{{ $p->id }}" tabindex="-1">
                    <div class="modal-dialog modal-sm">
                        <div class="modal-content modal-dark-fix">
                            <div class="modal-header">
                                <h5 class="modal-title"><i class="fas fa-image mr-2"></i>{{ Str::limit($p->nombre, 30) }}</h5>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body text-center">
                                @if($p->imagen_url)
                                    <img src="{{ asset('storage/'.$p->imagen_url) }}" class="img-fluid rounded mb-3"
                                         style="max-height:200px;object-fit:contain" alt="{{ $p->nombre }}">
                                @else
                                    <div class="py-3 text-muted"><i class="fas fa-image fa-3x mb-2 d-block"></i>Sin imagen</div>
                                @endif
                                <form method="POST" action="{{ route('admin.productos.imagen', $p->id) }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="custom-file mb-2">
                                        <input type="file" class="custom-file-input" name="imagen"
                                               id="imgInput{{ $p->id }}" accept="image/jpg,image/jpeg,image/png,image/webp"
                                               onchange="document.getElementById('imgLabel{{ $p->id }}').textContent = this.files[0].name">
                                        <label class="custom-file-label text-left" id="imgLabel{{ $p->id }}">Elegir imagen...</label>
                                    </div>
                                    <button class="btn btn-sm btn-primary btn-block mt-2"><i class="fas fa-upload mr-1"></i>Subir imagen</button>
                                </form>
                                @if($p->imagen_url)
                                <form method="POST" action="{{ route('admin.productos.imagen.delete', $p->id) }}"
                                      onsubmit="return confirm('¿Eliminar imagen?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger btn-block mt-1"><i class="fas fa-trash mr-1"></i>Eliminar imagen</button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card-footer text-muted text-sm">
        Total: {{ $productos->count() }} productos
    </div>
</div>

{{-- Modal Nuevo Producto --}}
<div class="modal fade" id="modalNuevo" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content modal-dark-fix">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus-circle mr-2"></i>Nuevo Producto</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.productos.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Código SKU <span class="text-danger">*</span></label>
                                <input type="text" name="codigo_sku" class="form-control" placeholder="Ej: PROD-001" required>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label>Nombre <span class="text-danger">*</span></label>
                                <input type="text" name="nombre" class="form-control" placeholder="Nombre del producto" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label>Descripción</label>
                                <textarea name="descripcion" class="form-control" rows="2" placeholder="Descripción opcional..."></textarea>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Categoría</label>
                                <select name="categoria_id" class="form-control">
                                    <option value="">-- Sin categoría --</option>
                                    @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Marca</label>
                                <select name="marca_id" class="form-control">
                                    <option value="">-- Sin marca --</option>
                                    @foreach($marcas as $m)
                                    <option value="{{ $m->id }}">{{ $m->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Unidad de Medida</label>
                                <select name="unidad_medida_id" class="form-control">
                                    <option value="">-- Sin unidad --</option>
                                    @foreach($unidades as $u)
                                    <option value="{{ $u->id }}">{{ $u->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Precio Compra <span class="text-danger">*</span></label>
                                <input type="number" name="precio_compra" class="form-control" value="0.00" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Precio Venta <span class="text-danger">*</span></label>
                                <input type="number" name="precio_venta" class="form-control" value="0.00" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Stock Mínimo</label>
                                <input type="number" name="stock_minimo" class="form-control" value="0" min="0">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger"><i class="fas fa-save mr-1"></i>Crear Producto</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function exportarPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: 'landscape' });

    doc.setFontSize(16);
    doc.setTextColor(40);
    doc.text('Inventario de Productos', 14, 18);
    doc.setFontSize(9);
    doc.setTextColor(120);
    doc.text('Generado: ' + new Date().toLocaleString('es-PE'), 14, 25);

    const cols = ['Código','Producto','Categoría','Marca','P.Compra','P.Venta','Stock','Estado'];
    const rows = [];

    document.querySelectorAll('#tablaProductos tbody tr').forEach(tr => {
        if (!tr.dataset.sku) return;
        rows.push([
            tr.dataset.sku,
            tr.dataset.nombre,
            tr.dataset.categoria,
            tr.dataset.marca,
            'S/ ' + tr.dataset.compra,
            'S/ ' + tr.dataset.venta,
            tr.dataset.stock,
            tr.dataset.estado,
        ]);
    });

    doc.autoTable({
        head: [cols],
        body: rows,
        startY: 30,
        styles: { fontSize: 8 },
        headStyles: { fillColor: [192, 57, 43] },
        alternateRowStyles: { fillColor: [255, 245, 245] },
    });

    doc.save('productos.pdf');
}
</script>
@endsection
