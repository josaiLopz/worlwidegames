@extends('admin.admin')

@section('content')
<div class="container-fluid">

  {{-- Encabezado --}}
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div class="d-flex align-items-center">
      <a href="{{ route('categoria.index') }}" class="btn btn-light border mr-2">
        <i class="bi bi-arrow-left"></i>
      </a>
      <div>
        <h3 class="mb-0">Editar categoría</h3>
        <small class="text-muted">ID: {{ $categoria->id }}</small>
      </div>
    </div>
  </div>

  {{-- Errores --}}
  @if($errors->any() && !$errors->has('message'))
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif
  @if($errors->has('message'))
    <div class="alert alert-danger">{{ $errors->first('message') }}</div>
  @endif

  <div class="card shadow-sm border-0">
    <div class="card-body pb-0">
      <div class="row">
        {{-- Columna principal (form) --}}
        <div class="col-lg-8">
          <form id="formCategoria"
                action="{{ route('categoria.update', $categoria) }}"
                method="POST"
                enctype="multipart/form-data">
            @method('PUT')
            @csrf

            {{-- Tu partial con los campos --}}
            @include('admin.categorias._form')

            {{-- Barra de acciones sticky (opcional, si tu partial ya trae botones, puedes eliminar este bloque) --}}
            <div class="form-actions-sticky">
              <div class="d-flex justify-content-between align-items-center">
                <!-- <a href="{{ route('categoria.index') }}" class="btn btn-outline-secondary">
                  Cancelar
                </a> -->
                <!-- <button type="submit" class="btn btn-primary">
                  <i class="bi bi-save mr-1"></i> Guardar cambios
                </button> -->
              </div>
            </div>
          </form>
        </div>

        {{-- Columna lateral (preview) --}}
        <div class="col-lg-4">
          <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white">
              <strong><i class="bi bi-image mr-1"></i> Portada</strong>
            </div>
            <div class="card-body">
              <div class="cover-preview">
                <img id="previewPortada"
                     class="img-fluid rounded"
                     src="{{ $categoria->portada ? asset($categoria->portada) : 'https://via.placeholder.com/800x500?text=Sin+portada' }}"
                     alt="Portada de {{ $categoria->nombre }}">
              </div>
              <div class="small text-muted mt-2">
                Sube una imagen (JPG/PNG). Recomendado: ≥ 800×500.
              </div>
              <div id="previewNombreArchivo" class="text-muted small mt-1"></div>
            </div>
          </div>

          {{-- Info rápida --}}
          <div class="card border-0 shadow-sm">
            <div class="card-body py-3">
              <div class="d-flex align-items-center">
                <i class="bi bi-info-circle text-primary mr-2"></i>
                <div class="small">
                  <div><strong>Nombre:</strong> {{ $categoria->nombre }}</div>
                  <div class="text-truncate" title="{{ $categoria->descripcion }}">
                    <strong>Descripción:</strong> {{ \Illuminate\Support\Str::limit($categoria->descripcion, 80) ?: '—' }}
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div> {{-- col-lg-4 --}}
      </div> {{-- row --}}
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
  /* Tarjeta */
  .card { border-radius: .5rem; }
  .card-header { border-bottom: 1px solid #eef1f5; }

  /* Barra de acciones pegajosa al final del form */
  .form-actions-sticky{
    position: sticky;
    bottom: 0;
    background: #fff;
    border-top: 1px solid #eef1f5;
    margin-top: 1rem;
    padding: .75rem 0;
  }

  /* Preview de portada */
  .cover-preview{
    background: #f6f7fb;
    border: 1px dashed #dfe3ea;
    border-radius: .5rem;
    padding: .5rem;
    text-align: center;
  }
  #previewPortada{
    max-height: 240px;
    object-fit: cover;
    width: 100%;
  }

  /* Inputs (por si el partial usa .form-control) */
  .form-control:focus{
    box-shadow: none;
    border-color: #86b7fe;
  }
</style>
@endpush

@push('scripts')
<script>
  // Vista previa de imagen al seleccionar archivo (no requiere tocar tu partial)
  (function(){
    const input = document.querySelector('input[name="portada"]');
    const img   = document.getElementById('previewPortada');
    const info  = document.getElementById('previewNombreArchivo');

    if (!input || !img) return;

    input.addEventListener('change', function(e){
      const file = this.files && this.files[0] ? this.files[0] : null;
      if(!file) return;

      // Validación básica de tipo
      if (!file.type.match(/^image\//)) {
        info.textContent = 'El archivo seleccionado no es una imagen válida.';
        return;
      }

      // Mostrar nombre
      info.textContent = file.name;

      // Preview
      const reader = new FileReader();
      reader.onload = function(ev){
        img.src = ev.target.result;
      };
      reader.readAsDataURL(file);
    });
  })();
</script>
@endpush
