@csrf
<div class="mb-3">
  <label for="nombre" class="form-label">Nombre</label>
  <input type="text" class="form-control @error('nombre') is-invalid @enderror"
         id="nombre" name="nombre"
         value="{{ old('nombre', $categoria->nombre ?? '') }}" maxlength="120" required>
  @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
  <label for="descripcion" class="form-label">Descripción (opcional)</label>
  <textarea class="form-control @error('descripcion') is-invalid @enderror"
            id="descripcion" name="descripcion" rows="4">{{ old('descripcion', $categoria->descripcion ?? '') }}</textarea>
  @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
  <label for="portada" class="form-label">Imagen de portada</label>
  <input type="file" class="form-control" id="portada" name="portada">
  @if(!empty($categoria->portada))
    <div class="mt-2">
      <img src="{{ asset($categoria->portada) }}" alt="Portada" style="max-width:150px;">
    </div>
  @endif
</div>
<div class="d-flex gap-2">
  <button type="submit" class="btn btn-primary">Guardar</button>
  <a href="{{ route('categoria.index') }}" class="btn btn-secondary">Cancelar</a>
</div>
