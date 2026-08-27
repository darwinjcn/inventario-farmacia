@extends('layouts.app')

@section('title', 'Gestión de Medicamentos')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Listado de Medicamentos</h1>
        <a href="{{ route('medicamentos.create') }}" class="btn btn-primary">Nuevo Medicamento</a>
    </div>

    <table class="table table-bordered table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Lote</th>
                <th>Vencimiento</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Laboratorio</th>
                <th>Categoría</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($medicamentos as $medicamento)
                <tr>
                    <td>{{ $medicamento->id }}</td>
                    <td>{{ $medicamento->nombre }}</td>
                    <td>{{ $medicamento->lote }}</td>
                    <td>{{ $medicamento->fecha_vencimiento->format('d/m/Y') }}</td>
                    <td>${{ number_format($medicamento->precio_unitario, 2) }}</td>
                    <td>{{ $medicamento->stock_actual }}</td>
                    <td>{{ $medicamento->laboratorio->nombre ?? 'N/A' }}</td>
                    <td>{{ $medicamento->categoria->nombre ?? 'N/A' }}</td>
                    <td>
                        <form action="{{ route('medicamentos.destroy', $medicamento->id) }}" method="POST" class="d-inline">
                            <a class="btn btn-info btn-sm" href="{{ route('medicamentos.show', $medicamento->id) }}">Ver</a>
                            <a class="btn btn-primary btn-sm" href="{{ route('medicamentos.edit', $medicamento->id) }}">Editar</a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este medicamento?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">No hay medicamentos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $medicamentos->links() }} {{-- Para la paginación --}}
@endsection