@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Pago Aprobado</div>

                <div class="card-body">
                    <div class="alert alert-success" role="alert">
                        ¡Tu pago ha sido aprobado exitosamente!
                    </div>

                    <p>Gracias por tu compra {{ $name }}. Tu pedido ha sido procesado.</p>
                    <p>Monto pagado: <strong>{{$amount}} {{ $currency}}</strong></p>

                    <div class="mt-4">
                        <a href="{{ route('welcome') }}" class="btn btn-primary">Volver al inicio</a>
                        <a href="" class="btn btn-secondary" target="_blank">Generar Recibo (PDF)</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
