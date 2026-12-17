@extends('layouts.admin')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="titulo-seccion mb-1">{{ $user->name }}</h1>
            <p class="text-secondary mb-0">
                {{ $user->email }} ·
                {{ $user->role == 2 ? 'Admin' : 'Usuario' }} ·
                registrado el {{ $user->created_at->format('d/m/Y') }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.index') }}" class="btn btn-change px-4">Volver</a>
            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-firma px-4">Editar</a>
        </div>
    </div>

    <h2 class="h5 fw-bold mb-3">Peticiones creadas ({{ $user->peticiones->count() }})</h2>
    <div class="card tarjeta-patrocinada mb-5">
        <div class="table-responsive">
            <table class="table tabla-admin align-middle mb-0">
                <thead>
                <tr>
                    <th scope="col" class="ps-3">Petición</th>
                    <th scope="col" class="text-end">Firmas</th>
                    <th scope="col" class="pe-3">Estado</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($user->peticiones as $peticion)
                    <tr>
                        <td class="ps-3 fw-bold">{{ $peticion->titulo }}</td>
                        <td class="text-end firmas">{{ $peticion->firmantes }}</td>
                        <td class="pe-3">{{ ucfirst($peticion->estado) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-secondary text-center py-4">No ha creado ninguna petición.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <h2 class="h5 fw-bold mb-3">Peticiones firmadas ({{ $user->firmas->count() }})</h2>
    <div class="card tarjeta-patrocinada">
        <div class="table-responsive">
            <table class="table tabla-admin align-middle mb-0">
                <thead>
                <tr>
                    <th scope="col" class="ps-3">Petición</th>
                    <th scope="col" class="text-end pe-3">Firmas totales</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($user->firmas as $peticion)
                    <tr>
                        <td class="ps-3 fw-bold">{{ $peticion->titulo }}</td>
                        <td class="text-end firmas pe-3">{{ $peticion->firmantes }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-secondary text-center py-4">No ha firmado ninguna petición.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

