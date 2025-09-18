@extends('admin.admin')

@section('content')
<div class="container">
  <h3 class="mb-3">Movimiento de inventario — {{ $producto->nombre }}</h3>

  @if($errors->any())
    <div class="alert alert-danger">{{ $errors->first('message') ?? 'Datos inválidos' }}</div>
  @endif

  <div class="card">
    <div class="card-body">
      <form method="POST" action="{{ route('inventario.movimiento.store', $producto) }}">
        @csrf
        <div class="row g-3">
          <div class="col-md-3">
            <label class="form-label">Tipo</label>
            <select name="tipo" class="form-control" required>
              <option value="entrada">Entrada</option>
              <option value="salida">Salida</option>
              <option value="ajuste">Ajuste (+)</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Cantidad</label>
            <input type="number" name="cantidad" class="form-control" min="1" value="{{ old('cantidad',1) }}" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Motivo</label>
            <input type="text" name="motivo" class="form-control" value="{{ old('motivo') }}">
          </div>
          <div class="col-md-6">
            <label class="form-label">Referencia</label>
            <input type="text" name="referencia" class="form-control" value="{{ old('referencia') }}">
          </div>
        </div>
        <div class="mt-3 d-flex gap-2">
          <button class="btn btn-primary">Guardar</button>
          <a class="btn btn-secondary" href="{{ route('inventario.kardex', $producto) }}">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
