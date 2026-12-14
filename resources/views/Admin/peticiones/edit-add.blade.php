@extends('layouts.admin')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-7">

                <form action="{{ isset($peticion) ? route('admin.peticiones.update', $peticion->id) : route('admin.peticiones.store') }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @isset($peticion)
                        @method('PUT')
                    @endisset

                    <div class="mb-3">
                        <label for="titulo" class="form-label small text-secondary mb-1">Título</label>
                        <textarea id="titulo" name="titulo" rows="2" maxlength="255"
                                  class="form-control input-titulo @error('titulo') is-invalid @enderror"
                                  placeholder="Tu título único">{{ old('titulo', $peticion->titulo ?? request('titulo')) }}</textarea>
                        @error('titulo')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <h2 class="titulo-seccion mb-3"><label for="causa">La causa</label></h2>
                    <div class="editor mb-1">
                        <div class="btn-toolbar editor-barra" role="toolbar" aria-label="Formato del texto">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm" aria-label="Negrita"><i class="bi bi-type-bold"></i></button>
                                <button type="button" class="btn btn-sm" aria-label="Cursiva"><i class="bi bi-type-italic"></i></button>
                            </div>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm" aria-label="Lista numerada"><i class="bi bi-list-ol"></i></button>
                                <button type="button" class="btn btn-sm" aria-label="Lista"><i class="bi bi-list-ul"></i></button>
                            </div>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm" aria-label="Enlace"><i class="bi bi-link-45deg"></i></button>
                            </div>
                        </div>
                        <textarea id="causa" name="descripcion" rows="10"
                                  class="form-control border-0 @error('descripcion') is-invalid @enderror">{{ old('descripcion', $peticion->descripcion ?? '') }}</textarea>
                        @error('descripcion')
                        <div class="invalid-feedback px-3 pb-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <h2 class="titulo-seccion mt-5 mb-3">Detalles de la petición</h2>

                    <div class="mb-3">
                        <label for="tema" class="form-label fw-bold">Tema</label>
                        <select id="tema" name="categoria_id" class="form-select @error('categoria_id') is-invalid @enderror">
                            <option value="" disabled {{ old('categoria_id', $peticion->categoria_id ?? null) ? '' : 'selected' }}>Elige un tema</option>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->id }}" {{ old('categoria_id', $peticion->categoria_id ?? null) == $categoria->id ? 'selected' : '' }}>
                                    {{ $categoria->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('categoria_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="destinatario" class="form-label fw-bold">¿A quién va dirigida?</label>
                        <input type="text" id="destinatario" name="destinatario" value="{{ old('destinatario', $peticion->destinatario ?? '') }}"
                               class="form-control @error('destinatario') is-invalid @enderror"
                               placeholder="Ej.: Ayuntamiento de tu ciudad">
                        @error('destinatario')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="imagenes" class="form-label fw-bold">Imágenes <span class="fw-normal text-secondary">(opcional, máximo 3)</span></label>

                        @if (isset($peticion) && $peticion->files->count())
                            <div class="d-flex flex-wrap gap-3 mb-2">
                                @foreach ($peticion->files as $file)
                                    <div>
                                        <img src="{{ asset('storage/' . $file->file_path) }}" alt="Imagen actual" class="rounded-3 d-block" style="height: 120px;">
                                        <label class="small mt-1">
                                            <input type="checkbox" name="borrar[]" value="{{ $file->id }}"> Eliminar
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            <p class="small text-secondary">Imágenes actuales. Las que elijas ahora se añadirán.</p>
                        @endif

                        <input type="file" id="imagenes" name="imagenes[]" multiple accept="image/jpeg,image/png,image/webp"
                               class="form-control @error('imagenes') is-invalid @enderror @error('imagenes.*') is-invalid @enderror">
                        <div class="form-text">JPG, PNG o WEBP. Máximo 2 MB cada una.</div>
                        @error('imagenes')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @error('imagenes.*')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div id="vista-previa" class="d-flex flex-wrap gap-3 mt-3"></div>
                    </div>

                    <div class="d-flex justify-content-end align-items-center gap-3 mt-4">
                        <a href="{{ route('admin.peticiones.index') }}" class="btn btn-change px-4 py-2">Volver</a>
                        <button type="submit" class="btn btn-firma fw-bold px-3 py-2">{{ isset($peticion) ? 'Guardar cambios' : 'Publicar petición' }}</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script>
        const inputImagenes = document.getElementById('imagenes');
        const vistaPrevia = document.getElementById('vista-previa');
        const MAX_IMAGENES = 3;

        inputImagenes.addEventListener('change', () => {
            vistaPrevia.innerHTML = '';

            const actuales = document.querySelectorAll('input[name="borrar[]"]:not(:checked)').length;
            if (actuales + inputImagenes.files.length > MAX_IMAGENES) {
                alert('Solo se permiten ' + MAX_IMAGENES + ' imágenes por petición.');
                inputImagenes.value = '';
                return;
            }

            Array.from(inputImagenes.files).forEach((archivo) => {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(archivo);
                img.alt = archivo.name;
                img.className = 'rounded-3';
                img.style.height = '120px';
                vistaPrevia.appendChild(img);
            });
        });
    </script>
@endsection
