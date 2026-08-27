@extends('layouts.app')

@section('title', 'Bienvenido al Inventario de Farmacia')

@section('content')
    <div class="jumbotron text-center bg-light p-5 rounded shadow-sm">
        <h1 class="display-4">¡Bienvenido al Sistema de Inventario de Farmacia!</h1>
        <p class="lead">Gestiona tus medicamentos, laboratorios, categorías y proveedores de forma eficiente.</p>
        <hr class="my-4">
        <p>Utiliza la barra de navegación superior para acceder a las diferentes secciones del sistema.</p>
        <a class="btn btn-primary btn-lg" href="{{ route('medicamentos.index') }}" role="button">Ver Medicamentos</a>
    </div>
@endsection