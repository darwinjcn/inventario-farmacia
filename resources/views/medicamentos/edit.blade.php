@extends('layouts.app')

@section('title', 'Editar Medicamento')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Editar Medicamento: {{ $medicamento->nombre }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('medicamentos.update', $medicamento->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre:</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="{{ old('nombre', $medicamento->nombre) }}" required>
                </div>
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción:</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3">{{ old('descripcion', $medicamento->descripcion) }}</textarea>
                </div>
                <div class="mb-3">
                    <label for="lote" class="form-label">Lote:</label>
                    <input type="text" class="form-control" id="lote" name="lote" value="{{ old('lote', $medicamento->lote) }}" required>
                </div>
                <div class="mb-3">
                    <label for="fecha_vencimiento" class="form-label">Fecha de Vencimiento:</label>
                    <input type="date" class="form-control" id="fecha_vencimiento" name="fecha_vencimiento" value="{{ old('fecha_vencimiento', $medicamento->fecha_vencimiento->format('Y-m-d')) }}" required>
                </div>
                <div class="mb-3">
                    <label for="precio_unitario" class="form-label">Precio Unitario:</label>
                    <input type="number" step="0.01" class="form-control" id="precio_unitario" name="precio_unitario" value="{{ old('precio_unitario', $medicamento->precio_unitario) }}" required>
                </div>
                <div class="mb-3">
                    <label for="stock_actual" class="form-label">Stock Actual:</label>
                    <input type="number" class="form-control" id="stock_actual" name="stock_actual" value="{{ old('stock_actual', $medicamento->stock_actual) }}" required>
                </div>
                <div class="mb-3">
                    <label for="laboratorio_id" class="form-label">Laboratorio:</label>
                    <select class="form-select" id="laboratorio_id" name="laboratorio_id" required>
                        <option value="">Seleccione un laboratorio</option>
                        @foreach ($laboratorios as $laboratorio)
                            <option value="{{ $laboratorio->id }}" {{ old('laboratorio_id', $medicamento->laboratorio_id) == $laboratorio->id ? 'selected' : '' }}>
                                {{ $laboratorio->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="categoria_id" class="form-label">Categoría:</label>
                    <select class="form-select" id="categoria_id" name="categoria_id" required>
                        <option value="">Seleccione una categoría</option>
                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria->id }}" {{ old('categoria_id', $medicamento->categoria_id) == $categoria->id ? 'selected' : '' }}>
                                {{ $categoria->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">Actualizar Medicamento</button>
                    <a href="{{ route('medicamentos.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection