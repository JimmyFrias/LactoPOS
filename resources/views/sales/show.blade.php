@extends('layouts.app')

@section('title', 'Venta ' . $sale->folio)
@section('page-title', 'Detalle de Venta: ' . $sale->folio)

@section('content')
<div class="card card-stat">
    <div class="card-header bg-white">
        <div class="row">
            <div class="col">
                <h5 class="mb-0">{{ $sale->folio }}</h5>
                <small class="text-muted">{{ $sale->created_at->format('d/m/Y H:i:s') }}</small>
            </div>
            <div class="col text-end">
                <span class="badge bg-{{ $sale->status === 'completed' ? 'success' : 'danger' }} fs-6">
                    {{ $sale->status === 'completed' ? 'Completada' : 'Cancelada' }}
                </span>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <p><strong>Vendedor:</strong> {{ $sale->user->name }}</p>
                <p><strong>Cliente:</strong> {{ $sale->customer_name ?? 'Publico General' }}</p>
                @if($sale->customer_rfc)
                <p><strong>RFC:</strong> {{ $sale->customer_rfc }}</p>
                @endif
            </div>
            <div class="col-md-6">
                <p><strong>Metodo de Pago:</strong> {{ $sale->payment_method }}</p>
                <p><strong>Notas:</strong> {{ $sale->notes ?? 'N/A' }}</p>
            </div>
        </div>
        <h6>Productos</h6>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Tipo</th>
                    <th>Cantidad</th>
                    <th>P. Unitario</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->details as $detail)
                <tr>
                    <td>{{ $detail->product->name }}</td>
                    <td>{{ $detail->quantity_type === 'box' ? 'Caja' : 'Pieza' }}</td>
                    <td>{{ $detail->quantity }}</td>
                    <td>${{ number_format($detail->unit_price, 2) }}</td>
                    <td><strong>${{ number_format($detail->total, 2) }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="row justify-content-end">
            <div class="col-md-5">
                <table class="table">
                    <tr><td>Subtotal:</td><td class="text-end">${{ number_format($sale->subtotal, 2) }}</td></tr>
                    <tr><td>IVA (16%):</td><td class="text-end">${{ number_format($sale->tax, 2) }}</td></tr>
                    <tr><td>Descuento:</td><td class="text-end">${{ number_format($sale->discount, 2) }}</td></tr>
                    <tr class="table-active"><td><strong>TOTAL:</strong></td><td class="text-end"><strong>${{ number_format($sale->total, 2) }}</strong></td></tr>
                    <tr><td>Recibido:</td><td class="text-end">${{ number_format($sale->amount_paid, 2) }}</td></tr>
                    <tr><td>Cambio:</td><td class="text-end text-success">${{ number_format($sale->change_amount, 2) }}</td></tr>
                </table>
            </div>
        </div>
        <div class="mt-3">
            <a href="{{ route('sales.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Volver</a>
            <a href="{{ route('pos.print', $sale) }}" class="btn btn-primary" target="_blank"><i class="bi bi-printer"></i> Imprimir Ticket</a>
        </div>
    </div>
</div>
@endsection
