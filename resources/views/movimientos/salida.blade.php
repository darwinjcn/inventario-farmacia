@extends('layouts.app')

@section('title', 'Registrar Salida de Medicamento')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-danger text-white">
            <h4 class="mb-0">Registrar Salida de Medicamento</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('movimientos-inventario.storeSalida') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="medicamento_id" class="form-label">Medicamento:</label>
                    <select class="form-select" id="medicamento_id" name="medicamento_id" required>
                        <option value="">Seleccione un medicamento</option>
                        @foreach ($medicamentos as $medicamento)
                            <option value="{{ $medicamento->id }}" {{ old('medicamento_id') == $medicamento->id ? 'selected' : '' }}>
                                {{ $medicamento->nombre }} (Stock: {{ $medicamento->stock_actual }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="cantidad" class="form-label">Cantidad a Salir:</label>
                    <input type="number" class="form-control" id="cantidad" name="cantidad" value="{{ old('cantidad') }}" min="1" required>
                </div>
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción (ej. Venta a Cliente Y, Merma):</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3">{{ old('descripcion') }}</textarea>
                </div>
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-danger">Registrar Salida</button>
                    <a href="{{ route('movimientos-inventario.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection