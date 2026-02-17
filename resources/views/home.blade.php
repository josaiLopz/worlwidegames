{{-- resources/views/catalogo.blade.php --}}
@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Cat���logo</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  {{-- Tus estilos --}}
  <link rel="stylesheet" href="{{ asset('css/catalogo.css') }}">

  {{-- Bootstrap 5 --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  {{-- Bootstrap Icons (para los ���conos bi-*) --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    /* Ajustes m���nimos por si tu CSS no los cubre */
    .product-card { overflow: hidden; }
    .product-cover { height: 220px; background: #f8f9fa; }
    .product-cover .cover-img { max-height: 100%; max-width: 100%; object-fit: contain; }
    .btn-icon-ghost { padding: .35rem .5rem; border-radius: .5rem; }
    .badge-stock { background: #eef1f6; color:#0d6efd; }
    .clamp-2 { display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
    .clamp-3 { display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden; }
    .fab-cart { position:absolute; right:.75rem; bottom:.75rem; width:48px; height:48px; }
    .thumb-item { width:64px; height:64px; object-fit:cover; border-radius:.5rem; border:2px solid transparent; }
    .thumb-item.active { border-color:#0d6efd; }
    .zoom-canvas { position:relative; background:#f8f9fa; display:flex; align-items:center; justify-content:center; height:420px; }
    .zoom-canvas img { max-height:100%; max-width:100%; object-fit:contain; }
    .gallery-nav { position:absolute; top:50%; transform:translateY(-50%); background:#fff; border:1px solid #dee2e6; border-radius:999px; width:36px; height:36px; display:flex; align-items:center; justify-content:center; }
    .gallery-nav.prev { left:.5rem; }
    .gallery-nav.next { right:.5rem; }
    .modal-compact .modal-content { border-radius:1rem; }
    .modal-tight .modal-body { padding: .75rem; }
  </style>
</head>
<body>
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
@php
    // Prepara categor���as ���nicas para el <select>
    $categoriasUnicas = collect($productos)
        ->map(function($p){
            return $p->categoria->nombre ?? $p->categoria ?? 'Sin categoria';
        })
        ->filter()
        ->unique()
        ->sort()
        ->values();
@endphp

{{-- ====== FILTROS ====== --}}
<div class="container my-3">
  <div class="card shadow-sm">
    <div class="card-body">
      <form id="filtros" class="row g-2 align-items-end">
        <div class="col-12 col-md-4">
          <label class="form-label mb-1">Buscar (nombre, descripci&oacute;n, categor&iacute;a)</label>
          <input id="q" type="text" class="form-control" placeholder="Escribe para filtra...">
        </div>

        <div class="col-6 col-md-2">
          <label class="form-label mb-1">Precio m&iacute;n.</label>
          <input id="min" type="number" step="0.01" class="form-control" placeholder="0.00">
        </div>

        <div class="col-6 col-md-2">
          <label class="form-label mb-1">Precio m&aacute;x.</label>
          <input id="max" type="number" step="0.01" class="form-control" placeholder="9999.99">
        </div>

        <div class="col-12 col-md-3">
          <label class="form-label mb-1">Categor&iacute;a exacta</label>
          <select id="cat" class="form-select">
  <option value="">Todas</option>
  @foreach($categorias as $cat)
    <option value="{{ $cat }}">{{ $cat }}</option>
  @endforeach
</select>
        </div>

        <div class="col-12 col-md-1 d-grid">
          <button type="button" id="btn-limpiar" class="btn btn-outline-secondary">Limpiar</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- ====== GRID DE PRODUCTOS ====== --}}
<div class="container">
  <div class="d-flex flex-wrap gap-4 justify-content-start">
    @foreach ($productos as $producto)
      @if ($producto->stock <= 0)
        @continue
      @endif
      @php
          $imgs = $producto->imagenes ?? collect();
          $portada = $imgs->first()->ruta ?? 'img/default.png';

          // Calcula el precio final UNA sola vez (tambi&acute;n lo usamos en data-precio)
          $promo = $producto->codigosPromocionales()
                            ->where('fecha_ini', '<=', now())
                            ->where('fecha_fin', '>=', now())
                            ->first();

          $precioFinal = $promo
              ? ($promo->tipo === 'fijo'
                  ? max($producto->precio - $promo->descuento, 0)
                  : round($producto->precio * (1 - $promo->descuento / 100), 2))
              : $producto->precio;

          $categoriaNombre = $producto->categoria->nombre ?? $producto->categoria ?? 'Sin categor���a';

          // Galer���a para el modal
          $galeria = ($producto->imagenes ?? collect())->count()
              ? $producto->imagenes
              : collect([(object)['ruta'=>$portada]]);
      @endphp

      <div style="flex: 1 1 250px; max-width: 300px;"
           class="product-wrapper"
           data-nombre="{{ mb_strtolower($producto->nombre) }}"
           data-descripcion="{{ mb_strtolower($producto->descripcion) }}"
           data-categoria="{{ mb_strtolower($categoriaNombre) }}"
           data-precio="{{ $precioFinal }}">
        <div class="card product-card h-100 position-relative">

          {{-- Overlay: Ver producto --}}
          <button type="button"
                  class="btn btn-light btn-icon-ghost position-absolute top-2 start-2"
                  title="Ver producto"
                  data-bs-toggle="modal"
                  data-bs-target="#modal-{{ $producto->id }}">
              <i class="bi bi-eye"></i>
          </button>

          {{-- Imagen principal --}}
          <figure class="product-cover m-0 d-flex align-items-center justify-content-center">
            <img src="{{ asset($portada) }}"
                 alt="Imagen de {{ $producto->nombre }}"
                 class="cover-img"
                 data-bs-toggle="modal"
                 data-bs-target="#modal-{{ $producto->id }}"
                 style="cursor:pointer;">
          </figure>

          {{-- Cuerpo --}}
          <div class="card-body pb-5 text-start">
            <div class="d-flex align-items-start justify-content-between gap-2 mb-1">
              <h6 class="card-title product-title mb-0">{{ $producto->nombre }}</h6>
              <span class="badge badge-stock ms-2">Stock: {{ $producto->stock }}</span>
            </div>

            <p class="card-desc clamp-2 mb-2">{{ $producto->descripcion }}</p>

            <div class="d-flex align-items-center justify-content-between">
              @if($promo)
               <div class="mt-1">
                                      <small class="text-muted">
                                          V&aacute;lido del {{ \Carbon\Carbon::parse($promo->fecha_ini)->format('d/m/Y') }}
                                          al {{ \Carbon\Carbon::parse($promo->fecha_fin)->format('d/m/Y') }}
                                      </small>
                                  </div>
                <div>
                  <span class="text-muted text-decoration-line-through">
                    $ {{ number_format($producto->precio, 2, '.', ',') }}
                  </span>
                  <span class="fw-bold text-danger">
                    $ {{ number_format($precioFinal, 2, '.', ',') }}
                  </span>
                </div>
                <span class="badge bg-warning text-dark">
                  {{ $promo->tipo === 'fijo' ? '$'.$promo->descuento : $promo->descuento.'%' }} OFF
                </span>
              @else
                <span class="price mb-0">
                  $ {{ number_format($precioFinal, 2, '.', ',') }}
                </span>
              @endif
            </div>

            <p class="small text-white bg-success px-2 py-1 rounded mt-1 mb-0" style="display: inline-block; font-weight: 500;">
              Recoge en tienda
            </p>
          </div>

          {{-- FAB Carrito --}}
          <form action="/carrito/agregar" method="post">
            @csrf
            <input type="hidden" name="id_producto" value="{{ $producto->id }}">
            <button type="submit"
                    class="fab-cart btn btn-danger rounded-circle d-inline-flex align-items-center justify-content-center"
                    title="Agregar al carrito">
              <i class="bi bi-cart-plus"></i>
            </button>
          </form>
        </div>

        {{-- ===== Modal ===== --}}
        <div class="modal fade" id="modal-{{ $producto->id }}" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-xl modal-compact">
            <div class="modal-content modal-tight">
              <div class="modal-body p-2">
                <div class="row g-2 align-items-stretch">
                  {{-- Galer���a --}}
                  <div class="col-lg-7">
                    <div class="row g-2">
                      <div class="col-auto">
                        <div class="thumbs-list d-flex d-lg-block gap-1">
                          @foreach ($galeria as $idx => $img)
                            <img src="{{ asset($img->ruta) }}"
                                 data-full="{{ asset($img->ruta) }}"
                                 class="thumb-item {{ $loop->first ? 'active' : '' }}"
                                 alt="Miniatura {{ $idx + 1 }}"
                                 loading="lazy"
                                 style="cursor:pointer;">
                          @endforeach
                        </div>
                      </div>
                      <div class="col">
                        <div class="zoom-canvas rounded">
                          <img src="{{ asset($portada) }}" alt="Vista ampliada" class="img-zoom-main">
                          <button type="button" class="gallery-nav prev" data-prev aria-label="Anterior">
                            <i class="bi bi-chevron-left"></i>
                          </button>
                          <button type="button" class="gallery-nav next" data-next aria-label="Siguiente">
                            <i class="bi bi-chevron-right"></i>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>

                  {{-- Info --}}
                  <div class="col-lg-5 border-start ps-3 pe-2 d-flex flex-column">
                    <br><br>
                    <h6 class="mb-1 text-truncate">{{ $producto->nombre }}</h6>
                    <br>
                    <p class="text-muted clamp-3 mb-2">{{ $producto->descripcion }}</p>
                    <br><br>
                                    @if($promo)
                                      <div class="mt-2">
                                          <small class="text-muted" style="color: #FFD700">
                                              Promoci&oacute;n v&aacute;lida del {{ \Carbon\Carbon::parse($promo->fecha_ini)->format('d/m/Y') }}
                                              al {{ \Carbon\Carbon::parse($promo->fecha_fin)->format('d/m/Y') }}
                                          </small>
                                      </div>
                                    @endif
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                      <div class="d-flex align-items-center gap-1" style="margin-top:120px;">
                        <span class="badge bg-light text-dark border small">{{ $galeria->count() }} img</span>
                        <span class="badge bg-light text-dark border small">Stock: {{ $producto->stock }}</span>
                        <div class="d-flex align-items-center justify-content-between ms-2">
                          @if($promo)
                            <div>
                              <span class="text-muted text-decoration-line-through">
                                $ {{ number_format($producto->precio, 2, '.', ',') }}
                              </span>
                              <span class="fw-bold text-danger">
                                $ {{ number_format($precioFinal, 2, '.', ',') }}
                              </span>
                            </div>
                            <span class="badge bg-warning text-dark ms-2">
                              {{ $promo->tipo === 'fijo' ? '$'.$promo->descuento : $promo->descuento.'%' }} OFF
                            </span>
                          @else
                            <span class="price mb-0">
                              $ {{ number_format($precioFinal, 2, '.', ',') }}
                            </span>
                          @endif
                        </div>
                      </div>
                      <p class="small text-white bg-success px-2 py-1 rounded mt-1 mb-0" style="display: inline-block; font-weight: 500;">
                        Recoge en tienda
                      </p>
                    </div>

                    <div class="d-flex gap-2 mt-auto">
                      <form action="/carrito/agregar" method="post" class="flex-grow-1">
                        @csrf
                        <input type="hidden" name="id_producto" value="{{ $producto->id }}">
                        <button type="submit" class="btn btn-success w-100 d-flex align-items-center justify-content-center gap-2 shadow-sm rounded-3">
                          <i class="bi bi-cart-plus fs-5"></i>
                          <span class="fw-semibold">A&nacute;adir</span>
                        </button>
                      </form>
                      <button type="button" class="btn btn-outline-secondary d-flex align-items-center justify-content-center gap-2 shadow-sm rounded-3" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg fs-5"></i>
                        <span class="fw-semibold">Cerrar</span>
                      </button>
                    </div>

                  </div>
                </div> {{-- row --}}
              </div> {{-- modal-body --}}
            </div>
          </div>
        </div>
        {{-- ===== /Modal ===== --}}
      </div>
    @endforeach
  </div>
</div>
<div class="d-flex justify-content-center mt-4">
    {{ $productos->links('pagination::bootstrap-5') }}
</div>
@includeWhen(!empty($footer->content), 'admin.footer.show', ['footer' => $footer])
{{-- ====== SCRIPTS ====== --}}
<script>

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.modal').forEach(function(modal) {
    const mainImg = modal.querySelector('.img-zoom-main');
    const thumbs = modal.querySelectorAll('.thumb-item');
    if (mainImg && thumbs.length) {
      thumbs.forEach(function(thumb) {
        thumb.addEventListener('click', function() {
          const full = this.getAttribute('data-full') || this.src;
          mainImg.src = full;
          thumbs.forEach(t => t.classList.remove('active'));
          this.classList.add('active');
        });
      });
    }
  });

  document.querySelectorAll('.modal').forEach(function(modal) {
    const mainImg = modal.querySelector('.img-zoom-main');
    const thumbs  = Array.from(modal.querySelectorAll('.thumb-item'));
    const prevBtn = modal.querySelector('[data-prev]');
    const nextBtn = modal.querySelector('[data-next]');
    if (!mainImg || !thumbs.length) return;

    let idx = Math.max(0, thumbs.findIndex(t => t.classList.contains('active')));
    const setActive = (i)=>{
      idx = (i + thumbs.length) % thumbs.length;
      thumbs.forEach(t => t.classList.remove('active'));
      const t = thumbs[idx];
      t.classList.add('active');
      mainImg.src = t.getAttribute('data-full') || t.src;
    };

    thumbs.forEach((t,i)=> t.addEventListener('click', ()=> setActive(i)));
    prevBtn?.addEventListener('click', ()=> setActive(idx-1));
    nextBtn?.addEventListener('click', ()=> setActive(idx+1));
  });
});

/* ===== Filtro en cliente ===== */
(function(){
  const $q   = document.getElementById('q');
  const $min = document.getElementById('min');
  const $max = document.getElementById('max');
  const $cat = document.getElementById('cat');
  const $btn = document.getElementById('btn-limpiar');

  const items = Array.from(document.querySelectorAll('.product-wrapper'));

  const norm = (s='') => s
    .toString()
    .toLowerCase()
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g,'') // quita acentos
    .replace(/\s+/g,' ')
    .trim();

  const filtrar = () => {
    const q   = norm($q.value);
    const min = parseFloat($min.value);
    const max = parseFloat($max.value);
    const cat = norm($cat.value);

    items.forEach(el => {
      const nombre = norm(el.dataset.nombre || '');
      const desc   = norm(el.dataset.descripcion || '');
      const categ  = norm(el.dataset.categoria || '');
      const precio = parseFloat(el.dataset.precio || '0');

      const matchTexto = q === '' ||
                         nombre.includes(q) ||
                         desc.includes(q) ||
                         categ.includes(q);

      const matchCat = cat === '' || categ === cat;
      const matchMin = isNaN(min) ? true : precio >= min;
      const matchMax = isNaN(max) ? true : precio <= max;

      const ok = matchTexto && matchCat && matchMin && matchMax;
      el.style.display = ok ? '' : 'none';
    });
  };

  [$q, $min, $max, $cat].forEach($el => {
    $el.addEventListener('input', filtrar);
    $el.addEventListener('change', filtrar);
  });

  $btn?.addEventListener('click', () => {
    $q.value = '';
    $min.value = '';
    $max.value = '';
    $cat.value = '';
    filtrar();
  });

  filtrar();
})();
</script>

</body>
</html>
@endsection

@push('styles')

@endpush

