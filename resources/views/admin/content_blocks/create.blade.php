@extends('admin.admin')

@section('content')
<style>
/* ======== ESTILOS GENERALES ======== */
.content-blocks-form {
    max-width: 900px;
    margin: 0 auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    padding: 2rem 2.5rem;
}

h3 {
    text-align: center;
    font-weight: 600;
    color: #333;
    margin-bottom: 1.5rem;
}

/* ======== FORMULARIO ======== */
.form-label {
    font-weight: 500;
    color: #444;
}

.form-control, .form-select {
    border-radius: 8px;
    padding: 0.6rem 0.9rem;
    border: 1px solid #ced4da;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.form-control:focus, .form-select:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.15rem rgba(13,110,253,0.25);
}

/* ======== SECCIONES ======== */
#productosFields,
#bannerFields,
#textoFields,
#bannerFijoFields,
#portafolioFields,
#htmlFields {
    background: #f8f9fa;
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    padding: 1.5rem;
    margin-bottom: 1.8rem;
    transition: all 0.3s ease;
}

#productosFields h4,
#bannerFields h4,
#textoFields h4,
#bannerFijoFields h4,
#portafolioFields h4,
#htmlFields h4 {
    font-size: 1.1rem;
    font-weight: 600;
    color: #495057;
    margin-bottom: 1rem;
}

/* ======== BOTONES ======== */
.btn {
    border-radius: 8px;
    padding: 0.6rem 1.3rem;
    font-weight: 500;
    letter-spacing: 0.3px;
}

.btn-success {
    background-color: #198754;
    border: none;
}

.btn-success:hover {
    background-color: #157347;
}

.btn-secondary {
    background-color: #6c757d;
    border: none;
}

.btn-secondary:hover {
    background-color: #5c636a;
}

/* ======== CHECKBOX Y OTROS ======== */
.form-check-label {
    margin-left: 0.3rem;
    color: #444;
}

/* ======== RESPONSIVO ======== */
@media (max-width: 768px) {
    .content-blocks-form {
        padding: 1.5rem;
    }

    h3 {
        font-size: 1.5rem;
    }
}
</style>

<div class="container-fluid py-4">
    <h3>Contenido para: <span class="">{{ $page->title }}</span></h3>

    <form id="createBlockForm" class="content-blocks-form" action="{{ route('admin.content_blocks.store', $page->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Tipo de bloque --}}
        <div class="mb-4">
            <label for="type" class="form-label">Tipo de bloque</label>
            <select name="type" id="type" class="form-select" required>
                <option value="">Selecciona un tipo</option>
                @foreach($types as $key => $label)
                    <option value="{{ $key }}" {{ old('type') == $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('type')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Productos --}}
        <div id="productosFields" style="display:none;">
            <h4>Configuración de productos</h4>
            <div class="form-check">
                <input type="checkbox" name="content[show_all]" value="1" class="form-check-input" id="show_all" {{ old('content.show_all') ? 'checked' : '' }}>
                <label for="show_all" class="form-check-label">Mostrar todos los productos</label>
            </div>
        </div>

        {{-- Banner --}}
        <div id="bannerFields" style="display:none;">
            <h4>Configuración del banner</h4>
            <div class="mb-3">
                <label class="form-label">Imágenes para banner (múltiples)</label>
                <!-- <input type="file" name="images[]" multiple class="form-control" accept="image/*"> -->
                <input type="file" id="images" name="images[]" class="form-control" multiple accept="image/*">
                <div id="previewContainer" class="mt-3 d-flex flex-wrap gap-2"></div>
                @error('images.*')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Altura</label>
                    <input type="text" name="styles[height]" class="form-control" value="{{ old('styles.height', '300px') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Ancho</label>
                    <input type="text" name="styles[width]" class="form-control" value="{{ old('styles.width', '100%') }}">
                </div>
            </div>
        </div>

        {{-- Texto --}}
        <div id="textoFields" style="display:none;">
            <h4>Bloque de texto</h4>
            <div class="mb-3">
                <label class="form-label">Texto</label>
                <textarea id="content_text" name="content[text]" class="form-control" rows="8">{{ old('content.text') }}</textarea>
                @error('content.text')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Color de texto</label>
                    <input type="color" name="styles[color]" class="form-control" value="{{ old('styles.color', '#000000') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tamaño de fuente</label>
                    <input type="text" name="styles[font_size]" class="form-control" value="{{ old('styles.font_size', '16px') }}">
                </div>
            </div>
        </div>

        {{-- Banner fijo --}}
        <div id="bannerFijoFields" style="display:none;">
            <h4>Banner fijo</h4>
            <div class="mb-3">
                <label class="form-label">Imagen del banner</label>
                <!-- <input type="file" name="image" class="form-control" accept="image/*"> -->
                <input type="file" id="bannerImage" name="image" class="form-control" accept="image/*">

                <div class="mt-3">
        <img id="bannerPreview" 
             src="#" 
             alt="Vista previa del banner" 
             class="img-fluid rounded shadow-sm border"
             style="display:none; max-height: 200px; object-fit: cover;">
    </div>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Ancho</label>
                    <input type="text" name="styles[width]" class="form-control" value="{{ old('styles.width', '100%') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Altura</label>
                    <input type="text" name="styles[height]" class="form-control" value="{{ old('styles.height', '300px') }}">
                </div>
            </div>
            <div class="mb-3 mt-3">
                <label class="form-label">Texto encima</label>
                <textarea id="content_banner_text" name="content[text]" class="form-control" rows="5">{{ old('content.text') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Posición del texto</label>
                <select name="styles[position]" class="form-select">
                    @php
                        $positions = ['center', 'top-left','top-right','bottom-left','bottom-right'];
                    @endphp
                    @foreach($positions as $pos)
                        <option value="{{ $pos }}" {{ old('styles.position', 'center') == $pos ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('-', ' ', $pos)) }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Portafolio --}}
        <div id="portafolioFields" style="display:none;">
            <h4>Portafolio</h4>
            <div class="mb-3">
                <label class="form-label">Imágenes (múltiples)</label>
                <input type="file" name="images[]" multiple class="form-control" accept="image/*">
            </div>
            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea name="content[description]" class="form-control" rows="4">{{ old('content.description') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Tabla (JSON o texto plano)</label>
                <textarea name="content[table]" class="form-control" rows="3">{{ old('content.table') }}</textarea>
            </div>
        </div>

        {{-- HTML --}}
        <div id="htmlFields" style="display:none;">
            <h4>Código HTML personalizado</h4>
            <div class="mb-3">
                <label class="form-label">HTML</label>
                <textarea name="content[html]" class="form-control" rows="8">{{ old('content.html') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">CSS</label>
                <textarea name="styles[css]" class="form-control" rows="6">{{ old('styles.css') }}</textarea>
            </div>
        </div>
         {{-- ================== NUEVO BLOQUE: EVENTOS ================== --}}
        <div id="eventosFields" style="display:none;">
            <h4>Gestor de eventos</h4>

            <div class="mb-3">
                <label class="form-label">Título del evento</label>
                <input type="text" name="content[title]" class="form-control" value="{{ old('content.title') }}">
            </div>

   
            <div class="mb-3 row g-3">
                <div class="col-md-6">
                    <label class="form-label">Fecha inicio</label>
                    <input type="date" name="content[date]" class="form-control"
                        value="{{ old('content.date', $block->content['date'] ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Fecha fin</label>
                    <input type="date" name="content[end_date]" class="form-control"
                        value="{{ old('content.end_date', $block->content['end_date'] ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Hora</label>
                    <input type="time" name="content[time]" class="form-control" value="{{ old('content.time') }}">
                </div>
            </div>

            <div class="mb-3 mt-3">
                <label class="form-label">Descripción</label>
                <textarea name="content[description]" class="form-control" rows="5">{{ old('content.description') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Enlace o URL (opcional)</label>
                <input type="url" name="content[url]" class="form-control" placeholder="https://tuevento.com">
            </div>

            <div class="mb-3">
                <label class="form-label">Imagen o ícono del evento</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            <div class="form-group">
                    <label for="video">Video del evento (opcional)</label>
                    <input type="file" name="video" accept="video/*" class="form-control">
                    @if(isset($block->content['video']))
                        <video width="320" height="240" controls>
                            <source src="{{ asset('storage/' . $block->content['video']) }}" type="video/mp4">
                            Tu navegador no soporta la reproducción de video.
                        </video>
                    @endif
                </div>
            <div class="row g-3 mt-3">
                <div class="col-md-6">
                    <label class="form-label">Color del texto</label>
                    <input type="color" name="styles[text_color]" class="form-control" value="{{ old('styles.text_color', '#000000') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Color de la tarjeta</label>
                    <input type="color" name="styles[card_color]" class="form-control" value="{{ old('styles.card_color', '#ffffff') }}">
                </div>
            </div>
        </div>
        {{-- Orden y estado --}}
        <div class="row g-3 align-items-center mt-3">
            <div class="col-md-6">
                <label class="form-label">Orden</label>
                <input type="number" name="order" class="form-control" value="{{ old('order', 0) }}">
            </div>
            <div class="col-md-6 d-flex align-items-center mt-4">
                <input type="checkbox" name="is_active" class="form-check-input me-2" id="is_active" checked>
                <label for="is_active" class="form-check-label">Activo</label>
            </div>
        </div>

        <div class="text-end mt-4">
            <button type="submit" class="btn btn-success me-2">Guardar bloque</button>
            <a href="{{ route('admin.content_blocks.index', $page->id) }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

{{-- TinyMCE --}}
<script src="https://cdn.tiny.cloud/1/ldak8d4c7ypdsyjppaybb2elhz1nus7jdbifpvkjgavm6cdr/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

<script>
document.getElementById('bannerImage').addEventListener('change', function(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('bannerPreview');
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
        preview.src = '#';
    }
});

document.getElementById('images').addEventListener('change', function(event) {
    const container = document.getElementById('previewContainer');
    container.innerHTML = '';
    const files = event.target.files;
    Array.from(files).forEach(file => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'img-fluid rounded shadow-sm';
            img.style.maxHeight = '150px';
            img.style.objectFit = 'cover';
            container.appendChild(img);
        };
        reader.readAsDataURL(file);
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const fields = [
        'bannerFields',
        'textoFields',
        'portafolioFields',
        'bannerFijoFields',
        'htmlFields',
        'productosFields',
        'eventosFields' // 👈 se agrega aquí
    ];

    const typeSelect = document.getElementById('type');

    function toggleFields() {
        const type = typeSelect.value;
        fields.forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.style.display = 'none';
                el.querySelectorAll('textarea, input, select').forEach(inp => inp.disabled = true);
            }
        });

        const map = {
            banner: 'bannerFields',
            texto: 'textoFields',
            portafolio: 'portafolioFields',
            banner_fijo: 'bannerFijoFields',
            html: 'htmlFields',
            productos: 'productosFields',
            eventos: 'eventosFields' // 👈 también aquí
        };

        const visible = map[type];
        if (visible) {
            const el = document.getElementById(visible);
            el.style.display = 'block';
            el.querySelectorAll('textarea, input, select').forEach(inp => inp.disabled = false);
        }

        if (type === 'texto' || type === 'banner_fijo') {
            const selector = type === 'texto' ? '#content_text' : '#content_banner_text';
            if (!tinymce.get(selector.substring(1))) {
                tinymce.init({
                    selector,
                    menubar: false,
                    height: 350,
                    plugins: 'lists link advlist',
                    toolbar: 'undo redo | bold italic underline | alignleft aligncenter alignright | bullist numlist | link',
                    setup: editor => editor.on('change', () => editor.save())
                });
            }
        }
    }

    typeSelect.addEventListener('change', toggleFields);
    toggleFields();

    document.getElementById('createBlockForm').addEventListener('submit', () => {
        tinymce.triggerSave();
    });
});
</script>

@endsection
