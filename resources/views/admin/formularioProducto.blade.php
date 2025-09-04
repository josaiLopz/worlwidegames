@extends('admin.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{'Registrar productos nuevos'}}</div>
                    <div class="card-body">
                    <div class="col-md-6 offset-3">
                    <form action="{{ route('producto.registrar') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="nombre">Nombre</label>
                            <input type="text" class="form-control" name="nombre" >
                        </div>
                        <div class="form-group">
                            <label for="descripcion">Descripción</label>
                            <input type="text" class="form-control" name="descripcion" >
                        </div>
                        <div class="form-group">
                            <label for="precio">Precio</label>
                            <input type="number" class="form-control" name="precio" >
                        </div>
                        <div class="form-group">
                            <label for="imagen">Imagen</label>
                            <input type="file" class="form-control" name="imagen" >
                        </div>
                        <div class="form-group">
                            <label for="descImagen">Descripción de la imagen</label>
                            <input type="text" class="form-control" name="descImagen" >
                        </div>
                        <div class="form-group">
                            <img src="" alt="">
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Guardar</button>
                    </form>
                    </div>
                    </div>
                </div>
            <div>
        </div>
    </div>
</div>
@endsection