@extends('admin.home')

@section('item')

{{-- Si quieres traer tu CSS extra, mejor empújalo al stack "styles" del layout --}}
@push('styles')
<link rel="stylesheet" href="{{ asset('css/contenido.css') }}">
@endpush
@php
    function productoImageUrl($producto) {
        $candidatos = [
            $producto->imagen_url ?? null, // ya viene desde el controller
            $producto->imagen ?? null,
            $producto->image ?? null,
            $producto->foto ?? null,
        ];
        foreach ($candidatos as $c) {
            if (!$c) continue;
            if (filter_var($c, FILTER_VALIDATE_URL)) return $c;
            try { return \Illuminate\Support\Facades\Storage::url($c); } catch (\Throwable $e) {}
        }
        return 'https://via.placeholder.com/64x64?text=IMG';
    }
@endphp

<!-- Modal -->
<div class="modal fade" id="productoModal" tabindex="-1" aria-labelledby="productoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title" id="productoModalLabel">{{ $pedidoTitulo }}</h5>
                
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table align-middle table-hover">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width:72px">Img</th>
                                <th>Producto</th>
                                <th class="d-none d-md-table-cell">Descripción</th>
                                <th class="text-center" style="width:120px">Cantidad</th>
                            </tr>
                        </thead>
                        <tbody>
                           @foreach($productos as $producto)
  <tr>
   <td>
      <img src="{{ $producto->imagen_src }}" width="64" height="64">
      <br>
      
    </td>
    <td class="fw-semibold text-break">{{ $producto->nombre }}</td>
    <td class="text-muted text-break d-none d-md-table-cell">{{ $producto->descripcion }}</td>
    <td class="text-center"><span class="badge bg-primary">{{ $producto->cantidad }}</span></td>
  </tr>
@endforeach


                            @if(empty($productos) || count($productos) === 0)
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        No hay productos para este pedido.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="modal-footer">
                {{-- Botón para cerrar el modal sin navegar --}}
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Cerrar
                </button>
                {{-- Enlace a /admin/home si prefieres salir de la vista --}}
                <a class="btn btn-primary" href="/admin/home">
                    Ir al inicio
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Auto-mostrar el modal al cargar la vista --}}
<script>
document.addEventListener('DOMContentLoaded', function(){
    if (window.bootstrap) {
        const modalEl = document.getElementById('productoModal');
        const modal = new bootstrap.Modal(modalEl, { backdrop: true, keyboard: true });
        modal.show();
    } else {
        // Fallback simple por si el JS de Bootstrap no está disponible
        const el = document.getElementById('productoModal');
        el.classList.add('show');
        el.style.display = 'block';
        el.removeAttribute('aria-hidden');
    }
});
</script>

@endsection
