@extends('admin.admin')

@section('content')
<h1>Agregar bloque de contenido para: {{ $page->title }}</h1>

<form id="createBlockForm" action="{{ route('admin.content_blocks.store', $page->id) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label for="type" class="form-label">Tipo de bloque</label>
        <select name="type" id="type" class="form-control" required>
            <option value="">Selecciona un tipo</option>
            @foreach($types as $key => $label)
                <option value="{{ $key }}" {{ old('type') == $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('type')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
    <div id="productosFields" style="display:none;">
    <div class="mb-3 form-check">
    <input type="checkbox" name="content[show_all]" value="1" class="form-check-input" id="show_all" {{ old('content.show_all') ? 'checked' : '' }}>
    <label for="show_all" class="form-check-label">Mostrar todos los productos</label>
    </div>
</div>
    {{-- Campos dinámicos según tipo --}}
    <div id="bannerFields" style="display:none;">
        <div class="mb-3">
            <label for="images" class="form-label">Imágenes para banner (múltiples)</label>
            <input type="file" name="images[]" multiple class="form-control" accept="image/*">
            @error('images.*')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="styles[height]" class="form-label">Altura (ej: 300px)</label>
            <input type="text" name="styles[height]" class="form-control" value="{{ old('styles.height', '300px') }}">
        </div>
        <div class="mb-3">
            <label for="styles[width]" class="form-label">Ancho (ej: 100%)</label>
            <input type="text" name="styles[width]" class="form-control" value="{{ old('styles.width', '100%') }}">
        </div>
    </div>

    <div id="textoFields" style="display:none;">
        <div class="mb-3">
            <label for="content_text" class="form-label">Texto</label>
            <textarea id="content_text" name="content[text]" class="form-control" rows="10">{{ old('content.text') }}</textarea>
            @error('content.text')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label for="styles[color]" class="form-label">Color texto</label>
            <input type="color" name="styles[color]" class="form-control" value="{{ old('styles.color', '#000000') }}">
        </div>
        <div class="mb-3">
            <label for="styles[font_size]" class="form-label">Tamaño fuente (ej: 16px)</label>
            <input type="text" name="styles[font_size]" class="form-control" value="{{ old('styles.font_size', '16px') }}">
        </div>
    </div>

    <div id="bannerFijoFields" style="display:none;">
        <div class="mb-3">
            <label for="image" class="form-label">Imagen del banner</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>
        <div class="mb-3">
        <label for="styles[width]" class="form-label">Ancho (ej: 100% o 600px)</label>
        <input type="text" name="styles[width]" class="form-control" value="{{ old('styles.width', '100%') }}">
    </div>

    <div class="mb-3">
        <label for="styles[height]" class="form-label">Altura (ej: 300px)</label>
        <input type="text" name="styles[height]" class="form-control" value="{{ old('styles.height', '300px') }}">
    </div>

        <div class="mb-3">
            <label for="content_banner_text" class="form-label">Texto encima</label>
            <textarea id="content_banner_text" name="content[text]" class="form-control" rows="5">{{ old('content.text') }}</textarea>
            </div>

        <div class="mb-3">
            <label for="styles[position]" class="form-label">Posición del texto</label>
            <select name="styles[position]" class="form-control">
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

    <div id="portafolioFields" style="display:none;">
        <div class="mb-3">
            <label for="images" class="form-label">Imágenes de portafolio (múltiples)</label>
            <input type="file" name="images[]" multiple class="form-control" accept="image/*">
        </div>
        <div class="mb-3">
            <label for="content[description]" class="form-label">Descripción</label>
            <textarea name="content[description]" class="form-control" rows="4">{{ old('content.description') }}</textarea>
        </div>
        <div class="mb-3">
            <label for="content[table]" class="form-label">Tabla (JSON o texto plano)</label>
            <textarea name="content[table]" class="form-control" rows="3">{{ old('content.table') }}</textarea>
        </div>
    </div>

    <div id="htmlFields" style="display:none;">
        <div class="mb-3">
            <label for="content[html]" class="form-label">Código HTML</label>
            <textarea name="content[html]" class="form-control" rows="8">{{ old('content.html') }}</textarea>
        </div>
        <div class="mb-3">
            <label for="styles[css]" class="form-label">Código CSS</label>
            <textarea name="styles[css]" class="form-control" rows="6">{{ old('styles.css') }}</textarea>
        </div>
    </div>

    <div class="mb-3">
        <label for="order" class="form-label">Orden</label>
        <input type="number" name="order" class="form-control" value="{{ old('order', 0) }}">
    </div>

    <div class="mb-3 form-check">
        <input type="checkbox" name="is_active" class="form-check-input" id="is_active" checked>
        <label for="is_active" class="form-check-label">Activo</label>
    </div>

    <button type="submit" class="btn btn-success">Guardar bloque</button>
    <a href="{{ route('admin.content_blocks.index', $page->id) }}" class="btn btn-secondary">Cancelar</a>
</form>

<script src="https://cdn.tiny.cloud/1/ldak8d4c7ypdsyjppaybb2elhz1nus7jdbifpvkjgavm6cdr/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fields = ['bannerFields', 'textoFields', 'portafolioFields', 'bannerFijoFields', 'htmlFields'];

    function toggleFields() {
        const type = document.getElementById('type').value;

        fields.forEach(f => {
            const el = document.getElementById(f);
            el.style.display = 'none';
            el.querySelectorAll('textarea, input, select').forEach(input => input.disabled = true);
        });

        let visibleField;
        if(type==='banner') visibleField = 'bannerFields';
        if(type==='texto') visibleField = 'textoFields';
        if(type==='portafolio') visibleField = 'portafolioFields';
        if(type==='banner_fijo') visibleField = 'bannerFijoFields';
        if(type==='html') visibleField = 'htmlFields';

        if(visibleField) {
            const el = document.getElementById(visibleField);
            el.style.display = 'block';
            el.querySelectorAll('textarea, input, select').forEach(input => input.disabled = false);
        }

        // Inicializar TinyMCE solo en los campos visibles
        if(type==='texto') {
            if(!tinymce.get('content_text')) {
                tinymce.init({
                    selector: '#content_text',
                    menubar: false,
                    height: 350,
                    plugins: 'lists link advlist',
                    toolbar: 'undo redo | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | styleselect | link removeformat',
                    setup: function(editor){ editor.on('change', function(){ editor.save(); }); }
                });
            }
        }

                if(type==='texto' || type==='banner_fijo') {
            const selector = type==='texto' ? '#content_text' : '#content_banner_text';
            if(!tinymce.get(selector.substring(1))) {
                tinymce.init({
                    selector: selector,
                    menubar: false,
                    height: 350,
                    plugins: 'lists link advlist',
                    toolbar: 'undo redo | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | fontsizeselect | styleselect | link removeformat',
                    fontsize_formats: '8px 10px 12px 14px 16px 18px 20px 24px 28px 32px 36px 48px 60px 72px',
                    content_style: 'body { font-family:Arial,sans-serif; }',
                    setup: function(editor){
                        editor.on('change', function(){
                            editor.save(); // asegura que el contenido se guarde en el textarea
                        });
                    }
                });
            }
        }
        if(type==='productos') {
    const el = document.getElementById('productosFields');
    el.style.display = 'block';
    el.querySelectorAll('input, select, textarea').forEach(input => input.disabled = false);
}
    }

    document.getElementById('type').addEventListener('change', toggleFields);
    toggleFields();

    document.getElementById('createBlockForm').addEventListener('submit', function() {
        if(tinymce.get('content_text')) tinymce.triggerSave();
        if(tinymce.get('content_banner_text')) tinymce.triggerSave();
    });
});
</script>
@endsection
