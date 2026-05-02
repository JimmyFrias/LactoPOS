@extends('layouts.app')

@section('title', 'Inventario')
@section('page-title', 'Control de Inventario')

@section('content')
<div class="row mb-3">
    <div class="col-md-3">
        <div class="card card-stat border-danger">
            <div class="card-body text-center">
                <h3 class="text-danger">{{ $lowStockCount }}</h3>
                <small>Productos con Stock Bajo</small>
            </div>
        </div>
    </div>
</div>

<div class="card card-stat">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Categoria</th>
                        <th>Piezas/Caja</th>
                        <th>Cajas</th>
                        <th>Piezas</th>
                        <th>Total Piezas</th>
                        <th>Stock Bajo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr class="{{ $product->is_low_stock ? 'table-danger' : '' }}">
                        <td><strong>{{ $product->name }}</strong></td>
                        <td>{{ $product->category->name }}</td>
                        <td>{{ $product->pieces_per_box }}</td>
                        <td>{{ $product->stock_boxes }}</td>
                        <td>{{ $product->stock_pieces }}</td>
                        <td><strong>{{ $product->total_pieces }}</strong></td>
                        <td>
                            @if($product->is_low_stock)
                            <span class="badge bg-danger">SI</span>
                            @else
                            <span class="badge bg-success">No</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('inventory.kardex', $product) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-clock-history"></i></a>
                            <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#adjustModal{{ $product->id }}">
                                <i class="bi bi-pencil"></i> Ajustar
                            </button>

                            <div class="modal fade" id="adjustModal{{ $product->id }}">
                                <div class="modal-dialog">
                                    <form action="{{ route('inventory.adjust') }}" method="POST">
                                        @csrf
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5>Ajustar Inventario: {{ $product->name }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <p>Stock actual: <strong>{{ $product->stock_boxes }}</strong> cajas, <strong>{{ $product->stock_pieces }}</strong> piezas</p>
                                                <div class="mb-3">
                                                    <label class="form-label">Tipo</label>
                                                    <select name="quantity_type" class="form-select">
                                                        <option value="box">Cajas</option>
                                                        <option value="piece">Piezas</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Nuevo Stock</label>
                                                    <input type="number" name="quantity" class="form-control" min="0" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Motivo</label>
                                                    <textarea name="reason" class="form-control" rows="2"></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                <button class="btn btn-warning">Ajustar</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
