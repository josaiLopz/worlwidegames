@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h4 mb-0">Tu carrito</h1>
                <a class="btn btn-icon" href="{{ url('/home') }}" title="Seguir comprando">
                    <i class="bi bi-cart-plus"></i>
                </a>
            </div>

            <div class="card shadow-sm">
                @if ($errors->any())
                    <div class="alert alert-danger m-3">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0 carrito-table">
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
                                    $promo = $producto->codigosPromocionales()
                                                    ->where('fecha_ini', '<=', now())
                                                    ->where('fecha_fin', '>=', now())
                                                    ->first();
                                    $precioUnitario = $promo
                                                    ? ($promo->tipo === 'fijo'
                                                        ? max($producto->precio - $promo->descuento, 0)
                                                        : round($producto->precio * (1 - $promo->descuento / 100), 2))
                                                    : $producto->precio;
                                    $subtotal = $precioUnitario * $producto->pivot->cantidad;
                                    $total += $subtotal;
                                @endphp

                                <tr class="carrito-item">
                                    <td data-label="Producto">
                                        <img
                                            src="{{ asset($producto->imagenes->first()->ruta ?? 'img/default.png') }}"
                                            alt="Imagen de {{ $producto->nombre }}"
                                            class="img-fluid rounded border carrito-img"
                                            style="max-width: 96px; max-height: 96px; object-fit: cover;"
                                        >
                                    </td>

                                    <td data-label="Detalles">
                                        <div class="fw-semibold">{{ $producto->nombre }}</div>
                                        <div class="text-muted small mb-1" style="white-space: pre-line;">
                                            {{ $producto->descripcion }}
                                        </div>
                                        <span class="badge badge-stock">Stock: {{ $producto->stock }}</span>

                                        @if($promo)
  <div class="mt-1">
    <del class="text-muted d-inline-block me-1">
      $ {{ number_format($producto->precio, 2, '.', ',') }}
    </del>
    <span class="fw-bold text-danger">
      $ {{ number_format($precioUnitario, 2, '.', ',') }}
    </span>
    <span class="badge bg-warning text-dark ms-1">
      {{ $promo->tipo === 'fijo' ? '$'.$promo->descuento : $promo->descuento.'%' }} OFF
    </span>
  </div>
@endif
                                    </td>

                                    <td data-label="Cantidad">
                                        <div class="acciones-cantidad">
                                            <form action="{{ route('carrito.modificar') }}" method="POST" class="d-flex align-items-center justify-content-center flex-wrap gap-2">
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
                                                >
                                                <button type="submit" class="btn btn-outline-success btn-sm">
                                                    <i class="bi bi-arrow-repeat"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('carrito.eliminar') }}" method="POST" class="mt-1">
                                                @csrf
                                                <input type="hidden" name="id_producto" value="{{ $producto->id }}">
                                                <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>

                                    <td data-label="Subtotal" class="text-end">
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
<br><br><br><br>

@includeWhen(!empty($footer->content), 'admin.footer.show', ['footer' => $footer])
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
@media (max-width: 768px) {
  .carrito-table thead {
    display: none;
  }
  .carrito-item {
    display: flex;
    flex-direction: column;
    background: #fff;
    border: 1px solid #dee2e6;
    border-radius: 0.75rem;
    margin-bottom: 1rem;
    padding: 1rem;
  }
  .carrito-item td {
    display: block;
    text-align: left !important;
    border: none !important;
    padding: 0.4rem 0;
  }
  .carrito-item td:first-child {
    text-align: center;
  }
  .carrito-img {
    width: 100%;
    max-width: 120px;
    margin: 0 auto 0.5rem auto;
  }
  .acciones-cantidad {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
  }
  .acciones-cantidad form {
    width: 100%;
    display: flex;
    justify-content: center;
  }
  .acciones-cantidad input {
    width: 70px !important;
  }
  .carrito-item td[data-label="Subtotal"] {
    text-align: center !important;
    font-size: 1rem;
    margin-top: 0.5rem;
  }
  tfoot {
    text-align: center;
  }
  tfoot td {
    display: block;
    text-align: center !important;
  }
  tfoot form {
    justify-content: center !important;
  }
}
</style>
@endpush
