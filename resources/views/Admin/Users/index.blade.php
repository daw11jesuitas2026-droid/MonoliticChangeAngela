@extends('layouts.admin')

@section('content')
    <div class="mb-4">
        <h1 class="titulo-seccion mb-1">Usuarios</h1>
        <p class="text-secondary mb-0">{{ $users->total() }} usuarios registrados</p>
    </div>

    <div class="card tarjeta-patrocinada">
        <div class="table-responsive">
            <table class="table tabla-admin align-middle mb-0">
                <thead>
                <tr>
                    <th scope="col" class="ps-3">Nombre</th>
                    <th scope="col">Email</th>
                    <th scope="col">Rol</th>
                    <th scope="col" class="text-end">Peticiones</th>
                    <th scope="col" class="text-end">Firmas</th>
                    <th scope="col" class="text-end pe-3">Acciones</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td class="ps-3 fw-bold">{{ $user->name }}</td>
                        <td class="text-secondary">{{ $user->email }}</td>
                        <td>
                            @if ($user->role == 2)
                                <span class="badge-admin">Admin</span>
                            @else
                                <span class="badge rounded-pill text-secondary bg-light">Usuario</span>
                            @endif
                        </td>
                        <td class="text-end">{{ $user->peticiones_count }}</td>
                        <td class="text-end">{{ $user->firmas_count }}</td>
                        <td class="pe-3">
                            <div class="d-flex justify-content-end align-items-center gap-1">
                                <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-change btn-sm" title="Ver"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-change btn-sm" title="Editar"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.users.delete', $user->id) }}" method="POST"
                                      @if ($user->firmas_count == 0 && $user->peticiones_count == 0 && $user->id != auth()->id())
                                          onsubmit="return confirm('¿Seguro que quieres eliminar a {{ addslashes($user->name) }}?');"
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
                        <td colspan="6" class="text-secondary text-center py-4">Todavía no hay usuarios.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {!! $users->links() !!}
    </div>
@endsection
