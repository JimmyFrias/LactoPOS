@extends('layouts.app')

@section('title', 'Reporte de Ventas')
@section('page-title', 'Reporte de Ventas')

@section('content')
<div class="card card-stat">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0"><i class="bi bi-receipt"></i> Reporte de Ventas</h5>
        <div>
            <a href="{{ route('reports.export.sales.excel', ['date_from' => $dateFrom, 'date_to' => $dateTo]) }}" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel"></i> Excel</a>
            <a href="{{ route('reports.export.sales.pdf', ['date_from' => $dateFrom, 'date_to' => $dateTo]) }}" class="btn btn-danger btn-sm"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
        </div>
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
        <div class="row mb-3">
            <div class="col-md-3">
                <div class="alert alert-info py-2">Total Ventas: <strong>{{ $totalSales }}</strong></div>
            </div>
            <div class="col-md-3">
                <div class="alert alert-success py-2">Monto Total: <strong>${{ number_format($totalAmount, 2) }}</strong></div>
            </div>
            <div class="col-md-3">
                <div class="alert alert-warning py-2">IVA: <strong>${{ number_format($totalTax, 2) }}</strong></div>
            </div>
            <div class="col-md-3">
                <div class="alert alert-primary py-2">Ticket Promedio: <strong>${{ number_format($avgTicket, 2) }}</strong></div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Fecha</th>
                        <th>Vendedor</th>
                        <th>Cliente</th>
                        <th>Subtotal</th>
                        <th>IVA</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sales as $sale)
                    <tr>
                        <td>{{ $sale->folio }}</td>
                        <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $sale->user->name }}</td>
                        <td>{{ $sale->customer_name ?? 'Publico' }}</td>
                        <td class="text-end">${{ number_format($sale->subtotal, 2) }}</td>
                        <td class="text-end">${{ number_format($sale->tax, 2) }}</td>
                        <td class="text-end"><strong>${{ number_format($sale->total, 2) }}</strong></td>
                    </tr>
                    @endforeach
                    <tr class="table-active">
                        <td colspan="4"><strong>TOTAL</strong></td>
                        <td class="text-end"><strong>${{ number_format($sales->sum('subtotal'), 2) }}</strong></td>
                        <td class="text-end"><strong>${{ number_format($totalTax, 2) }}</strong></td>
                        <td class="text-end"><strong>${{ number_format($totalAmount, 2) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
