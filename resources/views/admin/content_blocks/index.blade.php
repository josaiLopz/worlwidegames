@extends('admin.admin')

@section('content')
@php
    $enableToggle = false;
@endphp

<style>
.card {
    border-radius: 0.75rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.table-wrap {
    width: 100%;
    overflow-x: auto; 
    overflow-y: visible;
    max-height: none;
    border-radius: 0.75rem;
}
.table-wrap.table-wrap--limited {
    max-height: 70vh;  
    overflow-y: auto;
}
.table { margin-bottom: 0; font-size: 0.8rem; color: #000; }
.table thead th {
    position: sticky; top: 0; z-index: 2;
    background-color: #fff !important; /* Cabecera blanca */
    color: #000 !important; /* Texto negro */
    font-weight: 500; 
    border-bottom: 1px solid #e9ecef !important;
    font-size: 0.75rem; /* Letras pequeñas */
}
.table tbody tr:hover { background-color: #f6f7f9; }
.table td, .table th { vertical-align: middle; color: #000; white-space: nowrap; font-size: 0.75rem; }
.table td.content-cell { white-space: normal; min-width: 320px; }

.content-preview {
    background: #fff; padding: 0.5rem 0.75rem; border-radius: 0.5rem;
    box-shadow: inset 0 0 0 1px rgba(0,0,0,0.05);
    max-height: 84px; overflow: hidden; text-overflow: ellipsis;
}
.btn-icon {
    border-radius: 0.5rem; padding: 0.4rem 0.45rem; width: 36px; height: 36px;
    display: inline-flex; align-items: center; justify-content: center;
    transition: all 0.2s; box-shadow: 0 2px 4px rgba(0,0,0,0.08);
}
.btn-icon:hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(0,0,0,0.12); }

.table-sm td, .table-sm th { padding-top: .5rem; padding-bottom: .5rem; }

.badge { font-size: 0.7rem; padding: 0.3em 0.5em; }

.search-input { max-width: 360px; }

.empty-state { padding: 2.5rem 1rem; text-align: center; color: #6c757d; }

@media (max-width: 768px) {
    .table thead { display: none; }
    .table tbody tr {
        display: block; margin-bottom: .85rem; border: 1px solid #e9ecef;
        border-radius: .75rem; padding: .5rem .5rem .25rem;
    }
    .table tbody td, .table tbody th {
        display: flex; justify-content: space-between; white-space: normal; border: none !important;
    }
    .table tbody td::before {
        content: attr(data-label); font-weight: 600; margin-right: 1rem; color: #6c757d;
    }
    .content-preview { max-height: none; }
    .table-wrap { max-height: none; overflow: visible; }
}
</style>

<div class="container mt-4">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Contenido de página: {{ $page->title }}</h1>

        <div class="d-flex gap-2">
            <div class="input-group search-input">
                <span class="input-group-text" id="search-addon"><i class="bi bi-search"></i></span>
                <input id="tableSearch" type="search" class="form-control" placeholder="Buscar en tipo o contenido…" aria-label="Buscar" aria-describedby="search-addon">
            </div>
            <a href="{{ route('admin.content_blocks.create', ['page' => $page->id]) }}" class="btn btn-success" title="Nuevo bloque">
                <i class="bi bi-plus-circle me-1"></i>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        @if($blocks->count() === 0)
            <div class="empty-state">
                <div class="mb-2"><i class="bi bi-inboxes" style="font-size:2rem;"></i></div>
                <p class="mb-2">Aún no hay bloques en esta página.</p>
                <a href="{{ route('admin.content_blocks.create', ['page' => $page->id]) }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i> Crear el primero
                </a>
            </div>
        @else
            <div class="table-wrap1">
                <table class="table table-hover table-sm align-middle mb-0" id="blocksTable" role="table" aria-label="Tabla de bloques de contenido">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 7rem;">Orden</th>
                            <th scope="col" style="width: 12rem;">Tipo</th>
                            <th scope="col">Contenido</th>
                            <th scope="col" style="width: 8rem;">Activo</th>
                            <th scope="col" style="width: 6rem;" class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($blocks as $block)
                            @php
                                $preview = match($block->type) {
                                    'texto' => \Illuminate\Support\Str::limit($block->content['text'] ?? '', 160),
                                    'banner' => isset($block->content['images']) ? (count($block->content['images']).' imagen(es)') : 'Sin imágenes',
                                    'banner_fijo' => $block->content['text'] ?? 'Sin texto',
                                    'portafolio' => (function() use ($block) {
                                        $parts = [];
                                        if (!empty($block->content['description'])) $parts[] = 'Descripción: '.\Illuminate\Support\Str::limit($block->content['description'], 100);
                                        if (!empty($block->content['images'])) $parts[] = 'Imágenes: '.count($block->content['images']);
                                        if (!empty($block->content['table'])) {
                                            $jsonData = json_decode($block->content['table'], true);
                                            $parts[] = 'Tabla: '.($jsonData ? (count($jsonData).' fila(s)') : 'Texto plano');
                                        }
                                        return implode(' · ', $parts) ?: '—';
                                    })(),
                                    'html' => 'HTML',
                                    default => '—',
                                };
                                $fullPreview = is_string($preview) ? $preview : (string)$preview;
                            @endphp

                            <tr data-search="{{ strtolower($block->type.' '.$fullPreview) }}">
                                <td data-label="Orden">
                                    <span class="badge bg-light text-dark border">{{ $block->order }}</span>
                                </td>

                                <td data-label="Tipo">
                                    <span class="badge bg-info text-dark">{{ ucfirst($block->type) }}</span>
                                </td>

                                <td class="content-cell" data-label="Contenido">
                                    <div class="content-preview" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $fullPreview }}">
                                        {{ $fullPreview }}
                                    </div>
                                </td>

                                <td data-label="Activo">
                                    @if($enableToggle)
                                        <form action="{{ route('admin.content_blocks.toggle', [$page->id, $block->id]) }}" method="POST" class="d-inline">
                                            @csrf @method('PATCH')
                                            <div class="form-check form-switch m-0">
                                                <input class="form-check-input" type="checkbox" role="switch" name="is_active"
                                                       onchange="this.form.submit()" {{ $block->is_active ? 'checked' : '' }}
                                                       aria-label="Cambiar estado de activo para el bloque #{{ $block->id }}">
                                            </div>
                                        </form>
                                    @else
                                        @if($block->is_active)
                                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Sí</span>
                                        @else
                                            <span class="badge bg-secondary"><i class="bi bi-x-circle me-1"></i> No</span>
                                        @endif
                                    @endif
                                </td>

                                <td class="text-end" data-label="Acciones">
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-icon" type="button"
                                                data-bs-toggle="dropdown"
                                                data-bs-boundary="viewport"
                                                aria-expanded="false" aria-label="Acciones">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('admin.content_blocks.edit', [$page->id, $block->id]) }}">
                                                    <i class="bi bi-pencil-square me-2"></i> Editar
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <button class="dropdown-item text-danger" data-bs-toggle="modal" data-bs-target="#deleteModal"
                                                        data-delete-action="{{ route('admin.content_blocks.destroy', [$page->id, $block->id]) }}"
                                                        data-block-name="Bloque #{{ $block->id }}">
                                                    <i class="bi bi-trash me-2"></i> Eliminar
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if(method_exists($blocks, 'links'))
                <div class="p-3 border-top">
                    {{ $blocks->links() }}
                </div>
            @endif
        @endif
    </div>

    <div class="mt-3 d-flex gap-2">
        <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left-circle me-1"></i> Volver
        </a>
        <button id="densityToggle" class="btn btn-outline-secondary" type="button">
            <i class="bi bi-arrows-vertical me-1"></i> Densidad
        </button>
    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form id="deleteForm" method="POST" class="modal-content">
      @csrf
      @method('DELETE')
      <div class="modal-header">
        <h5 class="modal-title" id="deleteModalLabel">Eliminar bloque</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        ¿Seguro que deseas eliminar <strong id="deleteTargetName">este bloque</strong>? Esta acción no se puede deshacer.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-danger">
            <i class="bi bi-trash me-1"></i> Eliminar
        </button>
      </div>
    </form>
  </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

@push('scripts')
<script>
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
    new bootstrap.Tooltip(el);
});

const tableWrap = document.querySelector('.table-wrap');
const table = document.getElementById('blocksTable');
const searchInput = document.getElementById('tableSearch');

const ROW_THRESHOLD = 15;

function visibleRowCount() {
    if (!table) return 0;
    return Array.from(table.querySelectorAll('tbody tr'))
        .filter(r => r.style.display !== 'none')
        .length;
}

function applyWrapLimit() {
    if (!tableWrap) return;
    const count = visibleRowCount();
    tableWrap.classList.toggle('table-wrap--limited', count > ROW_THRESHOLD);
}

applyWrapLimit();

if (searchInput && table) {
    const rows = Array.from(table.querySelectorAll('tbody tr'));
    searchInput.addEventListener('input', () => {
        const q = searchInput.value.trim().toLowerCase();
        rows.forEach(r => {
            const hay = r.getAttribute('data-search')?.includes(q);
            r.style.display = hay ? '' : 'none';
        });
        applyWrapLimit();
    });
}

document.getElementById('densityToggle')?.addEventListener('click', () => {
    table?.classList.toggle('table-sm');
});

const deleteModal = document.getElementById('deleteModal');
deleteModal?.addEventListener('show.bs.modal', event => {
    const btn = event.relatedTarget;
    const action = btn?.getAttribute('data-delete-action');
    const name = btn?.getAttribute('data-block-name') || 'este bloque';
    const form = document.getElementById('deleteForm');
    const label = document.getElementById('deleteTargetName');
    if (form && action) form.setAttribute('action', action);
    if (label) label.textContent = name;
});
</script>
@endpush
@endsection
