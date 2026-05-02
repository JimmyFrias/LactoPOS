@extends('layouts.app')

@section('title', 'Nuevo Producto')
@section('page-title', 'Nuevo Producto')

@section('content')
<div class="card card-stat">
    <div class="card-body">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Categoria *</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">Seleccionar</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Codigo de Barras</label>
                    <input type="text" name="barcode" class="form-control" value="{{ old('barcode') }}">
                </div>
                <div class="col-md-8 mb-3">
                    <label class="form-label">Nombre del Producto *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Imagen</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Precio de Venta *</label>
                    <input type="number" name="price" class="form-control" step="0.01" min="0" value="{{ old('price') }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Costo</label>
                    <input type="number" name="cost" class="form-control" step="0.01" min="0" value="{{ old('cost', 0) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Piezas por Caja *</label>
                    <input type="number" name="pieces_per_box" class="form-control" min="1" value="{{ old('pieces_per_box', 1) }}" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Stock Cajas</label>
                    <input type="number" name="stock_boxes" class="form-control" min="0" value="{{ old('stock_boxes', 0) }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Stock Piezas</label>
                    <input type="number" name="stock_pieces" class="form-control" min="0" value="{{ old('stock_pieces', 0) }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Min Cajas (Alerta)</label>
                    <input type="number" name="min_stock_boxes" class="form-control" min="0" value="{{ old('min_stock_boxes', 5) }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Min Piezas (Alerta)</label>
                    <input type="number" name="min_stock_pieces" class="form-control" min="0" value="{{ old('min_stock_pieces', 10) }}">
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Descripcion</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar Producto</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
