@extends('layouts.app')

@section('title', 'Logs de Actividad')
@section('page-title', 'Logs de Actividad')

@section('content')
<div class="card card-stat">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Registro de Actividad</h5>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="action" class="form-select">
                    <option value="">Todas las acciones</option>
                    <option value="product_created" {{ request('action') === 'product_created' ? 'selected' : '' }}>Producto Creado</option>
                    <option value="product_updated" {{ request('action') === 'product_updated' ? 'selected' : '' }}>Producto Actualizado</option>
                    <option value="product_deleted" {{ request('action') === 'product_deleted' ? 'selected' : '' }}>Producto Eliminado</option>
                    <option value="sale_created" {{ request('action') === 'sale_created' ? 'selected' : '' }}>Venta Realizada</option>
                    <option value="sale_cancelled" {{ request('action') === 'sale_cancelled' ? 'selected' : '' }}>Venta Cancelada</option>
                    <option value="restock_created" {{ request('action') === 'restock_created' ? 'selected' : '' }}>Reabastecimiento</option>
                    <option value="cash_register_opened" {{ request('action') === 'cash_register_opened' ? 'selected' : '' }}>Caja Abierta</option>
                    <option value="cash_register_closed" {{ request('action') === 'cash_register_closed' ? 'selected' : '' }}>Caja Cerrada</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="user" class="form-select">
                    <option value="">Todos los usuarios</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request('user') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-primary w-100"><i class="bi bi-search"></i> Filtrar</button>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Usuario</th>
                        <th>Accion</th>
                        <th>Modelo</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                        <td>{{ $log->user?->name ?? 'Sistema' }}</td>
                        <td><span class="badge bg-secondary">{{ str_replace('_', ' ', $log->action) }}</span></td>
                        <td>{{ class_basename($log->model_type ?? '') }} #{{ $log->model_id ?? '' }}</td>
                        <td>{{ $log->ip_address }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted">No hay registros</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $logs->links() }}
    </div>
</div>
@endsection
