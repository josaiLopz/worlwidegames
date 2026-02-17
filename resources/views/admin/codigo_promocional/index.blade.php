@extends('admin.admin')

@section('content')
<div class="container mt-4">
    <h4 class="mb-3">Códigos Promocionales</h4>

    <a href="{{ route('promocional.crear') }}" class="btn btn-success mb-3">
        <i class="bi bi-plus-circle"></i> Nuevo Código
    </a>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-success">
            <tr>
                <th>ID</th>
                <th>Código</th>
                <th>Descuento</th>
                <th>Vigencia</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($promociones as $promo)
                <tr>
                    <td>{{ $promo->id }}</td>
                    <td><strong>{{ $promo->codigo }}</strong></td>
                    <td>${{ number_format($promo->descuento, 2) }}</td>
                    <td>{{ $promo->fecha_ini }} — {{ $promo->fecha_fin }}</td>
                    <td>
                        <a href="{{ route('promocional.editar', $promo->id) }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('promocional.eliminar', $promo->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este código?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $promociones->links() }}
</div>
@endsection
