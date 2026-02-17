@extends('layouts.app')

@section('content')
<div class="container text-center mt-5">
    <h3>Finalizar pago</h3>
    <p>Monto a pagar: <strong>${{ number_format($total, 2) }}</strong> MXN</p>

    <div id="paypal-button-container" class="mt-4"></div>
</div>

{{-- Script oficial de PayPal con tu Client ID --}}
<script src="https://www.paypal.com/sdk/js?client-id={{ $clientId }}&currency=MXN"></script>

<script>
paypal.Buttons({
    createOrder: function(data, actions) {
        return '{{ $orderId }}'; 
    },
    onApprove: function(data, actions) {
        window.location.href = "{{ route('approval') }}";
    },
    onCancel: function(data) {
        window.location.href = "{{ route('cancelled') }}";
    },
    style: {
        layout: 'vertical',
        color: 'blue',
        shape: 'rect',
        label: 'paypal'
    }
}).render('#paypal-button-container');
</script>
@endsection
