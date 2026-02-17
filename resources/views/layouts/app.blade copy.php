<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>worldwidegames</title>

    <!-- Fonts y Bootstrap -->
    @stack('styles')
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* Navbar general */
        .navbar-nav .nav-link {
            color: #fff !important;
            transition: color 0.3s ease, background-color 0.3s ease;
            padding: 8px 14px;
            font-weight: 500;
        }
        .navbar-nav .nav-link:hover {
            color: #f0f0f0 !important;
            background-color: rgba(255,255,255,0.1);
            border-radius: 5px;
        }

        /* Botón registrar gris viñetado */
        .btn-register {
            background: linear-gradient(145deg, #f2f2f2, #d9d9d9);
            border: 1px solid #ccc;
            color: #000 !important;
            border-radius: 5px;
            padding: 5px 12px;
            box-shadow: 2px 2px 5px rgba(0,0,0,0.1),
                        -2px -2px 5px rgba(255,255,255,0.5);
            transition: all 0.3s ease;
        }
        .btn-register:hover {
            background: linear-gradient(145deg, #e0e0e0, #cfcfcf);
            box-shadow: inset 2px 2px 4px rgba(0,0,0,0.2),
                        inset -2px -2px 4px rgba(255,255,255,0.5);
        }

        /* Navbar toggler */
        .navbar-toggler {
            border: none;
            outline: none;
        }
        .navbar-toggler-icon {
            background-image: none;
        }
        .navbar-toggler i {
            color: white;
            font-size: 1.5rem;
        }

        /* Buscador responsive */
        .search-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
        }
        @media (max-width: 768px) {
            .search-bar {
                flex-direction: column;
                align-items: stretch;
            }
            .search-bar input {
                width: 100% !important;
                margin-bottom: 5px;
            }
        }

        /* Navbar links centrados */
        .navbar-collapse .nav-center {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            text-align: center;
        }

        @media (max-width: 768px) {
            .navbar-collapse .nav-center {
                position: static;
                transform: none;
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
<div id="app">
    <!-- Barra superior buscador -->
    <div class="text-white py-2" style="background-color:#000;">
        <div class="container-fluid search-bar">
            <form method="GET" action="{{ url('/buscar') }}" class="form-inline w-auto d-flex">
                <input class="form-control form-control-sm mr-2" type="search" name="q" placeholder="Buscar productos..." aria-label="Buscar" value="{{ request('q') }}" style="width: 400px;">
                <button class="btn btn-outline-light btn-sm" type="submit">
                    <i class="bi bi-search"></i> Buscar
                </button>
            </form>
        </div>
    </div>

    <!-- Navbar principal -->
    <nav class="navbar navbar-expand-md navbar-dark shadow-sm" style="background-color:#000;">
        <div class="container-fluid d-flex align-items-center position-relative">
            <!-- Logo -->
            <a class="navbar-brand" href="{{ url('/') }}">worldwidegames</a>

            <!-- Botón hamburguesa -->
            <button class="navbar-toggler ml-auto" type="button" data-toggle="collapse" data-target="#navbarContent" 
                    aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list"></i>
            </button>

            <!-- Menú -->
            <div class="collapse navbar-collapse" id="navbarContent">
                <!-- Links centrales -->
                <ul class="navbar-nav nav-center">
                    @php
                        $navPages = \App\Models\Page::where('is_active', true)->orderBy('order')->get();
                    @endphp
                    @foreach ($navPages as $page)
                        <li class="nav-item mx-2 my-1 d-flex align-items-center">
                            <a class="nav-link {{ request()->is($page->slug) ? 'active' : '' }}" 
                               href="{{ $page->custom_url ?: route('page.show', $page->slug) }}" 
                               @if($page->custom_url && Str::startsWith($page->custom_url,'http')) target="_blank" @endif>
                                @if($page->icon)
                                    <i class="bi {{ $page->icon }}"></i>
                                @endif
                                {{ $page->title }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                <!-- Lado derecho -->
                <ul class="navbar-nav ml-auto text-center d-flex align-items-center">
                    <!-- Admin -->
                    <li class="nav-item mx-2">
                        <a class="nav-link" href="{{ route('admin.login') }}">
                            <i class="bi bi-person-gear"></i> {{ __('Admin') }}
                        </a>
                    </li>

                    @guest
                        @if(Route::has('login'))
                        <li class="nav-item mx-2">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="bi bi-person-circle"></i> {{ __('Iniciar sesión') }}
                            </a>
                        </li>
                        @endif
                        @if(Route::has('register'))
                        <li class="nav-item mx-2">
                            <a class="nav-link btn-register" href="{{ route('register') }}">
                                <i class="bi bi-person-plus"></i> {{ __('Registrar') }}
                            </a>
                        </li>
                        @endif
                    @else
                        <!-- Carrito -->
                        <li class="nav-item mx-2 position-relative">
                            @php $count = Auth::user()->carrito?->productos()->sum('cantidad') ?? 0; @endphp
                            <a class="nav-link" href="{{ route('carrito.mostrar') }}">
                                <i class="bi bi-cart3"></i>
                                @if($count>0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $count }}</span>
                                @endif
                            </a>
                        </li>

                        <!-- Usuario -->
                        <li class="nav-item dropdown mx-2">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bi bi-person-badge"></i> {{ Auth::user()->name }}
                            </a>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    {{ __('Cerrar sesión') }}
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                            </div>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenido principal -->
    <main class="py-4">
        @yield('content')
    </main>
</div>

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
</body>
</html>
