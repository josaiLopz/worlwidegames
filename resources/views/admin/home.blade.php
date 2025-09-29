@extends('admin.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header fw-semibold">{{ __('Seguimiento de transacciones') }}</div>

                <div class="card-body">

                    {{-- ========== FILTRO (mejorado, misma funcionalidad) ========== --}}
                    <form action="{{ route('pedido.filtrar') }}" method="post" class="mb-3">
                        @csrf
                        <div class="row g-2 align-items-end">
                            <div class="col-12 col-md-3">
                                <label for="opc" class="form-label mb-1">Buscar por</label>
                                <div class="input-group input-group-sm has-icon-left">
                                    <span class="input-group-text"><i class="fa-solid fa-filter"></i></span>
                                    <select name="opc" id="opc" class="form-select">
                                        <option value="fecha" {{ old('opc')==='fecha'?'selected':'' }}>Fecha</option>
                                        <option value="estado" {{ old('opc')==='estado'?'selected':'' }}>Estado</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label mb-1">Valor</label>
                                <div class="input-group input-group-sm has-icon-left">
                                    <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
                                    <input class="form-control" type="text" name="valor" value="{{ old('valor') }}" placeholder="Escribe el valor a buscar">
                                </div>
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label mb-1 invisible d-none d-md-block"> </label>
                                <button class="btn btn-primary w-100" type="submit">
                                    <i class="fa-solid fa-magnifying-glass me-1"></i> Buscar
                                </button>
                            </div>
                        </div>
                    </form>

                    {{-- ========== TABLA ========== --}}
                    <div class="table-responsive">
                        <table class="table align-middle table-hover">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th>Cliente</th>
                                    <th>#Pedido</th>
                                    <th>Fecha</th>
                                    <th>Estado / Guía</th>
                                    <th class="text-nowrap">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pedidos as $pedido)
                                    <form action="{{ route('pedido.seguimiento') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="pedido_id" value="{{ $pedido->id }}">
                                        <tr>
                                            <td class="text-break">{{ $pedido->cliente }}</td>
                                            <td class="text-center fw-semibold">{{ $pedido->id }}</td>
                                            <td class="text-center">{{ $pedido->fecha }}</td>

                                            {{-- ====== MISMO INPUT/SELECT CON COLOR ====== --}}
                                            <td>
                                                <div class="d-flex flex-wrap align-items-center gap-2">
                                                    {{-- Select coloreado según estado --}}
                                                    <div class="position-relative">
                                                        <select
                                                            class="form-select form-select-sm estado-select status-colored pe-5"
                                                            name="estado"
                                                            aria-label="Seleccionar estado"
                                                            data-init="{{ $pedido->estado }}"
                                                        >
                                                            {{-- la opción actual al inicio para que sea lo que se ve --}}
                                                            <option value="{{ $pedido->estado }}">{{ $pedido->estado }}</option>
                                                            <option value="pagado">Pagado</option>
                                                            <option value="enviado">Enviado</option>
                                                            <option value="Pendiente_Pago">Pendiente Pago</option>
                                                            <option value="facturado">Facturado</option>
                                                            <option value="entregado">Entregado</option>
                                                        </select>

                                                        {{-- Puntito de estado dentro del mismo select (decorativo) --}}
                                                        <span class="status-dot"></span>
                                                    </div>

                                                    {{-- Número de guía: aparece en la MISMA línea cuando estado = enviado --}}
                                                    <div class="input-group input-group-sm numero-guia-wrap" style="display:none; min-width: 260px;">
                                                        <span class="input-group-text"><i class="fa-solid fa-truck-fast"></i></span>
                                                        <input
                                                            type="text"
                                                            name="numero_guia"
                                                            class="form-control numero-guia-input"
                                                            placeholder="Número de guía"
                                                            value="{{ $pedido->numero_guia ?? '' }}"
                                                        >
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="text-center text-nowrap">
                                                <a class="btn btn-outline-secondary btn-sm me-1"
                                                    href="{{ route('pedido_item', $pedido->id) }}"
                                                    data-bs-toggle="tooltip" data-bs-title="Mostrar productos">
                                                    <i class="fa-solid fa-box-open"></i>
                                                </a>
                                                <button type="submit"
                                                    class="btn btn-primary btn-sm"
                                                    data-bs-toggle="tooltip" data-bs-title="Guardar cambios">
                                                    <i class="fa-solid fa-floppy-disk"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </form>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @yield('item')

                    <div class="d-flex justify-content-end">
                        {{ $pedidos->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ====== Estilos ====== --}}
<style>
/* icono a la izquierda en input-group */
.has-icon-left .input-group-text { max-width: 44px; justify-content: center; }

/* Select coloreado + puntito de estado */
.status-colored {
    transition: background-color .2s ease, color .2s ease, border-color .2s ease;
    text-transform: capitalize;
}
.status-dot{
    position: absolute;
    right: .65rem; 
    top: 50%;
    transform: translateY(-50%);
    width: .6rem;
    height: .6rem;
    border-radius: 50%;
    opacity: .9;
    pointer-events: none;
    border: 1px solid rgba(0,0,0,.15);
}


.status-colored.text-dark option,
.status-colored.text-dark { color: #212529 !important; }

.status-colored:focus { outline: none; box-shadow: 0 0 0 .2rem rgba(13,110,253,.1); }

.table td, .table th { vertical-align: middle; }
</style>

{{-- ====== JS: tooltips + color en el MISMO select + guía inline ====== --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.bootstrap) {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
    }

    const STATUS_UI = {
        'pagado':          { bg:'bg-success',  text:'text-white',  border:'border-success',  dot:'#198754' },
        'enviado':         { bg:'bg-info',     text:'text-white',  border:'border-info',     dot:'#0dcaf0' },
        'Pendiente_Pago':  { bg:'bg-warning',  text:'text-dark',   border:'border-warning',  dot:'#ffc107' },
        'facturado':       { bg:'bg-primary',  text:'text-white',  border:'border-primary',  dot:'#0d6efd' },
        'entregado':       { bg:'bg-success',  text:'text-white',  border:'border-success',  dot:'#198754' }
    };

    function applyStatusStyle(selectEl){
        const val = (selectEl.value || '').trim();
        const cfg = STATUS_UI[val] || { bg:'bg-secondary', text:'text-white', border:'border-secondary', dot:'#6c757d' };

        // limpia clases previas de Bootstrap relevantes
        selectEl.classList.remove(
            'bg-success','bg-info','bg-warning','bg-primary','bg-secondary',
            'text-white','text-dark',
            'border-success','border-info','border-warning','border-primary','border-secondary'
        );
        // aplica nuevas
        selectEl.classList.add(cfg.bg, cfg.text, cfg.border);

        // puntito
        const dot = selectEl.parentElement.querySelector('.status-dot');
        if (dot) { dot.style.backgroundColor = cfg.dot; }

        // Número de guía inline sólo si enviado
        const wrap = selectEl.closest('td').querySelector('.numero-guia-wrap');
        if (wrap) wrap.style.display = (val === 'enviado') ? 'flex' : 'none';
    }

    // Inicializa todos los selects con su valor inicial (server o actual)
    document.querySelectorAll('.estado-select').forEach(selectEl => {
        // si el backend no refresca selected, toma data-init
        if (!selectEl.value && selectEl.dataset.init) {
            selectEl.value = selectEl.dataset.init;
        }
        // si ya hay número de guía y estado = enviado, mantener visible
        const guiaInput = selectEl.closest('td').querySelector('.numero-guia-input');
        if (selectEl.value === 'enviado' && guiaInput && guiaInput.value) {
            const wrap = selectEl.closest('td').querySelector('.numero-guia-wrap');
            if (wrap) wrap.style.display = 'flex';
        }
        applyStatusStyle(selectEl);
        selectEl.addEventListener('change', () => applyStatusStyle(selectEl));
    });
});
</script>
@endsection
