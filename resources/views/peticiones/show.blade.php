@extends('layouts.public')
@section('body_class', 'con-barra-firma')

@section('content')
    <div class="container py-4">

        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                @if ($peticion->files->count() > 1)
                    <div id="carruselPeticion" class="carousel slide" data-bs-ride="carousel">

                        <div class="carousel-indicators">
                            @foreach ($peticion->files as $file)
                                <button type="button" data-bs-target="#carruselPeticion" data-bs-slide-to="{{ $loop->index }}"
                                        class="{{ $loop->first ? 'active' : '' }}" aria-label="Imagen {{ $loop->iteration }}"></button>
                            @endforeach
                        </div>

                        <div class="carousel-inner rounded-3">
                            @foreach ($peticion->files as $file)
                                <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                    <img src="{{ asset('storage/' . $file->file_path) }}" class="d-block w-100 detalle-imagen"
                                         alt="Imagen {{ $loop->iteration }} de la petición">
                                </div>
                            @endforeach
                        </div>

                        <button class="carousel-control-prev" type="button" data-bs-target="#carruselPeticion" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Anterior</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carruselPeticion" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Siguiente</span>
                        </button>
                    </div>
                @else
                    @if ($peticion->files->first())
                        <img src="{{ asset('storage/' . $peticion->files->first()->file_path) }}" class="img-fluid rounded-3 w-100 detalle-imagen" alt="">
                    @else
                        <div class="rounded-3 w-100 detalle-imagen bg-light"></div>
                    @endif
                @endif
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-lg-8">
                <h1 class="detalle-titulo my-4">{{ $peticion->titulo }}</h1>
            </div>
        </div>

        <div class="row g-4 g-lg-5">

            <div class="col-12 col-lg-8">

                <div class="border rounded-3 p-3 mb-4">
                    <div class="row g-3 align-items-center">
                        <div class="col-12 col-md-7">
                            <div class="border rounded-3 shadow-sm p-3">
                                <p class="small text-secondary fw-bold mb-2">Progreso de la petición</p>
                                <p class="fw-bold mb-0"><i class="bi bi-graph-up-arrow me-2"></i>Ganando impulso en {{ $peticion->categoria->nombre }}</p>
                            </div>
                        </div>
                        <div class="col-6 col-md-auto">
                            <p class="small mb-1">Compartidos</p>
                            <p class="fs-5 fw-bold mb-0">326</p>
                        </div>
                        <div class="col-6 col-md-auto ms-md-4">
                            <p class="small mb-1">Comentarios</p>
                            <p class="fs-5 fw-bold mb-0">17</p>
                        </div>
                    </div>
                </div>

                <h2 class="titulo-seccion mb-3">El problema</h2>
                <div class="texto-peticion">
                    <p>{{ $peticion->descripcion }}</p>
                    <p><strong>Dirigida a:</strong> {{ $peticion->destinatario }}</p>
                </div>

                <div class="d-flex align-items-center gap-3 border-top border-bottom py-3 my-4">
                    <span class="avatar">{{ mb_strtoupper(mb_substr($peticion->user->name, 0, 1)) }}</span>
                    <div>
                        <p class="fw-bold mb-0">{{ $peticion->user->name }}</p>
                        <p class="small text-secondary mb-0">Creador de la petición</p>
                    </div>
                </div>
                <a href="#" class="small text-secondary">Denunciar una violación de las políticas</a>

                <section class="mt-5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="titulo-seccion mb-0">Opiniones de firmantes</h2>
                    </div>
                    <div class="row row-cols-1 row-cols-md-2 g-4">
                        <div class="col">
                            <div class="opinion h-100">
                                <p class="mb-2">Voy al parque todas las tardes con mis hijos y en verano siempre tenemos que volver
                                    antes de tiempo porque no hay dónde beber agua…</p>
                                <a href="#" class="small text-reset">Ver el texto completo</a>
                                <p class="small mt-3 mb-2"><span class="fw-bold">Carmen,</span> Zaragoza</p>
                                <div class="d-flex gap-3 align-items-center">
                                    <button class="btn btn-sm p-0 fw-bold" type="button"><i class="bi bi-heart fs-5 me-1"></i>9</button>
                                    <button class="btn btn-sm p-0" type="button" aria-label="Más opciones"><i class="bi bi-three-dots fs-5"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="opinion h-100">
                                <p class="mb-2">Salgo a correr cada mañana y es increíble que en una ciudad de este tamaño haya que
                                    cargar siempre con una botella…</p>
                                <a href="#" class="small text-reset">Ver el texto completo</a>
                                <p class="small mt-3 mb-2"><span class="fw-bold">Javier,</span> Valencia</p>
                                <div class="d-flex gap-3 align-items-center">
                                    <button class="btn btn-sm p-0 fw-bold" type="button"><i class="bi bi-heart fs-5 me-1"></i>2</button>
                                    <button class="btn btn-sm p-0" type="button" aria-label="Más opciones"><i class="bi bi-three-dots fs-5"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        <a href="#" class="btn btn-change px-4">Consulta la opinión de todos los firmantes</a>
                    </div>
                </section>

                <section class="border-top mt-5 pt-5">
                    <h2 class="titulo-seccion mb-4">Actualizaciones de la petición</h2>
                    <div class="d-grid gap-3">
                        <div class="border rounded-3 px-3 py-2">
                            <p class="fw-bold mb-0">¡30.000 firmantes!</p>
                            <p class="small text-secondary mb-0">hace 1 año</p>
                        </div>
                        <div class="border rounded-3 px-3 py-2">
                            <p class="fw-bold mb-0">¡{{ $peticion->user->name }} ha lanzado esta petición!</p>
                            <p class="small text-secondary mb-0">{{ $peticion->created_at?->format('d/m/Y') ?? 'Sin fecha' }}</p>
                        </div>
                    </div>
                </section>

                <section class="mt-5">
                    <h2 class="titulo-seccion mb-4">Compartir esta petición</h2>
                    <div class="row g-4 align-items-start">
                        <div class="col-12 col-md-6">
                            <div class="border rounded-3 p-3">
                                <div class="d-flex gap-3 align-items-center mb-3">
                                    <i class="bi bi-qr-code display-5"></i>
                                    <p class="mb-0">Comparte esta petición en persona o usa el código QR en tu propio material.</p>
                                </div>
                                <a href="#" class="btn btn-change w-100">Descargar código QR</a>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="row row-cols-3 g-3 text-center small">
                                <div class="col"><a href="#" class="compartir"><i class="bi bi-link-45deg"></i>Copiar enlace</a></div>
                                <div class="col"><a href="#" class="compartir"><i class="bi bi-whatsapp"></i>WhatsApp</a></div>
                                <div class="col"><a href="#" class="compartir"><i class="bi bi-facebook"></i>Facebook</a></div>
                                <div class="col"><a href="#" class="compartir"><i class="bi bi-twitter-x"></i>X</a></div>
                                <div class="col"><a href="#" class="compartir"><i class="bi bi-envelope"></i>Email</a></div>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="border-top border-bottom py-3 mt-5 small">Petición creada el {{ $peticion->created_at?->format('d/m/Y') ?? 'Sin fecha' }}</div>
                <nav aria-label="breadcrumb" class="mt-3">
                    <ol class="breadcrumb small mb-2">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-reset">Inicio</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('peticiones.index') }}" class="text-reset">Tema</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('peticiones.index') }}" class="text-reset">{{ $peticion->categoria->nombre }}</a></li>
                    </ol>
                </nav>
                <p class="small">{{ $peticion->titulo }}</p>
            </div>

            <aside class="col-12 col-lg-4" id="firmar">
                <div class="sticky-lg-top columna-firma">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <p class="fs-4 fw-bold mb-0">{{ number_format($peticion->firmantes, 0, ',', '.') }}</p>
                            <p class="small text-secondary">Firmas verificadas</p>

                            <h2 class="h5 fw-bold mb-3">Firma esta petición</h2>
                            @auth
                                <form action="{{ route('peticiones.firmar', $peticion->id) }}" method="POST">
                                    @csrf
                                    <p class="small mb-3">Firmarás como <strong>{{ Auth::user()->name }}</strong></p>
                                    <button type="submit" class="btn btn-firma w-100 mb-3">Firma la petición</button>
                                </form>
                            @endauth

                            @guest
                                <a href="{{ route('login') }}" class="btn btn-firma w-100 mb-3">Entra para firmar</a>
                            @endguest

                            <p class="small text-secondary mb-0">Procesamos tus datos personales de acuerdo con nuestra
                                <a href="#" class="text-reset">Política de privacidad</a> y los <a href="#" class="text-reset">Términos de uso</a>.</p>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0 mt-3 text-center">
                        <div class="card-body">
                            <i class="bi bi-megaphone fs-1 text-warning"></i>
                            <p class="mb-0 mt-2">¡Firma la causa y comparte por qué te importa!</p>
                        </div>
                    </div>
                </div>
            </aside>
        </div>

        <section class="border-top mt-5 pt-5">
            <h2 class="h3 fw-bold mb-4">Peticiones patrocinadas por otros usuarios</h2>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                <div class="col">
                    <article class="card tarjeta-patrocinada h-100">
                        <img src="{{ asset('img/peticion-1.jpg') }}" class="card-img-top" alt="">
                        <div class="card-body d-flex flex-column">
                            <a href="#" class="small text-secondary mb-1">Patrocinada por 412 firmantes</a>
                            <h3 class="h6 fw-bold">Adamuz y Urda, nunca más: compromiso de todos los gobiernos con la seguridad ferroviaria</h3>
                            <p class="firmas mt-auto mb-3"><i class="bi bi-pen"></i> 38.966 firmas</p>
                            <a href="{{ route('peticiones.index') }}" class="btn btn-change w-100">Firma esta petición</a>
                        </div>
                    </article>
                </div>
                <div class="col">
                    <article class="card tarjeta-patrocinada h-100">
                        <img src="{{ asset('img/peticion-2.jpg') }}" class="card-img-top" alt="">
                        <div class="card-body d-flex flex-column">
                            <a href="#" class="small text-secondary mb-1">Patrocinada por 223 firmantes</a>
                            <h3 class="h6 fw-bold">Garantizar acceso a terapia hormonal para menopausia con pauta médica</h3>
                            <p class="firmas mt-auto mb-3"><i class="bi bi-pen"></i> 57.311 firmas</p>
                            <a href="{{ route('peticiones.index') }}" class="btn btn-change w-100">Firma esta petición</a>
                        </div>
                    </article>
                </div>
                <div class="col">
                    <article class="card tarjeta-patrocinada h-100">
                        <img src="{{ asset('img/peticion-3.jpg') }}" class="card-img-top" alt="">
                        <div class="card-body d-flex flex-column">
                            <a href="#" class="small text-secondary mb-1">Patrocinada por 128 firmantes</a>
                            <h3 class="h6 fw-bold">Tengo 94 años y llevo 3 meses ingresada. Pongan TV gratis en todos los hospitales</h3>
                            <p class="firmas mt-auto mb-3"><i class="bi bi-pen"></i> 34.242 firmas</p>
                            <a href="{{ route('peticiones.index') }}" class="btn btn-change w-100">Firma esta petición</a>
                        </div>
                    </article>
                </div>
                <div class="col">
                    <article class="card tarjeta-patrocinada h-100">
                        <img src="{{ asset('img/peticion-4.jpg') }}" class="card-img-top" alt="">
                        <div class="card-body d-flex flex-column">
                            <a href="#" class="small text-secondary mb-1">Patrocinada por 187 firmantes</a>
                            <h3 class="h6 fw-bold">El asesino de mi hijo tenía 17 años. Pido revisar YA la ley del menor para casos graves</h3>
                            <p class="firmas mt-auto mb-3"><i class="bi bi-pen"></i> 66.234 firmas</p>
                            <a href="{{ route('peticiones.index') }}" class="btn btn-change w-100">Firma esta petición</a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="border-top mt-5 pt-5">
            <h2 class="h3 fw-bold mb-4">Victorias</h2>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                <div class="col">
                    <article class="card tarjeta-patrocinada h-100">
                        <div class="position-relative">
                            <img src="{{ asset('img/historia-2.jpg') }}" class="card-img-top" alt="">
                            <span class="badge-victoria">Victoria</span>
                        </div>
                        <div class="card-body">
                            <h3 class="h6 fw-bold mb-0"><a href="{{ route('peticiones.index') }}" class="stretched-link text-reset text-decoration-none">Atención presencial en las oficinas bancarias para personas mayores</a></h3>
                        </div>
                    </article>
                </div>
                <div class="col">
                    <article class="card tarjeta-patrocinada h-100">
                        <div class="position-relative">
                            <img src="{{ asset('img/historia-3.jpg') }}" class="card-img-top" alt="">
                            <span class="badge-victoria">Victoria</span>
                        </div>
                        <div class="card-body">
                            <h3 class="h6 fw-bold mb-0"><a href="{{ route('peticiones.index') }}" class="stretched-link text-reset text-decoration-none">Más psicólogos en los centros de salud del barrio</a></h3>
                        </div>
                    </article>
                </div>
                <div class="col">
                    <article class="card tarjeta-patrocinada h-100">
                        <div class="position-relative">
                            <img src="{{ asset('img/historia-4.jpg') }}" class="card-img-top" alt="">
                            <span class="badge-victoria">Victoria</span>
                        </div>
                        <div class="card-body">
                            <h3 class="h6 fw-bold mb-0"><a href="{{ route('peticiones.index') }}" class="stretched-link text-reset text-decoration-none">Iluminación en el camino peatonal del polígono</a></h3>
                        </div>
                    </article>
                </div>
                <div class="col">
                    <article class="card tarjeta-patrocinada h-100">
                        <div class="position-relative">
                            <img src="{{ asset('img/historia-5.jpg') }}" class="card-img-top" alt="">
                            <span class="badge-victoria">Victoria</span>
                        </div>
                        <div class="card-body">
                            <h3 class="h6 fw-bold mb-0"><a href="{{ route('peticiones.index') }}" class="stretched-link text-reset text-decoration-none">Comedor escolar abierto también en verano</a></h3>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </div>

    <div class="barra-firma d-lg-none fixed-bottom bg-white border-top p-3">
        <a href="#firmar" class="btn btn-firma w-100">Firma esta petición</a>
    </div>
@endsection
