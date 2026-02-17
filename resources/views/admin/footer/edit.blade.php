@extends('admin.admin')

@section('content')
<div class="container">
    <h1>Editar Footer</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.footer.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- LOGO --}}
        <div class="form-group card p-3 mb-3">
            <h5 class="card-title">Logo del Footer</h5>
            @if(isset($footer->content['logo']))
                <img id="logo-preview" src="{{ asset($footer->content['logo']) }}" alt="Logo" class="mb-2" style="max-width:150px; display:block;">
            @else
                <img id="logo-preview" style="max-width:150px; display:none;" class="mb-2">
            @endif
            <input type="file" name="content[logo]" class="form-control-file" accept="image/*" onchange="previewImage(event, 'logo-preview')">
        </div>

        {{-- TEXTO --}}
        <div class="form-group card p-3 mb-3">
            <h5 class="card-title">Texto / Slogan</h5>
            <input type="text" name="content[text]" class="form-control" value="{{ $footer->content['text'] ?? '' }}">
        </div>

        {{-- ENLACES --}}
        <div class="form-group card p-3 mb-3">
            <h5 class="card-title">Enlaces</h5>
            <div id="links-container" class="d-flex flex-wrap gap-2">
                @php $links = $footer->content['links'] ?? []; @endphp
                @foreach($links as $index => $link)
                    <div class="link-item card p-2" draggable="true" style="width: 200px; position: relative;">
                        <button type="button" class="btn btn-danger btn-sm remove-link" style="position:absolute; top:5px; right:5px;">✕</button>
                        <input type="text" name="content[links][{{ $index }}][name]" placeholder="Nombre" value="{{ $link['name'] ?? '' }}" class="form-control mb-1">
                        <input type="url" name="content[links][{{ $index }}][url]" placeholder="URL" value="{{ $link['url'] ?? '' }}" class="form-control">
                    </div>
                @endforeach
            </div>
            <button type="button" id="add-link" class="btn btn-sm btn-secondary mt-2">Agregar Enlace</button>
        </div>

        {{-- CONTACTO --}}
        <div class="form-group card p-3 mb-3">
            <h5 class="card-title">Contacto</h5>
            <input type="text" name="content[address]" class="form-control mb-1" placeholder="Dirección" value="{{ $footer->content['address'] ?? '' }}">
            <input type="text" name="content[phone]" class="form-control mb-1" placeholder="Teléfono" value="{{ $footer->content['phone'] ?? '' }}">
            <input type="email" name="content[email]" class="form-control" placeholder="Email" value="{{ $footer->content['email'] ?? '' }}">
        </div>

        {{-- REDES SOCIALES --}}
        <div class="form-group card p-3 mb-3">
            <h5 class="card-title">Redes Sociales</h5>
            <div id="socials-container" class="d-flex flex-wrap gap-2">
                @foreach($footer->content['social'] ?? [] as $index => $social)
                    <div class="social-item card p-2" draggable="true" style="width: 200px; position: relative;">
                        <button type="button" class="btn btn-danger btn-sm remove-social" style="position:absolute; top:5px; right:5px;">✕</button>
                        <input type="text" name="content[social][{{ $index }}][name]" placeholder="Nombre" value="{{ $social['name'] ?? '' }}" class="form-control mb-1">
                        <input type="url" name="content[social][{{ $index }}][url]" placeholder="URL" value="{{ $social['url'] ?? '' }}" class="form-control mb-1">

                        @if(isset($social['icon']))
                            <img id="social-preview-{{ $index }}" src="{{ asset($social['icon']) }}" alt="Icono" class="mb-1" style="max-width:50px; display:block;">
                        @else
                            <img id="social-preview-{{ $index }}" style="max-width:50px; display:none;" class="mb-1">
                        @endif

                        <input type="hidden" name="content[social][{{ $index }}][icon_existing]" value="{{ $social['icon'] ?? '' }}">
                        <input type="file" name="content[social][{{ $index }}][icon]" class="form-control-file" accept="image/*" onchange="previewImage(event, 'social-preview-{{ $index }}')">
                    </div>
                @endforeach
            </div>
            <button type="button" id="add-social" class="btn btn-sm btn-secondary mt-2">Agregar Red Social</button>
        </div>

        {{-- ESTILOS --}}
        <div class="form-group card p-3 mb-3">
            <h5 class="card-title">Estilos</h5>
            <label>Color del texto</label>
            <input type="color" name="styles[color]" value="{{ $footer->styles['color'] ?? '#ffffff' }}">
            <label class="mt-2">Tamaño de fuente</label>
            <input type="text" name="styles[font_size]" class="form-control" value="{{ $footer->styles['font_size'] ?? '14px' }}">
        </div>

        <button type="submit" class="btn btn-primary mt-3">Guardar Footer</button>
    </form>
</div>

{{-- SORTABLEJS --}}
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
function previewImage(event, previewId) {
    const reader = new FileReader();
    reader.onload = function(){ 
        const output = document.getElementById(previewId);
        output.src = reader.result;
        output.style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
}

// Agregar enlaces
let linkIndex = {{ count($links) }};
document.getElementById('add-link').addEventListener('click', () => {
    const container = document.getElementById('links-container');
    container.insertAdjacentHTML('beforeend', `
        <div class="link-item card p-2" draggable="true" style="width:200px; position:relative;">
            <button type="button" class="btn btn-danger btn-sm remove-link" style="position:absolute; top:5px; right:5px;">✕</button>
            <input type="text" name="content[links][${linkIndex}][name]" placeholder="Nombre" class="form-control mb-1">
            <input type="url" name="content[links][${linkIndex}][url]" placeholder="URL" class="form-control">
        </div>
    `);
    linkIndex++;
});

// Agregar redes sociales
let socialIndex = {{ !empty($footer->content['social']) ? count($footer->content['social']) : 0 }};
document.getElementById('add-social').addEventListener('click', () => {
    const container = document.getElementById('socials-container');
    container.insertAdjacentHTML('beforeend', `
        <div class="social-item card p-2" draggable="true" style="width:200px; position:relative;">
            <button type="button" class="btn btn-danger btn-sm remove-social" style="position:absolute; top:5px; right:5px;">✕</button>
            <input type="text" name="content[social][${socialIndex}][name]" placeholder="Nombre" class="form-control mb-1">
            <input type="url" name="content[social][${socialIndex}][url]" placeholder="URL" class="form-control mb-1">
            <img id="social-preview-${socialIndex}" style="max-width:50px; display:none;" class="mb-1">
            <input type="file" name="content[social][${socialIndex}][icon]" class="form-control-file" accept="image/*" onchange="previewImage(event, 'social-preview-${socialIndex}')">
        </div>
    `);
    socialIndex++;
});

// Reindex inputs al reordenar
function reindexInputs(container) {
    container.querySelectorAll('.link-item, .social-item').forEach((item,i)=>{
        item.querySelectorAll('input').forEach(input=>{
            input.name = input.name.replace(/\[\d+\]/, `[${i}]`);
        });
    });
}

// Sortable
new Sortable(document.getElementById('links-container'), { animation:150, onEnd:()=>reindexInputs(document.getElementById('links-container')) });
new Sortable(document.getElementById('socials-container'), { animation:150, onEnd:()=>reindexInputs(document.getElementById('socials-container')) });

// Eliminar elementos
document.addEventListener('click', e=>{
    if(e.target.classList.contains('remove-link')){
        e.target.closest('.link-item').remove();
        reindexInputs(document.getElementById('links-container'));
    }
    if(e.target.classList.contains('remove-social')){
        e.target.closest('.social-item').remove();
        reindexInputs(document.getElementById('socials-container'));
    }
});
</script>
<style>
.card {
    background-color: #f5f5f5; /* Gris claro */
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}
</style>

@endsection
