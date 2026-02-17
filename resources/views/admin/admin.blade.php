@php
$allowedEmails = ['noreply@worldwidegames.com.mx', 'chriskakis01@gmail.com','adminstrador@worldwidegames.com.mx', 'intzinjose1498472@gmail.com'];
@endphp
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
@stack('styles')
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>@yield('title', 'worldwidegames')</title>

<!-- Fuentes y CSS -->
<link rel="dns-prefetch" href="//fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css"
      integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
  <style>
<style>
body { min-height: 100vh; overflow-x: hidden; }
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
@media (max-width: 991.98px) {
    .sidebar { position: fixed; top: 56px; bottom: 0; left: -260px; transition: left .3s ease; z-index: 1040; }
    .sidebar.open { left: 0; }
    .content { padding-top: 56px; }
    #overlay {
        display: none;
        position: fixed; top: 56px; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,.4); z-index: 1039;
    }
    #overlay.show { display: block; }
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
                <strong>Worldwidegames</strong>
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
            </li>
            <li class="nav-item">
                <a href="{{ route('producto.index') }}" class="nav-link text-left">
                    <i class="bi bi-box-seam mr-2"></i> Productos
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('inventario.index') }}" class="nav-link text-left">
                    <i class="bi bi-collection mr-2"></i> Inventario
                </a>
            </li>
        </ul>
@if(Auth::check() && in_array(Auth::user()->email, $allowedEmails))

        <div class="px-3"><span class="section-label">Gestor de Sitio</span></div>
        <ul class="nav flex-column px-2 mb-3">
            <li class="nav-item">
                <a href="{{ route('admin.pages.index') }}" class="nav-link text-left">
                    <i class="bi bi-people mr-2"></i> Paginas
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.footer.edit') }}" class="nav-link text-left">
                    <i class="bi bi-layout-text-sidebar-reverse mr-2"></i> Footer
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('promocional.index') }}" class="nav-link text-left">
                    <i class="bi bi-percent mr-2"></i> Promociones
                </a>
            </li>
            <li class="nav-item">
                <a href="/admin/historial" class="nav-link text-left">
                    <i class="bi bi- mr-2"></i> Historial cambios
                </a>
            </li>
             <li class="nav-item">
                <a href="/cuentas" class="nav-link text-left">
                    <i class="bi bi- mr-2"></i> Cuentas PayPal
                </a>
            </li>
        </ul>
@endif

        <div class="mt-auto sidebar-footer p-3">
            <div class="small text-muted mb-1">Ajustes</div>
            <div class="btn-group btn-group-sm d-flex" role="group">
                <button type="button" class="btn btn-outline-light flex-fill"><i class="bi bi-person"></i></button>
                <button type="button" class="btn btn-outline-light flex-fill"><i class="bi bi-sliders"></i></button>
                <button type="button" class="btn btn-outline-light flex-fill"><i class="bi bi-life-preserver"></i></button>
            </div>
        </div>
    </nav>

    <div id="overlay"></div>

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

            <ul class="navbar-nav ml-auto align-items-center">
                <li class="nav-item mr-2 dropdown">
                    <button id="notifBtn" type="button" class="btn btn-link nav-link position-relative dropdown-toggle"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="bi bi-bell"></i>
                        <span id="notifBadge" class="badge badge-danger position-absolute d-none" style="top:0; right:0;">0</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="notifBtn" id="notifMenu">
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{{ route('pedido.index') }}">Ver pedidos</a>
                    </div>
                </li>

                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Inicio de sesión</a>
                    </li>
                @else
                    <li class="nav-item d-flex align-items-center">
                        <span class="nav-link mb-0">
                            <i class="bi bi-person-circle mr-1"></i> {{ Auth::user()->name }}
                        </span>
                        <a href="{{ route('logout') }}" class="nav-link mb-0 ml-2"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right text-danger"></i>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                            @csrf
                        </form>
                    </li>
                @endguest
            </ul>
        </nav>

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
                <span>© {{ date('Y') }} {{ config('app.name', 'worldwidegames') }}</span>
                <span>Versión <code>v0.1.0</code></span>
            </div>
        </footer>
    </div>
</div>

<!-- JS -->
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script> 
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


<script>
(function(){
    const sidebar = document.getElementById('appSidebar');
    const toggle = document.getElementById('sidebarToggle');
    const overlay = document.getElementById('overlay');

    function toggleSidebar() {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('show');
    }

    if (toggle) toggle.addEventListener('click', toggleSidebar);
    if (overlay) overlay.addEventListener('click', toggleSidebar);

    document.querySelectorAll('.sidebar .nav-link').forEach(function(link){
        link.addEventListener('click', function(){
            document.querySelectorAll('.sidebar .nav-link').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            if (window.innerWidth < 992) toggleSidebar();
        });
    });
    const searchInput = document.querySelector('.sidebar input[type="search"]');
    const sections = document.querySelectorAll('.sidebar > .px-3 + ul');

    searchInput.addEventListener('input', function() {
        const filter = this.value.toLowerCase();

        sections.forEach(section => {
            const sectionWrapper = section.previousElementSibling; // contenedor del label
            const sectionLabel = sectionWrapper.querySelector('.section-label');
            let hasMatch = false;

            section.querySelectorAll('.nav-link').forEach(link => {
                const text = link.textContent.toLowerCase();
                if (text.includes(filter)) {
                    link.style.display = '';
                    hasMatch = true;
                } else {
                    link.style.display = 'none';
                }
            });

            // Mostrar sección si coincide título o algún enlace
            if (sectionLabel.textContent.toLowerCase().includes(filter) || hasMatch) {
                section.style.display = '';
                sectionWrapper.style.display = '';
                section.style.opacity = 1;
                sectionWrapper.style.opacity = 1;
                section.style.transition = 'opacity 0.3s';
                sectionWrapper.style.transition = 'opacity 0.3s';
            } else {
                section.style.opacity = 0;
                sectionWrapper.style.opacity = 0;
                setTimeout(() => {
                    section.style.display = 'none';
                    sectionWrapper.style.display = 'none';
                }, 300);
            }
        });
    });

      const notifBtn = document.getElementById('notifBtn');
    const notifBadge = document.getElementById('notifBadge');
    let lastCheck = null;

    async function actualizarNotificaciones() {
        let url = '{{ route("pedidos.unread") }}';
        if (lastCheck) url += '?since=' + encodeURIComponent(lastCheck);

        try {
            const res = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await res.json();

            if (data.count > 0) {
                notifBadge.textContent = data.count;
                notifBadge.classList.remove('d-none');
            } else {
                notifBadge.classList.add('d-none');
            }

            lastCheck = data.now;
        } catch (err) {
            console.error('Error al cargar notificaciones:', err);
        }
    }

    actualizarNotificaciones();
    setInterval(actualizarNotificaciones, 30000);

    notifBtn.addEventListener('click', async function() {
        try {
            await fetch('{{ route("pedidos.seen") }}', { 
                method: 'POST', 
                headers: {
                    'X-CSRF-TOKEN':'{{ csrf_token() }}',
                    'X-Requested-With':'XMLHttpRequest'
                } 
            });
            notifBadge.classList.add('d-none');
        } catch (err) {
            console.error('Error al marcar como visto:', err);
        }
    });

})();
async function actualizarNotificaciones() {
    try {
        const res = await fetch('/admin/pedidos/unread-count');
        const data = await res.json();
        const badge = document.getElementById('notifBadge');
        
        if (data.count > 0) {
            badge.textContent = data.count;
            badge.classList.remove('d-none');
        } else {
            badge.classList.add('d-none');
        }
    } catch (e) {
        console.error('Error al actualizar notificaciones:', e);
    }
}


actualizarNotificaciones();


setInterval(actualizarNotificaciones, 10000);

</script>

@stack('scripts')
</body>
</html>
