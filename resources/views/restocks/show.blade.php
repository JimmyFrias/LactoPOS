@extends('layouts.app')

@section('title', 'Reabastecimiento ' . $restock->folio)
@section('page-title', 'Detalle: ' . $restock->folio)

@section('content')
<div class="card card-stat">
    <div class="card-header bg-white">
        <h5 class="mb-0">{{ $restock->folio }} - {{ ucfirst($restock->type) }}</h5>
        <small class="text-muted">{{ $restock->created_at->format('d/m/Y H:i') }} por {{ $restock->user->name }}</small>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Tipo</th>
                    <th>Cantidad</th>
                </tr>
            </thead>
            <tbody>
                @foreach($restock->details as $detail)
                <tr>
                    <td>{{ $detail->product->name }}</td>
                    <td>{{ $detail->quantity_type === 'box' ? 'Caja' : 'Pieza' }}</td>
                    <td>{{ $detail->quantity }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($restock->notes)
        <p><strong>Notas:</strong> {{ $restock->notes }}</p>
        @endif
        <a href="{{ route('restocks.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Volver</a>
    </div>
</div>
@endsection
