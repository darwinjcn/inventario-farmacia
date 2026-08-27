@extends('layouts.app')

@section('title', 'Gestión de Laboratorios')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Listado de Laboratorios</h1>
        <a href="{{ route('laboratorios.create') }}" class="btn btn-primary">Nuevo Laboratorio</a>
    </div>

    {{-- Los mensajes de éxito/error y validación ahora se manejan en layouts/app.blade.php --}}

    <table class="table table-bordered table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Dirección</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laboratorios as $laboratorio)
                <tr>
                    <td>{{ $laboratorio->id }}</td>
                    <td>{{ $laboratorio->nombre }}</td>
                    <td>{{ $laboratorio->direccion ?? 'N/A' }}</td> {{-- Usar 'N/A' si es nulo --}}
                    <td>{{ $laboratorio->telefono ?? 'N/A' }}</td> {{-- Usar 'N/A' si es nulo --}}
                    <td>
                        <form action="{{ route('laboratorios.destroy', $laboratorio->id) }}" method="POST" class="d-inline">
                            <a class="btn btn-info btn-sm" href="{{ route('laboratorios.show', $laboratorio->id) }}">Ver</a>
                            <a class="btn btn-primary btn-sm" href="{{ route('laboratorios.edit', $laboratorio->id) }}">Editar</a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este laboratorio?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No hay laboratorios registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $laboratorios->links() }} {{-- Para la paginación --}}
@endsection