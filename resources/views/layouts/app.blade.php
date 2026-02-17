<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'worldwidegames')</title>

  @stack('styles')
  <link rel="dns-prefetch" href="//fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
  <style>

.navbar-brand img {
  height: 80px;       
  max-height: 80px;
  width: auto;
  margin-top:-40px;
}
@media (max-width: 768px) {
  .navbar-brand img {
    height: 50px;       
    max-height: 50px;
    margin-top: -25px;  
  }
}

@media (max-width: 576px) {
  .navbar-brand img {
    height: 40px;       
    max-height: 40px;
    margin-top: -20px;
  }
}
    /* Navbar general */
    .navbar-nav .nav-link { color: #fff !important; transition: 0.3s; padding: 8px 14px; font-weight: 500; }
    .navbar-nav .nav-link:hover { color: #f0f0f0 !important; background-color: rgba(255,255,255,0.1); border-radius: 5px; }

    /* Botón registrar */
    .btn-register { background: linear-gradient(145deg,#f2f2f2,#d9d9d9); border-radius:5px; padding:5px 12px; color:#000; }
    .btn-register:hover { background: linear-gradient(145deg,#e0e0e0,#cfcfcf); }

    /* Navbar toggler */
    .navbar-toggler { border:none; outline:none; }
    .navbar-toggler i { color:white; font-size:1.5rem; }

    /* Buscador */
    .search-bar { display:flex; justify-content:center; align-items:center; flex-wrap:wrap; position:relative; }
    @media(max-width:768px){ .search-bar { flex-direction:column; align-items:stretch; } .search-bar input{width:100% !important;margin-bottom:5px;} }

    /* Dropdown de resultados */
    .search-dropdown {
        position: absolute;
        top: 100%;
        left: 50%;
         transform: translateX(-50%);
        width: 400px;
        background: #fff;
        border: 1px solid #ccc;
        box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        max-height: 250px;
        overflow-y: auto;
        z-index: 9999;
        border-radius: 5px;
        padding: 8px 12px;
        display: none;
    }
    .search-dropdown ul { list-style: none; margin:0; padding:0; }
    .search-dropdown li { padding:4px 0; }
    .search-dropdown li a { text-decoration: none; color:#333; }
    .search-dropdown li a:hover { text-decoration: underline; }

    /* Navbar links centrados */
    .navbar-collapse .nav-center{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);display:flex;flex-wrap:wrap;justify-content:center;text-align:center;}
    @media(max-width:768px){ .navbar-collapse .nav-center{position:static;transform:none;flex-direction:column;} }
  </style>
</head>
<body>
<div id="app">
  <!-- HEADER -->
  <header class="fixed-top">
    <!-- Barra buscador -->
    <div class="text-white py-2" style="background-color:#000;">
      <div class="container-fluid search-bar">
        <form method="GET" action="{{ url()->current() }}" class="form-inline w-auto d-flex">
          <input id="search-input" class="form-control form-control-sm mr-2" type="search" name="q" placeholder="Buscar productos..." aria-label="Buscar" value="{{ request('q') }}" style="width:400px;">
          <button class="btn btn-outline-light btn-sm" type="submit"><i class="bi bi-search"></i> Buscar</button>
        </form>

        @php
            use App\Models\Producto;
            use App\Models\Page;

            $query = request('q');
            $productos = collect();
            $paginas = collect();

            if($query){
                $productos = Producto::where('nombre','LIKE',"%{$query}%")
                                     ->orWhere('descripcion','LIKE',"%{$query}%")
                                     ->get();

                $paginas = Page::where('title','LIKE',"%{$query}%")
                               ->orWhere('content','LIKE',"%{$query}%")
                               ->get();
            }
        @endphp

        @if($query && ($productos->count() || $paginas->count()))
        <div class="search-dropdown">
            <ul>
                @foreach($productos as $p)
                    <li>➡ < <a href="{{ route('productos.show', $p->id) }}">{{ $p->nombre }}</a>
</li>
                @endforeach

                @foreach($paginas as $page)
                    <li>• <a href="{{ $page->custom_url ?: route('page.show', $page->slug) }}">{{ $page->title }}</a></li>
                @endforeach
            </ul>
        </div>
        @endif
      </div>
    </div>

    <!-- Navbar principal -->
    <nav class="navbar navbar-expand-md navbar-dark shadow-sm" style="background-color:#000;">
      <div class="container-fluid d-flex align-items-center position-relative">
        <a class="navbar-brand" href="{{ url('/') }}"><img src="{{ asset('images/logo.png') }}" ></a>
        <button class="navbar-toggler ml-auto" type="button" data-toggle="collapse" data-target="#navbarContent">
          <i class="bi bi-list"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
          <ul class="navbar-nav nav-center">
            @php $navPages = \App\Models\Page::where('is_active', true)->orderBy('order')->get(); @endphp
            @foreach ($navPages as $page)
              <li class="nav-item mx-2 my-1 d-flex align-items-center">
                <a class="nav-link {{ request()->is($page->slug) ? 'active' : '' }}" 
                   href="{{ $page->custom_url ?: route('page.show', $page->slug) }}" 
                   @if($page->custom_url && Str::startsWith($page->custom_url,'http')) target="_blank" @endif>
                  @if($page->icon) <i class="bi {{ $page->icon }}"></i> @endif
                  {{ $page->title }}
                </a>
              </li>
            @endforeach
          </ul>

          <ul class="navbar-nav ml-auto text-center d-flex align-items-center">
   
    
            @guest
              @if(Route::has('login'))
                <li class="nav-item mx-2"><a class="nav-link" href="{{ route('login') }}"><i class="bi bi-person-circle"></i> Iniciar sesión</a></li>
              @endif
              @if(Route::has('register'))
                <li class="nav-item mx-2"><a class="nav-link btn-register" href="{{ route('register') }}"><i class="bi bi-person-plus"></i> Registrarse</a></li>
              @endif
            @else
              <li class="nav-item mx-2 position-relative">
                @php $count = Auth::user()->carrito?->productos()->sum('cantidad') ?? 0; @endphp
                <a class="nav-link" href="{{ route('carrito.mostrar') }}"><i class="bi bi-cart3"></i>
                  @if($count>0)<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $count }}</span>@endif
                </a>
              </li>
              @auth
    @if(auth()->user()->isAdmin())
        <li class="nav-item mx-2">
            <a class="nav-link btn btn-outline-warning" href="{{ route('pedido.index') }}">
                <i class="bi bi-shield-lock"></i> Administración
            </a>
        </li>
    @endif
@endauth

              <li class="nav-item dropdown mx-2">
                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown"><i class="bi bi-person-badge"></i> {{ Auth::user()->name }}</a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                  <a class="dropdown-item" href="{{ route('logout') }}"
                     onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Cerrar sesión</a>
                  <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                </div>
              </li>
            @endguest
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <!-- CONTENIDO PRINCIPAL -->
  <main class="py-4" style="margin-top:79px;">
    @yield('content')
  </main>
</div>

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>

<script>
    // Mostrar dropdown si hay resultados
    document.addEventListener('DOMContentLoaded', function(){
        const input = document.getElementById('search-input');
        const dropdown = document.querySelector('.search-dropdown');
        if(input && dropdown){
            if(dropdown.querySelectorAll('li').length > 0){
                dropdown.style.display = 'block';
            }

            document.addEventListener('click', function(e){
                if(!input.contains(e.target) && !dropdown.contains(e.target)){
                    dropdown.style.display = 'none';
                }
            });
        }
    });
</script>

</body>
</html>
