@extends('admin.admin')

@section('content')
<head>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ ('Agregar nuevo usuario') }}</div>
                    <div class="card-body">
                        <div class="col-md-8 col-sm-10 offset-2 offset-sm-1">
                            <form action="{{ route('cliente.registrar') }}" method="post">
                            @csrf
                                @if (isset($user->id))
                                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                                @endif
                                <div class="form-group">
                                    <label for="">Nombre</label>
                                    <input class="form-control" type="text" name="name" value = "{{ $user->name ?? '' }}">
                                </div>
                                <div class="form-group">
                                    <label for="">Email</label>
                                    <input class="form-control" type="text" name="email" value = "{{ $user->email ?? '' }}">
                                </div>
                                <div class="form-group">
                                    <label for="">Password</label>
                                    <input class="form-control" type="text" name="password" value = "{{ $user->password ?? '' }}">
                                </div>
                            
                             
                                @if( $user->is_admin == 0)
                                <div class="form-group">
                                    <label for="is_admin">Rol</label><br>

                                    <input type="radio" REQUIRED checked name="is_admin" value="0"  id="client">
                                    <label for="client" >Cliente</label>
                                    
                                    <input type="radio" REQUIRED name="is_admin" value="1"  id="admin">
                                    <label for="admin" >Administrador</label>
                                </div>
                                @else
                                    <div class="form-group">
                                    <label for="is_admin">Rol</label><br>

                                    <input type="radio" REQUIRED  name="is_admin" value="0"  id="client">
                                    <label for="client" >Cliente</label>
                                    
                                    <input type="radio" REQUIRED checked name="is_admin" value="1"  id="admin">
                                    <label for="admin" >Administrador</label>
                                </div>
                            
                                @endif
                             
                                <div class="text-center">
                                    <button class = "btn btn-primary btn-sm" type="submit">Registrar</button>
                                    <a href="/admin/cliente/index" class="btn btn-danger btn-sm">Cancelar</a>
                                </div>
                            </form> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection