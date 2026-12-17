@extends('layouts.admin')

@section('content')
    <h1 class="titulo-seccion mb-4">Editar usuario</h1>

    <div class="card tarjeta-patrocinada p-4" style="max-width: 560px;">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label fw-bold">Nombre</label>
                <input type="text" id="name" name="name" maxlength="255"
                       value="{{ old('name', $user->name) }}"
                       class="form-control @error('name') is-invalid @enderror">
                @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label fw-bold">Email</label>
                <input type="email" id="email" name="email" maxlength="255"
                       value="{{ old('email', $user->email) }}"
                       class="form-control @error('email') is-invalid @enderror">
                @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="role" class="form-label fw-bold">Rol</label>
                <select id="role" name="role" class="form-select @error('role') is-invalid @enderror">
                    <option value="1" {{ old('role', $user->role) == 1 ? 'selected' : '' }}>Usuario</option>
                    <option value="2" {{ old('role', $user->role) == 2 ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.users.index') }}" class="btn btn-change px-4">Volver</a>
                <button type="submit" class="btn btn-firma px-4">Guardar cambios</button>
            </div>
        </form>
    </div>
@endsection
