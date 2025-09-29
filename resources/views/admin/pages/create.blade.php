@extends('admin.admin')
@section('title', 'Nueva Página')

@section('content')
<div class="container">
    <h1>Crear Página</h1>
    <form action="{{ route('admin.pages.store') }}" method="POST">
        @include('admin.pages._form')
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>
@endsection
