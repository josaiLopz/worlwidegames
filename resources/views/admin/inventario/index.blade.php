@extends('admin.admin')

@section('content')
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Inventario</h3>
    <form class="d-flex" method="GET" action="{{ route('inventario.index') }}">
      <input type="text" class="form-control form-control-sm me-2" name="q" placeholder="Buscar producto..." value="{{ $q }}">
      <button class="btn btn-sm btn-outline-secondary">Buscar</button>
    </form>
  </div>

  @if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif
  @if($errors->any()) <div class="alert alert-danger">{{ $errors->first('message') }}</div> @endif

  <div class="card">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>Producto</th>
            <th class="text-end">Stock actual</th>
            <th style="width:220px;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($productos as $p)
            <tr>
              <td>{{ $p->nombre }}</td>
              <td class="text-end">{{ $p->stock_actual }}</td>
              <td>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('inventario.kardex', $p) }}">Kardex</a>
                <a class="btn btn-sm btn-outline-success" href="{{ route('inventario.movimiento.create', $p) }}">Nuevo movimiento</a>
              </td>
            </tr>
          @empty
            <tr><td colspan="3" class="text-center py-4">Sin productos</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">
      {{ $productos->links() }}
    </div>
  </div>
</div>
@endsection
