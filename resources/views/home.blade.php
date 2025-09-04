@extends('layouts.app')

@section('content')
<link href="{{ asset('css/welcome.css') }}" rel="stylesheet">

<div class="container">
    <div class="d-flex flex-wrap gap-4 justify-content-start" style="gap: 1rem;">
        @foreach ($productos as $producto)
            <div style="flex: 1 1 250px; max-width: 300px;">
                <div class="card custom-card">
                    <div class="card-image-top">
                        @if ($producto->imagenes->count() > 1)
                            <div id="carousel-{{ $producto->id }}" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
                                <div class="carousel-inner">
                                    @foreach ($producto->imagenes as $imagen)
                                        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                            <img class="d-block w-100 image-centered" src="{{ asset($imagen->ruta) }}" alt="Imagen del producto">
                                        </div>
                                    @endforeach
                                </div>
                                {{-- Botones next/prev eliminados --}}
                            </div>
                        @else
                            <img src="{{ $producto->imagenes->first()->ruta ?? 'img/default.png' }}" alt="Imagen de {{ $producto->nombre }}" class="img-fluid image-centered">
                        @endif
                    </div>

                    <div class="card-body">
                        <h5 class="card-title">{{ $producto->nombre }}</h5>
                        <p>{{ $producto->descripcion }}</p>
                        <h6>${{ $producto->precio }}.00</h6>
                    </div>
                    <form action="/carrito/agregar" method="post">
                        @csrf()
                        <input type="hidden" name="id_producto" value="{{ $producto->id }}">
                        <button type="submit" class="btn btn-primary">Agregar al carrito</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection

