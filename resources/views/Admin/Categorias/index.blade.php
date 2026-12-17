@extends('layouts.admin')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="titulo-seccion mb-1">Categorías</h1>
            <p class="text-secondary mb-0">{{ $categorias->total() }} categorías en total</p>
        </div>
        <a href="{{ route('admin.categorias.create') }}" class="btn btn-firma px-4">
            <i class="bi bi-plus-lg me-1"></i>Agregar categoría
        </a>
    </div>

    <div class="card tarjeta-patrocinada">
        <div class="table-responsive">
            <table class="table tabla-admin align-middle mb-0">
                <thead>
                <tr>
                    <th scope="col" class="ps-3">Nombre</th>
                    <th scope="col" class="text-end">Peticiones</th>
                    <th scope="col" class="text-end pe-3">Acciones</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($categorias as $categoria)
                    <tr>
                        <td class="ps-3 fw-bold">{{ $categoria->nombre }}</td>
                        <td class="text-end">{{ $categoria->peticiones_count }}</td>
                        <td class="pe-3">
                            <div class="d-flex justify-content-end align-items-center gap-1">
                                <a href="{{ route('admin.categorias.show', $categoria->id) }}" class="btn btn-change btn-sm" title="Ver"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.categorias.edit', $categoria->id) }}" class="btn btn-change btn-sm" title="Editar"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.categorias.delete', $categoria->id) }}" method="POST"
                                      @if ($categoria->peticiones_count == 0)
                                          onsubmit="return confirm('¿Seguro que quieres eliminar la categoría «{{ addslashes($categoria->nombre) }}»?');"
                                    @endif>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Eliminar"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-secondary text-center py-4">Todavía no hay categorías.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {!! $categorias->links() !!}
    </div>
@endsection
