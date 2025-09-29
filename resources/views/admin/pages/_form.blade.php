@csrf

<div class="form-group">
    <label>Título</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $page->title ?? '') }}" required>
</div>

<div class="form-group">
    <label>Icono (Bootstrap Icon)</label>
    <input type="text" name="icon" class="form-control" value="{{ old('icon', $page->icon ?? '') }}">
    <small>Ej: <code>bi-house</code>, <a href="https://icons.getbootstrap.com/" target="_blank">ver iconos</a></small>
</div>

<div class="form-group">
    <label>URL externa (opcional)</label>
    <input type="url" name="custom_url" class="form-control" value="{{ old('custom_url', $page->custom_url ?? '') }}">
    <small>Ej: <code>https://google.com</code> o <code>/contacto</code></small>
</div>

<div class="form-group">
    <label>Orden</label>
    <input type="number" name="order" class="form-control" value="{{ old('order', $page->order ?? 0) }}">
</div>

<div class="form-group">
    <label>¿Activa?</label>
    <select name="is_active" class="form-control">
        <option value="1" {{ (old('is_active', $page->is_active ?? 1) == 1) ? 'selected' : '' }}>Sí</option>
        <option value="0" {{ (old('is_active', $page->is_active ?? 1) == 0) ? 'selected' : '' }}>No</option>
    </select>
</div>
