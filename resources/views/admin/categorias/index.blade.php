@extends('admin.admin')

@section('content')
@php use Illuminate\Support\Str; @endphp

<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Categorías</h3>
    <a href="{{ route('categoria.create') }}" class="btn btn-primary">
      <i class="bi bi-plus-circle mr-1"></i> Nueva categoría
    </a>
  </div>

  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @endif

  @if($errors->any())
    <div class="alert alert-danger">{{ $errors->first('message') ?? 'Ocurrió un error' }}</div>
  @endif

  {{-- Grid de tarjetas --}}
  <div class="row">
    @forelse($categorias as $cat)
      <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
        <div class="card cat-card h-100 shadow-sm border-0">
          <div class="position-relative">
            <img
              class="card-img-top cat-cover"
              src="{{ $cat->portada ? asset($cat->portada) : 'https://via.placeholder.com/600x400?text=Sin+portada' }}"
              alt="Portada de {{ $cat->nombre }}"
            >
            {{-- Acciones flotantes --}}
            <div class="cat-actions">
              <a href="{{ route('categoria.edit', $cat) }}"
                 class="btn btn-light btn-sm action-icon"
                 title="Editar">
                <i class="bi bi-pencil"></i>
              </a>
              <form action="{{ route('categoria.destroy', $cat) }}"
                    method="POST"
                    class="d-inline"
                    onsubmit="return confirm('¿Eliminar la categoría \"{{ $cat->nombre }}\"?');">
                @csrf
                @method('DELETE')
                <button class="btn btn-light btn-sm action-icon text-danger" title="Eliminar">
                  <i class="bi bi-trash"></i>
                </button>
              </form>
            </div>
          </div>

          <div class="card-body">
            <h6 class="card-title mb-1">{{ $cat->nombre }}</h6>
            <p class="card-text text-muted mb-0">
              {{ Str::limit($cat->descripcion, 90) ?: '—' }}
            </p>
          </div>

          <div class="card-footer bg-white border-0 pt-0 pb-3">
            <a href="{{ route('categoria.edit', $cat) }}" class="btn btn-outline-secondary btn-sm">
              <i class="bi bi-pencil mr-1"></i> Editar
            </a>

          </div>
        </div>
      </div>
    @empty
      <div class="col-12">
        <div class="alert alert-light border text-muted">
          No hay categorías aún.
        </div>
      </div>
    @endforelse
  </div>

  {{-- Paginación --}}
  <div class="mt-2">
    {{ $categorias->links() }}
  </div>
</div>
@endsection

@push('styles')
<style>
  .cat-card { transition: transform .08s ease, box-shadow .2s ease; }
  .cat-card:hover { transform: translateY(-2px); box-shadow: 0 .5rem 1.25rem rgba(0,0,0,.08); }

  .cat-cover {
    height: 160px;         /* alto fijo para grid consistente */
    object-fit: cover;     /* recorte elegante */
    background: #f3f4f6;
  }

  .cat-actions {
    position: absolute;
    top: .5rem;
    right: .5rem;
    display: flex;
    gap: .35rem;
  }
  .action-icon {
    border-radius: 999px;
    box-shadow: 0 .25rem .75rem rgba(0,0,0,.10);
    border: 1px solid rgba(0,0,0,.05);
    padding: .25rem .5rem;
  }
  .action-icon:hover { background: #f8f9fa; }

  /* Mejoras de tipografía en el card */
  .card-title { font-weight: 600; }
  .card-text  { font-size: .92rem; line-height: 1.35; }

  @media (min-width: 1400px) {
    .cat-cover { height: 180px; }
  }
</style>
@endpush