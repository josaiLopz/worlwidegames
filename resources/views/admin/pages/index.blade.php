@extends('admin.admin')
@section('title', 'worldwidegames')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Páginas de Navegación</h1>
        <a href="{{ route('admin.pages.create') }}" class="btn btn-outline-success" title="Nueva página">
            <i class="bi bi-plus-lg"></i>
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-wrapper">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="bg-white text-dark">
                        <tr>
                            <th>Título</th>
                            <th>Icono</th>
                            <th>Orden</th>
                            <th>Activa</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pages as $page)
                            <tr>
                                <td>{{ $page->title }}</td>
                                <td class="text-center">
                                    @if($page->icon)
                                        <i class="bi {{ $page->icon }} fs-5"></i>
                                        <span class="ms-1 text-muted">{{ $page->icon }}</span>
                                    @else
                                        <span class="text-muted fst-italic">Sin ícono</span>
                                    @endif
                                </td>
                                <td>{{ $page->order }}</td>
                                <td class="text-center">
                                    @if($page->is_active)
                                        <span class="badge bg-success">Sí</span>
                                    @else
                                        <span class="badge bg-secondary">No</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm"
                                                type="button"
                                                data-bs-toggle="dropdown"
                                                data-bs-boundary="viewport"
                                                aria-expanded="false"
                                                aria-label="Acciones">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('admin.pages.edit', $page) }}">
                                                    <i class="bi bi-pencil-square me-2"></i> Editar
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('admin.content_blocks.index', ['page' => $page->id]) }}">
                                                    <i class="bi bi-journal-text me-2"></i> Contenido
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <button class="dropdown-item text-danger"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deleteModal"
                                                        data-delete-action="{{ route('admin.pages.destroy', $page) }}"
                                                        data-page-title="{{ $page->title }}">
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
        </div>
    </div>
</div>

{{-- Modal de confirmación de borrado --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form id="deleteForm" method="POST" class="modal-content">
      @csrf
      @method('DELETE')
      <div class="modal-header">
        <h5 class="modal-title" id="deleteModalLabel">Eliminar página</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        ¿Seguro que deseas eliminar <strong id="deleteTargetName">esta página</strong>? Esta acción no se puede deshacer.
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

@push('styles')
<style>
.table-wrapper table {
    font-size: 0.85rem; /* letra pequeña */
}

.table-wrapper thead {
    background-color: #ffffff !important; /* fondo blanco */
    color: #000000 !important; /* texto negro */
}

.table-wrapper tbody tr:hover {
    background-color: #f5f5f5;
    transition: background 0.2s;
}
</style>
@endpush

@push('scripts')
<script>
const deleteModal = document.getElementById('deleteModal');
deleteModal?.addEventListener('show.bs.modal', (event) => {
    const btn = event.relatedTarget;
    const action = btn?.getAttribute('data-delete-action');
    const title  = btn?.getAttribute('data-page-title') || 'esta página';
    const form = document.getElementById('deleteForm');
    const label = document.getElementById('deleteTargetName');
    if (form && action) form.setAttribute('action', action);
    if (label) label.textContent = title;
});
</script>
@endpush
@endsection
