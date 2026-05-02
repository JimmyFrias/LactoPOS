@extends('layouts.app')

@section('title', 'Reporte de Inventario')
@section('page-title', 'Reporte de Inventario')

@section('content')
<div class="card card-stat">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-box-seam"></i> Reporte de Inventario</h5>
        <a href="{{ route('reports.export.inventory.excel') }}" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel"></i> Exportar Excel</a>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-4">
                <div class="alert alert-info py-2">Total Productos: <strong>{{ $products->count() }}</strong></div>
            </div>
            <div class="col-md-4">
                <div class="alert alert-success py-2">Valor Total: <strong>${{ number_format($totalValue, 2) }}</strong></div>
            </div>
            <div class="col-md-4">
                <div class="alert alert-danger py-2">Stock Bajo: <strong>{{ $lowStockCount }}</strong></div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Categoria</th>
                        <th>Precio</th>
                        <th>Cajas</th>
                        <th>Piezas</th>
                        <th>Total Piezas</th>
                        <th>Valor Total</th>
                        <th>Stock Bajo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr class="{{ $product->is_low_stock ? 'table-danger' : '' }}">
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category->name }}</td>
                        <td class="text-end">${{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->stock_boxes }}</td>
                        <td>{{ $product->stock_pieces }}</td>
                        <td>{{ $product->total_pieces }}</td>
                        <td class="text-end">${{ number_format($product->total_value, 2) }}</td>
                        <td>{{ $product->is_low_stock ? 'SI' : 'No' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
