@extends('layouts.app')

@section('title', 'Detalles de Medicamento')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Detalles del Medicamento: {{ $medicamento->nombre }}</h4>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4"><strong>ID:</strong></div>
                <div class="col-md-8">{{ $medicamento->id }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Nombre:</strong></div>
                <div class="col-md-8">{{ $medicamento->nombre }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Descripción:</strong></div>
                <div class="col-md-8">{{ $medicamento->descripcion ?? 'N/A' }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Lote:</strong></div>
                <div class="col-md-8">{{ $medicamento->lote }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Fecha de Vencimiento:</strong></div>
                <div class="col-md-8">{{ $medicamento->fecha_vencimiento->format('d/m/Y') }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Precio Unitario:</strong></div>
                <div class="col-md-8">${{ number_format($medicamento->precio_unitario, 2) }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Stock Actual:</strong></div>
                <div class="col-md-8">{{ $medicamento->stock_actual }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Laboratorio:</strong></div>
                <div class="col-md-8">{{ $medicamento->laboratorio->nombre ?? 'N/A' }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Categoría:</strong></div>
                <div class="col-md-8">{{ $medicamento->categoria->nombre ?? 'N/A' }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Creado en:</strong></div>
                <div class="col-md-8">{{ $medicamento->created_at->format('d/m/Y H:i') }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Última Actualización:</strong></div>
                <div class="col-md-8">{{ $medicamento->updated_at->format('d/m/Y H:i') }}</div>
            </div>
            <div class="d-flex justify-content-end">
                <a href="{{ route('medicamentos.index') }}" class="btn btn-secondary">Volver a la lista</a>
            </div>
        </div>
    </div>
@endsection