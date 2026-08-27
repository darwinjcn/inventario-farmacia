@extends('layouts.app')

@section('title', 'Detalles de Categoría')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Detalles de la Categoría: {{ $categoria->nombre }}</h4>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4"><strong>ID:</strong></div>
                <div class="col-md-8">{{ $categoria->id }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Nombre:</strong></div>
                <div class="col-md-8">{{ $categoria->nombre }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Descripción:</strong></div>
                <div class="col-md-8">{{ $categoria->descripcion ?? 'N/A' }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Creado en:</strong></div>
                <div class="col-md-8">{{ $categoria->created_at->format('d/m/Y H:i') }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Última Actualización:</strong></div>
                <div class="col-md-8">{{ $categoria->updated_at->format('d/m/Y H:i') }}</div>
            </div>
            <div class="d-flex justify-content-end">
                <a href="{{ route('categorias.index') }}" class="btn btn-secondary">Volver a la lista</a>
            </div>
        </div>
    </div>
@endsection