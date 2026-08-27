@extends('layouts.app')

@section('title', 'Historial de Movimientos')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Historial de Movimientos de Inventario</h1>
        <div>
            <a href="{{ route('movimientos-inventario.createEntrada') }}" class="btn btn-success me-2">Registrar Entrada</a>
            <a href="{{ route('movimientos-inventario.createSalida') }}" class="btn btn-danger">Registrar Salida</a>
        </div>
    </div>

    <table class="table table-bordered table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Medicamento</th>
                <th>Tipo</th>
                <th>Cantidad</th>
                <th>Descripción</th>
                <th>Fecha Movimiento</th>
                <th>Registrado Por</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($movimientos as $movimiento)
                <tr>
                    <td>{{ $movimiento->id }}</td>
                    <td>{{ $movimiento->medicamento->nombre ?? 'Medicamento Eliminado' }}</td>
                    <td>
                        <span class="badge {{ $movimiento->tipo_movimiento == 'entrada' ? 'bg-success' : 'bg-danger' }}">
                            {{ ucfirst($movimiento->tipo_movimiento) }}
                        </span>
                    </td>
                    <td>{{ $movimiento->cantidad }}</td>
                    <td>{{ $movimiento->descripcion ?? 'N/A' }}</td>
                    <td>{{ $movimiento->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $movimiento->user->name ?? 'Sistema' }}</td> {{-- Asumiendo que tienes la relación con User --}}
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No hay movimientos de inventario registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $movimientos->links() }} {{-- Para la paginación --}}
@endsection