@extends('layouts.app')

@section('title', 'Arqueo de Caja')
@section('page-title', 'Arqueo - ' . $cashRegister->date)

@section('content')
<div class="card card-stat">
    <div class="card-header bg-warning">
        <h5 class="mb-0"><i class="bi bi-cash-stack"></i> Arqueo de Efectivo</h5>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <strong>Fondo de Caja:</strong> ${{ number_format($cashRegister->opening_amount, 2) }} |
            <strong>Ventas del Dia:</strong> ${{ number_format($todaySales, 2) }} |
            <strong>Efectivo Esperado:</strong> ${{ number_format($cashRegister->opening_amount + $todaySales, 2) }}
        </div>

        <form action="{{ route('cash-registers.update', $cashRegister) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <h6>Billetes</h6>
                    <div class="mb-2">
                        <label class="form-label">$1,000</label>
                        <input type="number" name="actual_bills_1000" class="form-control" step="0.01" value="{{ old('actual_bills_1000', $cashRegister->actual_bills_1000) }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">$500</label>
                        <input type="number" name="actual_bills_500" class="form-control" step="0.01" value="{{ old('actual_bills_500', $cashRegister->actual_bills_500) }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">$200</label>
                        <input type="number" name="actual_bills_200" class="form-control" step="0.01" value="{{ old('actual_bills_200', $cashRegister->actual_bills_200) }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">$100</label>
                        <input type="number" name="actual_bills_100" class="form-control" step="0.01" value="{{ old('actual_bills_100', $cashRegister->actual_bills_100) }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">$50</label>
                        <input type="number" name="actual_bills_50" class="form-control" step="0.01" value="{{ old('actual_bills_50', $cashRegister->actual_bills_50) }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">$20</label>
                        <input type="number" name="actual_bills_20" class="form-control" step="0.01" value="{{ old('actual_bills_20', $cashRegister->actual_bills_20) }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <h6>Monedas</h6>
                    <div class="mb-2">
                        <label class="form-label">$10</label>
                        <input type="number" name="actual_coins_10" class="form-control" step="0.01" value="{{ old('actual_coins_10', $cashRegister->actual_coins_10) }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">$5</label>
                        <input type="number" name="actual_coins_5" class="form-control" step="0.01" value="{{ old('actual_coins_5', $cashRegister->actual_coins_5) }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">$2</label>
                        <input type="number" name="actual_coins_2" class="form-control" step="0.01" value="{{ old('actual_coins_2', $cashRegister->actual_coins_2) }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">$1</label>
                        <input type="number" name="actual_coins_1" class="form-control" step="0.01" value="{{ old('actual_coins_1', $cashRegister->actual_coins_1) }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">$0.50</label>
                        <input type="number" name="actual_coins_050" class="form-control" step="0.01" value="{{ old('actual_coins_050', $cashRegister->actual_coins_050) }}">
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Observaciones</label>
                <textarea name="observations" class="form-control" rows="2">{{ old('observations', $cashRegister->observations) }}</textarea>
            </div>
            <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Guardar Arqueo</button>
            <a href="{{ route('cash-registers.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
