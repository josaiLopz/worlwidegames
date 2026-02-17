@extends('admin.admin')

@section('content')
<div class="container-fluid py-4">

    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h2 class="mb-0">Control de Usuarios</h2>
        <a href="{{ route('cliente.agregar') }}" class="btn btn-success btn-sm">
            <i class="bi bi-plus-lg"></i> Agregar
        </a>
    </div>

  {{-- Filtro de búsqueda --}}
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('cliente.filtrar') }}" method="post" class="d-flex justify-content-end align-items-center gap-2 flex-wrap">
            @csrf
            <select name="opc" id="opc" class="form-select form-select-sm" style="width:100px;">
                @php
                    $options = ['id'=>'ID','name'=>'Nombre','email'=>'Email'];
                @endphp
                @foreach($options as $key => $label)
                    <option value="{{ $key }}" @selected($opc == $key)>{{ $label }}</option>
                @endforeach
            </select>
            <input type="text" name="valor" value="{{$valor}}" class="form-control form-control-sm" placeholder="Buscar..." style="width:200px;">
            <button class="btn btn-primary btn-sm" type="submit">
                <i class="bi bi-search"></i>
            </button>
        </form>
    </div>
</div>

    {{-- Tabla de usuarios --}}
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle text-center">
                    <thead class="table-light text-uppercase small">
                        <tr>
                            <th>Rol</th>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th colspan="2">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->is_admin ? 'Administrador' : 'Cliente' }}</td>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <a class="btn btn-info btn-sm" href="/admin/cliente/editar/{{ $user->id }}">
                                    <i class="bi bi-pencil"></i> Editar
                                </a>
                            </td>
                            <td>
                                <form action="{{ route('cliente.eliminar') }}" method="post" onsubmit="return confirm('¿Eliminar usuario?');">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i> Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-muted">No hay usuarios registrados.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
            <div>{{ $users->links() }}</div>
            <a class="btn btn-success btn-sm mt-2 mt-md-0" href="{{ route('cliente.agregar') }}">
                <i class="bi bi-plus-lg"></i> Agregar
            </a>
        </div>
    </div>

</div>

@push('styles')
<style>
    .card {
        border-radius: 0.75rem;
        border: none;
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.05);
    }

    /* Table styling */
    table {
        font-size: 0.875rem;
    }
    table th, table td {
        vertical-align: middle !important;
    }
    table tbody tr:hover {
        background-color: #f5f5f5;
        transition: background 0.2s;
    }

    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.8rem;
    }
    .btn-info {
        background-color: #0dcaf0;
        border-color: #0dcaf0;
        color: #fff;
    }
    .btn-info:hover {
        background-color: #31d2f2;
        border-color: #31d2f2;
    }
    .btn-success {
        background-color: #198754;
        border-color: #198754;
    }
    .btn-success:hover {
        background-color: #28a745;
        border-color: #28a745;
    }

    @media(max-width:768px) {
        form.d-flex {
            flex-direction: column !important;
            gap: 0.5rem;
        }
        table th, table td {
            font-size: 0.75rem;
        }
        .btn-sm {
            width: 100%;
        }
    }
</style>
@endpush

@endsection
