@extends('admin.admin')

@section('content')
@php use Illuminate\Support\Facades\Storage; @endphp
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Categorías</h3>
    <a href="{{ route('categoria.create') }}" class="btn btn-primary btn-sm">+ Nueva categoría</a>
  </div>

  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger">{{ $errors->first('message') ?? 'Ocurrió un error' }}</div>
  @endif

  <div class="card">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table mb-0">
          <thead>
            <tr>
              <th style="width:80px;">ID</th>
              <th>Nombre</th>
              <th>Descripción</th>
              <th>Portada</th>
              <th style="width:180px;">Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse($categorias as $cat)
              <tr>
                <td>{{ $cat->id }}</td>
                <td>{{ $cat->nombre }}</td>
                <td>{{ Str::limit($cat->descripcion, 80) }}</td>
                <td>
                @if($cat->portada)
    <img src="{{ asset($cat->portada) }}" alt="Portada" style="width:60px;height:auto;">
  @else
    —
  @endif
                </td>
                <td>
                  <a href="{{ route('categoria.edit', $cat) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                  <form action="{{ route('categoria.destroy', $cat) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('¿Eliminar la categoría \"{{ $cat->nombre }}\"?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="text-center py-4">No hay categorías aún.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="mt-3">
    {{ $categorias->links() }}
  </div>
</div>
@endsection