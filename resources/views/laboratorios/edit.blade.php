@extends('layouts.app')

@section('title', 'Editar Laboratorio')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Editar Laboratorio: {{ $laboratorio->nombre }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('laboratorios.update', $laboratorio->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- Método PUT para actualizaciones --}}
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre:</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="{{ old('nombre', $laboratorio->nombre) }}" required>
                </div>
                <div class="mb-3">
                    <label for="direccion" class="form-label">Dirección:</label>
                    <input type="text" class="form-control" id="direccion" name="direccion" value="{{ old('direccion', $laboratorio->direccion) }}">
                </div>
                <div class="mb-3">
                    <label for="telefono" class="form-label">Teléfono:</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" value="{{ old('telefono', $laboratorio->telefono) }}">
                </div>
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">Actualizar Laboratorio</button>
                    <a href="{{ route('laboratorios.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection