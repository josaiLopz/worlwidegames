@extends('admin.admin')

@section('content')
<h1>Editar bloque de contenido en: {{ $page->title }}</h1>

<form action="{{ route('admin.content_blocks.update', [$page->id, $block->id]) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="type" class="form-label">Tipo de bloque</label>
        <select name="type" id="type" class="form-control" required>
            <option value="">Selecciona un tipo</option>
            @foreach($types as $key => $label)
                <option value="{{ $key }}" {{ old('type', $block->type) == $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('type') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- Campos dinámicos según tipo --}}
    <div id="bannerFields" style="display:none;">
        <div class="mb-3">
            <label class="form-label">Imágenes actuales</label><br>
            @if(!empty($block->content['images']))
                @foreach($block->content['images'] as $img)
                    <img src="/{{ $img }}" alt="banner image" style="max-height:100px; margin-right:10px;">
                @endforeach
            @else
                <p>No hay imágenes cargadas.</p>
            @endif
        </div>
        <div class="mb-3">
            <label for="images" class="form-label">Subir nuevas imágenes</label>
            <input type="file" name="images[]" multiple class="form-control" accept="image/*">
            @error('images.*') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <div class="mb-3">
            <label for="styles[height]" class="form-label">Altura (ej: 300px)</label>
            <input type="text" name="styles[height]" class="form-control" value="{{ old('styles.height', $block->styles['height'] ?? '300px') }}">
        </div>
        <div class="mb-3">
            <label for="styles[width]" class="form-label">Ancho (ej: 100%)</label>
            <input type="text" name="styles[width]" class="form-control" value="{{ old('styles.width', $block->styles['width'] ?? '100%') }}">
        </div>
    </div>

    <div id="textoFields" style="display:none;">
  <div class="mb-3">
      <label for="content_text" class="form-label">Texto</label>
      <textarea id="content_text" name="content[text]" class="form-control" rows="10">
        {{ old('content.text', $block->content['text'] ?? '') }}
      </textarea>
      @error('content.text') <small class="text-danger">{{ $message }}</small> @enderror
  </div>
        <div class="mb-3">
            <label for="styles[color]" class="form-label">Color texto</label>
            <input type="color" name="styles[color]" class="form-control" value="{{ old('styles.color', $block->styles['color'] ?? '#000000') }}">
        </div>
        <div class="mb-3">
            <label for="styles[font_size]" class="form-label">Tamaño fuente (ej: 16px)</label>
            <input type="text" name="styles[font_size]" class="form-control" value="{{ old('styles.font_size', $block->styles['font_size'] ?? '16px') }}">
        </div>
    </div>

    <div id="portafolioFields" style="display:none;">
        <div class="mb-3">
            <label class="form-label">Imágenes actuales</label><br>
            @if(!empty($block->content['images']))
                @foreach($block->content['images'] as $img)
                    <img src="/{{ $img }}" alt="Portafolio" style="max-height:100px; margin-right:10px;">
                @endforeach
            @else
                <p>No hay imágenes cargadas.</p>
            @endif
        </div>
        <div class="mb-3">
            <label for="images" class="form-label">Subir nuevas imágenes</label>
            <input type="file" name="images[]" multiple class="form-control" accept="image/*">
        </div>
        <div class="mb-3">
            <label for="content[description]" class="form-label">Descripción</label>
            <textarea name="content[description]" class="form-control" rows="4">{{ old('content.description', $block->content['description'] ?? '') }}</textarea>
        </div>
        <div class="mb-3">
            <label for="content[table]" class="form-label">Tabla (JSON o texto plano)</label>
            <textarea name="content[table]" class="form-control" rows="4">{{ old('content.table', $block->content['table'] ?? '') }}</textarea>
        </div>
    </div>

    <div id="bannerFijoFields" style="display:none;">
        <div class="mb-3">
            <label class="form-label">Imagen actual</label><br>
            @if(!empty($block->content['image']))
                <img src="/{{ $block->content['image'] }}" alt="Banner Fijo" style="max-height:100px;">
            @endif
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Subir nueva imagen</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>
        {{-- NUEVOS CAMPOS PARA ALTURA Y ANCHO --}}
    <div class="mb-3">
        <label for="styles[height]" class="form-label">Altura (ej: 300px)</label>
        <input type="text" name="styles[height]" class="form-control" value="{{ old('styles.height', $block->styles['height'] ?? '300px') }}">
    </div>
    <div class="mb-3">
        <label for="styles[width]" class="form-label">Ancho (ej: 100%)</label>
        <input type="text" name="styles[width]" class="form-control" value="{{ old('styles.width', $block->styles['width'] ?? '100%') }}">
    </div>
        <div class="mb-3">
            <label for="content[text]" class="form-label">Texto encima</label>
            <!-- <input type="text" name="content[text]" class="form-control" value="{{ old('content.text', $block->content['text'] ?? '') }}"> -->
            <textarea id="content_banner_fijo" name="content[text]" class="form-control" rows="5">{{ old('content.text', $block->content['text'] ?? '') }}</textarea>
        </div>
        <div class="mb-3">
            <label for="styles[position]" class="form-label">Posición del texto</label>
            <select name="styles[position]" class="form-control">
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
    <div id="htmlFields" style="display:none;">
    <div class="mb-3">
        <label for="content[html]" class="form-label">Código HTML</label>
        <textarea name="content[html]" class="form-control" rows="8">{{ old('content.html', $block->content['html'] ?? '') }}</textarea>
    </div>
    <div class="mb-3">
        <label for="styles[css]" class="form-label">Código CSS</label>
        <textarea name="styles[css]" class="form-control" rows="6">{{ old('styles.css', $block->styles['css'] ?? '') }}</textarea>
    </div>
</div>
    <div class="mb-3">
        <label for="order" class="form-label">Orden</label>
        <input type="number" name="order" class="form-control" value="{{ old('order', $block->order) }}">
    </div>

    <div class="mb-3 form-check">
        <input type="checkbox" name="is_active" class="form-check-input" id="is_active" {{ $block->is_active ? 'checked' : '' }}>
        <label for="is_active" class="form-check-label">Activo</label>
    </div>

    <button type="submit" class="btn btn-primary">Actualizar bloque</button>
    <a href="{{ route('admin.content_blocks.index', $page->id) }}" class="btn btn-secondary">Cancelar</a>
</form>
<script src="https://cdn.tiny.cloud/1/ldak8d4c7ypdsyjppaybb2elhz1nus7jdbifpvkjgavm6cdr/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const typeSelect = document.getElementById('type');
  const groups = ['bannerFields','textoFields','portafolioFields','bannerFijoFields','htmlFields'];

  function setDisabled(containerId, disabled) {
    const box = document.getElementById(containerId);
    if (!box) return;
    box.querySelectorAll('input, textarea, select').forEach(el => {
      el.disabled = disabled;
    });
  }

  function toggleFields() {
    const type = typeSelect.value;

    groups.forEach(id => {
      const el = document.getElementById(id);
      if (!el) return;
      const isVisible =
        (type === 'banner'      && id === 'bannerFields') ||
        (type === 'texto'       && id === 'textoFields') ||
        (type === 'portafolio'  && id === 'portafolioFields') ||
        (type === 'banner_fijo' && id === 'bannerFijoFields') ||
        (type === 'html'        && id === 'htmlFields');

      el.style.display = isVisible ? 'block' : 'none';
      setDisabled(id, !isVisible);
    });

    if (type === 'texto' && !tinymce.get('content_text')) {
      tinymce.init({
        selector: '#content_text',
        menubar: false,
        height: 350,
        plugins: 'lists link advlist',
        toolbar: 'undo redo | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | styleselect | link removeformat',
        style_formats: [
          { title: 'Interlineado 1.0', inline: 'span', styles: { lineHeight: '1.0' } },
          { title: 'Interlineado 1.2', inline: 'span', styles: { lineHeight: '1.2' } },
          { title: 'Interlineado 1.5', inline: 'span', styles: { lineHeight: '1.5' } },
          { title: 'Interlineado 2.0', inline: 'span', styles: { lineHeight: '2.0' } },
          { title: 'Espaciado letras normal', inline: 'span', styles: { letterSpacing: 'normal' } },
          { title: 'Espaciado letras 0.5px', inline: 'span', styles: { letterSpacing: '0.5px' } },
          { title: 'Espaciado letras 1px', inline: 'span', styles: { letterSpacing: '1px' } }
        ],
        content_style: 'body { font-size: {{ $block->styles["font_size"] ?? "16px" }}; } a { text-decoration: underline; }',
        setup: (ed) => ed.on('change input undo redo', () => ed.save())
      });
    }
    if (type === 'banner_fijo' && !tinymce.get('content_banner_fijo')) {
  tinymce.init({
    selector: '#content_banner_fijo',
    menubar: false,
    height: 200,
    plugins: 'lists link advlist',
    toolbar: 'undo redo | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | styleselect | link removeformat',
    style_formats: [
      { title: 'Interlineado 1.0', inline: 'span', styles: { lineHeight: '1.0' } },
      { title: 'Interlineado 1.2', inline: 'span', styles: { lineHeight: '1.2' } },
      { title: 'Interlineado 1.5', inline: 'span', styles: { lineHeight: '1.5' } },
      { title: 'Interlineado 2.0', inline: 'span', styles: { lineHeight: '2.0' } },
      { title: 'Espaciado letras normal', inline: 'span', styles: { letterSpacing: 'normal' } },
      { title: 'Espaciado letras 0.5px', inline: 'span', styles: { letterSpacing: '0.5px' } },
      { title: 'Espaciado letras 1px', inline: 'span', styles: { letterSpacing: '1px' } }
    ],
    content_style: 'a { text-decoration: underline; }',
    setup: (ed) => ed.on('change input undo redo', () => ed.save())
  });
}

  }

  typeSelect.addEventListener('change', toggleFields);
  toggleFields(); 

  const form = document.querySelector('form');
  form.addEventListener('submit', () => {
    if (tinymce.get('content_text')) tinymce.triggerSave();
  });
});
</script>

@endsection
