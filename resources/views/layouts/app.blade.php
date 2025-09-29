<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>E-comerce</title>

    <!-- Fonts -->
    @stack('styles')

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div id="app">
        <!-- 🔝 Barra superior con buscador -->
        <div class="text-white py-2" style="background-color:#000;">
            <div class="container">
                <form method="GET" action="{{ url('/buscar') }}" class="form-inline w-100">
                    <input
                        class="form-control form-control-sm mr-2 flex-fill"
                        type="search"
                        name="q"
                        placeholder="Buscar productos..."
                        aria-label="Buscar"
                        value="{{ request('q') }}"
                    >
                    <button class="btn btn-outline-light btn-sm" type="submit">
                        <i class="bi bi-search"></i> Buscar
                    </button>
                </form>
            </div>
        </div>

        <!-- 🔻 Navbar principal -->
        <nav class="navbar navbar-expand-md navbar-dark shadow-sm" style="background-color:#000;">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    E-comerce
                </a>

                <!-- Toggler -->
                <button class="navbar-toggler" type="button"
                        data-toggle="collapse" data-target="#navbarSupportedContent"
                        aria-controls="navbarSupportedContent" aria-expanded="false"
                        aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">

                    <!-- Menú dinámico desde BD -->
                    @php
                        use Illuminate\Support\Str;
                        $navPages = \App\Models\Page::where('is_active', true)->orderBy('order')->get();
                    @endphp

                    <ul class="navbar-nav mr-auto">
                        @foreach ($navPages as $page)
                            <li class="nav-item">
                                <a 
                                    class="nav-link {{ request()->is($page->slug) ? 'active' : '' }}" 
                                    href="{{ $page->custom_url ?: route('page.show', $page->slug) }}"
                                    @if ($page->custom_url && Str::startsWith($page->custom_url, 'http'))
                                        target="_blank"
                                    @endif
                                >
                                    @if ($page->icon)
                                        <i class="bi {{ $page->icon }}"></i>
                                    @endif
                                    {{ $page->title }}
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <!-- Lado derecho -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Link Admin -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.login') }}">{{ __('admin') }}</a>
                        </li>

                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Iniciar sesión') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Registrar') }}</a>
                                </li>
                            @endif
                        @else
                            <!-- Carrito -->
<li class="nav-item">
    @php 
        $count = Auth::user()->carrito?->productos()->sum('cantidad') ?? 0; 
    @endphp
    <a class="nav-link position-relative" href="{{ route('carrito.mostrar') }}">
        <i class="bi bi-cart3"></i> {{-- Ícono carrito --}}
        @if($count > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ $count }}
            </span>
        @endif
    </a>
</li>

                            <!-- Usuario -->
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                   data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        {{ __('Cerrar sesión') }}
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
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
    
    <!-- Scripts Bootstrap 4 -->
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
</body>
</html>
