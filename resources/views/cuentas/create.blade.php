@extends('admin.admin')

@section('content')
<div class="container">
    <h1>Agregar Cuenta Receptora</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('cuentas.store') }}" method="POST">
        @csrf
        @include('cuentas.form')
        <button class="btn btn-success">Guardar</button>
    </form>
</div>
@endsection
