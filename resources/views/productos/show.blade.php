@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/catalogo.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@php
    $imgs = $producto->imagenes ?? collect();
    $portada = $imgs->first()->ruta ?? 'img/default.png';
    $galeria = $imgs->count() ? $imgs : collect([(object)['ruta'=>$portada]]);
@endphp

<div class="container py-4">
    <div class="row g-4 justify-content-center">
        <div class="col-lg-7">
            {{-- Imagen principal con miniaturas --}}
            <div class="row g-2">
                <div class="col-auto">
                    <div class="thumbs-list d-flex d-lg-block gap-1">
                        @foreach ($galeria as $idx => $img)
                            <img src="{{ asset($img->ruta) }}"
                                 data-full="{{ asset($img->ruta) }}"
                                 class="thumb-item {{ $loop->first ? 'active' : '' }}"
                                 alt="Miniatura {{ $idx + 1 }}"
                                 style="cursor:pointer;">
                        @endforeach
                    </div>
                </div>
                <div class="col">
                    <div class="zoom-canvas rounded">
                        <img src="{{ asset($portada) }}" alt="Vista ampliada" class="img-zoom-main w-100">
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

        {{-- Información del producto --}}
        <div class="col-lg-5 border-start ps-3 d-flex flex-column">
            <h3 class="mb-3">{{ $producto->nombre }}</h3>
            <p class="text-muted mb-4">{{ $producto->descripcion }}</p>

            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="badge bg-light text-dark border">{{ $galeria->count() }} img</span>
                <span class="badge bg-light text-dark border">Stock: {{ $producto->stock }}</span>
            </div>

            <h4 class="fw-bold mb-4">$ {{ number_format($producto->precio,2,'.',',') }}</h4>

            {{-- Botón agregar al carrito --}}
            <form action="/carrito/agregar" method="post">
                @csrf
                <input type="hidden" name="id_producto" value="{{ $producto->id }}">
                <button type="submit" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-cart-plus"></i> Añadir al carrito
                </button>
            </form>
        </div>
    </div>
</div>
<br><br>
<br>@includeWhen(!empty($footer->content), 'admin.footer.show', ['footer' => $footer])

<script>
document.addEventListener('DOMContentLoaded', function () {
    const mainImg = document.querySelector('.img-zoom-main');
    const thumbs  = Array.from(document.querySelectorAll('.thumb-item'));
    const prevBtn = document.querySelector('[data-prev]');
    const nextBtn = document.querySelector('[data-next]');
    if (!mainImg || !thumbs.length) return;

    let idx = thumbs.findIndex(t => t.classList.contains('active'));

    const setActive = (i) => {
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
</script>

@endsection
