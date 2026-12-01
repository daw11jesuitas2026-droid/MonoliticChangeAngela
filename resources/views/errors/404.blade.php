@extends('layouts.public')

@section('content')
    <div class="container py-5 text-center">
        <p class="display-1 fw-bold text-change mb-0">404</p>
        <h1 class="titulo-seccion mb-3">Página no encontrada</h1>
        <p class="text-secondary mb-4">La página que buscas no existe o se ha movido.</p>

        <a href="{{ route('home') }}" class="btn btn-change">Volver al inicio</a>
        <a href="{{ route('peticiones.index') }}" class="btn btn-link text-reset">Ver peticiones</a>
    </div>
@endsection
