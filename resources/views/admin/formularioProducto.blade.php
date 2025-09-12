@extends('admin.admin')

@section('content')
<head>
<link rel="stylesheet" href="{{ asset('css/contenido.css') }}" rel="stylesheet">
</head>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ ('Agregar nuevo producto') }}</div>
                    <div class="card-body">
                        <div class="col-md-6 offset-3">
                            <form action="{{ route('producto.registrar') }}" method="post" enctype='multipart/form-data'>
                            @csrf
                                @if (isset($producto->id))
                                    <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                                @endif
                                <div class="form-group">
                                    <label for="">Nombre</label>
                                    <input class="form-control" type="text" name="nombre" value = "{{ $producto->nombre ?? '' }}">
                                </div>
                                <div class="form-group">
                                    <label for="">Descripción</label>
                                    <textarea class="form-control" name="descripcion" id="" cols="30" rows="5">{{ $producto->descripcion ?? '' }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="">Precio</label>
                                    <input class="form-control" type="text" name="precio" value = "{{ $producto->precio ?? '' }}">
                                </div>
                                @if (isset($producto))
                                @foreach($producto->imagenes as $imagen)
                                <input type="hidden" name="idImagen[]" value="{{ $imagen->id}}" style="max-width:100px;">
                                <div class="form-group">
                                    <label for="">Imagen</label>
                                    <input class="form-control" type="file" name="imagen[]">
                                </div>
                                <div class="form-group">
                                    <label for="">Descripción de la imagen</label>
                                    <input class="form-control" type="text" name="descImagen[]" value="{{ $imagen->descripcion}}">
                                </div>
                                <div class="form-group">
                                    <img src="/{{ $imagen->ruta }}" alt="" style="max-width:100px;">    
                                </div>
                                @endforeach
                                @else
                                <div id="imagenes-container">
                                <div class="form-group">
                                    <label for="">Imagen</label>
                                    <input class="form-control" type="file" name="imagen[]" >
                                </div>
                                <div class="form-group">
                                    <label for="">Descripción de la imagen</label>
                                    <input class="form-control" type="text" name="descImagen[]" >
                                </div>
                                 </div>
                                <button type="button" class="btn btn-secondary btn-sm" onclick="agregarImagen()">+ Añadir otra imagen</button>

                                @endif
                                <button class = "btn btn-primary btn-sm" type="submit">Registrar</button>
                            </form> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function agregarImagen() {
    let container = document.getElementById("imagenes-container");
    let div = document.createElement("div");
    div.innerHTML = `
        <div class="form-group">
            <label>Imagen</label>
            <input class="form-control" type="file" name="imagen[]">
        </div>
        <div class="form-group">
            <label>Descripción de la imagen</label>
            <input class="form-control" type="text" name="descImagen[]">
        </div>
    `;
    container.appendChild(div);
}
</script>

@endsection