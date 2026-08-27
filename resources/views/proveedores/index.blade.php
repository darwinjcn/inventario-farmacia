@extends('layouts.app')

@section('title', 'Gestión de Proveedores')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Listado de Proveedores</h1>
        <a href="{{ route('proveedores.create') }}" class="btn btn-primary">Nuevo Proveedor</a>
    </div>

    <table class="table table-bordered table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Contacto</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($proveedores as $proveedor)
                <tr>
                    <td>{{ $proveedor->id }}</td>
                    <td>{{ $proveedor->nombre }}</td>
                    <td>{{ $proveedor->contacto ?? 'N/A' }}</td>
                    <td>{{ $proveedor->telefono ?? 'N/A' }}</td>
                    <td>{{ $proveedor->email ?? 'N/A' }}</td>
                    <td>
                        <form action="{{ route('proveedores.destroy', $proveedor->id) }}" method="POST" class="d-inline">
                            <a class="btn btn-info btn-sm" href="{{ route('proveedores.show', $proveedor->id) }}">Ver</a>
                            <a class="btn btn-primary btn-sm" href="{{ route('proveedores.edit', $proveedor->id) }}">Editar</a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este proveedor?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No hay proveedores registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $proveedores->links() }} {{-- Para la paginación --}}
@endsection