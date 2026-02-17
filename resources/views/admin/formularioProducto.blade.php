@extends('admin.admin')

@section('content')
@php
    $editando = !empty($producto?->id);
@endphp

<div class="container-fluid">

    {{-- Encabezado --}}
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="d-flex align-items-center">
            <a href="{{ route('producto.index') }}" class="btn btn-light border me-2">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h5 class="mb-0">{{ $editando ? 'Editar Producto' : 'Agregar Producto' }}</h5>
                @if($editando)
                    <small class="text-muted">ID: {{ $producto->id }}</small>
                @endif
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

                {{-- Columna principal (formulario) --}}
                <div class="col-lg-8">
                    <form action="{{ route('producto.registrar') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if($editando)
                            <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                        @endif

                        {{-- Nombre --}}
                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="nombre" class="form-control form-control-lg" 
                                   value="{{ old('nombre', $producto->nombre ?? '') }}" required>
                        </div>

                        {{-- Descripción --}}
                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea class="form-control" name="descripcion" rows="4" required>{{ old('descripcion', $producto->descripcion ?? '') }}</textarea>
                        </div>

                        {{-- Categoría --}}
                        <div class="mb-3">
                            <label class="form-label">Categoría</label>
                            <select name="categoria_id" class="form-select" style="padding: 0.5rem; font-size: 1rem; border-radius: 0.5rem;" required>
                                <option value="">-- Selecciona --</option>
                                @foreach(($categorias ?? collect()) as $cat)
                                    <option value="{{ $cat->id }}" @selected(old('categoria_id', $producto->categoria_id ?? null) == $cat->id)>
                                        {{ $cat->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        {{-- Cuenta Receptora --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Cuenta Receptora</label>
                            <select name="cuenta_receptora_id" class="form-select" style="padding: 0.5rem; font-size: 1rem; border-radius: 0.5rem;" required>
                                <option value="" disabled selected>-- Seleccionar cuenta --</option>
                                @foreach($cuentasReceptoras as $cuenta)
                                    @php
                                        $detalle = '';
                                        if($cuenta->tipo_cuenta === 'paypal') {
                                            $detalle = $cuenta->correo_paypal;
                                        } elseif(in_array($cuenta->tipo_cuenta, ['banco', 'tarjeta'])) {
                                            $detalle = '****' . substr($cuenta->numero_cuenta, -4); // últimos 4 dígitos
                                        }
                                    @endphp
                                    <option value="{{ $cuenta->id }}" 
                                        @selected(old('cuenta_receptora_id', $producto->cuenta_receptora_id ?? null) == $cuenta->id)>
                                        {{ $cuenta->titular }} - {{ ucfirst($cuenta->tipo_cuenta) }} - {{ $detalle }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Precio y Stock --}}
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Precio</label>
                                <input type="number" step="0.01" name="precio" class="form-control"
                                       value="{{ old('precio', $producto->precio ?? '') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Stock</label>
                                <input type="number" min="0" name="stock" class="form-control"
                                       value="{{ old('stock', $producto->stock ?? 0) }}" required>
                            </div>
                        </div>

                        {{-- Imágenes existentes --}}
                        @if($editando && isset($producto->imagenes))
                            <h6>Imágenes existentes</h6>
                            <div class="row g-3" id="imagenes-existentes">
                                @foreach($producto->imagenes as $idx => $imagen)
                                    @if($imagen->ruta)
                                        <div class="col-6 col-md-4 col-lg-3 position-relative imagen-container">
                                            <div class="card shadow-sm">
                                                <img id="preview-{{ $idx }}" src="/{{ $imagen->ruta }}" class="card-img-top img-fluid" alt="Imagen producto">
                                                <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1" onclick="quitarImagenExistente({{ $idx }})">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                                <div class="card-body p-2">
                                                    <label class="form-label small mb-1">Reemplazar imagen</label>
                                                    <input type="file" name="imagen[{{ $idx }}]" class="form-control form-control-sm mb-1" onchange="previewImagen(event, {{ $idx }})">
                                                    <label class="form-label small mb-1">Descripción</label>
                                                    <input type="text" name="descImagen[{{ $idx }}]" class="form-control form-control-sm" value="{{ old('descImagen.'.$idx, $imagen->descripcion) }}">
                                                    <input type="hidden" name="idImagen[{{ $idx }}]" value="{{ $imagen->id }}">
                                                    <input type="hidden" name="quitarImagen[{{ $idx }}]" id="quitar-{{ $idx }}" value="0">
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @endif

                        {{-- Nuevas imágenes --}}
                        <h6 class="mt-3">Agregar nuevas imágenes</h6>
                        <div class="row g-3" id="imagenes-nuevas"></div>
                        <button type="button" class="btn btn-secondary mb-3 mt-2" onclick="agregarImagen()">+ Añadir imagen</button>

                        {{-- Botón flotante --}}
                        <button type="submit" class="btn btn-info btn-sm btn-flotante shadow">
                            <i class="bi bi-save"></i> {{ $editando ? 'Actualizar' : 'Registrar' }}
                        </button>
                    </form>
                </div>

                {{-- Columna lateral --}}
                <div class="col-lg-4">
                    @if($editando)
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body">
                                <strong>Información rápida:</strong>
                                <div><strong>Nombre:</strong> {{ $producto->nombre }}</div>
                                <div><strong>Stock:</strong> {{ $producto->stock }}</div>
                                <div><strong>Precio:</strong> ${{ number_format($producto->precio, 2) }}</div>
                            </div>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
/* === ESTILOS UNIFICADOS CON LA VISTA DE USUARIOS === */

/* Tipografía general */
body, .form-control, .form-select, .btn {
    font-family: 'Poppins', sans-serif;
}

/* Cards */
.card {
    border-radius: .75rem;
    box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.08), 0 0.25rem 0.5rem rgba(0,0,0,0.05);
}

/* Inputs */
.form-control, .form-select {
    border-radius: 0.5rem;
    transition: all 0.2s;
}
.form-control:focus, .form-select:focus {
    border-color: #4e73df;
    box-shadow: 0 0 0 0.2rem rgba(78,115,223,0.25);
}

/* Botones */
.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.8rem;
}

.btn-info {
    background-color: #0dcaf0;
    border-color: #0dcaf0;
    color: #fff;
    font-weight: 500;
}
.btn-info:hover {
    background-color: #31d2f2;
    border-color: #31d2f2;
}

.btn-danger {
    background-color: #dc3545;
    border-color: #dc3545;
    color: #fff;
}
.btn-danger:hover {
    background-color: #bb2d3b;
    border-color: #b02a37;
}

.btn-secondary {
    background-color: #6c757d;
    border-color: #6c757d;
    color: #fff;
}
.btn-secondary:hover {
    background-color: #5c636a;
    border-color: #565e64;
}

/* Botón flotante */
.btn-flotante {
    position: fixed;
    bottom: 30px;
    right: 30px;
    border-radius: 50px;
    padding: 0.6rem 1.2rem;
    font-size: 0.9rem;
    z-index: 1050;
    transition: all 0.3s ease;
}
.btn-flotante:hover {
    transform: scale(1.05);
}

/* Imágenes */
#imagenes-existentes img, #imagenes-nuevas img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 0.5rem;
    transition: transform 0.2s;
}
#imagenes-existentes img:hover, #imagenes-nuevas img:hover {
    transform: scale(1.05);
}

.imagen-container {
    position: relative;
}
.imagen-container .btn-danger {
    position: absolute;
    top: 5px;
    right: 5px;
    z-index: 10;
    border-radius: 50%;
    padding: 0.25rem 0.4rem;
    font-size: 0.9rem;
    opacity: 0.9;
    transition: opacity 0.2s;
}
.imagen-container .btn-danger:hover {
    opacity: 1;
}

.col-lg-4 .card {
    background: #f8f9fc;
}

h6 {
    font-weight: 600;
    margin-top: 1rem;
    margin-bottom: 0.5rem;
    border-bottom: 1px solid #dee2e6;
    padding-bottom: 0.25rem;
}

/* Texto general más pequeño */
body, .form-control, .form-select, .btn, label, small {
    font-size: 0.85rem !important;
}

/* Encabezados */
h1, h2, h3, h4, h5, h6 {
    font-size: inherit;
    font-weight: 600;
}

/* Título principal (Editar / Agregar Producto) */
h2 {
    font-size: 1.25rem !important;
}

/* Textos de tarjetas y descripciones */
.card-body, .form-label, .text-muted {
    font-size: 0.85rem !important;
}
</style>
@endpush

@push('scripts')
<script>
function previewImagen(event, idx) {
    const input = event.target;
    const preview = document.getElementById('preview-' + idx);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => preview.src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}

function quitarImagenExistente(idx) {
    if(confirm("¿Deseas quitar esta imagen?")) {
        document.getElementById('quitar-' + idx).value = 1;
        const container = document.getElementById('preview-' + idx).closest('.imagen-container');
        container.style.display = 'none';
    }
}

function agregarImagen() {
    const container = document.getElementById("imagenes-nuevas");
    const div = document.createElement("div");
    div.classList.add("col-6","col-md-4","col-lg-3","position-relative");
    div.innerHTML = `
        <div class="card shadow-sm p-2">
            <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1" onclick="this.closest('.col-6').remove()">
                <i class="bi bi-x-lg"></i>
            </button>
            <input type="file" name="imagenNueva[]" class="form-control form-control-sm mb-1" onchange="previewNuevaImagen(event)">
            <input type="text" name="descImagenNueva[]" class="form-control form-control-sm mb-1" placeholder="Descripción" required>
            <img src="#" class="img-fluid d-none mt-1" style="height:150px; object-fit:cover; border-radius:5px;" alt="Preview nueva imagen">
        </div>
    `;
    container.appendChild(div);
}

function previewNuevaImagen(event) {
    const input = event.target;
    const img = input.nextElementSibling.nextElementSibling || input.nextElementSibling;
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            img.src = e.target.result;
            img.classList.remove('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush

@endsection
