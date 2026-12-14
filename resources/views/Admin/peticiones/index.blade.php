@extends('layouts.admin')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="titulo-seccion mb-1">Peticiones</h1>
            <p class="text-secondary mb-0">{{ $peticiones->total() }} peticiones en total</p>
        </div>
        <a href="{{ route('admin.peticiones.create') }}" class="btn btn-firma px-4">
            <i class="bi bi-plus-lg me-1"></i>Agregar petición
        </a>
    </div>

    <div class="card tarjeta-patrocinada">
        <div class="table-responsive">
            <table class="table tabla-admin align-middle mb-0">
                <thead>
                <tr>
                    <th scope="col" class="ps-3">Petición</th>
                    <th scope="col">Categoría</th>
                    <th scope="col">Destinatario</th>
                    <th scope="col" class="text-end">Firmas</th>
                    <th scope="col">Estado</th>
                    <th scope="col" class="text-end pe-3">Acciones</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($peticiones as $peticion)
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-center gap-3">
                                @if ($peticion->files->first())
                                    <img src="{{ asset('storage/' . $peticion->files->first()->file_path) }}" class="miniatura" alt="">
                                @else
                                    <div class="miniatura bg-light"></div>
                                @endif
                                <span class="fw-bold">{{ $peticion->titulo }}</span>
                            </div>
                        </td>
                        <td class="text-secondary">{{ $peticion->categoria->nombre }}</td>
                        <td class="text-secondary">{{ $peticion->destinatario }}</td>
                        <td class="text-end firmas">{{ number_format($peticion->firmantes, 0, ',', '.') }}</td>
                        <td>
                            @if ($peticion->estado === 'aceptada')
                                <span class="badge rounded-pill text-success-emphasis bg-success-subtle">Aceptada</span>
                            @else
                                <span class="badge rounded-pill text-warning-emphasis bg-warning-subtle">Pendiente</span>
                            @endif
                        </td>
                        <td class="pe-3">
                            <div class="d-flex justify-content-end align-items-center gap-1">
                                <form action="{{ route('admin.peticiones.estado', $peticion->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    @if ($peticion->estado === 'aceptada')
                                        <button type="submit" class="btn btn-change btn-sm boton-estado">Pasar a pendiente</button>
                                    @else
                                        <button type="submit" class="btn btn-firma btn-sm boton-estado">Aceptar</button>
                                    @endif
                                </form>
                                <a href="{{ route('peticiones.show', $peticion->id) }}" class="btn btn-change btn-sm" title="Ver en la web"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.peticiones.edit', $peticion->id) }}" class="btn btn-change btn-sm" title="Editar"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.peticiones.delete', $peticion->id) }}" method="POST"
                                      onsubmit="return confirm('¿Seguro que quieres eliminar «{{ addslashes($peticion->titulo) }}»? Esta acción no se puede deshacer.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Eliminar"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-secondary text-center py-4">Todavía no hay peticiones.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {!! $peticiones->links() !!}
    </div>
@endsection
