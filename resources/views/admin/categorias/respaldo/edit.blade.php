@extends('admin.admin')

@section('content')
<div class="container">
  <h3 class="mb-3">Editar categoría</h3>

  @if($errors->any() && !$errors->has('message'))
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif
  @if($errors->has('message'))
    <div class="alert alert-danger">{{ $errors->first('message') }}</div>
  @endif

  <div class="card">
    <div class="card-body">
      <form action="{{ route('categoria.update', $categoria) }}" method="POST" enctype="multipart/form-data">
        @method('PUT')
        @include('admin.categorias._form')
      </form>
    </div>
  </div>
</div>
@endsection
