@extends('layouts.app')

@section('title', 'Editar Producto')
@section('page-title', 'Editar Producto: ' . $product->name)

@section('content')
<div class="card card-stat">
    <div class="card-body">
        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Categoria *</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Codigo de Barras</label>
                    <input type="text" name="barcode" class="form-control" value="{{ old('barcode', $product->barcode) }}">
                </div>
                <div class="col-md-8 mb-3">
                    <label class="form-label">Nombre *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Imagen</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    @if($product->image)
                    <img src="{{ $product->getImageUrl() }}" width="80" class="mt-2 rounded">
                    @endif
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Precio *</label>
                    <input type="number" name="price" class="form-control" step="0.01" min="0" value="{{ old('price', $product->price) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Costo</label>
                    <input type="number" name="cost" class="form-control" step="0.01" min="0" value="{{ old('cost', $product->cost) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Piezas por Caja *</label>
                    <input type="number" name="pieces_per_box" class="form-control" min="1" value="{{ old('pieces_per_box', $product->pieces_per_box) }}" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Stock Cajas</label>
                    <input type="number" name="stock_boxes" class="form-control" min="0" value="{{ old('stock_boxes', $product->stock_boxes) }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Stock Piezas</label>
                    <input type="number" name="stock_pieces" class="form-control" min="0" value="{{ old('stock_pieces', $product->stock_pieces) }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Min Cajas (Alerta)</label>
                    <input type="number" name="min_stock_boxes" class="form-control" min="0" value="{{ old('min_stock_boxes', $product->min_stock_boxes) }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Min Piezas (Alerta)</label>
                    <input type="number" name="min_stock_pieces" class="form-control" min="0" value="{{ old('min_stock_pieces', $product->min_stock_pieces) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Descripcion</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description', $product->description) }}</textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Estado</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ old('is_active', $product->is_active) ? 'selected' : '' }}>Activo</option>
                        <option value="0" {{ !old('is_active', $product->is_active) ? 'selected' : '' }}>Inactivo</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Actualizar</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
