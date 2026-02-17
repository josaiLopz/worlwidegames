<link rel="stylesheet" href="{{ asset('css/catalogo.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<div class="d-flex flex-wrap gap-4 justify-content-start">
@foreach ($productos->take(12) as $producto)
    @if ($producto->stock <= 0)
        @continue
    @endif
    @php
        $imgs = $producto->imagenes ?? collect();
        $portada = $imgs->first()->ruta ?? 'img/default.png';
    @endphp

        <div style="flex: 1 1 250px; max-width: 300px;">
            <div class="card product-card h-100 position-relative">

                {{-- Overlays superiores (zoom/favorito) --}}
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

                {{-- Cuerpo de la card --}}
                <div class="card-body pb-5 text-start">
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-1">
                        <h6 class="card-title product-title mb-0">{{ $producto->nombre }}</h6>
                        <span class="badge badge-stock ms-2">Stock: {{ $producto->stock }}</span>
                    </div>
                    <p class="card-desc clamp-2 mb-2">{{ $producto->descripcion }}</p>
                    <div class="d-flex align-items-center justify-content-between">
                        @php
                            $promo = $producto->codigosPromocionales()
                                            ->where('fecha_ini', '<=', now())
                                            ->where('fecha_fin', '>=', now())
                                            ->first();

                            $precioFinal = $promo
                                        ? ($promo->tipo === 'fijo'
                                                ? max($producto->precio - $promo->descuento, 0)
                                                : round($producto->precio * (1 - $promo->descuento / 100), 2))
                                        : $producto->precio;
                        @endphp

                        @if($promo)
                                       <div class="mt-1">
                      <small class="text-muted">
                          V&aacute;lido del {{ \Carbon\Carbon::parse($promo->fecha_ini)->format('d/m/Y') }}
                          al {{ \Carbon\Carbon::parse($promo->fecha_fin)->format('d/m/Y') }}
                      </small>
                  </div>
                            <div>
                                <span class="text-muted text-decoration-line-through">$ {{ number_format($producto->precio, 2, '.', ',') }}</span>
                                <span class="fw-bold text-danger">$ {{ number_format($precioFinal, 2, '.', ',') }}</span>
                            </div>
                            <span class="badge bg-warning text-dark">
                                {{ $promo->tipo === 'fijo' ? '$'.$promo->descuento : $promo->descuento.'%' }} OFF
                            </span>
                        @else
                            <span class="price mb-0">$ {{ number_format($producto->precio, 2, '.', ',') }}</span>
                        @endif
                    </div>

                    <p class="small text-white bg-success px-2 py-1 rounded mt-1 mb-0" style="display: inline-block; font-weight: 500;">
                        Solo en l&iacute;nea y recogida</p>
                </div>

                {{-- FAB Agregar al carrito --}}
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

            {{-- Modal --}}
            <div class="modal fade" id="modal-{{ $producto->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl modal-compact">
                    <div class="modal-content modal-tight">
                        <!-- <button type="button" class="btn-close position-absolute top-0 end-0 m-2" data-bs-dismiss="modal" aria-label="Cerrar"></button> -->
                        <div class="modal-body p-2">
                            <div class="row g-2 align-items-stretch">
                                <div class="col-lg-7">
                                    <div class="row g-2">
                                        <div class="col-auto">
                                            <div class="thumbs-list d-flex d-lg-block gap-1">
                                                @php $galeria = ($producto->imagenes ?? collect())->count() ? $producto->imagenes : collect([(object)['ruta'=>$portada]]); @endphp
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
                                        <div class="d-flex align-items-center gap-1" style="margin-top:120px; ">
                                            <span class="badge bg-light text-dark border small">{{ $galeria->count() }} img</span>
                                            <span class="badge bg-light text-dark border small">Stock: {{ $producto->stock }}</span>
                                            <div class="d-flex align-items-center justify-content-between">
                                                @php
                                                    $promo = $producto->codigosPromocionales()
                                                                    ->where('fecha_ini', '<=', now())
                                                                    ->where('fecha_fin', '>=', now())
                                                                    ->first();

                                                    $precioFinal = $promo
                                                                ? ($promo->tipo === 'fijo'
                                                                        ? max($producto->precio - $promo->descuento, 0)
                                                                        : round($producto->precio * (1 - $promo->descuento / 100), 2))
                                                                : $producto->precio;
                                                @endphp

                                                @if($promo)
                                                    <div>
                                                        <span class="text-muted text-decoration-line-through">$ {{ number_format($producto->precio, 2, '.', ',') }}</span>
                                                        <span class="fw-bold text-danger">$ {{ number_format($precioFinal, 2, '.', ',') }}</span>
                                                    </div>
                                                    <span class="badge bg-warning text-dark">
                                                        {{ $promo->tipo === 'fijo' ? '$'.$promo->descuento : $promo->descuento.'%' }} OFF
                                                    </span>
                                                @else
                                                    <span class="price mb-0">$ {{ number_format($producto->precio, 2, '.', ',') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <p class="small text-white bg-success px-2 py-1 rounded mt-1 mb-0" style="display: inline-block; font-weight: 500;">
                                        Solo en l&iacute;nea y recogida</p>
                                    </div>
                                    <div class="d-flex gap-2 mt-auto">
                                        <form action="/carrito/agregar" method="post" class="flex-grow-1">
                                            @csrf
                                            <input type="hidden" name="id_producto" value="{{ $producto->id }}">
                                            <button type="submit" class="btn btn-success w-100 d-flex align-items-center justify-content-center gap-2 shadow-sm rounded-3">
                                                <i class="bi bi-cart-plus fs-5"></i>
                                                <span class="fw-semibold">A&ntilde;adir</span>
                                            </button>
                                        </form>
                                        <button type="button" class="btn btn-outline-secondary d-flex align-items-center justify-content-center gap-2 shadow-sm rounded-3" data-bs-dismiss="modal">
                                            <i class="bi bi-x-lg fs-5"></i>
                                            <span class="fw-semibold">Cerrar</span>
                                        </button>
                                        </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
<br><br>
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
</script>
