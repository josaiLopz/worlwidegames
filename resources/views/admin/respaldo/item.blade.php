@extends('admin.home')

@section('item')
<head>
<link rel="stylesheet" href="{{ asset('css/contenido.css') }}" rel="stylesheet"></head>
<div id="productoModal" class="modal fade show" tabidex="-1" role="dialog" aria-labelledby="productoModalLabel" style="display: block;">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"># de pedido</h5>
                
            </div>
            <div class="modal-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <td>Producto</td>
                            <td>Descripción</td>
                            <td>Cantidad</td>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($productos as $producto)
                            <tr>
                                <td>{{ $producto->nombre }}</td>
                                <td>{{ $producto->descripcion }}</td>
                                <td>{{ $producto->cantidad }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <a class="btn btn-primary" href="/admin/home">Cerrar</a>
            </div>
        </div>
    </div>     
</div>
@endsection