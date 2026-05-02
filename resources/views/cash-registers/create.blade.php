@extends('layouts.app')

@section('title', 'Abrir Caja')
@section('page-title', 'Abrir Caja')

@section('content')
<div class="card card-stat">
    <div class="card-body">
        @if($existingOpen)
        <div class="alert alert-warning text-center">
            <i class="bi bi-exclamation-triangle"></i> Ya tienes una caja abierta desde {{ $existingOpen->opened_at->format('H:i') }}.
            Debes cerrarla antes de abrir una nueva.
        </div>
        <a href="{{ route('cash-registers.index') }}" class="btn btn-secondary">Volver</a>
        @else
        <form action="{{ route('cash-registers.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Fecha</label>
                    <input type="date" name="date" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Fondo de Caja (monto inicial) *</label>
                    <input type="number" name="opening_amount" class="form-control" step="0.01" min="0" placeholder="Ej: 1000.00" required>
                </div>
            </div>
            <button type="submit" class="btn btn-warning"><i class="bi bi-unlock"></i> Abrir Caja</button>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancelar</a>
        </form>
        @endif
    </div>
</div>
@endsection
