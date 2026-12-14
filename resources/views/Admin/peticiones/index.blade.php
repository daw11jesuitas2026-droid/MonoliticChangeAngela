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

    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-4">
        @forelse ($peticiones as $peticion)
            <div class="col">
                <article class="card tarjeta-patrocinada h-100">
                    <div class="position-relative">
                        <img src="{{ $peticion->files->first() ? asset('storage/' . $peticion->files->first()->file_path) : asset('img/peticion-' . ($loop->index % 4 + 1) . '.jpg') }}" class="card-img-top" alt="">
                        @if ($peticion->estado === 'aceptada')
                            <span class="badge-estado text-success-emphasis bg-success-subtle"><i class="bi bi-check-circle me-1"></i>Aceptada</span>
                        @else
                            <span class="badge-estado text-warning-emphasis bg-warning-subtle"><i class="bi bi-hourglass-split me-1"></i>Pendiente</span>
                        @endif
                    </div>

                    <div class="card-body d-flex flex-column">
                        <span class="small text-secondary mb-1">{{ $peticion->categoria->nombre }}</span>
                        <h2 class="h6 fw-bold">{{ $peticion->titulo }}</h2>
                        <p class="small text-secondary mb-2">
                            <i class="bi bi-person me-1"></i>Para: {{ $peticion->destinatario }}
                        </p>
                        <p class="firmas mt-auto mb-3"><i class="bi bi-pen"></i> {{ number_format($peticion->firmantes, 0, ',', '.') }} firmas</p>

                        <form action="{{ route('admin.peticiones.estado', $peticion->id) }}" method="POST" class="mb-2">
                            @csrf
                            @method('PUT')
                            @if ($peticion->estado === 'aceptada')
                                <button type="submit" class="btn btn-change w-100">Pasar a pendiente</button>
                            @else
                                <button type="submit" class="btn btn-firma w-100">Aceptar y publicar</button>
                            @endif
                        </form>

                        <div class="d-flex gap-2">
                            <a href="{{ route('peticiones.show', $peticion->id) }}" class="btn btn-change flex-fill" title="Ver en la web">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.peticiones.edit', $peticion->id) }}" class="btn btn-change flex-fill" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.peticiones.delete', $peticion->id) }}" method="POST" class="flex-fill"
                                  onsubmit="return confirm('¿Seguro que quieres eliminar «{{ addslashes($peticion->titulo) }}»? Esta acción no se puede deshacer.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger w-100" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <p class="text-secondary">Todavía no hay peticiones.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {!! $peticiones->links() !!}
    </div>
@endsection
