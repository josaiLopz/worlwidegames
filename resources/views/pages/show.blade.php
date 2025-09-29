@extends('layouts.app')

@section('content')

@foreach($blocks as $block)

    {{-- BLOQUE BANNER --}}
    @if($block->type === 'banner')
        <style>
            #carousel-{{ $block->id }} {
                position: relative;
                overflow: hidden;
                height: {{ $block->styles['height'] ?? '300px' }};
                width: 100vw;
                margin: 0;
            }
            #carousel-{{ $block->id }} .carousel-slide {
                display: none;
                height: 100%;
                width: 100%;
                position: absolute;
                top: 0;
                left: 0;
            }
            #carousel-{{ $block->id }} .active {
                display: block;
            }
            #carousel-{{ $block->id }} .carousel-btn {
                position: absolute;
                top: 50%;
                transform: translateY(-50%);
                background-color: rgba(0,0,0,0.5);
                color: white;
                border: none;
                padding: 10px;
                cursor: pointer;
                z-index: 10;
            }
            #carousel-{{ $block->id }} .prev { left: 10px; }
            #carousel-{{ $block->id }} .next { right: 10px; }
        </style>

        <div id="carousel-{{ $block->id }}">
            @foreach($block->content['images'] as $key => $img)
                <img src="/{{ $img }}" alt="banner image" class="carousel-slide {{ $key == 0 ? 'active' : '' }}" style="height:100%; width:100%; object-fit:cover;">
            @endforeach
            <button class="carousel-btn prev" onclick="prevSlide({{ $block->id }})">&#10094;</button>
            <button class="carousel-btn next" onclick="nextSlide({{ $block->id }})">&#10095;</button>
        </div>

        <script>
            window.carouselIndex = window.carouselIndex || {};

            function showSlide(carouselId, index) {
                const carousel = document.getElementById('carousel-' + carouselId);
                const slides = carousel.querySelectorAll('.carousel-slide');
                if (index >= slides.length) index = 0;
                if (index < 0) index = slides.length - 1;
                window.carouselIndex[carouselId] = index;
                slides.forEach((slide, i) => {
                    slide.classList.toggle('active', i === index);
                });
            }

            function nextSlide(carouselId) {
                let currentIndex = window.carouselIndex[carouselId] || 0;
                showSlide(carouselId, currentIndex + 1);
            }

            function prevSlide(carouselId) {
                let currentIndex = window.carouselIndex[carouselId] || 0;
                showSlide(carouselId, currentIndex - 1);
            }

            document.addEventListener('DOMContentLoaded', () => {
                @foreach($blocks as $block)
                    @if($block->type === 'banner')
                        window.carouselIndex[{{ $block->id }}] = 0;
                        showSlide({{ $block->id }}, 0);
                        setInterval(() => { nextSlide({{ $block->id }}); }, 2000);
                    @endif
                @endforeach
            });
        </script>

    {{-- BLOQUE TEXTO --}}
    @elseif($block->type === 'texto')
        <div style="color: {{ $block->styles['color'] ?? '#000' }}; font-size: {{ $block->styles['font_size'] ?? '16px' }};">
            {!! nl2br(e($block->content['text'])) !!}
        </div>

    {{-- BLOQUE HTML --}}
    @elseif($block->type === 'html')
        <div class="custom-html-block" style="{{ $block->styles['css'] ?? '' }}">
            {!! $block->content['html'] !!}
        </div>

    {{-- BLOQUE PORTAFOLIO --}}
    @elseif($block->type === 'portafolio')
        <div class="portafolio-block" style="margin-bottom:20px;">
            @if(!empty($block->content['images']))
                <div class="portafolio-images" style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
                    @foreach($block->content['images'] as $img)
                        <img src="/{{ $img }}" alt="Portafolio" style="max-width:150px; object-fit:cover;">
                    @endforeach
                </div>
            @endif
            @if(!empty($block->content['description']))
                <p>{{ $block->content['description'] }}</p>
            @endif
            @if(!empty($block->content['table']))
                @php
                    $tableData = json_decode($block->content['table'], true);
                @endphp
                @if($tableData)
                    <table style="width:100%; border-collapse:collapse; margin-top:10px;">
                        <thead>
                            <tr>
                                @foreach(array_keys($tableData[0]) as $header)
                                    <th style="border:1px solid #ccc; padding:5px;">{{ ucfirst($header) }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tableData as $row)
                                <tr>
                                    @foreach($row as $cell)
                                        <td style="border:1px solid #ccc; padding:5px;">
                                            @if(is_array($cell))
                                                {{ implode(', ', $cell) }}
                                            @else
                                                {{ $cell }}
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <pre style="background:#f5f5f5; padding:10px;">{{ $block->content['table'] }}</pre>
                @endif
            @endif
        </div>

    {{-- BLOQUE BANNER FIJO --}}
    @elseif($block->type === 'banner_fijo')
        <div class="banner-fijo" style="position:relative; text-align:center; margin-bottom:20px;">
            @if(!empty($block->content['image']))
                <img src="/{{ $block->content['image'] }}" alt="Banner Fijo" style="width:100%; object-fit:cover;">
            @endif
            @if(!empty($block->content['text']))
                @php
                    $pos = $block->styles['position'] ?? 'center';
                    $positionStyle = 'top:50%; left:50%; transform:translate(-50%,-50%);';
                    if($pos == 'top-left') $positionStyle = 'top:10px; left:10px;';
                    if($pos == 'top-right') $positionStyle = 'top:10px; right:10px;';
                    if($pos == 'bottom-left') $positionStyle = 'bottom:10px; left:10px;';
                    if($pos == 'bottom-right') $positionStyle = 'bottom:10px; right:10px;';
                @endphp
                <div style="position:absolute; {{ $positionStyle }} color:white; font-size:24px; text-shadow:1px 1px 3px rgba(0,0,0,0.7);">
                    {{ $block->content['text'] }}
                </div>
            @endif
        </div>

    @endif

@endforeach

@endsection
