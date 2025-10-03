@extends('layouts.app')

@section('content')
<link href="{{ asset('css/welcome.css') }}" rel="stylesheet">

<div class="container">
    {{-- BLOQUE PRODUCTOS --}}
    <div class="d-flex flex-wrap gap-4 justify-content-start">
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
                </div>
            </div>
        @endforeach
    </div>

    {{-- BLOQUE CATEGORÍAS --}}
    <div style="text-align: center; margin-top: 40px; margin-bottom: 20px;">
        <button class="btn-custom">NUESTRAS CATEGORÍAS</button>
    </div>

    <div class="categorias-grid">
        @foreach($categorias as $categoria)
            <div class="categoria-card">
                <img src="/{{ $categoria->portada }}" alt="{{ $categoria->nombre }}">
                <h3>{{ $categoria->nombre }}</h3>
            </div>
        @endforeach
    </div>
</div>

<style>
    .btn-custom {
        background-color: white;
        color: black;
        border: 2px solid black;
        padding: 10px 20px;
        font-size: 16px;
        font-weight: bold;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .btn-custom:hover {
        background-color: black;
        color: white;
    }
    .categorias-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 20px;
        padding: 0 30px;
    }
    .categoria-card {
        border: 1px solid #ddd;
        border-radius: 8px;
        overflow: hidden;
        text-align: center;
        background: #fff;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .categoria-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .categoria-card img {
        width: 100%;
        height: 150px;
        object-fit: cover;
    }
    .categoria-card h3 {
        margin: 10px 0;
        font-size: 18px;
        font-weight: bold;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection
