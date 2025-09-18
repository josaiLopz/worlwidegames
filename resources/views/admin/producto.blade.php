@extends('admin.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{'Control de productos'}}</div>
                <div class="card-body">
                    <form action="{{ route('producto.filtrar') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col">
                                <label for="">Buscar por:</label>
                            </div>
                            <div class="col">
                                <select name="opc" id="opc" class="form-control">
                                    <option value="nombre">Nombre</option>
                                    <option value="descripcion">Descripción</option>
                                    <option value="precio">Precio</option>
                                    <option value="categoria_id">Categoría</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                            <input type="text" name="valor" class="form-control" placeholder="Valor o ID de categoría">
                            </div>
                            <div class="col">
                                <button class = "btn btn-primary btn-sm" type="submit">Buscar</button>
                            </div>
                        </div>
                    </form>
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr class="text-center">
                                <th>Clave</th>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Stock</th> 
                                <th>Categoria</th>
                                <th colspan="2">Acciones</th>
                            </tr>
                        </thead><tbody>
                            @foreach ($productos as $producto)
                               <form action="{{ route('producto.eliminar') }}" method="post">
                                @csrf
                                    <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                                    <tr>
                                        <td>{{ $producto->id }}</td>
                                        <td>{{ $producto->nombre }}</td>
                                        <td>{{ $producto->descripcion }}</td>
                                        <td>{{ optional($producto->categoria)->nombre ?? '—' }}</td>
                                        <td>{{ $producto->precio }}</td>
                                        <td>{{ $producto->stock }}</td>
                                        <td colspan="2" class="text-center">
                                            <a href="/admin/producto/editar/{{ $producto->id }}" role="button" class="btn btn-primary btn-sm">Editar</a>
                                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                        </td>
                                    </tr>
                               </form>
                               @endforeach
                        </tbody>
                    </table>
                     {{ $productos->links('pagination::bootstrap-5')}}
                </div>
                <div class="card-footer">
                    <a href="{{ route('producto.agregar') }}" class="btn btn-primary">Agregar producto</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection