@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        {{-- Carrito / Código promocional --}}
        <div class="col-md-6">
            <form method="post" action="{{ route('pago.aplicardescuento') }}">
                @csrf
                <label>Código promocional:</label>
                <input type="text" name="codigoPromo" class="form-control form-control-sm" 
                       value="{{ $codigoIngresado ?? '' }}">
                @if(isset($porcentajeDescuento) && $porcentajeDescuento > 0)
                    <small class="text-success">Descuento aplicado: {{ $porcentajeDescuento }}%</small>
                @elseif(isset($codigoIngresado))
                    <small class="text-danger">Código inválido o expirado</small>
                @endif
                <button class="btn btn-outline-success btn-sm mt-2">Aplicar</button>
            </form>

            {{-- Dirección de envío --}}
            <div class="mt-3">
                <h6>Informaci&oacute;n de contacto</h6>
                @if($direccion)
                    <p>{{ $direccion }}, {{ $ciudad }}, {{ $estado }}, {{ $codigo ?? '' }}<br>
                    Tel: {{ $telefono ?? '' }}</p>
                    <a href="{{ route('perfil.editar') }}" class="btn btn-outline-primary btn-sm">Editar</a>
                @else
                    <a href="{{ route('perfil.editar') }}" class="btn btn-outline-primary btn-sm">Agregar dirección</a>
                @endif
            </div>

            {{-- Método de pago --}}
            <div class="mt-3">
                <label>Método de pago:</label>
                <select id="metodoPago" class="form-control form-control-sm">
                    @foreach($plataformas as $plataforma)
                        <option value="{{ $plataforma->id }}">{{ $plataforma->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Resumen del pedido --}}
        <div class="col-md-6">
            <form action="{{ route('pay') }}" method="post" target="_blank">
                @csrf
                <input type="hidden" name="metodoPago" id="metodoPagoHidden">
                <table class="table">
                    <tr class="table-success text-center">
                        <td colspan="2">Resumen del pedido</td>
                    </tr>
                    <tr>
                        <td>Subtotal productos</td>
                        <td>${{ number_format($subtotalProductos, 2, '.', ',') }}</td>
                    </tr>
                    <tr>
                        <td>Envío</td>
                        <td>${{ number_format($envio->precio ?? 0, 2, '.', ',') }}</td>
                        </tr>
                    <tr>
                        <td>Impuestos</td>
                        <td>${{ number_format($impuestos, 2, '.', ',') }}</td>
                    </tr>
                    <tr>
                        <td>Descuento</td>
                        <td>${{ number_format($descuento ?? 0, 2, '.', ',') }}</td>
                        </tr>
                    <tr>
                        <td>Total</td>
                        <td>${{ number_format($total, 2, '.', ',') }}</td>
                    </tr>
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
<br><br><br><br>
@includeWhen(!empty($footer->content), 'admin.footer.show', ['footer' => $footer])

<script>
const select = document.getElementById('metodoPago');
const hiddenInput = document.getElementById('metodoPagoHidden');
select.addEventListener('change', () => hiddenInput.value = select.value);
hiddenInput.value = select.value;
</script>
@endsection
