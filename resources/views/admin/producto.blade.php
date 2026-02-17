@extends('admin.admin')

@section('content')
@php use Illuminate\Support\Str; @endphp

<div class="container-fluid py-4">

    @if(session('ok'))
        <div class="alert alert-success">{{ session('ok') }}</div>
    @endif


<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">
            <i class="bi bi-box-seam me-2"></i> Productos
        </h1>
        <p class="text-muted mb-0">Gestión de productos, stock y categorías</p>
    </div>
    <a href="{{ route('producto.agregar') }}" class="btn btn-outline-success btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Agregar producto
    </a>
</div>    <!-- Filtro y agregar producto alineados a la derecha -->
    <div class="d-flex flex-wrap justify-content-end align-items-center mb-4 gap-2">

        <!-- Formulario de búsqueda en línea -->
        <form action="{{ route('producto.filtrar') }}" method="post" class="d-flex gap-2 align-items-center">
            @csrf
            <select name="opc" id="opc" class="form-select form-select-sm">
                <option value="nombre">Nombre</option>
                <option value="descripcion">Descripción</option>
                <option value="precio">Precio</option>
                <option value="categoria_id">Categoría</option>
            </select>
            <input type="text" name="valor" id="valor" class="form-control form-control-sm" placeholder="Buscar...">
            <button class="btn btn-outline-primary btn-sm btn-icon" type="submit" title="Buscar">
                <i class="bi bi-search"></i>
            </button>
        </form>

        <!-- Botón agregar producto -->
        <!-- <a href="{{ route('producto.agregar') }}" class="btn btn-outline-success btn-sm btn-icon" title="Agregar producto">
            <i class="bi bi-plus-lg"></i>
        </a> -->
    </div>

    <!-- Grid de productos -->
    <div class="row">
        @forelse($productos as $producto)
            <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card product-card h-100 shadow-sm border-0">
                    <div class="position-relative">
                        <img class="card-img-top product-cover"
                             src="{{ $producto->imagenes->first() ? '/' . $producto->imagenes->first()->ruta : 'https://via.placeholder.com/600x400?text=Sin+imagen' }}"
                             alt="{{ $producto->nombre }}">
                        <!-- Botones flotantes -->
                        <div class="product-actions">
                            <a href="/admin/producto/editar/{{ $producto->id }}" class="btn btn-light btn-sm action-icon" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('producto.eliminar') }}" method="post" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar el producto {{ $producto->nombre }}?');">
                                @csrf
                                <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                                <button class="btn btn-light btn-sm action-icon text-danger" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="card-body">
                        <h6 class="card-title">{{ $producto->nombre }}</h6>
                        <p class="card-text text-muted">{{ Str::limit($producto->descripcion, 90) ?: '—' }}</p>
                    </div>

                    <div class="card-footer bg-white border-0 pt-0 pb-3 d-flex justify-content-between flex-wrap">
                        <span class="badge bg-light text-dark">Cat: {{ optional($producto->categoria)->nombre ?? '—' }}</span>
                        <!-- <span class="badge bg-light text-dark">Precio: ${{ $producto->precio }}</span> -->
                        <span class="badge bg-light text-dark">
                        Precio: 
                        @if($producto->codigosPromocionales()->where('fecha_ini', '<=', now())->where('fecha_fin', '>=', now())->exists())
                            <del>${{ number_format($producto->precio,2) }}</del>
                            ${{ number_format($producto->precioConDescuento(),2) }}
                        @else
                            ${{ number_format($producto->precio,2) }}
                        @endif
                    </span>
                        <span class="badge bg-light text-dark">Stock: {{ $producto->stock }}</span>
                    </div>
                    <a href="{{ route('producto.promocion', $producto->id) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-percent"></i> Aplicar promoción
                    </a>

                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border text-muted">No hay productos aún.</div>
            </div>
        @endforelse
    </div>

    <!-- Paginación -->
    <div class="mt-2">
        {{ $productos->links('pagination::bootstrap-5') }}
    </div>
</div>

{{-- Bootstrap Icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

@push('styles')
<style>
.product-card {
    transition: transform .08s ease, box-shadow .2s ease;
}
.product-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 .5rem 1.25rem rgba(0,0,0,.08);
}

.product-cover {
    height: 160px;
    object-fit: cover;
    background: #f3f4f6;
}

.product-actions {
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

.card-title { font-weight: 600; font-size: .95rem; }
.card-text { font-size: .92rem; line-height: 1.3; }

.badge { 
    font-size: .75rem; 
    padding: 0.35em 0.5em; 
    border-radius: 6px; 
    background-color: #f8f9fa;
    color: #495057;
}

.btn-icon {
    width: 30px; height: 30px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 8px;
    transition: all 0.3s ease;
    font-size: 1rem;
}

.form-select-sm, .form-control-sm {
    height: 31px;
    font-size: 0.875rem;
}
</style>
@endpush
@endsection