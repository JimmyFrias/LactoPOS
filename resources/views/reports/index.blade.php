@extends('layouts.app')

@section('title', 'Reportes')
@section('page-title', 'Reportes')

@section('content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card card-stat">
            <div class="card-body text-center p-4">
                <i class="bi bi-receipt-cutoff text-primary" style="font-size: 3rem;"></i>
                <h5 class="mt-3">Reporte de Ventas</h5>
                <p class="text-muted">Detalle de ventas por periodo</p>
                <a href="{{ route('reports.sales') }}" class="btn btn-primary">Ver Reporte</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card card-stat">
            <div class="card-body text-center p-4">
                <i class="bi bi-box-seam text-success" style="font-size: 3rem;"></i>
                <h5 class="mt-3">Reporte de Inventario</h5>
                <p class="text-muted">Stock actual y valor total</p>
                <a href="{{ route('reports.inventory') }}" class="btn btn-success">Ver Reporte</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card card-stat">
            <div class="card-body text-center p-4">
                <i class="bi bi-cash-coin text-warning" style="font-size: 3rem;"></i>
                <h5 class="mt-3">Reporte de Arqueo</h5>
                <p class="text-muted">Arqueos de caja y diferencias</p>
                <a href="{{ route('reports.cash-registers') }}" class="btn btn-warning">Ver Reporte</a>
            </div>
        </div>
    </div>
</div>
@endsection
