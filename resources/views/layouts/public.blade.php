<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Change.org</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&display=swap" rel="stylesheet">
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
</head>
<body class="@yield('body_class')">

<header class="border-bottom">
    <nav class="navbar navbar-expand-lg bg-white py-2">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('img/logo.svg') }}" alt="Change.org, inicio" width="142" height="28" class="w-auto">
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                    aria-controls="menu" aria-expanded="false" aria-label="Abrir menú">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav mx-lg-auto gap-lg-3">
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('peticiones.mine') }}">Mis peticiones</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('peticiones.peticionesfirmadas') }}">Mis firmas</a></li>
                    @endauth
                    <li class="nav-item"><a class="nav-link" href="#">Programa de socios/as</a></li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('peticiones.index') }}"><i class="bi bi-search me-1"></i>Buscar</a>
                    </li>
                </ul>

                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2 gap-lg-3 py-3 py-lg-0">
                    @auth
                        @if (Auth::user()->role == 2)
                            <a class="btn btn-dark fw-bold" href="{{ route('admin.peticiones.index') }}">
                                <i class="bi bi-speedometer2 me-1"></i>Panel admin
                            </a>
                        @endif
                    @endauth

                    <a class="btn btn-change" href="{{ route('peticiones.create') }}">Inicia una petición</a>

                    @guest
                        <a class="nav-link fw-bold" href="{{ route('login') }}">Entrar</a>
                        <a class="nav-link fw-bold" href="{{ route('register') }}">Registrarse</a>
                    @endguest

                    @auth
                        <div class="dropdown">
                            <a class="nav-link fw-bold dropdown-toggle" href="#" role="button"
                               data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-lg-end">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Salir</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>

<main>
    @if (session('error'))
        <div class="container mt-3"><div class="alert alert-danger">{{ session('error') }}</div></div>
    @endif
    @if (session('success'))
        <div class="container mt-3"><div class="alert alert-success">{{ session('success') }}</div></div>
    @endif

    @yield('content')
</main>

<footer class="border-top pt-5 pb-4 mt-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-md-4 col-lg">
                <h2 class="h6 fw-bold">Participa</h2>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="{{ route('peticiones.create') }}">Inicia una petición</a></li>
                    <li><a href="{{ route('peticiones.index') }}">Busca por tema</a></li>
                    <li><a href="{{ route('peticiones.index') }}">Busca peticiones</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4 col-lg">
                <h2 class="h6 fw-bold">Aprende</h2>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="#">Guías para peticiones</a></li>
                    <li><a href="{{ route('peticiones.create') }}">Crea tu petición</a></li>
                    <li><a href="#">Reúne firmas</a></li>
                    <li><a href="#">Contacta a los medios</a></li>
                    <li><a href="#">Involucra al destinatario de la petición</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4 col-lg">
                <h2 class="h6 fw-bold">Sobre nosotros</h2>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="#">Quiénes somos</a></li>
                    <li><a href="#">Visión</a></li>
                    <li><a href="#">Equipo</a></li>
                    <li><a href="#">Empleo</a></li>
                    <li><a href="#">Prensa</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4 col-lg">
                <h2 class="h6 fw-bold">Ayuda y aspectos legales</h2>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="#">Centro de ayuda</a></li>
                    <li><a href="#">Normas de la comunidad</a></li>
                    <li><a href="#">Política de privacidad</a></li>
                    <li><a href="#">Términos de uso</a></li>
                    <li><a href="#">Política de cookies</a></li>
                    <li><a href="#">Administra cookies</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4 col-lg">
                <h2 class="h6 fw-bold">Síguenos</h2>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="#">Instagram</a></li>
                    <li><a href="#">X</a></li>
                    <li><a href="#">Facebook</a></li>
                    <li><a href="#">TikTok</a></li>
                </ul>
            </div>
        </div>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mt-4 small">
            <div>
                <p class="mb-1">© 2026 · Réplica con fines educativos</p>
                <p class="mb-0 text-secondary">Esta web está protegida por reCAPTCHA y por Google Política de privacidad y Normas de uso.</p>
            </div>
            <select class="form-select form-select-sm w-auto" aria-label="Idioma">
                <option selected>Español (España)</option>
                <option>English (United States)</option>
            </select>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
