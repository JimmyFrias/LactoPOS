@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card card-stat">
            <div class="card-body d-flex align-items-center">
                <div class="icon bg-primary bg-opacity-10 text-primary me-3">
                    <i class="bi bi-currency-dollar"></i>
                </div>
                <div>
                    <h4 class="mb-0">${{ number_format($todaySales, 2) }}</h4>
                    <small class="text-muted">Ventas de Hoy</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card card-stat">
            <div class="card-body d-flex align-items-center">
                <div class="icon bg-success bg-opacity-10 text-success me-3">
                    <i class="bi bi-cart-check"></i>
                </div>
                <div>
                    <h4 class="mb-0">{{ $todaySalesCount }}</h4>
                    <small class="text-muted">Transacciones Hoy</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card card-stat">
            <div class="card-body d-flex align-items-center">
                <div class="icon bg-info bg-opacity-10 text-info me-3">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <h4 class="mb-0">{{ $totalProducts }}</h4>
                    <small class="text-muted">Productos Activos</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card card-stat">
            <div class="card-body d-flex align-items-center">
                <div class="icon bg-warning bg-opacity-10 text-warning me-3">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <div>
                    <h4 class="mb-0">${{ number_format($monthSales, 2) }}</h4>
                    <small class="text-muted">Ventas del Mes</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card card-stat">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-graph-up"></i> Ventas Ultimos 7 Dias</h5>
            </div>
            <div class="card-body">
                <canvas id="salesChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        @if(!$activeCashRegister)
        <div class="card card-stat border-warning">
            <div class="card-body text-center">
                <i class="bi bi-cash-stack text-warning" style="font-size: 3rem;"></i>
                <h5 class="mt-3">Caja No Abierta</h5>
                <p class="text-muted">Debes abrir caja antes de realizar ventas</p>
                <a href="{{ route('cash-registers.create') }}" class="btn btn-warning">
                    <i class="bi bi-unlock"></i> Abrir Caja
                </a>
            </div>
        </div>
        @else
        <div class="card card-stat border-success">
            <div class="card-body text-center">
                <i class="bi bi-cash-stack text-success" style="font-size: 3rem;"></i>
                <h5 class="mt-3">Caja Abierta</h5>
                <p class="text-muted">Fondo: ${{ number_format($activeCashRegister->opening_amount, 2) }}</p>
            </div>
        </div>
        @endif

        @if($lowStockProducts->count() > 0)
        <div class="card card-stat mt-3 border-danger">
            <div class="card-header bg-danger text-white">
                <i class="bi bi-exclamation-triangle"></i> Alertas de Stock Bajo
            </div>
            <ul class="list-group list-group-flush">
                @foreach($lowStockProducts->take(5) as $product)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span class="low-stock-badge text-danger">{{ $product->name }}</span>
                    <span class="badge bg-danger">{{ $product->getTotalStock() }} pzas</span>
                </li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
</div>

<div class="card card-stat">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Ventas Recientes</h5>
        <a href="{{ route('sales.index') }}" class="btn btn-sm btn-outline-primary">Ver Todas</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Folio</th>
                        <th>Fecha</th>
                        <th>Vendedor</th>
                        <th>Cliente</th>
                        <th>Total</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentSales as $sale)
                    <tr>
                        <td><strong>{{ $sale->folio }}</strong></td>
                        <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $sale->user->name }}</td>
                        <td>{{ $sale->customer_name ?? 'N/A' }}</td>
                        <td><strong>${{ number_format($sale->total, 2) }}</strong></td>
                        <td>
                            <span class="badge bg-{{ $sale->status === 'completed' ? 'success' : 'danger' }}">
                                {{ $sale->status === 'completed' ? 'Completada' : 'Cancelada' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No hay ventas registradas</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(collect($weeklySales)->pluck('date')) !!},
            datasets: [{
                label: 'Ventas ($)',
                data: {!! json_encode(collect($weeklySales)->pluck('total')) !!},
                backgroundColor: 'rgba(52, 152, 219, 0.6)',
                borderColor: 'rgba(52, 152, 219, 1)',
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endpush
