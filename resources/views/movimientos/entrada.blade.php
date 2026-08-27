@extends('layouts.app')

@section('title', 'Registrar Entrada de Medicamento')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Registrar Entrada de Medicamento</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('movimientos-inventario.storeEntrada') }}" method="POST">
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
                    <label for="cantidad" class="form-label">Cantidad a Entrar:</label>
                    <input type="number" class="form-control" id="cantidad" name="cantidad" value="{{ old('cantidad') }}" min="1" required>
                </div>
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción (ej. Compra a Proveedor X):</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3">{{ old('descripcion') }}</textarea>
                </div>
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">Registrar Entrada</button>
                    <a href="{{ route('movimientos-inventario.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection