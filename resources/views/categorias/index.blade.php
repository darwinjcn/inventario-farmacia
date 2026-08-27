@extends('layouts.app')

@section('title', 'Gestión de Categorías')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Listado de Categorías</h1>
        <a href="{{ route('categorias.create') }}" class="btn btn-primary">Nueva Categoría</a>
    </div>

    <table class="table table-bordered table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categorias as $categoria)
                <tr>
                    <td>{{ $categoria->id }}</td>
                    <td>{{ $categoria->nombre }}</td>
                    <td>{{ $categoria->descripcion ?? 'N/A' }}</td>
                    <td>
                        <form action="{{ route('categorias.destroy', $categoria->id) }}" method="POST" class="d-inline">
                            <a class="btn btn-info btn-sm" href="{{ route('categorias.show', $categoria->id) }}">Ver</a>
                            <a class="btn btn-primary btn-sm" href="{{ route('categorias.edit', $categoria->id) }}">Editar</a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar esta categoría?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No hay categorías registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $categorias->links() }} {{-- Para la paginación --}}
@endsection