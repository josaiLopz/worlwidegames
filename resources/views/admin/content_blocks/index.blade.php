@extends('admin.admin')

@section('content')
<h1>Contenido de página: {{ $page->title }}</h1>
<a href="{{ route('admin.content_blocks.create', ['page' => $page->id]) }}" class="btn btn-primary mb-3">Nuevo bloque de contenido</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Orden</th>
            <th>Tipo</th>
            <th>Contenido</th>
            <th>Activo</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($blocks as $block)
            <tr>
                <td>{{ $block->order }}</td>
                <td>{{ ucfirst($block->type) }}</td>
                <td>
                    @switch($block->type)
                        @case('texto')
                            {{ Str::limit($block->content['text'] ?? '', 50) }}
                        @break

                        @case('banner')
                            {{ isset($block->content['images']) ? count($block->content['images']).' imagen(es)' : 'Sin imágenes' }}
                        @break

                        @case('banner_fijo')
                            {{ $block->content['text'] ?? 'Sin texto' }}
                        @break

                        @case('portafolio')
                            @if(!empty($block->content['description']))
                                Descripción: {{ Str::limit($block->content['description'], 50) }}<br>
                            @endif
                            @if(!empty($block->content['images']))
                                Imágenes: {{ count($block->content['images']) }}<br>
                            @endif
                            @if(!empty($block->content['table']))
                                Tabla: 
                                @php
                                    $jsonData = json_decode($block->content['table'], true);
                                @endphp
                                @if($jsonData)
                                    {{ count($jsonData) }} fila(s)
                                @else
                                    Texto plano
                                @endif
                            @endif
                        @break

                        @case('html')
                            HTML
                        @break

                        @default
                            -
                    @endswitch
                </td>
                <td>{{ $block->is_active ? 'Sí' : 'No' }}</td>
                <td>
                    <a href="{{ route('admin.content_blocks.edit', [$page->id, $block->id]) }}" class="btn btn-sm btn-warning">Editar</a>

                    <form action="{{ route('admin.content_blocks.destroy', [$page->id, $block->id]) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('¿Seguro quieres eliminar este bloque?')" class="btn btn-sm btn-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('admin.pages.index') }}" class="btn btn-secondary mt-3">Volver a páginas</a>
@endsection
