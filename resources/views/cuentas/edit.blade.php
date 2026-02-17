@extends('admin.admin')

@section('content')
<div class="container">
    <h1>Editar Cuenta Receptora</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('cuentas.update', $cuenta->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('cuentas.form')
        <button class="btn btn-primary">Actualizar</button>
    </form>
</div>
@endsection
