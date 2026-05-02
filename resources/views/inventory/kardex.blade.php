@extends('layouts.app')

@section('title', 'Kardex - ' . $product->name)
@section('page-title', 'Kardex: ' . $product->name)

@section('content')
<div class="card card-stat">
    <div class="card-header bg-white">
        <h5 class="mb-0">Historial de Movimientos - {{ $product->name }}</h5>
        <small class="text-muted">Stock actual: {{ $product->stock_boxes }} cajas, {{ $product->stock_pieces }} piezas</small>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Concepto</th>
                        <th>Cantidad</th>
                        <th>Antes (C/P)</th>
                        <th>Despues (C/P)</th>
                        <th>Usuario</th>
                        <th>Motivo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movements as $movement)
                    <tr>
                        <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <span class="badge bg-{{ $movement->type === 'sale' ? 'danger' : 'success' }}">
                                {{ $movement->type }}
                            </span>
                        </td>
                        <td>{{ $movement->quantity_type === 'box' ? 'Caja' : 'Pieza' }}</td>
                        <td><strong>{{ $movement->quantity }}</strong></td>
                        <td>{{ $movement->stock_boxes_before }} / {{ $movement->stock_pieces_before }}</td>
                        <td>{{ $movement->stock_boxes_after }} / {{ $movement->stock_pieces_after }}</td>
                        <td>{{ $movement->user?->name ?? 'N/A' }}</td>
                        <td>{{ $movement->reason ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted">No hay movimientos registrados</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $movements->links() }}
    </div>
</div>
@endsection
