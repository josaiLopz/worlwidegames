@extends('layouts.app')

@section('title', 'Resultados de búsqueda')

@section('content')
<div class="container py-4">
    <h2>Resultados para: "{{ $query }}"</h2>

    {{-- PRODUCTOS --}}
    <h3>Productos</h3>
    @if($productos->count() > 0)
        <ul>
            @foreach($productos as $p)
                <li>
                    <a href="{{ route('product.show', $p->id) }}">{{ $p->name }}</a>
                    @if($p->description)
                        - {{ Str::limit($p->description, 100) }}
                    @endif
                </li>
            @endforeach
        </ul>
    @else
        <p>No se encontraron productos.</p>
    @endif

    {{-- PÁGINAS --}}
    <h3>Páginas</h3>
    @if($paginas->count() > 0)
        <ul>
            @foreach($paginas as $page)
                <li>
                    <a href="{{ $page->custom_url ?: route('page.show', $page->slug) }}">
                        {{ $page->title }}
                    </a>
                </li>
            @endforeach
        </ul>
    @else
        <p>No se encontraron páginas.</p>
    @endif
</div>
@endsection
