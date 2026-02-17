@php
    $isEdit = isset($cuenta);
@endphp

<div class="form-group mb-3">
    <label>Plataforma de Pago</label>
    <select name="plataforma_pago_id" class="form-control" required>
        <option value="">Seleccionar</option>
        @foreach($plataformas as $plataforma)
            <option value="{{ $plataforma->id }}"
                @if($isEdit && $cuenta->plataforma_pago_id == $plataforma->id) selected @endif>
                {{ $plataforma->nombre }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group mb-3">
    <label>Tipo de Cuenta</label>
    <select name="tipo_cuenta" id="tipo_cuenta" class="form-control" required>
         <!-- <option value="tarjeta" @if($isEdit && $cuenta->tipo_cuenta=='tarjeta') selected @endif>Tarjeta</option>
        <option value="banco" @if($isEdit && $cuenta->tipo_cuenta=='banco') selected @endif>Banco</option> -->
        <option value="paypal" @if($isEdit && $cuenta->tipo_cuenta=='paypal') selected @endif>PayPal</option>
    </select>
</div>

<div class="form-group mb-3" id="campo_tarjeta" style="display:none;">
    <label>Número de Tarjeta</label>
    <input type="text" name="numero_cuenta" class="form-control"
        value="{{ $isEdit ? $cuenta->numero_cuenta : '' }}">
</div>

<div class="form-group mb-3" id="campo_banco" style="display:none;">
    <label>Banco</label>
    <input type="text" name="banco" class="form-control" value="{{ $isEdit ? $cuenta->banco : '' }}">
    <label>Número de Cuenta</label>
    <input type="text" name="numero_cuenta" class="form-control" value="{{ $isEdit ? $cuenta->numero_cuenta : '' }}">
</div>

<div class="form-group mb-3" id="campo_paypal" style="display:none;">
    <label>Correo de PayPal</label>
    <input type="email" name="correo_paypal" class="form-control"
        value="{{ $isEdit ? $cuenta->correo_paypal : '' }}">

    <label>Client ID</label>
    <input type="text" name="paypal_client_id" class="form-control"
        value="{{ $isEdit ? $cuenta->paypal_client_id : '' }}">

    <label>Secret</label>
    <input type="text" name="paypal_secret" class="form-control"
        value="{{ $isEdit ? $cuenta->paypal_secret : '' }}">
</div>

<div class="form-group mb-3">
    <label>Titular</label>
    <input type="text" name="titular" class="form-control" value="{{ $isEdit ? $cuenta->titular : '' }}" required>
</div>

<script>
    function mostrarCampos() {
        let tipo = document.getElementById('tipo_cuenta').value;
        document.getElementById('campo_tarjeta').style.display = tipo=='tarjeta' ? 'block' : 'none';
        document.getElementById('campo_banco').style.display = tipo=='banco' ? 'block' : 'none';
        document.getElementById('campo_paypal').style.display = tipo=='paypal' ? 'block' : 'none';
    }

    document.getElementById('tipo_cuenta').addEventListener('change', mostrarCampos);
    window.onload = mostrarCampos;
</script>
