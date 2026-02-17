@extends('admin.admin')

@section('content')
<div class="container py-4">
    <h4>Crear Código Promocional</h4>
    <form action="{{ route('admin.promocional.guardar') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="codigo" class="form-label">Código</label>
            <input type="text" name="codigo" id="codigo" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="tipo" class="form-label">Tipo de descuento</label>
            <select name="tipo" id="tipo" class="form-select" required>
                <option value="fijo">Descuento fijo (MXN)</option>
                <option value="porcentaje">Descuento por porcentaje (%)</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="descuento" class="form-label">Valor del descuento</label>
            <input type="number" name="descuento" id="descuento" class="form-control" required min="1">
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="fecha_ini" class="form-label">Fecha inicio</label>
                <input type="date" name="fecha_ini" id="fecha_ini" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="fecha_fin" class="form-label">Fecha fin</label>
                <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" required>
            </div>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="bi bi-save"></i> Guardar
        </button>
    </form>
</div>
@endsection
