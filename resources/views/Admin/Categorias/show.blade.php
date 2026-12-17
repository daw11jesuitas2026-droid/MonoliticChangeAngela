@extends('layouts.admin')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="titulo-seccion mb-1">{{ $categoria->nombre }}</h1>
            <p class="text-secondary mb-0">{{ $categoria->peticiones->count() }} peticiones en esta categoría</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.categorias.index') }}" class="btn btn-change px-4">Volver</a>
            <a href="{{ route('admin.categorias.edit', $categoria->id) }}" class="btn btn-firma px-4">Editar</a>
        </div>
    </div>

    <div class="card tarjeta-patrocinada">
        <div class="table-responsive">
            <table class="table tabla-admin align-middle mb-0">
                <thead>
                <tr>
                    <th scope="col" class="ps-3">Petición</th>
                    <th scope="col" class="text-end">Firmas</th>
                    <th scope="col">Estado</th>
                    <th scope="col" class="text-end pe-3">Acciones</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($categoria->peticiones as $peticion)
                    <tr>
                        <td class="ps-3 fw-bold">{{ $peticion->titulo }}</td>
                        <td class="text-end firmas">{{ $peticion->firmantes }}</td>
                        <td>
                            @if ($peticion->estado === 'aceptada')
                                <span class="badge rounded-pill text-success-emphasis bg-success-subtle">Aceptada</span>
                            @else
                                <span class="badge rounded-pill text-warning-emphasis bg-warning-subtle">Pendiente</span>
                            @endif
                        </td>
                        <td class="pe-3 text-end">
                            <a href="{{ route('admin.peticiones.edit', $peticion->id) }}" class="btn btn-change btn-sm" title="Editar petición"><i class="bi bi-pencil"></i></a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-secondary text-center py-4">Esta categoría no tiene peticiones.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
