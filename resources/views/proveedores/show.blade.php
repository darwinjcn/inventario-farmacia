@extends('layouts.app')

@section('title', 'Detalles de Proveedor')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Detalles del Proveedor: {{ $proveedor->nombre }}</h4>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4"><strong>ID:</strong></div>
                <div class="col-md-8">{{ $proveedor->id }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Nombre:</strong></div>
                <div class="col-md-8">{{ $proveedor->nombre }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Contacto:</strong></div>
                <div class="col-md-8">{{ $proveedor->contacto ?? 'N/A' }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Teléfono:</strong></div>
                <div class="col-md-8">{{ $proveedor->telefono ?? 'N/A' }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Email:</strong></div>
                <div class="col-md-8">{{ $proveedor->email ?? 'N/A' }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Creado en:</strong></div>
                <div class="col-md-8">{{ $proveedor->created_at->format('d/m/Y H:i') }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Última Actualización:</strong></div>
                <div class="col-md-8">{{ $proveedor->updated_at->format('d/m/Y H:i') }}</div>
            </div>
            <div class="d-flex justify-content-end">
                <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">Volver a la lista</a>
            </div>
        </div>
    </div>
@endsection