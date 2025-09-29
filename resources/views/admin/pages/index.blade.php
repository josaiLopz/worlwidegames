@extends('admin.admin') {{-- o admin/layout.blade.php --}}
@section('title', 'Páginas')

@section('content')
<div class="container">
    <h1 class="mb-3">Páginas de Navegación</h1>

    <a href="{{ route('admin.pages.create') }}" class="btn btn-primary mb-3">Nueva Página</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Título</th>
                <th>Icono</th>
                <th>Orden</th>
                <th>Activa</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        @foreach($pages as $page)
            <tr>
                <td>{{ $page->title }}</td>
                <td><i class="bi {{ $page->icon }}"></i> {{ $page->icon }}</td>
                <td>{{ $page->order }}</td>
                <td>{{ $page->is_active ? 'Sí' : 'No' }}</td>
                <td>
                    <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-sm btn-warning">Editar</a>
                    
    <a href="{{ route('admin.content_blocks.index', ['page' => $page->id]) }}" class="btn btn-sm btn-info">
        Contenido
    </a>
                    <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
