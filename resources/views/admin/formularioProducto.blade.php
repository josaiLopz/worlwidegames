@extends('admin.admin')

@section('content')
<head>
<link rel="stylesheet" href="{{ asset('css/contenido.css') }}" rel="stylesheet">
</head>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">{{ ('Agregar nuevo producto') }}</div>
        <div class="card-body">
          <div class="col-md-6 offset-3">

            @php
              $editando = !empty($producto?->id);
            @endphp

            <form action="{{ route('producto.registrar') }}" method="post" enctype="multipart/form-data">
              @csrf
              @if ($editando)
                <input type="hidden" name="producto_id" value="{{ $producto->id }}">
              @endif

              <div class="form-group">
                <label>Nombre</label>
                <input class="form-control" type="text" name="nombre"
                       value="{{ old('nombre', $producto->nombre ?? '') }}">
              </div>

              <div class="form-group">
                <label>Descripción</label>
                <textarea class="form-control" name="descripcion" cols="30" rows="5">{{ old('descripcion', $producto->descripcion ?? '') }}</textarea>
              </div>

              <div class="mb-3">
                <label for="categoria_id" class="form-label">Categoría</label>
                <select name="categoria_id" id="categoria_id" class="form-control">
                  <option value="">-- Selecciona --</option>
                  @foreach(($categorias ?? collect()) as $cat)
                    <option value="{{ $cat->id }}" @selected(old('categoria_id', $producto->categoria_id ?? null) == $cat->id)>
                      {{ $cat->nombre }}
                    </option>
                  @endforeach
                </select>
                @error('categoria_id') <small class="text-danger">{{ $message }}</small> @enderror
              </div>

              <div class="form-group">
                <label>Precio</label>
                <input class="form-control" type="text" name="precio"
                       value="{{ old('precio', $producto->precio ?? '') }}">
              </div>
              <div class="mb-3">
    <label for="stock" class="form-label">Stock</label>
    <input type="number" min="0" name="stock" id="stock" class="form-control" value="{{ old('stock', $producto->stock ?? 0) }}">
</div>
              {{-- Mostrar imágenes existentes SOLO si está editando y hay --}}
              @if ($editando && isset($producto->imagenes) && $producto->imagenes->count())
                @foreach($producto->imagenes as $idx => $imagen)
                  <input type="hidden" name="idImagen[]" value="{{ $imagen->id }}">
                  <div class="form-group">
                    <label>Reemplazar imagen (opcional)</label>
                    <input class="form-control" type="file" name="imagen[]">
                  </div>
                  <div class="form-group">
                    <label>Descripción de la imagen</label>
                    <input class="form-control" type="text" name="descImagen[]"
                           value="{{ old('descImagen.'.$idx, $imagen->descripcion) }}">
                  </div>
                  <div class="form-group">
                    {{-- Si guardas en disco public --}}
                    <img src="/{{ $imagen->ruta }}" alt="" style="max-width:100px;">
                  </div>
                @endforeach
              @endif

              {{-- SIEMPRE mostrar al menos un set para nuevas imágenes --}}
              <div id="imagenes-container">
                <div class="form-group">
                  <label>Imagen</label>
                  <input class="form-control" type="file" name="imagen[]">
                </div>
                <div class="form-group">
                  <label>Descripción de la imagen</label>
                  <input class="form-control" type="text" name="descImagen[]">
                </div>
              </div>

              <button type="button" class="btn btn-secondary btn-sm" onclick="agregarImagen()">+ Añadir otra imagen</button>

              <button class="btn btn-primary btn-sm" type="submit">Registrar</button>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function agregarImagen() {
  let container = document.getElementById("imagenes-container");
  let div = document.createElement("div");
  div.innerHTML = `
    <div class="form-group">
      <label>Imagen</label>
      <input class="form-control" type="file" name="imagen[]">
    </div>
    <div class="form-group">
      <label>Descripción de la imagen</label>
      <input class="form-control" type="text" name="descImagen[]">
    </div>
  `;
  container.appendChild(div);
}
</script>
@endsection
