@extends('admin.layouts.app')

@section('title', $category ? 'Editar Categoría' : 'Nueva Categoría')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">{{ $category ? 'Editar Categoría' : 'Nueva Categoría' }}</h3>
    </div>
    <form method="POST" action="{{ $category ? route('admin.categories.update', $category->id) : route('admin.categories.store') }}">
        @csrf
        <div class="card-body">
            <div class="form-group">
                <label for="category_name">Nombre</label>
                <input type="text" id="category_name" name="name" class="form-control" value="{{ old('name', $category->name ?? '') }}" maxlength="100" required>
            </div>

            <div class="form-group">
                <label for="category_description">Descripción</label>
                <textarea id="category_description" name="description" class="form-control" rows="4">{{ old('description', $category->description ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label for="category_status">Estado</label>
                <select id="category_status" name="status" class="form-control">
                    <option value="1" {{ old('status', $category->status ?? '1') == 1 ? 'selected' : '' }}>Activo</option>
                    <option value="0" {{ old('status', $category->status ?? '') === 0 || old('status', $category->status ?? '') === '0' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center">
            <button type="submit" class="btn btn-success">{{ $category ? 'Actualizar categoría' : 'Guardar categoría' }}</button>
            <a href="{{ route('admin.categories') }}" class="btn btn-secondary">Volver a categorías</a>
        </div>
    </form>
</div>
@endsection
