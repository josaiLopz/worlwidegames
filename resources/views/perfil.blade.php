@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="offset-md-1 col-md-4">
            <form action="{{ route('perfil.registrar') }}" method="POST">
                @csrf
                <div class="card">
                    <div class="card-header text-center">Datos de entrega</div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="">Dirección</label>
                            <input value="{{ $direccion }}" class="form-control" name="direccion" type="text">
                        </div>
                        <div class="form-group">
                            <label for="">Estado</label>
<select class="form-control" name="estado" id="estado">
    <option disabled>Selecciona un estado</option>
    @foreach ($estados as $id => $nombre)
        <option value="{{ $id }}" @selected($estado == $id)>{{ $nombre }}</option>
    @endforeach
</select>
                        </div><div class="form-group">
                            <label for="">Ciudad</label>
                            <input value="{{ $ciudad }}" class="form-control" name="ciudad" type="text">
                        </div>
                        <div class="form-group">
                            <label for="">Codigo Postal</label>
                            <input value="{{ $codigoPostal }}" class="form-control" name="codigoPostal" type="text">
                        </div>
                    </div>
                </div>
                </div>
                 <div class="offset-md-1 col-md-4">
                    <div class="card">
                        <div class="card-header text-center">Datos de contacto</div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="">Télefono</label>
                                <input value="{{ $telefono }}" class="form-control" name="telefono" type="text">
                            </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Confirmar pedido</button></button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection