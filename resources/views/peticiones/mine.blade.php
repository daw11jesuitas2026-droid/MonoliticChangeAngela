@extends('layouts.public')

@section('content')
    <div class="container py-5">
        <h1 class="titulo-seccion mb-4">{{ $titulo ?? 'Mis peticiones' }}</h1>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
            @forelse ($peticiones as $peticion)
                <div class="col">
                    <article class="card tarjeta-patrocinada h-100">
                        <img src="{{ $peticion->files->first() ? asset('storage/' . $peticion->files->first()->file_path) : asset('img/peticion-' . ($loop->index % 4 + 1) . '.jpg') }}" class="card-img-top" alt="">
                        <div class="card-body d-flex flex-column">
                            <span class="small text-secondary mb-1">{{ $peticion->categoria->nombre }}</span>
                            <h3 class="h6 fw-bold">{{ $peticion->titulo }}</h3>
                            <p class="firmas mt-auto mb-3"><i class="bi bi-pen"></i> {{ number_format($peticion->firmantes, 0, ',', '.') }} firmas</p>
                            <a href="{{ route('peticiones.show', $peticion->id) }}" class="btn btn-change w-100">Ver petición</a>

                            @if ($peticion->user_id == auth()->id() && $peticion->firmantes == 0)
                                <div class="d-flex gap-2 mt-2">
                                    <a href="{{ route('peticiones.edit', $peticion->id) }}" class="btn btn-change w-50">Editar</a>

                                    <form action="{{ route('peticiones.delete', $peticion->id) }}" method="POST" class="w-50"
                                          onsubmit="return confirm('¿Seguro que quieres eliminar la petición «{{ addslashes($peticion->titulo) }}»? Esta acción no se puede deshacer.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger w-100">Eliminar</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-secondary">{{ $vacio ?? 'Todavía no has creado ninguna petición.' }}</p>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {!! $peticiones->links() !!}
        </div>
    </div>
@endsection
