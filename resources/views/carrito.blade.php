@extends('layouts.app')

@section('content')
<div class="container">
    <div class="offset-md-2 col-md-8">
            <a class="btn btn-primary" href="../home">Seguir comprando</a>
            <table class="table table-hover table-borderedless">
                <tbody>
                    @php $total = 0; @endphp
                    @foreach ($productos as $producto)
                    <tr>
                        <td><img src="{{ asset($producto->imagenes->first()->ruta) }}" alt=""></td>
                        <td>
    {{ $producto->nombre }}
    <div class="d-flex align-items-center gap-2 mt-2">
        <!-- Formulario para modificar cantidad -->
        <form action="{{ route('carrito.modificar') }}" method="POST" class="d-flex align-items-center">
            @csrf
            <input type="hidden" name="id_producto" value="{{ $producto->id }}">
            <input name="cantidad" type="number" value="{{ $producto->pivot->cantidad }}" class="form-control form-control-sm text-center me-1" style="width: 4em;">
            <button type="submit" class="btn btn-outline-success btn-sm" title="Actualizar cantidad">
                <i class="bi bi-arrow-repeat"></i>
            </button>
        </form>

        <!-- Formulario para eliminar producto -->
        <form action="{{ route('carrito.eliminar') }}" method="POST">
            @csrf
            <input type="hidden" name="id_producto" value="{{ $producto->id }}">
            <button type="submit" class="btn btn-outline-danger btn-sm" title="Eliminar producto">
                <i class="bi bi-trash"></i>
            </button>
        </form>
    </div>
</td>
                    <td>
                        <!-- <input type="number" class="text-center" placehoder="Cantidad" value="1" style="width: 3em;"> -->
                    </td>
                    <td>
                            @php
                            $subtotal = $producto->precio * $producto->pivot->cantidad;
                            $total = $total + $subtotal;
                            @endphp
                            <br><br><br>${{ $subtotal}}
                        </td>
                    </tr>
                    @endforeach
                   <form action="{{ route('pago.index') }}" method="POST">
                    @csrf
                    <tr>
                        <td></td>
                        <td><button type="submit" class="btn btn-outline-success btn-sm">Finalizar compra</button></td>
                        <td>Subtotal</td>
                        <td>{{ $total }}.00</td>
                    </tr>
                    </form>
                </tbody>
</div>
</div>
@endsection