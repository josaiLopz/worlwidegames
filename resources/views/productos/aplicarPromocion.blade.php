@extends('admin.admin')

@section('title', 'Aplicar Promocion')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm" style="background-color: #fff4e6;"> {{-- Naranja muy suave --}}
        <div class="card-header" style="background-color: #ffa94d; color: #fff;"> {{-- Naranja medio --}}
            <h3 class="mb-0">Aplicar  Promoci&oacute;n a "{{ $producto->nombre }}"</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('producto.aplicarPromocion', $producto->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="promocion_id" class="form-label fw-bold">
                        Selecciona un c&oacute;digo promocional:
                    </label>
                    <select name="promocion_id" id="promocion_id" class="form-select" required>
                        <option value="">-- Selecciona --</option>
                        @foreach($promociones as $promo)
                            <option value="{{ $promo->id }}">
                                {{ $promo->codigo ?? 'Descuento directo' }}
                                ({{ $promo->tipo == 'porcentaje' ? $promo->descuento . '%' : '$' . $promo->descuento }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-percent me-1"></i> Aplicar  Promoci&oacute;n
                </button>
                <a href="{{ route('producto.index') }}" class="btn btn-secondary ms-2">
                    <i class="bi bi-arrow-left me-1"></i> Volver
                </a>
            
            </form>
        </div>
    </div>
</div>

{{-- Bootstrap Icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

@push('styles')
<style>
    .card-header h3 {
        font-weight: 600;
        font-size: 1.25rem;
    }
    .form-label {
        font-size: 0.95rem;
    }
    .btn i {
        vertical-align: middle;
    }
    /* Opcional: suavizar hover de botones */
    .btn-warning:hover {
        background-color: #ff922b;
        color: #fff;
    }
    .btn-secondary:hover {
        background-color: #6c757d;
        color: #fff;
    }
</style>
@endpush
@endsection
