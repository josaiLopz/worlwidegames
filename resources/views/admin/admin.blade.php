<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
@stack('styles')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'E-commerce')</title>

    <!-- Fuentes y CSS -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css"
          integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* Layout base: sidebar fijo + contenido */
        body { min-height: 100vh; }
        .app-shell { display: flex; min-height: 100vh; }
        .sidebar {
            width: 260px; flex: 0 0 260px; background: #0f172a; color: #e2e8f0;
        }
        .sidebar .nav-link, .sidebar .btn-link { color: #e2e8f0; }
        .sidebar .nav-link.active { background: rgba(255,255,255,.08); border-radius: .25rem; }
        .sidebar .nav-link:hover, .sidebar .btn-link:hover { color: #fff; }
        .sidebar .section-label { font-size: .75rem; text-transform: uppercase; letter-spacing: .08em; opacity: .7; }
        .content { flex: 1 1 auto; min-width: 0; }
        .topbar { position: sticky; top: 0; z-index: 1030; }
        .page { padding: 1rem; }
        @media (max-width: 991.98px) { /* lg breakpoint */
            .sidebar { position: fixed; top: 56px; bottom: 0; left: -260px; transition: left .2s ease; }
            .sidebar.open { left: 0; }
            .content { padding-top: 56px; }
        }
        .sidebar-footer { border-top: 1px solid rgba(255,255,255,.1); }
    </style>
</head>
<body>
<div id="app" class="app-shell">
    <!-- Sidebar -->
    <nav id="appSidebar" class="sidebar d-flex flex-column">
        <div class="p-3 d-flex align-items-center">
            <i class="bi bi-shop-window mr-2"></i>
            <a href="{{ url('/') }}" class="text-light text-decoration-none">
                <strong>{{ config('app.name', 'Laravel') }}</strong>
            </a>
        </div>

        <div class="px-3 mb-2">
            <div class="input-group input-group-sm">
                <div class="input-group-prepend"><span class="input-group-text"><i class="bi bi-search"></i></span></div>
                <input type="search" class="form-control" placeholder="Buscar…" aria-label="Buscar">
            </div>
        </div>

        <div class="px-3"><span class="section-label">General</span></div>
        <ul class="nav flex-column px-2 mb-3">
            <li class="nav-item">
                <a href="{{ route('admin.pedido.dashboard') }}" class="nav-link text-left">
                    <i class="bi bi-speedometer2 mr-2"></i> Panel
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('pedido.index') }}" class="nav-link text-left">
                    <i class="bi bi-bag-check mr-2"></i> Pedidos
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('producto.index') }}" class="nav-link text-left">
                    <i class="bi bi-box-seam mr-2"></i> Productos
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('cliente.index') }}" class="nav-link text-left">
                    <i class="bi bi-people mr-2"></i> Clientes
                </a>
            </li>
        </ul>

        <div class="px-3"><span class="section-label">Catálogo</span></div>
        <ul class="nav flex-column px-2 mb-3">
        <li class="nav-item">
    <a href="{{ route('categoria.index') }}" class="nav-link text-left">
        <i class="bi bi-collection mr-2"></i> Categorías
    </a>
</li>            <li class="nav-item"><a href="{{ route('inventario.index') }}" class="nav-link text-left">
        <i class="bi bi-collection mr-2"></i> Inventario
    </a></li>
          
        </ul>

        <div class="px-3"><span class="section-label">Gestor de Sitio</span></div>
        <ul class="nav flex-column px-2 mb-3">
            <li class="nav-item"><button type="button" class="btn btn-link nav-link text-left" data-section="envios"><i class="bi bi-truck mr-2"></i> Envíos</button></li>
            <li class="nav-item"><button type="button" class="btn btn-link nav-link text-left" data-section="pagos"><i class="bi bi-credit-card mr-2"></i> Pagos</button></li>
            <li class="nav-item"><button type="button" class="btn btn-link nav-link text-left" data-section="promos"><i class="bi bi-megaphone mr-2"></i> Promociones</button></li>
            <li class="nav-item"><button type="button" class="btn btn-link nav-link text-left" data-section="reportes"><i class="bi bi-graph-up mr-2"></i> Reportes</button></li>
        </ul>

        <div class="mt-auto sidebar-footer p-3">
            <div class="small text-muted mb-1">Ajustes</div>
            <div class="btn-group btn-group-sm d-flex" role="group">
                <button type="button" class="btn btn-outline-light flex-fill" data-section="perfil"><i class="bi bi-person"></i></button>
                <button type="button" class="btn btn-outline-light flex-fill" data-section="preferencias"><i class="bi bi-sliders"></i></button>
                <button type="button" class="btn btn-outline-light flex-fill" data-section="soporte"><i class="bi bi-life-preserver"></i></button>
            </div>
        </div>
    </nav>

    <!-- Contenido principal -->
    <div class="content d-flex flex-column w-100">
        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white border-bottom shadow-sm topbar">
            <button class="btn btn-outline-secondary d-lg-none" id="sidebarToggle" aria-label="Abrir menú">
                <i class="bi bi-list"></i>
            </button>

            <ol class="breadcrumb mb-0 ml-3 d-none d-md-flex">
                <li class="breadcrumb-item">Inicio</li>
                <li class="breadcrumb-item active" aria-current="page">@yield('breadcrumb', 'Panel')</li>
            </ol>

            <form class="form-inline ml-auto d-none d-md-flex">
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend"><span class="input-group-text"><i class="bi bi-search"></i></span></div>
                    <input type="search" class="form-control" placeholder="Buscar en la página…">
                </div>
            </form>

            <ul class="navbar-nav ml-3 align-items-center">
            <li class="nav-item mr-2 dropdown">
    <button id="notifBtn" type="button" class="btn btn-link nav-link position-relative dropdown-toggle" 
            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Notificaciones">
        <i class="bi bi-bell"></i>
        <span id="notifBadge" class="badge badge-danger position-absolute d-none" 
              style="top:0; right:0;">0</span>
    </button>

    <!-- (Opcional) menú simple al abrir la campana -->
    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="notifBtn" id="notifMenu">
        <span class="dropdown-item-text small text-muted" id="notifText">Sin novedades</span>
        <div class="dropdown-divider"></div>
        <a class="dropdown-item" href="{{ route('pedido.index') }}">
            Ver pedidos
        </a>
    </div>
</li>
                @guest
    <li class="nav-item">
        <!-- <a class="nav-link" href="{{ route('admin.login') }}">Inicio de sesión</a> -->
        <a class="nav-link" href="{{ route('login') }}">Inicio de sesión</a>
    </li>
@else
    <li class="nav-item d-flex align-items-center">
        <!-- Nombre del usuario -->
        <span class="nav-link mb-0">
            <i class="bi bi-person-circle mr-1"></i> {{ Auth::user()->name }}
        </span>

        <!-- Icono de cerrar sesión -->
        <a href="{{ route('logout') }}" class="nav-link mb-0 ml-2" 
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
           title="Cerrar sesión">
            <i class="bi bi-box-arrow-right text-danger"></i>
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
    </li>
@endguest
            </ul>
        </nav>

        <!-- Área de mensajes de error y contenido -->
        <main class="page">
            @if (isset($errors) && $errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>

        <footer class="mt-auto py-3 border-top bg-white text-muted small">
            <div class="container-fluid d-flex justify-content-between">
                <span>© {{ date('Y') }} {{ config('app.name', 'Laravel') }}</span>
                <span>Versión <code>v0.1.0</code></span>
            </div>
        </footer>
    </div>
</div>

<!-- <script src="https://code.jquery.com/jquery-3.4.1.min.js"
        integrity="sha384-CSXorXvZcTka6tW5xFfRgfF0O3H7lXf6NH9e0hVQ1l5w8Zp1H5Vt4W83r0pL9dXr" crossorigin="anonymous"></script> -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"
        integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"
        integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
<script>
    (function(){
        var sidebar = document.getElementById('appSidebar');
        var toggle = document.getElementById('sidebarToggle');
        if (toggle) {
            toggle.addEventListener('click', function(){
                sidebar.classList.toggle('open');
            });
        }

        document.querySelectorAll('.sidebar .nav-link').forEach(function(btn){
            btn.addEventListener('click', function(){
                document.querySelectorAll('.sidebar .nav-link').forEach(function(b){ b.classList.remove('active'); });
                this.classList.add('active');
            });
        });
    })();
    $('#logout-form button[type="submit"]').on('click', function(){
    $(this).closest('.dropdown-menu').removeClass('show');
});
$(function () {
  // --- Config global AJAX ---
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
      'Accept': 'application/json'
    }
    // jQuery envía cookies de sesión por ser mismo origen ✔
  });

  const NOTIF_KEY = 'orders_last_seen_at';
  const unreadUrl = window.NOTIF_URLS.unread; // ✅ viene de Blade
  // const seenUrl   = window.NOTIF_URLS.seen; // opcional si quieres POST

  const $badge = $('#notifBadge');
  const $text  = $('#notifText');
  const $btn   = $('#notifBtn');
  const POLL_MS = 10000;

  let lastServerNow = null;

  function updateBadge(count) {
    count = Number(count || 0);
    if (count > 0) {
      $badge.text(count > 99 ? '99+' : count).removeClass('d-none');
      $text.text(`Tienes ${count} pedido(s) nuevo(s).`);
    } else {
      $badge.addClass('d-none');
      $text.text('Sin novedades');
    }
  }

  function pollOnce() {
    const since = localStorage.getItem(NOTIF_KEY);
    const data  = since ? { since } : {};

    $.get(unreadUrl, data)
      .done(function (res, _status, xhr) {
        const ct = xhr.getResponseHeader('Content-Type') || '';
        if (!ct.includes('application/json')) {
          console.warn('[pollOnce] Respuesta no JSON (¿redirigió a login?)');
          return;
        }
        lastServerNow = res.now || new Date().toISOString();
        updateBadge(res.count);
      })
      .fail(function (xhr) {
        console.error('[pollOnce] FAIL', xhr.status, xhr.responseText);
      });
  }

  // Al hacer clic: marcar visto usando hora del último poll
  $btn.on('click', function () {
    localStorage.setItem(NOTIF_KEY, lastServerNow || new Date().toISOString());
    updateBadge(0);
    // Opcional: avisar al servidor
    // $.post(seenUrl).always(() => {});
  });

  // No marcar visto al cargar; así cuenta lo reciente
  pollOnce();
  setInterval(pollOnce, POLL_MS);
});
window.NOTIF_URLS = {
    unread: @json(route('pedidos.unread')), // => /admin/pedidos/unread-count
    seen:   @json(route('pedidos.seen'))    // => /admin/pedidos/mark-seen (si lo usas)
  };
</script>
@stack('scripts')
</body>
</html>
