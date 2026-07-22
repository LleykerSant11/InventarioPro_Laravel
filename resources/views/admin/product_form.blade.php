@extends('admin.layouts.app')

@section('title', $product ? 'Editar Producto' : 'Nuevo Producto')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">{{ $product ? 'Editar Producto' : 'Nuevo Producto' }}</h3>
    </div>
    <form method="POST" action="{{ $product ? route('admin.products.update', $product->id) : route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            <div class="form-group">
                <label for="product_category">Categoría</label>
                <select id="product_category" name="category_id" class="form-control" required>
                    <option value="">Selecciona una categoría</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @if(empty($categories))
                    <small class="form-text text-muted">Crea primero una categoría para poder asignar productos.</small>
                @endif
            </div>

            <div class="form-group">
                <label for="product_name">Nombre</label>
                <input type="text" id="product_name" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" maxlength="50" required>
            </div>

            <div class="form-group">
                <label for="product_description">Descripción</label>
                <textarea id="product_description" name="description" class="form-control" rows="4">{{ old('description', $product->description ?? '') }}</textarea>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="product_price">Precio</label>
                    <input type="number" id="product_price" name="price" class="form-control" value="{{ old('price', $product->price ?? '') }}" step="0.01" min="0" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="product_stock">Stock</label>
                    <input type="number" id="product_stock" name="stock" class="form-control" value="{{ old('stock', $product->stock ?? '') }}" min="0" required>
                </div>
            </div>

            <div class="form-group">
                <label for="product_status">Estado</label>
                <select id="product_status" name="status" class="form-control">
                    <option value="1" {{ old('status', $product->status ?? '1') == 1 ? 'selected' : '' }}>Activo</option>
                    <option value="0" {{ old('status', $product->status ?? '') === 0 || old('status', $product->status ?? '') === '0' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>

            <div class="form-group">
                <label for="product_image">Imagen del producto</label>
                <input type="file" id="product_image" name="product_image" class="form-control-file" accept="image/*">
                <small class="form-text text-muted">Sube una imagen preferiblemente cuadrada para una mejor vista en el catálogo.</small>
            </div>

            @if(isset($product) && $product && $product->image)
                <div class="form-group">
                    <label>Imagen actual</label>
                    <div>
                        <img src="{{ asset($product->image) }}" alt="Imagen actual" style="width:160px;height:160px;object-fit:cover;border:1px solid #dee2e6;border-radius:0.5rem;">
                    </div>
                </div>
            @endif
        </div>

        <div class="card-footer d-flex justify-content-between align-items-center">
            <button type="submit" class="btn btn-success">{{ $product ? 'Actualizar producto' : 'Guardar producto' }}</button>
            <a href="{{ route('admin.products') }}" class="btn btn-secondary">Volver a productos</a>
        </div>
    </form>
</div>
@endsection
