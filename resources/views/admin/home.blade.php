@extends('admin.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ ('Seguimiento de transacciones') }}</div>

                <div class="card-body">

                            
                    <form action="{{ route('pedido.filtrar') }}" method="post">
                    @csrf
                        <div class="row">
                            <div class="col">
                                <label for="">Buscar por:</label>
                            </div>
                            <div class="col">
                                <select name="opc" id="opc" class="form-control">
                                    <option value="fecha">Fecha</option>
                                    <option value="estado">Estado</option>
                                </select>
                            </div>
                            <div class="col">
                                <input class="form-control" type="text" name="valor">
                            </div>
                            <div class="col">
                                <button class = "btn btn-primary btn-sm" type="submit">Buscar</button>
                            </div>
                        </div>    
                    </form> 
                    
                    <table class="table table-striped table-hover">
                           
                        <thead>
                            <tr class="text-center">
                                <th>Cliente</th>
                                <th>#Pedido</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th colspan="2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pedidos as $pedido)
                                <form action="{{ route('pedido.seguimiento') }}" method="post">
                                @csrf
                                    <input type="hidden" name="pedido_id" value="{{ $pedido->id }}">
                                    <tr>
                                        <td>{{ $pedido->cliente }}</td>
                                        <td>{{ $pedido->id }}</td>
                                        <td>{{ $pedido->fecha }}</td>
                                        <td>
                                            <div class="form-group">
                                                <select class="form-control form-control-sm estado-select" name="estado" id="estado">
                                                    <option value="{{ $pedido->estado }}">{{ $pedido->estado }}</option>
                                                    <option value="pagado">Pagado</option>
                                                    <option value="enviado">Enviado</option>
                                                    <option value="Pendiente_Pago">Pendiente Pago</option>
                                                    <option value="facturado">Facturado</option>
                                                    <option value="entregado">Entregado</option>
                                                </select>
                                                <input type="text" name="numero_guia" class="form-control form-control-sm mt-2 numero-guia-input" placeholder="Número de guía" value="{{ $pedido->numero_guia }}" style="display:none;">
                                            </div>
                                        </td>
                                        <td colspan="2" class="text-center">
                                            <a class="btn btn-primary btn-sm" href="{{ route('pedido_item', $pedido->id) }}">Mostrar productos</a>
                                            <button type="submit" class="btn btn-primary btn-sm">Guardar</button>
                                        </td>
                                    </tr>
                                </form>
                            @endforeach
                        </tbody>
                    </table>
                    @yield('item')
                    {{ $pedidos->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.estado-select').forEach(function(select) {
            select.addEventListener('change', function () {
                let input = this.closest('.form-group').querySelector('.numero-guia-input');
                if (this.value === 'enviado') {
                    input.style.display = 'block';
                }else{
                    input.style.display = 'none';
                }
            });
            let input = select.closest('.form-group').querySelector('.numero-guia-input');
            if (select.value === 'enviado' && input.value) {
                input.style.display = 'block';               
            }
            });
        });
</script>
@endsection