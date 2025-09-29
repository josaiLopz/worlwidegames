@extends('admin.admin')
@section('title', 'Editar Página')

@section('content')
<div class="container">
    <h1>Editar Página</h1>
    <form action="{{ route('admin.pages.update', $page) }}" method="POST">
        @method('PUT')
        @include('admin.pages._form')
        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>
@endsection
