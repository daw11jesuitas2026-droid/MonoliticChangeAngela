@extends('layouts.admin')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="titulo-seccion mb-1">{{ $peticion->titulo }}</h1>
            <p class="text-secondary mb-0">
                {{ $peticion->categoria->nombre }} · creada por {{ $peticion->user->name }}
                el {{ $peticion->created_at->format('d/m/Y') }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.peticiones.index') }}" class="btn btn-change px-4">Volver</a>
            <a href="{{ route('admin.peticiones.edit', $peticion->id) }}" class="btn btn-firma px-4">Editar</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card tarjeta-patrocinada p-4 h-100">
                @if ($peticion->files->count())
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        @foreach ($peticion->files as $file)
                            <img src="{{ asset('storage/' . $file->file_path) }}" alt="" class="rounded-3" style="height: 140px;">
                        @endforeach
                    </div>
                @endif

                <h2 class="h6 fw-bold">Descripción</h2>
                <p class="mb-3">{{ $peticion->descripcion }}</p>

                <h2 class="h6 fw-bold">Dirigida a</h2>
                <p class="mb-0">{{ $peticion->destinatario }}</p>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card tarjeta-patrocinada p-4 mb-4">
                <p class="mb-2">
                    <strong>Estado:</strong>
                    @if ($peticion->estado === 'aceptada')
                        <span class="badge rounded-pill text-success-emphasis bg-success-subtle">Aceptada</span>
                    @else
                        <span class="badge rounded-pill text-warning-emphasis bg-warning-subtle">Pendiente</span>
                    @endif
                </p>
                <p class="firmas mb-3"><i class="bi bi-pen"></i> {{ $peticion->firmantes }} firmas</p>

                <form action="{{ route('admin.peticiones.estado', $peticion->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @if ($peticion->estado === 'aceptada')
                        <button type="submit" class="btn btn-change w-100">Pasar a pendiente</button>
                    @else
                        <button type="submit" class="btn btn-firma w-100">Aceptar y publicar</button>
                    @endif
                </form>
            </div>

            <div class="card tarjeta-patrocinada p-4">
                <h2 class="h6 fw-bold mb-3">Firmantes</h2>
                @forelse ($peticion->firmantes()->get() as $firmante)
                    <p class="small mb-1"><i class="bi bi-person me-1"></i>{{ $firmante->name }}</p>
                @empty
                    <p class="small text-secondary mb-0">Todavía no la ha firmado nadie.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
