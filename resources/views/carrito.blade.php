@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <!-- Encabezado con botón de icono -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h4 mb-0">Tu carrito</h1>
                <a class="btn btn-icon" href="{{ url('/home') }}" title="Seguir comprando">
                    <i class="bi bi-cart-plus"></i>
                </a>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 110px;">Producto</th>
                                <th>Detalles</th>
                                <th class="text-center" style="width: 160px;">Cantidad</th>
                                <th class="text-end" style="width: 160px;">Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php $total = 0; @endphp

                            @foreach ($productos as $producto)
                                @php
                                    $subtotal = $producto->precio * $producto->pivot->cantidad;
                                    $total += $subtotal;
                                @endphp
                                <tr>
                                    <td>
                                        <img
                                            src="{{ asset($producto->imagenes->first()->ruta) }}"
                                            alt="Imagen de {{ $producto->nombre }}"
                                            class="img-fluid rounded border"
                                            style="max-width: 96px; max-height: 96px; object-fit: cover;"
                                        >
                                    </td>

                                    <td>
                                        <div class="fw-semibold">{{ $producto->nombre }}</div>
                                        <div class="text-muted small mb-1" style="white-space: pre-line;">
                                            {{ $producto->descripcion }}
                                        </div>
                                        <span class="badge badge-stock">Stock: {{ $producto->stock }}</span>
                                    </td>

                                    <td>
                                        <div class="d-flex justify-content-center align-items-center gap-2">
                                            <!-- Formulario para modificar cantidad -->
                                            <form action="{{ route('carrito.modificar') }}" method="POST" class="d-flex align-items-center" role="form" aria-label="Actualizar cantidad">
                                                @csrf
                                                <input type="hidden" name="id_producto" value="{{ $producto->id }}">
                                                <input
                                                    name="cantidad"
                                                    type="number"
                                                    value="{{ $producto->pivot->cantidad }}"
                                                    min="1"
                                                    max="{{ $producto->stock }}"
                                                    class="form-control form-control-sm text-center"
                                                    style="width: 4.5em;"
                                                    inputmode="numeric"
                                                    aria-label="Cantidad"
                                                >
                                                <button type="submit" class="btn btn-outline-success btn-sm ms-2" title="Actualizar cantidad">
                                                    <i class="bi bi-arrow-repeat"></i>
                                                </button>
                                            </form>

                                            <!-- Formulario para eliminar producto -->
                                            <form action="{{ route('carrito.eliminar') }}" method="POST" role="form" aria-label="Eliminar producto">
                                                @csrf
                                                <input type="hidden" name="id_producto" value="{{ $producto->id }}">
                                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Eliminar producto">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>

                                    <td class="text-end">
                                        <span class="fw-semibold">${{ number_format($subtotal, 2, '.', ',') }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                        <tfoot class="table-light">
                            <tr>
                                <td colspan="2" class="border-0"></td>
                                <td class="text-end fw-semibold">Subtotal</td>
                                <td class="text-end fw-bold">${{ number_format($total, 2, '.', ',') }}</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="border-0">
                                    <form action="{{ route('pago.index') }}" method="POST" class="d-flex justify-content-end">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-success">
                                            Finalizar compra
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('styles')
<style>

  .btn.btn-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 48px;           
    height: 48px;
    border-radius: 50%;
    background-color: #6c757d;
    color: #fff;
    padding: 0;         
    transition: transform .2s ease, background-color .2s ease;
  }
  .btn.btn-icon:hover {
    background-color: #5c636a;
    transform: scale(1.06);
  }
  .btn.btn-icon i {
    line-height: 1;         
    font-size: 1.5rem;     
  }

  /* 📱 Responsive */
  @media (max-width: 576px) {
    .btn.btn-icon { width: 40px; height: 40px; }
    .btn.btn-icon i { font-size: 1.3rem; }
  }
  @media (min-width: 992px) {
    .btn.btn-icon { width: 56px; height: 56px; }
    .btn.btn-icon i { font-size: 1.8rem; }
  }

  .badge.badge-stock {
    background-color: #f1f3f5; 
    color: #212529;           
    border: 1px solid #dee2e6; 
  }
</style>
@endpush

