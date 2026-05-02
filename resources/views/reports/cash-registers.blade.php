@extends('layouts.app')

@section('title', 'Reporte de Arqueo')
@section('page-title', 'Reporte de Arqueo de Caja')

@section('content')
<div class="card card-stat">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-cash-coin"></i> Reporte de Arqueo</h5>
        <a href="{{ route('reports.export.cash-register.excel', ['date_from' => $dateFrom, 'date_to' => $dateTo]) }}" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel"></i> Exportar Excel</a>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-3">
                <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}">
            </div>
            <div class="col-md-3">
                <input type="date" name="date_to" class="form-control" value="{{ $dateTo }}">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100"><i class="bi bi-search"></i> Generar</button>
            </div>
        </form>
        <div class="alert alert-info">
            <strong>Diferencia Acumulada:</strong>
            <span class="text-{{ $totalDifference >= 0 ? 'success' : 'danger' }}">
                ${{ number_format($totalDifference, 2) }}
            </span>
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Usuario</th>
                        <th>Fondo</th>
                        <th>Esperado</th>
                        <th>Real</th>
                        <th>Diferencia</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cashRegisters as $reg)
                    <tr>
                        <td>{{ $reg->date }}</td>
                        <td>{{ $reg->user->name }}</td>
                        <td>${{ number_format($reg->opening_amount, 2) }}</td>
                        <td>${{ number_format($reg->expected_cash ?? 0, 2) }}</td>
                        <td>${{ number_format($reg->actual_total ?? 0, 2) }}</td>
                        <td class="text-{{ ($reg->difference ?? 0) >= 0 ? 'success' : 'danger' }}">
                            ${{ number_format($reg->difference ?? 0, 2) }}
                        </td>
                        <td>{{ $reg->status }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
