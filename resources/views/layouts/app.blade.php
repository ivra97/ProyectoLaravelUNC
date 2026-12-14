<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SiMEP')</title>
    <link rel="icon" href="{{ asset('images/fevicon.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/simep.css') }}">
</head>
<body class="main-layout">
    <header class="header">
        <div class="container">
            <div class="row d_flex align-items-center">
                <div class="col-md-3 col-sm-4 logo_section">
                    <a class="logo" href="{{ session()->has('usuario_id') ? route('dashboard') : route('login') }}">
                        <img src="{{ asset('images/simep2.png') }}" alt="SiMEP">
                    </a>
                </div>
                <div class="col-md-9 col-sm-8">
                    <nav class="navigation navbar navbar-expand-md navbar-dark justify-content-end">
                        <ul class="navbar-nav">
                            @if (session()->has('usuario_id'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('dashboard') }}">Proyectos</a>
                                </li>
                                <li class="nav-item">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="nav-link nav-logout" type="submit">Salir</button>
                                    </form>
                                </li>
                            @else
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">Ingresar</a>
                                </li>
                            @endif
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <main class="app-main">
        @yield('content')
    </main>

    <footer class="footer">
        <div class="copyright">
            <div class="container">
                <p>© SiMEP · Área de Procesamiento de Datos · FCA - UNC</p>
            </div>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
