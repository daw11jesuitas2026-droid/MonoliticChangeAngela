@extends('layouts.admin')

@section('content')
    <h1 class="titulo-seccion mb-4">{{ isset($categoria) ? 'Editar categoría' : 'Nueva categoría' }}</h1>

    <div class="card tarjeta-patrocinada p-4" style="max-width: 560px;">
        <form action="{{ isset($categoria) ? route('admin.categorias.update', $categoria->id) : route('admin.categorias.store') }}" method="POST">
            @csrf
            @isset($categoria)
                @method('PUT')
            @endisset

            <div class="mb-4">
                <label for="nombre" class="form-label fw-bold">Nombre</label>
                <input type="text" id="nombre" name="nombre" maxlength="255"
                       value="{{ old('nombre', $categoria->nombre ?? '') }}"
                       class="form-control @error('nombre') is-invalid @enderror"
                       placeholder="Ej.: Medioambiente">
                @error('nombre')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.categorias.index') }}" class="btn btn-change px-4">Volver</a>
                <button type="submit" class="btn btn-firma px-4">{{ isset($categoria) ? 'Guardar cambios' : 'Crear categoría' }}</button>
            </div>
        </form>
    </div>
@endsection
