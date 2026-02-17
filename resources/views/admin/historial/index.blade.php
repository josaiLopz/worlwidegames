@extends('admin.admin')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-center">📜 Historial de Modificaciones</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Tabla</th>
                    <th>Registro</th>
                    <th>Acción</th>
                    <th>Fecha</th>
                    <th>Detalles</th>
                </tr>
            </thead>
            <tbody>
                @foreach($historial as $h)
                    <tr>
                        <td>{{ $h->id }}</td>
                        <td>{{ $h->usuario->name ?? 'Sistema' }}</td>
                        <td>{{ $h->tabla }}</td>
                        <td>{{ $h->registro_id }}</td>
                        <td>
                            @if($h->accion == 'created')
                                <span class="badge bg-success">Creado</span>
                            @elseif($h->accion == 'updated')
                                <span class="badge bg-warning text-dark">Actualizado</span>
                            @else
                                <span class="badge bg-danger">Eliminado</span>
                            @endif
                        </td>
                        <td>{{ $h->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#detalleModal{{ $h->id }}">
                                Ver
                            </button>
                        </td>
                    </tr>

                    <!-- Modal Detalles -->
                    <div class="modal fade" id="detalleModal{{ $h->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header bg-dark text-white">
                                    <h5 class="modal-title">Detalles del Cambio #{{ $h->id }}</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <h6><strong>Valores Anteriores:</strong></h6>
                                    <pre class="bg-light p-2 rounded">{{ json_encode($h->valores_anteriores, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>

                                    <h6><strong>Valores Nuevos:</strong></h6>
                                    <pre class="bg-light p-2 rounded">{{ json_encode($h->valores_nuevos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-3">
{{ $historial->links('pagination::bootstrap-5') }}    </div>
</div>
@endsection
