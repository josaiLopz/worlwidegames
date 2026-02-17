<style>
.form-container {
    max-width: 600px;
    margin: 40px auto;
    background: #f9f9f9;
    padding: 40px 35px;
    border-radius: 15px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.1);
    font-family: 'Nunito', sans-serif;
}

.form-container h2 {
    text-align: center;
    margin-bottom: 30px;
    font-size: 2rem;
    color: #333;
    font-weight: 700;
}

.form-container label {
    font-weight: 600;
    margin-bottom: 8px;
    display: block;
    color: #555;
}

.form-container input[type="text"],
.form-container input[type="url"],
.form-container input[type="number"],
.form-container select {
    width: 100%;
    padding: 12px 15px;
    border: 1.5px solid #ccc;
    border-radius: 10px;
    margin-bottom: 18px;
    font-size: 1rem;
    transition: 0.3s;
}

.form-container input:focus,
.form-container select:focus {
    border-color: #007bff;
    box-shadow: 0 0 8px rgba(0,123,255,0.25);
    outline: none;
}

.form-container small {
    color: #777;
    font-size: 0.85rem;
    margin-top: -12px;
    margin-bottom: 12px;
    display: block;
}
.form-container button {
    width: 100%;
    padding: 14px;
    font-size: 1.1rem;
    font-weight: 600;
    border: none;
    border-radius: 12px;
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: #fff;
    cursor: pointer;
    transition: 0.3s;
}

.form-container button:hover {
    background: linear-gradient(135deg, #0056b3, #003f7f);
}

input.is-valid {
    border-color: #28a745 !important;
    box-shadow: 0 0 5px rgba(40,167,69,0.3);
}

input.is-invalid {
    border-color: #dc3545 !important;
    box-shadow: 0 0 5px rgba(220,53,69,0.3);
}

.input-icon {
    position: relative;
}
.input-icon i {
    position: absolute;
    top: 50%;
    left: 12px;
    transform: translateY(-50%);
    color: #666;
    font-size: 1.2rem;
}
.input-icon input {
    padding-left: 40px;
}
.icon-preview {
    display: inline-block;
    margin-left: 10px;
    font-size: 1.5rem;
    vertical-align: middle;
}

@media(max-width: 576px){
    .form-container {
        padding: 30px 20px;
    }
}
</style>

<div class="form-container">
    <form method="POST" action="{{ route('admin.pages.store') }}" id="pageForm">
        @csrf

        <label for="title">Título</label>
        <input type="text" name="title" id="title" value="{{ old('title', $page->title ?? '') }}" required>

        <label for="icon">Icono (Bootstrap Icon)</label>
        <div class="input-icon">
            <i class="bi bi-star"></i>
            <input type="text" name="icon" id="icon" value="{{ old('icon', $page->icon ?? '') }}" placeholder="bi-house">
            <span class="icon-preview" id="iconPreview"></span>
        </div>
        <small>Ej: <code>bi-house</code>, <a href="https://icons.getbootstrap.com/" target="_blank">ver iconos</a></small>

        <label for="custom_url">URL externa (opcional)</label>
        <input type="url" name="custom_url" id="custom_url" value="{{ old('custom_url', $page->custom_url ?? '') }}">
        <small>Ej: <code>https://google.com</code> o <code>/contacto</code></small>

        <label for="order">Orden</label>
        <input type="number" name="order" id="order" value="{{ old('order', $page->order ?? 0) }}">

        <label for="is_active">¿Activa?</label>
        <select name="is_active" id="is_active">
            <option value="1" {{ (old('is_active', $page->is_active ?? 1) == 1) ? 'selected' : '' }}>Sí</option>
            <option value="0" {{ (old('is_active', $page->is_active ?? 1) == 0) ? 'selected' : '' }}>No</option>
        </select>

        <button type="submit">Guardar Página</button>
    </form>
</div>

<script>
const form = document.getElementById('pageForm');
form.querySelectorAll('input, select').forEach(field => {
    field.addEventListener('input', () => {
        if (field.checkValidity()) {
            field.classList.add('is-valid');
            field.classList.remove('is-invalid');
        } else {
            field.classList.add('is-invalid');
            field.classList.remove('is-valid');
        }
    });
});

const iconInput = document.getElementById('icon');
const iconPreview = document.getElementById('iconPreview');
iconInput.addEventListener('input', () => {
    iconPreview.className = 'icon-preview bi ' + iconInput.value.trim();
});
</script>
