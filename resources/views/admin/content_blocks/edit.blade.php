@extends('admin.admin')

@section('content')
<style>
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

.form-check-label {
    margin-left: 0.3rem;
    color: #444;
}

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
    <h3>Editar contenido para: <span>{{ $page->title }}</span></h3>

    <form id="editBlockForm" class="content-blocks-form" 
          action="{{ route('admin.content_blocks.update', [$page->id, $block->id]) }}" 
          method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Tipo de bloque --}}
        <div class="mb-4">
            <label for="type" class="form-label">Tipo de bloque</label>
            <select name="type" id="type" class="form-select" required>
                <option value="">Selecciona un tipo</option>
                @foreach($types as $key => $label)
                    <option value="{{ $key }}" {{ old('type', $block->type) == $key ? 'selected' : '' }}>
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
                <input type="checkbox" name="content[show_all]" value="1" class="form-check-input" id="show_all" 
                {{ old('content.show_all', $block->content['show_all'] ?? false) ? 'checked' : '' }}>
                <label for="show_all" class="form-check-label">Mostrar todos los productos</label>
            </div>
        </div>

        {{-- Banner --}}
        <div id="bannerFields" style="display:none;">
            <h4>Configuración del banner</h4>
<div class="mb-3">
    <label class="form-label">Imágenes para banner (múltiples)</label>
    <input type="file" id="images" name="images[]" class="form-control" multiple accept="image/*">

    {{-- NUEVO: listado de imágenes actuales con quitar/reemplazar --}}
    <div class="mt-3 d-flex flex-wrap gap-3">
        @php $existingBannerImages = $block->content['images'] ?? []; @endphp
        @foreach($existingBannerImages as $i => $img)
            <div class="border rounded p-2" style="width: 200px;">
                <img src="/{{ $img }}" class="img-fluid rounded mb-2" style="height:120px;object-fit:cover;width:100%;">
                
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="remove_images[]" value="{{ $img }}" id="remove_banner_{{ $i }}">
                    <label class="form-check-label" for="remove_banner_{{ $i }}">Quitar</label>
                </div>

                <label class="form-label mb-1">Reemplazar</label>
                <input type="file" class="form-control form-control-sm replace-input" accept="image/*"
                       name="replace_images[{{ $img }}]" data-preview="#bannerReplacePreview{{ $i }}">
                <img id="bannerReplacePreview{{ $i }}" class="img-fluid mt-2 rounded" style="display:none;height:100px;object-fit:cover;width:100%;">
            </div>
        @endforeach
    </div>

    {{-- preview de NUEVOS archivos seleccionados --}}
    <div id="previewContainer" class="mt-3 d-flex flex-wrap gap-2"></div>
</div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Altura</label>
                    <input type="text" name="styles[height]" class="form-control" 
                           value="{{ old('styles.height', $block->styles['height'] ?? '300px') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Ancho</label>
                    <input type="text" name="styles[width]" class="form-control" 
                           value="{{ old('styles.width', $block->styles['width'] ?? '100%') }}">
                </div>
            </div>
        </div>

        {{-- Texto --}}
        <div id="textoFields" style="display:none;">
            <h4>Bloque de texto</h4>
            <div class="mb-3">
                <label class="form-label">Texto</label>
                <textarea id="content_text" name="content[text]" class="form-control" rows="8">{{ old('content.text', $block->content['text'] ?? '') }}</textarea>
                @error('content.text')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Color de texto</label>
                    <input type="color" name="styles[color]" class="form-control" 
                           value="{{ old('styles.color', $block->styles['color'] ?? '#000000') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tamaño de fuente</label>
                    <input type="text" name="styles[font_size]" class="form-control" 
                           value="{{ old('styles.font_size', $block->styles['font_size'] ?? '16px') }}">
                </div>
            </div>
        </div>

        {{-- Banner fijo --}}
        <div id="bannerFijoFields" style="display:none;">
            <h4>Banner fijo</h4>
            <div class="mb-3">
                <label class="form-label">Imagen del banner</label>
                <input type="file" id="bannerImage" name="image" class="form-control" accept="image/*">
                <div class="mt-3">
                    @if(!empty($block->content['image']))
                        <img id="bannerPreview" src="/{{ $block->content['image'] }}" alt="Vista previa" 
                             class="img-fluid rounded shadow-sm border" style="max-height:200px; object-fit:cover;">
                    @else
                        <img id="bannerPreview" src="#" style="display:none;" alt="Vista previa">
                    @endif
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Ancho</label>
                    <input type="text" name="styles[width]" class="form-control" 
                           value="{{ old('styles.width', $block->styles['width'] ?? '100%') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Altura</label>
                    <input type="text" name="styles[height]" class="form-control" 
                           value="{{ old('styles.height', $block->styles['height'] ?? '300px') }}">
                </div>
            </div>
            <div class="mb-3 mt-3">
                <label class="form-label">Texto encima</label>
                <textarea id="content_banner_text" name="content[text]" class="form-control" rows="5">{{ old('content.text', $block->content['text'] ?? '') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Posición del texto</label>
                <select name="styles[position]" class="form-select">
                    @php
                        $positions = ['center', 'top-left','top-right','bottom-left','bottom-right'];
                    @endphp
                    @foreach($positions as $pos)
                        <option value="{{ $pos }}" {{ old('styles.position', $block->styles['position'] ?? 'center') == $pos ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('-', ' ', $pos)) }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

<div id="portafolioFields" style="display:none;">
    <h4>Portafolio</h4>

    <div class="mb-3">
        <label class="form-label">Imágenes (múltiples)</label>
        <input type="file" id="portfolioImages" name="images[]" multiple class="form-control" accept="image/*">
        <div id="portfolioPreviewContainer" class="mt-3 d-flex flex-wrap gap-2"></div>
    </div>

    {{-- NUEVO: imágenes existentes con quitar/reemplazar --}}
    <div class="mb-3">
        <label class="form-label d-block">Imágenes actuales</label>
        @php $existingPortfolioImages = $block->content['images'] ?? []; @endphp
        <div class="d-flex flex-wrap gap-3">
            @foreach($existingPortfolioImages as $i => $img)
                <div class="border rounded p-2" style="width: 200px;">
                    <img src="/{{ $img }}" class="img-fluid rounded mb-2" style="height:120px;object-fit:cover;width:100%;">

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="remove_images[]" value="{{ $img }}" id="remove_port_{{ $i }}">
                        <label class="form-check-label" for="remove_port_{{ $i }}">Quitar</label>
                    </div>

                    <label class="form-label mb-1">Reemplazar</label>
                    <input type="file" class="form-control form-control-sm replace-input" accept="image/*"
                           name="replace_images[{{ $img }}]" data-preview="#portReplacePreview{{ $i }}">
                    <img id="portReplacePreview{{ $i }}" class="img-fluid mt-2 rounded" style="display:none;height:100px;object-fit:cover;width:100%;">
                </div>
            @endforeach
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="content[description]" class="form-control" rows="4">{{ old('content.description', $block->content['description'] ?? '') }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Tabla (JSON o texto plano)</label>
        <textarea name="content[table]" class="form-control" rows="3">{{ old('content.table', $block->content['table'] ?? '') }}</textarea>
    </div>
</div>

        {{-- HTML --}}
        <div id="htmlFields" style="display:none;">
            <h4>Código HTML personalizado</h4>
            <div class="mb-3">
                <label class="form-label">HTML</label>
                <textarea name="content[html]" class="form-control" rows="8">{{ old('content.html', $block->content['html'] ?? '') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">CSS</label>
                <textarea name="styles[css]" class="form-control" rows="6">{{ old('styles.css', $block->styles['css'] ?? '') }}</textarea>
            </div>
        </div>
        <div id="eventosFields" style="display:none;">
    <h4>Eventos</h4>
    <div class="mb-3">
        <label class="form-label">Título</label>
        <input type="text" name="content[title]" class="form-control" 
               value="{{ old('content.title', $block->content['title'] ?? '') }}">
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
            <input type="time" name="content[time]" class="form-control"
                   value="{{ old('content.time', $block->content['time'] ?? '') }}">
        </div>
            </div>
    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="content[description]" class="form-control" rows="4">{{ old('content.description', $block->content['description'] ?? '') }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">URL</label>
        <input type="url" name="content[url]" class="form-control"
               value="{{ old('content.url', $block->content['url'] ?? '') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Imagen del evento</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        @if(!empty($block->content['image']))
            <img src="/{{ $block->content['image'] }}" class="img-fluid mt-2 rounded" style="max-height:150px; object-fit:cover;">
        @endif
    </div>
    <div class="form-group">
    <label for="video">Video del evento (opcional)</label>
    <input type="file" name="video" accept="video/*" class="form-control">
    @if(isset($block->content['video']))
        <video width="320" height="240" controls>
            <source src="{{ asset('storage/' . $block->content['video']) }}" type="video/mp4">
            Tu navegador no soporta la reproducción de video.
        </video>
        <div class="form-check mt-2">
            <input class="form-check-input" type="checkbox" id="remove_video" name="remove_video" value="1">
            <label class="form-check-label" for="remove_video">Eliminar video</label>
        </div>
    @endif
</div>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Color de texto</label>
            <input type="color" name="styles[text_color]" class="form-control"
                   value="{{ old('styles.text_color', $block->styles['text_color'] ?? '#000000') }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Color de tarjeta</label>
            <input type="color" name="styles[card_color]" class="form-control"
                   value="{{ old('styles.card_color', $block->styles['card_color'] ?? '#ffffff') }}">
        </div>
    </div>
</div>
        {{-- Orden y estado --}}
        <div class="row g-3 align-items-center mt-3">
            <div class="col-md-6">
                <label class="form-label">Orden</label>
                <input type="number" name="order" class="form-control" value="{{ old('order', $block->order ?? 0) }}">
            </div>
            <div class="col-md-6 d-flex align-items-center mt-4">
                <input type="checkbox" name="is_active" class="form-check-input me-2" id="is_active" {{ $block->is_active ? 'checked' : '' }}>
                <label for="is_active" class="form-check-label">Activo</label>
            </div>
        </div>

        <div class="text-end mt-4">
            <button type="submit" class="btn btn-success me-2">Actualizar bloque</button>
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
        reader.onload = function(e) { preview.src = e.target.result; preview.style.display='block'; };
        reader.readAsDataURL(file);
    }
});

document.getElementById('images').addEventListener('change', function(event) {
    const container = document.getElementById('previewContainer');
    container.innerHTML = '';
    Array.from(event.target.files).forEach(file => {
        const reader = new FileReader();
        reader.onload = function(e){
            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'img-fluid rounded shadow-sm';
            img.style.maxHeight='150px';
            img.style.objectFit='cover';
            container.appendChild(img);
        };
        reader.readAsDataURL(file);
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const fields=['bannerFields','textoFields','portafolioFields','bannerFijoFields','htmlFields','productosFields'];
    const typeSelect=document.getElementById('type');
    function toggleFields(){
        const type=typeSelect.value;
        fields.forEach(id=>{
            const el=document.getElementById(id);
            el.style.display='none';
            el.querySelectorAll('textarea,input,select').forEach(inp=>inp.disabled=true);
        });
        const map={
            banner:'bannerFields',
            texto:'textoFields',
            portafolio:'portafolioFields',
            banner_fijo:'bannerFijoFields',
            html:'htmlFields',
            productos:'productosFields',
                eventos: 'eventosFields'

        };
        const visible=map[type];
        if(visible){
            const el=document.getElementById(visible);
            el.style.display='block';
            el.querySelectorAll('textarea,input,select').forEach(inp=>inp.disabled=false);
        }
        if(type==='texto'||type==='banner_fijo'){
            const selector=type==='texto'?'#content_text':'#content_banner_text';
            if(!tinymce.get(selector.substring(1))){
                tinymce.init({
                    selector,
                    menubar:false,
                    height:350,
                    plugins:'lists link advlist',
                    toolbar:'undo redo | bold italic underline | alignleft aligncenter alignright | bullist numlist | link',
                    setup:editor=>editor.on('change',()=>editor.save())
                });
            }
        }
    }
    typeSelect.addEventListener('change',toggleFields);
    toggleFields();
    document.getElementById('editBlockForm').addEventListener('submit',()=>{ tinymce.triggerSave(); });
});
document.addEventListener('change', function(e){
    if(e.target && e.target.classList.contains('replace-input')){
        const file = e.target.files && e.target.files[0];
        const sel = e.target.getAttribute('data-preview');
        const img = document.querySelector(sel);
        if(file && img){
            const reader = new FileReader();
            reader.onload = ev => { img.src = ev.target.result; img.style.display = 'block'; };
            reader.readAsDataURL(file);
        }
    }
});

const portfolioInput = document.getElementById('portfolioImages');
if (portfolioInput){
    portfolioInput.addEventListener('change', function(event){
        const container = document.getElementById('portfolioPreviewContainer');
        container.innerHTML = '';
        Array.from(event.target.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e){
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'img-fluid rounded shadow-sm';
                img.style.maxHeight='150px';
                img.style.objectFit='cover';
                container.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    });
}
</script>
@endsection
