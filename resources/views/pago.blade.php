@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-9">
            <table class="table text-center">
                <thead>
                    <tr>
                        <th>Código promocional</th>
                        <th>Dirección de envío</th>
                        <th>Método de pago</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        {{-- Código promocional --}}
                        <td>
                            <div class="offset-md-2 col-8">
                                <form method="post" action="{{ route('pago.aplicardescuento') }}">
                                    @csrf
                                    <input type="text" class="form-control form-control-sm" name="codigoPromo" value="{{ $codigoIngresado ?? '' }}">
                                    @if (isset($porcentajeDescuento) && $porcentajeDescuento > 0)
                                        <small class="text-success">Descuento aplicado: {{ $porcentajeDescuento }}%</small>
                                    @elseif (isset($codigoIngresado))
                                        <small class="text-danger">Código inválido o expirado</small>
                                    @endif
                                    <button class="btn btn-outline-success btn-sm mt-2" type="submit">Aplicar</button>
                                </form>
                            </div>
                        </td>

                        {{-- Dirección de envío --}}
                        <td>
                            @if (!empty($direccion))
                                <div class="card">
                                    <div class="card-body">
                                        @if (!empty($estado))
                                            <div class="card-text">{{ $estado }}</div>
                                        @endif
                                        <div class="card-text">{{ $ciudad }}</div>
                                        <div class="card-text">{{ $direccion }}</div>
                                        <div class="card-text">{{ $codigo }}</div>
                                        <div class="card-text">{{ $telefono }}</div>
                                    </div>
                                    <div class="card-footer">
                                        <a href="{{ route('perfil.modificar') }}" class="btn btn-outline-success btn-sm">Editar</a>
                                    </div>
                                </div>
                            @else
                                <a href="{{ route('perfil.editar') }}" class="btn btn-outline-success btn-sm">Añadir Dirección</a>
                            @endif
                        </td>

                        {{-- Método de pago --}}
                        <td>
                            <select name="metodoPago" id="metodoPago" class="form-control form-control-sm">
                                @foreach ($plataformas as $plataforma)
                                    <option value="{{ $plataforma->id }}">{{ $plataforma->nombre }}</option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Resumen del pedido --}}
        <div class="col-md-3">
            <form action="{{ route('pay') }}" method="post" target="_blank">
                @csrf
                {{-- Hidden input para enviar el método de pago seleccionado --}}
                <input type="hidden" name="metodoPago" id="metodoPagoHidden">

                <table class="table">
                    <tr class="table-success text-center">
                        <td colspan="2">Resumen del pedido</td>
                    </tr>
                    <tr>
                        <td>Precio total</td>
                        <td>${{ $subtotalProductos ?? '0' }}</td>
                    </tr>
                    <tr>
                        <td>Envío</td>
                        <td>${{ $envio->precio ?? '0' }}</td>
                    </tr>
                    <tr>
                        <td>Impuestos</td>
                        <td>${{ $impuestos ?? '0'}}</td>
                    </tr>
                    <tr>
                        <td>Descuento</td>
                        <td>${{ $descuento ?? '0'}}</td>
                    </tr>
                    <tr>
                        <td>Total</td>
                        <td>${{ $total ?? '0'}}</td>
                    </tr>
                    {{-- Botón debajo del total --}}
                    <tr>
                        <td colspan="2" class="text-center">
                            <button class="btn btn-primary btn-sm mt-2" type="submit">Confirmar pedido</button>
                        </td>
                    </tr>
                </table>
            </form>
        </div>
    </div>
</div>

<script>
    const select = document.getElementById('metodoPago');
    const hiddenInput = document.getElementById('metodoPagoHidden');

    select.addEventListener('change', function() {
        hiddenInput.value = select.value;
    });

    // Inicializar valor al cargar la página
    hiddenInput.value = select.value;
</script>
@endsection
