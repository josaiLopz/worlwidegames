@extends('admin.admin')

@section('content')
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Categoría: {{ $categoria->nombre }}</h3>
    <div>
      <a href="{{ route('categoria.edit', $categoria) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
      <a href="{{ route('categoria.index') }}" class="btn btn-sm btn-secondary">Volver</a>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <dl class="row mb-0">
        <dt class="col-sm-2">ID</dt>
        <dd class="col-sm-10">{{ $categoria->id }}</dd>

        <dt class="col-sm-2">Nombre</dt>
        <dd class="col-sm-10">{{ $categoria->nombre }}</dd>

        <dt class="col-sm-2">Descripción</dt>
        <dd class="col-sm-10">{{ $categoria->descripcion ?? '—' }}</dd>
      </dl>
    </div>
  </div>
</div>
@endsection
