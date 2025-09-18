@extends('layouts.app')

@section('content')
<link href="{{ asset('css/welcome.css') }}" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<div class="container py-4">
  <div class="product-grid d-flex flex-wrap justify-content-start">
    @foreach ($productos as $producto)
      @php
        $imgs = $producto->imagenes ?? collect();
        $portada = $imgs->first()->ruta ?? 'img/default.png';
      @endphp

      <div class="product-col">
        <div class="card product-card h-100 position-relative">

          {{-- Overlays superiores (zoom/favorito) --}}
          <button type="button"
                  class="btn btn-light btn-icon-ghost position-absolute top-2 start-2"
                  title="Ver producto"
                  data-bs-toggle="modal"
                  data-bs-target="#modal-{{ $producto->id }}">
            <i class="bi bi-eye"></i>
          </button>

          <!-- <button type="button"
                  class="btn btn-light btn-icon-ghost position-absolute top-2 end-2"
                  title="Agregar a favoritos">
            <i class="bi bi-heart"></i>
          </button> -->

          {{-- Portada fija --}}
          <figure class="product-cover m-0 d-flex align-items-center justify-content-center">
            <img src="{{ asset($portada) }}"
                 alt="Imagen de {{ $producto->nombre }}"
                 class="cover-img"
                 data-bs-toggle="modal"
                 data-bs-target="#modal-{{ $producto->id }}"
                 style="cursor:pointer;">
          </figure>

          {{-- Cuerpo del card: título/stock/desc/precio --}}
          <div class="card-body pb-5 text-start"> {{-- dejar espacio al FAB --}}
            <div class="d-flex align-items-start justify-content-between gap-2 mb-1">
              <h6 class="card-title product-title mb-0">{{ $producto->nombre }}</h6>
              <span class="badge badge-stock ms-2">Stock: {{ $producto->stock }}</span>

            </div>
<div class="d-flex align-items-start justify-content-between gap-2 mb-1">
 <p class="card-desc clamp-2 mb-2">{{ $producto->descripcion }}</p>

</div>

            <div class="d-flex align-items-center justify-content-between">
              <span class="price mb-0">$ {{ number_format($producto->precio, 2, '.', ',') }}</span>
            </div>
          </div>

          {{-- FAB Agregar al carrito (mantiene el form) --}}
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
      </div>

      {{-- MODAL: alto, thumbs a la izquierda, imagen grande, info a la derecha --}}
      <div class="modal fade" id="modal-{{ $producto->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-compact">
          <div class="modal-content">
            <div class="modal-body p-0">
              <div class="row g-0">
                {{-- Galería --}}
                <div class="col-lg-7 p-2">
                  <div class="row g-2">
                    <div class="col-2">
                      <div class="thumbs-list d-flex d-lg-block gap-2 overflow-auto h-100">
                        @foreach ($imgs as $idx => $img)
                          <img src="{{ asset($img->ruta) }}"
                               data-full="{{ asset($img->ruta) }}"
                               class="img-fluid rounded thumb-item {{ $loop->first ? 'active' : '' }}"
                               alt="Miniatura {{ $idx + 1 }}"
                               style="cursor:pointer;">
                        @endforeach
                      </div>
                    </div>
                    <div class="col-10">
                      <div class="zoom-canvas bg-light rounded d-flex align-items-center justify-content-center overflow-hidden">
                        <img src="{{ asset($portada) }}"
                             alt="Vista ampliada"
                             class="img-zoom-main"
                             style="max-width:100%; max-height:100%; object-fit:contain;">
                      </div>
                    </div>
                  </div>
                </div>

                {{-- Info --}}
                <div class="col-lg-5 border-start p-3 d-flex flex-column">
                  <h4 class="mb-1">{{ $producto->nombre }}</h4>
                  <p class="text-muted">{{ $producto->descripcion }}</p>

                  <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                    <div class="d-flex align-items-center gap-2">
                      <span class="badge bg-light text-dark border">{{ $imgs->count() }} imagen{{ $imgs->count() === 1 ? '' : 'es' }}</span>
                      <span class="badge bg-light text-dark border">Stock: {{ $producto->stock }}</span>
                    </div>
                    <span class="h5 mb-0 fw-bold">$ {{ number_format($producto->precio, 2, '.', ',') }}</span>
                  </div>

                  <form action="/carrito/agregar" method="post" class="mt-auto mb-2">
                    @csrf
                    <input type="hidden" name="id_producto" value="{{ $producto->id }}">
                    <button type="submit" class="btn btn-primary w-100 d-inline-flex align-items-center justify-content-center gap-2">
                      <i class="bi bi-cart-plus"></i>
                      Agregar al carrito
                    </button>
                  </form>

                  <button type="button" class="btn btn-outline-secondary w-100" data-bs-dismiss="modal">Cerrar</button>
                </div>
              </div>
            </div>

            <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>

{{-- Si Bootstrap JS ya se carga en tu layout, puedes omitir esta línea --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- JS: lógica de galería/miniaturas --}}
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
});
</script>
@endsection

@push('styles')
<style>
/* ===== Columna del card (reemplaza inline) ===== */
.product-col{
  flex: 1 1 225px;
  max-width: 250px;
  margin: 10px;
}

/* ===== Card estilo ===== */
.card.product-card{
margin-left: 12px;
  background:rgb(243, 243, 243);
  border: 0;
  border-radius: 18px;
  box-shadow: 0 8px 28px rgba(0,0,0,.06);
  transition: transform .15s ease, box-shadow .15s ease;
  position: relative; /* para posicionar el FAB */
}
.product-card:hover{
  transform: translateY(-2px);
  box-shadow: 0 12px 36px rgba(0,0,0,.08);
}

/* ===== Portada fija (alto consistente) ===== */
.product-cover{
  height: 190px;
  padding: 10px 14px;
  background:#fff;
  border-top-left-radius: 18px;
  border-top-right-radius: 18px;
}
.cover-img{
  max-height: 100%;
  max-width: 100%;
  object-fit: contain;
}

/* ===== Botones overlay (ojo/favorito) ===== */
.btn-icon-ghost{
  width: 34px; height: 34px; border-radius: 10px;
  display: inline-flex; align-items: center; justify-content: center;
  padding: 0; line-height: 1; border: 1px solid #efefef;
  background: #fff;
}
.btn-icon-ghost i{ font-size: 1rem; color: #111; }
.top-2{ top: .5rem; } .start-2{ left: .5rem; } .end-2{ right: .5rem; }

/* ===== Tipografía card ===== */
.product-card .product-title{
  font-weight: 400;
  line-height: 1.2;
  color: #111;
}
.product-card {
  color: #6c757d;
  line-height: 1.35;
  margin-top: .15rem; 
}

/* ===== Stock badge (visible y compacto) ===== */
.badge.badge-stock{
  background-color: #f8f9fa;
  color: #212529;
  border: 1px solid #e9ecef;
  font-weight: 600;
  font-size: .8rem;
  white-space: nowrap;
}
.modal-compact .row.g-2{
  /* Gutters más chicos dentro del panel izquierdo */
  --bs-gutter-x: .5rem;
  --bs-gutter-y: .5rem;
}

/* Tipografía y espaciados de la columna derecha */
.modal-compact h4{
  font-size: 1.05rem;       /* antes ~1.25rem */
  margin-bottom: .35rem;
}
.modal-compact p{
  font-size: .92rem;
  margin-bottom: .5rem;
}
.modal-compact .text-muted{
  font-size: .9rem;
}

/* Badges, precio y botones más compactos */
.modal-compact .badge{
  font-size: .72rem;
  padding: .3em .5em;
  border-radius: .35rem;
}
.modal-compact .h5,
.modal-compact .price{
  font-size: 1rem;          /* precio un poco más chico */
}
.modal-compact .btn{
  padding: .4rem .65rem;    /* botones más bajos */
  font-size: .9rem;
  line-height: 1.2;
}
.modal-compact .btn.w-100{
  padding-top: .45rem;
  padding-bottom: .45rem;
}
/* ===== Precio ===== */
.price{ color: #fd9825; font-weight: 500; }

/* ===== FAB carrito ===== */
.fab-cart{
  position: absolute;
  right: 14px;
  bottom: 45px;
  width: 30px;
  height: 30px;
  padding: 0;
  box-shadow: 0 8px 20px rgba(220,53,69,.25);
}
.fab-cart i{ font-size: 1.1rem; line-height: 1; }

/* ===== Modal amplio/alto ===== */
.modal-dialog.modal-xl{ max-width: min(95vw, 1100px); }

.modal-body{ padding: 0; }
.modal-content{
  height: 50vh; display: flex; flex-direction: column; border-radius: 14px;
}
.modal-body{ overflow: auto; }

/* Lienzo principal y thumbs con misma altura */
.zoom-canvas{ height: 45vh; max-height: 40vh; }
.thumbs-list{ max-height: 45vh; }

/* Miniaturas */
.thumb-item{
  width: 90%; aspect-ratio: 1/1; object-fit: cover;
  border: 2px solid transparent;
  transition: transform .15s ease, border-color .15s ease;
}
.thumb-item:hover{ transform: scale(1.03); }
.thumb-item.active{ border-color: #0d6efd; }
.card-desc{
  color: #6c757d;
  line-height: 1.35;
  font-weight: 500;
  margin-top: .15rem;
}
.clamp-2{
  display: -webkit-box;
  -webkit-box-orient: vertical;
  -webkit-line-clamp: 2;  /* 2 líneas; si quieres 3, cambia a 3 */
  overflow: hidden;
}
@media (max-width: 576px){
  .product-cover{ height: 160px; }
  .fab-cart{ width: 42px; height: 42px; }
}
</style>
@endpush
