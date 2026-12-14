@extends('layouts.public')

@section('content')

    <section class="text-center pt-5 pb-4">
        <div class="container">
            <h1 class="listado-titulo mb-2">Descubre tu próxima causa</h1>
            <p class="fs-5 text-secondary mb-4">Explora millones de peticiones y encuentra las que te interesan</p>

            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-8">
                    <form class="d-flex align-items-center gap-2 gap-md-4" action="{{ route('peticiones.index') }}" method="get" role="search">
                        <div class="input-group buscador flex-grow-1">
                            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                            <input type="search" name="q" class="form-control" placeholder="Buscar peticiones" aria-label="Buscar peticiones">
                        </div>
                        <button type="submit" class="btn fw-bold px-2">Buscar</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="py-4">
        <div class="container">
            <h2 class="h5 fw-bold mb-3">Explorar</h2>
            <div class="row row-cols-1 row-cols-md-3 g-3 g-lg-4">
                <div class="col">
                    <a href="#" class="card tarjeta-explorar h-100 text-center text-reset text-decoration-none">
                        <div class="card-body py-4">
                            <i class="bi bi-geo-alt icono-explorar"></i>
                            <p class="fw-bold mb-0 mt-2">Cerca de ti</p>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <a href="#" class="card tarjeta-explorar h-100 text-center text-reset text-decoration-none">
                        <div class="card-body py-4">
                            <i class="bi bi-graph-up-arrow icono-explorar"></i>
                            <p class="fw-bold mb-0 mt-2">Populares</p>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <a href="#" class="card tarjeta-explorar h-100 text-center text-reset text-decoration-none">
                        <div class="card-body py-4">
                            <i class="bi bi-flag icono-explorar"></i>
                            <p class="fw-bold mb-0 mt-2">Victorias</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-4">
        <div class="container">
            <h2 class="h5 fw-bold mb-3">Temas</h2>
            <div class="d-flex flex-wrap gap-2">
                <a href="#" class="btn chip-tema">Política y Gobierno</a>
                <a href="#" class="btn chip-tema">Políticas Públicas</a>
                <a href="#" class="btn chip-tema">Gobierno Local</a>
                <a href="#" class="btn chip-tema">Medioambiente</a>
                <a href="#" class="btn chip-tema">Bienestar y Salud</a>
                <a href="#" class="btn chip-tema">Negocios y Economía</a>
                <a href="#" class="btn chip-tema">Educación</a>
                <a href="#" class="btn chip-tema">Justicia Penal</a>
                <a href="#" class="btn chip-tema">Conservación y Derechos de los Animales</a>
                <a href="#" class="btn chip-tema">Bienestar de Familias y Niños</a>
                <a href="#" class="btn chip-tema">Gobierno Nacional</a>
                <a href="#" class="btn chip-tema">Entretenimiento y Medios</a>
                <a href="#" class="btn chip-tema">Bienestar de los Animales</a>
                <a href="#" class="btn chip-tema">Derechos de los Animales</a>
                <a href="#" class="btn chip-tema">Justicia Económica</a>
                <a href="#" class="btn chip-tema">Salud Pública</a>
                <a href="#" class="btn chip-tema">Biodiversidad de la Fauna</a>
                <a href="#" class="btn chip-tema">Corrupción</a>
                <a href="#" class="btn chip-tema">Discapacidad</a>
                <a href="#" class="btn chip-tema">Deportes</a>
                <a href="#" class="btn chip-tema">Tecnología</a>
                <a href="#" class="btn chip-tema">Derechos de los Niños</a>
                <a href="#" class="btn chip-tema">Conservación de la Fauna</a>
                <a href="#" class="btn chip-tema">Acceso a Atención Médica</a>
                <a href="#" class="btn chip-tema">Gobierno Regional</a>
                <a href="#" class="btn chip-tema">Cuestiones Estudiantiles</a>
                <a href="#" class="btn chip-tema">Derechos de las Mujeres</a>
                <a href="#" class="btn chip-tema">Prevención de Delitos</a>
                <a href="#" class="btn chip-tema">Contaminación del Agua</a>
                <a href="#" class="btn chip-tema">Deforestación</a>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <h2 class="h3 fw-bold mb-4">Peticiones</h2>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                @forelse ($peticiones as $peticion)
                    <div class="col">
                        <article class="card tarjeta-patrocinada h-100">
                            @if ($peticion->files->first())
                                <img src="{{ asset('storage/' . $peticion->files->first()->file_path) }}" class="card-img-top" alt="">
                            @else
                                <div class="card-img-top ratio ratio-16x9 bg-light"></div>
                            @endif
                            <div class="card-body d-flex flex-column">
                                <span class="small text-secondary mb-1">{{ $peticion->categoria->nombre }}</span>
                                <h3 class="h6 fw-bold">{{ $peticion->titulo }}</h3>
                                <p class="firmas mt-auto mb-3"><i class="bi bi-pen"></i> {{ number_format($peticion->firmantes, 0, ',', '.') }} firmas</p>
                                <a href="{{ route('peticiones.show', $peticion->id) }}" class="btn btn-change w-100">Firma esta petición</a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12"><p class="text-secondary">Todavía no hay peticiones.</p></div>
                @endforelse
            </div>

            <div class="mt-4">
                {!! $peticiones->links() !!}
            </div>
        </div>
    </section>
@endsection
