@extends('layouts.app')

@section('title', 'Reabastecimiento')
@section('page-title', 'Reabastecimiento')

@section('content')
<div class="card card-stat">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-truck"></i> Historial de Reabastecimiento</h5>
        <a href="{{ route('restocks.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo Reabastecimiento</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Fecha</th>
                        <th>Usuario</th>
                        <th>Tipo</th>
                        <th>Productos</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($restocks as $restock)
                    <tr>
                        <td><strong>{{ $restock->folio }}</strong></td>
                        <td>{{ $restock->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $restock->user->name }}</td>
                        <td>
                            <span class="badge bg-{{ $restock->type === 'reabastecimiento' ? 'success' : 'warning' }}">
                                {{ ucfirst($restock->type) }}
                            </span>
                        </td>
                        <td>{{ $restock->details->count() }} productos</td>
                        <td><span class="badge bg-{{ $restock->status === 'completed' ? 'success' : 'secondary' }}">{{ $restock->status }}</span></td>
                        <td>
                            <a href="{{ route('restocks.show', $restock) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted">No hay reabastecimientos registrados</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $restocks->links() }}
    </div>
</div>
@endsection
