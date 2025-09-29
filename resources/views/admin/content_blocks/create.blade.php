@extends('admin.admin')

@section('content')
<h1>Agregar bloque de contenido para: {{ $page->title }}</h1>

<form action="{{ route('admin.content_blocks.store', $page->id) }}" method="POST" enctype="multipart/form-data">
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

    {{-- Contenido dinámico según tipo --}}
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
<div id="bannerFijoFields" style="display:none;">
    <div class="mb-3">
        <label for="image" class="form-label">Imagen del banner</label>
        <input type="file" name="image" class="form-control" accept="image/*">
    </div>
    <div class="mb-3">
        <label for="content[text]" class="form-label">Texto encima</label>
        <input type="text" name="content[text]" class="form-control" value="{{ old('content.text') }}">
    </div>
    <div class="mb-3">
        <label for="styles[position]" class="form-label">Posición del texto (ej: top-left, center, bottom-right)</label>
        <input type="text" name="styles[position]" class="form-control" value="{{ old('styles.position', 'center') }}">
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

    <div id="textoFields" style="display:none;">
        <div class="mb-3">
            <label for="content[text]" class="form-label">Texto</label>
            <textarea name="content[text]" class="form-control" rows="5">{{ old('content.text') }}</textarea>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    function toggleFields() {
        const type = document.getElementById('type').value;

        const fields = ['bannerFields', 'textoFields', 'portafolioFields', 'bannerFijoFields', 'htmlFields'];
        fields.forEach(f => document.getElementById(f).style.display = 'none');

        if (type === 'banner') document.getElementById('bannerFields').style.display = 'block';
        if (type === 'texto') document.getElementById('textoFields').style.display = 'block';
        if (type === 'portafolio') document.getElementById('portafolioFields').style.display = 'block';
        if (type === 'banner_fijo') document.getElementById('bannerFijoFields').style.display = 'block';
        if (type === 'html') document.getElementById('htmlFields').style.display = 'block';
    }
    document.getElementById('type').addEventListener('change', toggleFields);
    toggleFields();
});

</script>
@endsection
