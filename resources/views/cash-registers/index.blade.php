@extends('layouts.app')

@section('title', 'Arqueo de Caja')
@section('page-title', 'Arqueo de Caja')

@section('content')
<div class="card card-stat">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-cash-stack"></i> Historial de Arqueos</h5>
        <a href="{{ route('cash-registers.create') }}" class="btn btn-warning"><i class="bi bi-unlock"></i> Abrir Caja</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Usuario</th>
                        <th>Fondo</th>
                        <th>Efectivo Esperado</th>
                        <th>Efectivo Real</th>
                        <th>Diferencia</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cashRegisters as $reg)
                    <tr class="{{ $reg->status === 'open' ? 'table-success' : '' }}">
                        <td>{{ $reg->date }}</td>
                        <td>{{ $reg->user->name }}</td>
                        <td>${{ number_format($reg->opening_amount, 2) }}</td>
                        <td>${{ number_format($reg->expected_cash ?? 0, 2) }}</td>
                        <td>${{ number_format($reg->actual_total ?? 0, 2) }}</td>
                        <td>
                            @if($reg->difference !== null)
                            <span class="text-{{ $reg->difference >= 0 ? 'success' : 'danger' }}">
                                ${{ number_format($reg->difference, 2) }}
                            </span>
                            @else
                            -
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $reg->status === 'open' ? 'warning' : 'secondary' }}">
                                {{ $reg->status === 'open' ? 'Abierta' : 'Cerrada' }}
                            </span>
                        </td>
                        <td>
                            @if($reg->status === 'open')
                            <a href="{{ route('cash-registers.edit', $reg) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i> Arqueo</a>
                            <form action="{{ route('cash-registers.close', $reg) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Cerrar caja?')">
                                    <i class="bi bi-lock"></i> Cerrar
                                </button>
                            </form>
                            @else
                            <a href="{{ route('cash-registers.show', $reg) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted">No hay registros de caja</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $cashRegisters->links() }}
    </div>
</div>
@endsection
