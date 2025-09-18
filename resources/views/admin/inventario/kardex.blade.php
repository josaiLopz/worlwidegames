@extends('admin.admin')

@section('content')
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Kardex: {{ $producto->nombre }}</h3>
    <div>
      <a class="btn btn-sm btn-outline-secondary" href="{{ route('inventario.index') }}">Volver</a>
      <a class="btn btn-sm btn-outline-success" href="{{ route('inventario.movimiento.create', $producto) }}">Nuevo movimiento</a>
    </div>
  </div>

  <div class="card">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>Fecha</th>
            <th>Tipo</th>
            <th class="text-end">Cantidad</th>
            <th class="text-end">Stock anterior</th>
            <th class="text-end">Stock nuevo</th>
            <th>Motivo</th>
            <th>Ref</th>
            <th>Usuario</th>
          </tr>
        </thead>
        <tbody>
          @forelse($movimientos as $m)
            <tr>
              <td>{{ $m->created_at->format('Y-m-d H:i') }}</td>
              <td>{{ ucfirst($m->tipo) }}</td>
              <td class="text-end">{{ $m->cantidad }}</td>
              <td class="text-end">{{ $m->stock_anterior }}</td>
              <td class="text-end">{{ $m->stock_nuevo }}</td>
              <td>{{ $m->motivo }}</td>
              <td>{{ $m->referencia }}</td>
              <td>{{ optional($m->user)->name ?? '—' }}</td>
            </tr>
          @empty
            <tr><td colspan="8" class="text-center py-4">Sin movimientos</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">
      {{ $movimientos->links() }}
    </div>
  </div>
</div>
@endsection
