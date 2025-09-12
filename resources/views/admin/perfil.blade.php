@extends('admin.admin')

@section('content')
<head>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ ('Control de usuarios') }}</div>

                <div class="card-body">
                    
                    <form action="{{ route('cliente.filtrar') }}" method="post">
                    @csrf
                        <div class="row">
                            <div class="col">
                                <label for="">Buscar por:</label>
                            </div>
                            <div class="col">
                                <select name="opc" id="opc" class="form-control">
                                @switch($opc)
                                    @case('id')
                                    <option selected value="id">ID</option>
                                    <option value="name">Nombre</option>
                                    <option value="email">Email</option>
                                        @break

                                    @case('name')
                                    <option value="id">ID</option>
                                    <option selected value="name">Nombre</option>
                                    <option value="email">Email</option>
                                        @break

                                        @case('email')
                                    <option value="id">ID</option>
                                    <option value="name">Nombre</option>
                                    <option selected value="email">Email</option>
                                        @break

                                    @default
                                    <option value="id">ID</option>
                                    <option value="name">Nombre</option>
                                    <option value="email">Email</option>
                                @endswitch
                                </select>
                            </div>
                            <div class="col">
                                <input class="form-control" type="text" name="valor" value="{{$valor}}">
                            </div>
                            <div class="col">
                                <button class = "btn btn-primary btn-sm" type="submit">Buscar</button>
                            </div>
                        </div>    
                    </form> 
                    
                    <table class="table table-striped table-hover">
                           
                        <thead>
                            <tr class="text-center">
                                <th>Rol</th>
                                <th>Id</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th colspan="2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <form action="{{ route('cliente.eliminar') }}" method="post">
                                @csrf
                                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                                    <tr>
                                    @if($user->is_admin == 0)
                                        <td class="text-center">Cliente</td>
                                    @else
                                        <td class="text-center">Administrador</td>
                                    @endif
                                        <td class="text-center">{{ $user->id }}</td>
                                        <td class="text-center">{{ $user->name }}</td>
                                        <td class="text-center">{{ $user->email }}</td>
                                        
                                        <td colspan="2" class="text-center">
                                            <a class="btn btn-primary btn-sm" href="/admin/cliente/editar/{{ $user->id }}">Editar</a>
                                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                        </td>
                                    </tr>
                                </form>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $users->links() }}
                </div>
                <div class="card-footer text-right">
                    <a class="btn btn-primary btn-sm" href="{{ route('cliente.agregar') }}">Agregar</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection