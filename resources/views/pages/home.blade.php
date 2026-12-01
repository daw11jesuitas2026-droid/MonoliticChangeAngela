@extends('layouts.public')

@section('content')
    <section class="text-center pt-5 pb-4">
        <div class="container">
            <h1 class="hero-titulo mb-2">El cambio <br class="d-none d-sm-inline">comienza aquí<span class="text-change">.</span></h1>
            <p class="mb-4 mb-md-5">Te ayudaremos a lograr el cambio que quieres ver.</p>

            <div class="row justify-content-center">
                <div class="col-12 col-md-9 col-lg-6">
                    <form action="{{ route('peticiones.create') }}" method="get">
                        <label for="inicio" class="form-label fw-bold">Iniciar una petición para…</label>
                        <div class="caja-inicio position-relative text-start">
                <textarea id="inicio" name="titulo" class="form-control border-0" rows="2"
                          placeholder="Es muy difícil moverse en silla de ruedas por Toledo"></textarea>
                            <button type="submit" class="btn btn-link text-reset position-absolute bottom-0 end-0 m-1" aria-label="Continuar">
                                <i class="bi bi-arrow-right fs-5"></i>
                            </button>
                        </div>
                    </form>
                    <a href="{{ route('peticiones.create') }}" class="d-inline-block mt-3 small text-reset">
                        Ya tengo el borrador de mi petición <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-4">
        <div class="container">
            <h2 class="h5 fw-bold text-center mb-4">Conoce a personas reales que están transformando sus comunidades.</h2>
            <div class="row flex-nowrap flex-lg-wrap overflow-auto g-3 pb-2 historias">
                <div class="col-5 col-sm-4 col-md-3 col-lg">
                    <a href="{{ route('peticiones.index') }}" class="historia d-block text-center text-reset text-decoration-none">
                        <img src="{{ asset('img/historia-1.jpg') }}" class="rounded-circle w-100" alt="">
                        <div class="historia-badge">Trending!<br><span class="small">204.523 firmas</span></div>
                    </a>
                </div>
                <div class="col-5 col-sm-4 col-md-3 col-lg">
                    <a href="{{ route('peticiones.index') }}" class="historia d-block text-center text-reset text-decoration-none">
                        <img src="{{ asset('img/historia-2.jpg') }}" class="rounded-circle w-100" alt="">
                        <div class="historia-badge">Victory!<br><span class="small">157.903 firmas</span></div>
                    </a>
                </div>
                <div class="col-5 col-sm-4 col-md-3 col-lg">
                    <a href="{{ route('peticiones.index') }}" class="historia d-block text-center text-reset text-decoration-none">
                        <img src="{{ asset('img/historia-3.jpg') }}" class="rounded-circle w-100" alt="">
                        <div class="historia-badge">Victory!<br><span class="small">96.222 firmas</span></div>
                    </a>
                </div>
                <div class="col-5 col-sm-4 col-md-3 col-lg">
                    <a href="{{ route('peticiones.index') }}" class="historia d-block text-center text-reset text-decoration-none">
                        <img src="{{ asset('img/historia-4.jpg') }}" class="rounded-circle w-100" alt="">
                        <div class="historia-badge">Trending!<br><span class="small">67.342 firmas</span></div>
                    </a>
                </div>
                <div class="col-5 col-sm-4 col-md-3 col-lg">
                    <a href="{{ route('peticiones.index') }}" class="historia d-block text-center text-reset text-decoration-none">
                        <img src="{{ asset('img/historia-5.jpg') }}" class="rounded-circle w-100" alt="">
                        <div class="historia-badge">Trending!<br><span class="small">100.898 firmas</span></div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <h2 class="h3 fw-bold text-center mb-4 mb-md-5">Usar la plataforma de peticiones n.º 1 es fácil</h2>
            <ol class="row list-unstyled text-center g-4 mb-5">
                <li class="col-12 col-md-4 paso">
                    <span class="paso-num">1</span>
                    <h3 class="h6 fw-bold mt-3 mb-1">Crea una petición en dos minutos</h3>
                    <p class="small text-secondary mb-0">Más de 2.000 nuevas cada día</p>
                </li>
                <li class="col-12 col-md-4 paso">
                    <span class="paso-num">2</span>
                    <h3 class="h6 fw-bold mt-3 mb-1">Consigue apoyo gracias a nuestra gran comunidad</h3>
                    <p class="small text-secondary mb-0">Más de 500.000 firmas diarias</p>
                </li>
                <li class="col-12 col-md-4 paso">
                    <span class="paso-num">3</span>
                    <h3 class="h6 fw-bold mt-3 mb-1">Llega hasta los responsables gracias a nuestra red</h3>
                    <p class="small text-secondary mb-0">Más de 1.000 notificados a diario</p>
                </li>
            </ol>

            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-5">
                    <div class="accordion" id="guias">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold small" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#guias-cuerpo" aria-expanded="false" aria-controls="guias-cuerpo">
                                    Lee nuestros consejos y guías sobre cómo crear una petición
                                </button>
                            </h3>
                            <div id="guias-cuerpo" class="accordion-collapse collapse" data-bs-parent="#guias">
                                <div class="accordion-body">
                                    <ul class="list-unstyled d-grid gap-2 mb-0 small">
                                        <li><a href="{{ route('peticiones.create') }}" class="text-reset">Crea tu petición</a></li>
                                        <li><a href="#" class="text-reset">Reúne firmas</a></li>
                                        <li><a href="#" class="text-reset">Contacta a los medios</a></li>
                                        <li><a href="#" class="text-reset">Involucra al destinatario de la petición</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-3">
                <div>
                    <h2 class="titulo-seccion mb-2">Apoya causas que te importan</h2>
                    <p class="mb-0">Encuentra peticiones que afecten a tu comunidad.</p>
                </div>
                <a href="{{ route('peticiones.index') }}" class="btn btn-change align-self-start d-none d-md-inline-block">Ver todos los temas</a>
            </div>

            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="{{ route('peticiones.index') }}" class="btn btn-change btn-sm">Sanidad <i class="bi bi-arrow-right"></i></a>
                <a href="{{ route('peticiones.index') }}" class="btn btn-change btn-sm">Animales <i class="bi bi-arrow-right"></i></a>
                <a href="{{ route('peticiones.index') }}" class="btn btn-change btn-sm">Medio Ambiente <i class="bi bi-arrow-right"></i></a>
                <a href="{{ route('peticiones.index') }}" class="btn btn-change btn-sm">Educación <i class="bi bi-arrow-right"></i></a>
                <a href="{{ route('peticiones.index') }}" class="btn btn-change btn-sm">Justicia Económica <i class="bi bi-arrow-right"></i></a>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                <div class="col">
                    <article class="card tarjeta-peticion h-100 border-0">
                        <img src="{{ asset('img/peticion-1.jpg') }}" class="card-img-top" alt="Adamuz y Urda, nunca más: compromiso de todos los gobiernos con la seguridad ferroviaria">
                        <div class="card-body px-0">
                            <h3 class="card-title h6 fw-bold">
                                <a href="{{ route('peticiones.index') }}" class="stretched-link text-reset text-decoration-none">Adamuz y Urda, nunca más: compromiso de todos los gobiernos con la seguridad ferroviaria</a>
                            </h3>
                            <p class="small text-secondary mb-0">57.311 firmas</p>
                        </div>
                    </article>
                </div>
                <div class="col">
                    <article class="card tarjeta-peticion h-100 border-0">
                        <img src="{{ asset('img/peticion-2.jpg') }}" class="card-img-top" alt="Garantizar acceso a terapia hormonal para menopausia con pauta médica">
                        <div class="card-body px-0">
                            <h3 class="card-title h6 fw-bold">
                                <a href="{{ route('peticiones.index') }}" class="stretched-link text-reset text-decoration-none">Garantizar acceso a terapia hormonal para menopausia con pauta médica</a>
                            </h3>
                            <p class="small text-secondary mb-0">34.242 firmas</p>
                        </div>
                    </article>
                </div>
                <div class="col">
                    <article class="card tarjeta-peticion h-100 border-0">
                        <img src="{{ asset('img/peticion-3.jpg') }}" class="card-img-top" alt="Tengo 94 años y llevo 3 meses ingresada. Pongan TV gratis en todos los hospitales">
                        <div class="card-body px-0">
                            <h3 class="card-title h6 fw-bold">
                                <a href="{{ route('peticiones.index') }}" class="stretched-link text-reset text-decoration-none">Tengo 94 años y llevo 3 meses ingresada. Pongan TV gratis en todos los hospitales</a>
                            </h3>
                            <p class="small text-secondary mb-0">66.234 firmas</p>
                        </div>
                    </article>
                </div>
                <div class="col">
                    <article class="card tarjeta-peticion h-100 border-0">
                        <img src="{{ asset('img/peticion-4.jpg') }}" class="card-img-top" alt="El asesino de mi hijo tenía 17 años. Pido revisar YA la ley del menor para casos graves">
                        <div class="card-body px-0">
                            <h3 class="card-title h6 fw-bold">
                                <a href="{{ route('peticiones.index') }}" class="stretched-link text-reset text-decoration-none">El asesino de mi hijo tenía 17 años. Pido revisar YA la ley del menor para casos graves</a>
                            </h3>
                            <p class="small text-secondary mb-0">100.898 firmas</p>
                        </div>
                    </article>
                </div>
            </div>

            <a href="{{ route('peticiones.index') }}" class="btn btn-change w-100 mt-4 d-md-none">Ver todos los temas</a>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-12 col-lg-6">
                    <div class="mx-lg-5">
                        <h2 class="titulo-seccion mb-3">Impulsado por <br>personas, no beneficios</h2>
                        <p>Independiente y propiedad de una organización sin ánimo de lucro.
                            Financiada íntegramente por sus miembros en 196 países: sin anuncios,
                            accionistas ni intereses particulares.</p>
                        <a href="#" class="btn btn-change mt-2">Contribuir</a>
                    </div>
                </div>
                <div class="col-12 col-lg-6 text-center">
                    <img src="{{ asset('img/ilustracion.png') }}" class="img-fluid" alt="Grupo de tres personas con los brazos alrededor unas de otras, bajo una bandera con el logotipo de Change.org.">
                </div>
            </div>
        </div>
    </section>
@endsection
