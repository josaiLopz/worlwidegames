@extends('admin.admin')

@section('content')
<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h1 class="h3 m-0">Cuentas Receptoras</h1>
        <a href="{{ route('cuentas.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Agregar Nueva Cuenta
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    <div class="table-responsive shadow-sm rounded">
        <table class="table table-hover table-striped align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Plataforma</th>
                    <th>Tipo de Cuenta</th>
                    <th>Titular</th>
                    <th>Detalles</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cuentas as $cuenta)
                <tr>
                    <td>{{ $cuenta->id }}</td>
                    <td>{{ $cuenta->plataforma->nombre }}</td>
                    <td class="text-capitalize">{{ $cuenta->tipo_cuenta }}</td>
                    <td>{{ $cuenta->titular }}</td>
                    <td>
                        @if($cuenta->tipo_cuenta == 'paypal')
                            {{ $cuenta->correo_paypal }}
                        @elseif($cuenta->tipo_cuenta == 'banco')
                            {{ $cuenta->banco }} - {{ $cuenta->numero_cuenta }}
                        @elseif($cuenta->tipo_cuenta == 'tarjeta')
                            {{ $cuenta->numero_cuenta }}
                        @endif
                    </td>
                    <td class="d-flex gap-1 flex-wrap">
                        <a href="{{ route('cuentas.edit', $cuenta->id) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil-square"></i> Editar
                        </a>
                        <form action="{{ route('cuentas.destroy', $cuenta->id) }}" method="POST" onsubmit="return confirm('è¢ƒEliminar esta cuenta?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i> Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Paginaciè´—n --}}
    <div class="mt-3">
    </div>
</div>

@endsection

@push('styles')
<style>
    /* Ajustes menores */
    .table-responsive { overflow-x: auto; }
    .table-hover tbody tr:hover { background-color: #f1f3f5; }
    .table td, .table th { vertical-align: middle; }
    .btn-sm i { margin-right: 0.25rem; }
</style>
@endpush
