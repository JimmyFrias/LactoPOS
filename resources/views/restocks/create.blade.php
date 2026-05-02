@extends('layouts.app')

@section('title', 'Nuevo Reabastecimiento')
@section('page-title', 'Nuevo Reabastecimiento')

@section('content')
<div class="card card-stat">
    <div class="card-body">
        <form action="{{ route('restocks.store') }}" method="POST" id="restock-form">
            @csrf
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Tipo</label>
                    <select name="type" class="form-select" required>
                        <option value="reabastecimiento">Alta por Reabastecimiento</option>
                        <option value="devolucion">Devolucion</option>
                        <option value="otro">Otro</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Notas</label>
                    <input type="text" name="notes" class="form-control" placeholder="Observaciones (opcional)">
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Productos a Reabastecer</h6>
                </div>
                <div class="card-body">
                    <div id="restock-items">
                        <div class="row g-2 mb-2 restock-item">
                            <div class="col-md-5">
                                <select name="items[0][product_id]" class="form-select" required>
                                    <option value="">Seleccionar producto</option>
                                    @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }} (Stock: {{ $product->stock_boxes }}C/{{ $product->stock_pieces }}P)</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select name="items[0][quantity_type]" class="form-select">
                                    <option value="box">Cajas</option>
                                    <option value="piece">Piezas</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <input type="number" name="items[0][quantity]" class="form-control" placeholder="Cantidad" min="1" required>
                            </div>
                            <div class="col-md-3">
                                <button type="button" class="btn btn-danger" onclick="removeItem(this)"><i class="bi bi-trash"></i></button>
                                <button type="button" class="btn btn-success" onclick="addItem()"><i class="bi bi-plus-lg"></i> Agregar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Registrar Reabastecimiento</button>
            <a href="{{ route('restocks.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

@push('scripts')
<script>
    let itemCount = 1;
    const products = @json($products);

    function addItem() {
        const container = document.getElementById('restock-items');
        const options = products.map(p => `<option value="${p.id}">${p.name} (Stock: ${p.stock_boxes}C/${p.stock_pieces}P)</option>`).join('');
        const html = `
            <div class="row g-2 mb-2 restock-item">
                <div class="col-md-5">
                    <select name="items[${itemCount}][product_id]" class="form-select" required>
                        <option value="">Seleccionar producto</option>
                        ${options}
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="items[${itemCount}][quantity_type]" class="form-select">
                        <option value="box">Cajas</option>
                        <option value="piece">Piezas</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" name="items[${itemCount}][quantity]" class="form-control" placeholder="Cantidad" min="1" required>
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-danger" onclick="removeItem(this)"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        itemCount++;
    }

    function removeItem(btn) {
        const items = document.querySelectorAll('.restock-item');
        if (items.length > 1) {
            btn.closest('.restock-item').remove();
        }
    }
</script>
@endpush
@endsection
