@extends('layouts.app')

@section('content')

@foreach($blocks as $block)

    @if($block->type === 'banner')
        <style>
            #carousel-{{ $block->id }} {
                position: relative;
                overflow: hidden;
                height: {{ $block->styles['height'] ?? '500px' }};
                width: 100%;
                margin: 0;
                background-color: #000; 
            }

            #carousel-{{ $block->id }} .carousel-slide {
                display: none;
                height: 100%;
                width: 100%;
                position: absolute;
                top: 0;
                left: 0;
                opacity: 0;
                transition: opacity 0.8s ease-in-out;
            }

            #carousel-{{ $block->id }} .active {
                display: block;
                opacity: 1;
            }

            #carousel-{{ $block->id }} .carousel-btn {
                position: absolute;
                top: 50%;
                transform: translateY(-50%);
                background-color: rgba(0, 0, 0, 0.5);
                color: white;
                border: none;
                padding: 10px;
                cursor: pointer;
                z-index: 10;
                border-radius: 50%;
                transition: background-color 0.3s ease;
            }

            #carousel-{{ $block->id }} .carousel-btn:hover {
                background-color: rgba(255, 255, 255, 0.3);
            }

            #carousel-{{ $block->id }} .prev { left: 10px; }
            #carousel-{{ $block->id }} .next { right: 10px; }

            /* Responsivo */
            @media (max-width: 768px) {
                #carousel-{{ $block->id }} {
                    height: 300px;
                }
            }
            @media (max-width: 576px) {
                #carousel-{{ $block->id }} {
                    height: 220px;
                }
            }
            div[style*="max-width: 800px"] h1, 
    div[style*="max-width: 800px"] h2 {
        color: #2c3e50;
        margin-top: 20px;
        margin-bottom: 15px;
    }

    div[style*="max-width: 800px"] p {
        margin-bottom: 15px;
    }

    div[style*="max-width: 800px"] ul {
        margin-left: 20px;
        margin-bottom: 15px;
    }

    div[style*="max-width: 800px"] li {
        margin-bottom: 10px;
    }

    div[style*="max-width: 800px"] .emoji {
        font-size: 1.2em;
        margin-right: 5px;
    }

        </style>
        <div id="carousel-{{ $block->id }}">
            @foreach($block->content['images'] as $key => $img)
                <img src="/{{ $img }}" 
                     alt="banner image" 
                     class="carousel-slide {{ $key == 0 ? 'active' : '' }}" 
                     style="object-fit: cover;">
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
                        setInterval(() => { nextSlide({{ $block->id }}); }, 4000);
                    @endif
                @endforeach
            });
        </script>

    {{-- BLOQUE TEXTO --}}
    @elseif($block->type === 'texto')
    <div style="
    max-width: 1100px;
    margin: 10px auto;
    background-color: {{ $block->styles['background_color'] ?? '#fff' }};
    padding: 10px;
    border-radius: 10px;
    color: {{ $block->styles['color'] ?? '#333' }};
    font-size: {{
        is_numeric($block->styles['font_size'] ?? null)
            ? $block->styles['font_size'].'px'
            : ($block->styles['font_size'] ?? '16px')
    }};
        text-align: {{ $block->styles['text_align'] ?? 'left' }};
        line-height: {{ $block->styles['line_height'] ?? '1.5' }};
        font-weight: {{ !empty($block->styles['bold']) ? 'bold' : 'normal' }};
        font-style: {{ !empty($block->styles['italic']) ? 'italic' : 'normal' }};
        text-decoration: {{ !empty($block->styles['underline']) ? 'underline' : 'none' }};
        list-style-type: {{ $block->styles['list_style'] ?? 'none' }};
    ">
        {!! $block->content['text'] !!}
    </div>

    {{-- BLOQUE HTML --}}
    @elseif($block->type === 'html')
    <div class="custom-html-block">
        {!! $block->content['html'] !!}
    </div>

    @if(!empty($block->styles['css']))
        <style>
            {!! $block->styles['css'] !!}
        </style>
    @endif

   {{-- BLOQUE PORTAFOLIO con Zoom/Lightbox --}}
@elseif($block->type === 'portafolio')
@php
    // Soporta ambas estructuras: cards [] o images/labels
    $cards = [];
    if (!empty($block->content['cards']) && is_array($block->content['cards'])) {
        $cards = $block->content['cards'];
    } elseif (!empty($block->content['images']) && is_array($block->content['images'])) {
        $labels = $block->content['labels'] ?? [];
        foreach ($block->content['images'] as $i => $img) {
            $cards[] = [
                'image' => $img,
                'label' => $labels[$i] ?? 'Imagen',
                'url'   => $block->content['urls'][$i] ?? null,
            ];
        }
    }
@endphp

<style>
  #pf-{{ $block->id }}{max-width:1280px;margin:0 auto 32px;padding:0 16px}
  #pf-{{ $block->id }} .pf-headline{text-align:center;margin:28px auto 16px;max-width:900px}
  #pf-{{ $block->id }} .pf-headline h2{margin:0 0 10px;font-size:clamp(22px,2.6vw,34px);color:#111;font-weight:700;letter-spacing:.2px}
  #pf-{{ $block->id }} .pf-headline p{margin:0 auto;color:#444;line-height:1.6;font-size:16px}

  #pf-{{ $block->id }} .pf-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;margin-top:18px}
  @media (max-width:992px){#pf-{{ $block->id }} .pf-grid{grid-template-columns:repeat(2,1fr)}}
  @media (max-width:576px){#pf-{{ $block->id }} .pf-grid{grid-template-columns:1fr}}

  #pf-{{ $block->id }} .pf-card{position:relative;border-radius:14px;overflow:hidden;box-shadow:0 6px 18px rgba(0,0,0,.12);background:#eee;isolation:isolate}
  #pf-{{ $block->id }} .pf-media{width:100%;aspect-ratio:16/11;object-fit:cover;display:block;transform:scale(1);transition:transform .5s ease}
  #pf-{{ $block->id }} .pf-card:hover .pf-media{transform:scale(1.05)}
  #pf-{{ $block->id }} .pf-overlay{position:absolute;inset:0;display:grid;place-items:center;background:linear-gradient(0deg,rgba(0,0,0,.55) 10%,rgba(0,0,0,.25) 40%,rgba(0,0,0,0) 100%)}

  #pf-{{ $block->id }} .pf-zoom-btn{
    display:inline-flex;align-items:center;justify-content:center;
    width:54px;height:54px;border-radius:999px;cursor:pointer;
    background:rgba(0,0,0,.55);border:1px solid rgba(255,255,255,.55);
    transition:background .2s ease, transform .2s ease
  }
  #pf-{{ $block->id }} .pf-zoom-btn:hover{background:rgba(0,0,0,.7);transform:scale(1.05)}

  #pf-{{ $block->id }} .pf-link{position:absolute;inset:0;z-index:2}

  #pf-lightbox-{{ $block->id }}{position:fixed;inset:0;background:rgba(0,0,0,.85);display:none;align-items:center;justify-content:center;z-index:9999}
  #pf-lightbox-{{ $block->id }}.open{display:flex}
  #pf-lightbox-{{ $block->id }} .pf-lb-wrap{max-width:92vw;max-height:88vh;display:flex;flex-direction:column;gap:10px}
  #pf-lightbox-{{ $block->id }} img{max-width:92vw;max-height:80vh;object-fit:contain;border-radius:10px;box-shadow:0 10px 30px rgba(0,0,0,.5)}
  #pf-lightbox-{{ $block->id }} .pf-lb-caption{color:#fff;text-align:center;font-size:14px;opacity:.9}

  #pf-lightbox-{{ $block->id }} .pf-lb-close,
  #pf-lightbox-{{ $block->id }} .pf-lb-prev,
  #pf-lightbox-{{ $block->id }} .pf-lb-next{
    position:absolute;top:50%;transform:translateY(-50%);background:rgba(255,255,255,.15);
    border:1px solid rgba(255,255,255,.45);color:#fff;width:44px;height:44px;border-radius:50%;
    display:grid;place-items:center;cursor:pointer
  }
  #pf-lightbox-{{ $block->id }} .pf-lb-prev{left:24px}
  #pf-lightbox-{{ $block->id }} .pf-lb-next{right:24px}
  #pf-lightbox-{{ $block->id }} .pf-lb-close{top:24px;right:24px;transform:none}
  #pf-lightbox-{{ $block->id }} .pf-lb-close:hover,
  #pf-lightbox-{{ $block->id }} .pf-lb-prev:hover,
  #pf-lightbox-{{ $block->id }} .pf-lb-next:hover{background:rgba(255,255,255,.28)}
</style>

<section id="pf-{{ $block->id }}">
  {{-- Texto/Descripción arriba --}}
  <div class="pf-headline">
    @if(!empty($block->content['title'])) <h2>{!! $block->content['title'] !!}</h2> @endif
    @if(!empty($block->content['description'])) <p>{!! $block->content['description'] !!}</p> @endif
  </div>

  @if(!empty($cards))
    <div class="pf-grid">
      @foreach($cards as $i => $card)
        <div class="pf-card" data-pf-index="{{ $i }}">
          <img class="pf-media" src="/{{ $card['image'] }}" alt="{{ $card['label'] ?? 'Portafolio' }}" loading="lazy"/>
          <div class="pf-overlay">
            {{-- Ícono de lupa centrado: abre el lightbox --}}
            <button class="pf-zoom-btn" type="button" aria-label="Ampliar" data-pf-zoom="{{ $i }}">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M21 21l-4.2-4.2" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
                <circle cx="11" cy="11" r="7" stroke="#fff" stroke-width="2"/>
              </svg>
            </button>
          </div>
          @if(!empty($card['url']))
            <a class="pf-link" href="{{ $card['url'] }}" aria-label="{{ $card['label'] ?? 'Ver más' }}"></a>
          @endif
        </div>
      @endforeach
    </div>
  @endif

   <div id="pf-lightbox-{{ $block->id }}" aria-hidden="true">
    <div class="pf-lb-wrap">
      <img id="pf-lb-img-{{ $block->id }}" src="" alt=""/>
      <div class="pf-lb-caption" id="pf-lb-cap-{{ $block->id }}"></div>
    </div>
    <button class="pf-lb-close" type="button" aria-label="Cerrar" data-pf-close>
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <path d="M6 6l12 12M18 6L6 18" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
      </svg>
    </button>
    <button class="pf-lb-prev" type="button" aria-label="Anterior" data-pf-prev>
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <path d="M15 6l-6 6 6 6" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </button>
    <button class="pf-lb-next" type="button" aria-label="Siguiente" data-pf-next>
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <path d="M9 6l6 6-6 6" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </button>
  </div>
</section>

<script>
  (function(){
    const blockId = {{ $block->id }};
const items = {!! json_encode(array_map(function($c){
  return ['src' => '/'.ltrim($c['image'] ?? '', '/'), 'cap' => $c['label'] ?? ''];
}, $cards ?? [])) !!};

    const lb = document.getElementById('pf-lightbox-' + blockId);
    const img = document.getElementById('pf-lb-img-' + blockId);
    const cap = document.getElementById('pf-lb-cap-' + blockId);
    const btnPrev = lb.querySelector('[data-pf-prev]');
    const btnNext = lb.querySelector('[data-pf-next]');
    const btnClose = lb.querySelector('[data-pf-close]');
    const zoomBtns = document.querySelectorAll('#pf-' + blockId + ' [data-pf-zoom]');
    const cards = document.querySelectorAll('#pf-' + blockId + ' .pf-card');

    let index = 0;

    function show(i){
      if (!items.length) return;
      if (i < 0) i = items.length - 1;
      if (i >= items.length) i = 0;
      index = i;
      img.src = items[i].src;
      img.alt = items[i].cap || 'Imagen';
      cap.textContent = items[i].cap || '';
      lb.classList.add('open');
      lb.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    }
    function hide(){
      lb.classList.remove('open');
      lb.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
      img.src = '';
    }

    zoomBtns.forEach(btn=>{
      btn.addEventListener('click', (e)=>{
        e.preventDefault();
        e.stopPropagation();
        const i = parseInt(btn.getAttribute('data-pf-zoom'), 10) || 0;
        show(i);
      });
    });

    cards.forEach(card=>{
      card.addEventListener('click', (e)=>{
        if (e.target.closest('[data-pf-zoom]') || e.target.classList.contains('pf-link')) return;
        const i = parseInt(card.getAttribute('data-pf-index'), 10) || 0;
        show(i);
      });
    });

    btnPrev.addEventListener('click', ()=> show(index-1));
    btnNext.addEventListener('click', ()=> show(index+1));
    btnClose.addEventListener('click', hide);

    lb.addEventListener('click', (e)=> { if (e.target === lb) hide(); });

    document.addEventListener('keydown', (e)=>{
      if (!lb.classList.contains('open')) return;
      if (e.key === 'Escape') hide();
      if (e.key === 'ArrowLeft') show(index-1);
      if (e.key === 'ArrowRight') show(index+1);
    });

    let startX = null;
    img.addEventListener('touchstart', (e)=> { startX = e.touches[0].clientX; });
    img.addEventListener('touchend', (e)=>{
      if (startX === null) return;
      const dx = e.changedTouches[0].clientX - startX;
      if (Math.abs(dx) > 40) dx > 0 ? show(index-1) : show(index+1);
      startX = null;
    });
  })();
</script>



    {{-- BLOQUE PRODUCTOS --}}
    @elseif($block->type === 'productos')
        @if(!empty($block->content['show_all']))
            @include('partials.productostotal', ['productos' => $productos])
        @else
            @include('partials.productos', ['productos' => $productos->take(12)])
        @endif

    {{-- BLOQUE CATEGORÍAS --}}
    @elseif($block->type === 'categorias')
        @include('partials.categorias', ['categorias' => $categorias])

    {{-- BLOQUE BANNER FIJO --}}
    @elseif($block->type === 'banner_fijo')
        <div class="banner-fijo" style="position:relative; text-align:center; margin-bottom:20px;
        width: {{ $block->styles['width'] ?? '100%' }};
        height: {{ $block->styles['height'] ?? '300px' }};">
            @if(!empty($block->content['image']))
                <img src="/{{ $block->content['image'] }}" alt="Banner Fijo" 
                     style="width:100%; height:100%; object-fit:cover;">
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
                    {!! $block->content['text'] !!}
                </div>
            @endif
        </div>
  @elseif($block->type === 'eventos')
@php
    $title = $block->content['title'] ?? 'Evento';
    $date = $block->content['date'] ?? '';
    $time = $block->content['time'] ?? '';
    $description = $block->content['description'] ?? '';
    $url = $block->content['url'] ?? '';
$img = $block->content['image'] ?? '';    $textColor = $block->styles['text_color'] ?? '#000';
    $cardColor = $block->styles['card_color'] ?? '#fff';
@endphp

<style>
    .event-card-{{ $block->id }} {
        background-color: {{ $cardColor }};
        color: {{ $textColor }};
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        padding: 1.5rem;
        max-width: 700px;
        margin: 2rem auto;
        text-align: center;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .event-card-{{ $block->id }}:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }

    .event-card-{{ $block->id }} img {
        max-height: 200px;
        object-fit: contain;
        margin-bottom: 1rem;
        border-radius: 10px;
    }

    .event-card-{{ $block->id }} .event-date {
        font-weight: bold;
        font-size: 1.1rem;
        margin-bottom: 0.3rem;
    }

    .event-card-{{ $block->id }} .event-desc {
        font-size: 0.95rem;
        line-height: 1.5;
        margin-bottom: 1rem;
    }
    [class^="event-card-"] {
    background-color: var(--card-bg, #fff);
    color: var(--text-color, #000);
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    padding: 1.5rem;
    margin: 1rem;
    text-align: center;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    display: inline-block; 
    vertical-align: top;
    width: calc(50% - 2rem);
    box-sizing: border-box;
}
.eventos-section{
    text-align: center; 
}
[class^="event-card-"]:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}

[class^="event-card-"] img {
    max-height: 200px;
    object-fit: cover;
    margin-bottom: 1rem;
    border-radius: 10px;
}

[class^="event-card-"] .event-date {
    font-weight: bold;
    font-size: 1.1rem;
    margin-bottom: 0.3rem;
}

[class^="event-card-"] .event-desc {
    font-size: 0.95rem;
    line-height: 1.5;
    margin-bottom: 1rem;
}

@media (max-width: 768px) {
    [class^="event-card-"] {
        width: calc(100% - 2rem); /* 1 por fila en móviles */
    }
}
</style>
<section class="eventos-section">
<div class="event-card-{{ $block->id }}" style="background-color: {{ $cardColor }}; color: {{ $textColor }};">
  {{-- Mostrar video si existe, de lo contrario mostrar imagen --}}
    @if(!empty($block->content['video']))
        <video width="100%" height="auto" controls>
            <source src="/{{ $block->content['video'] }}" type="video/mp4">
            Tu navegador no soporta la reproducción de video.
        </video>
    @elseif(!empty($img))
        <img src="/{{ $img }}" alt="Evento: {{ $title }}" class="img-fluid rounded">
    @endif
    <h3>{{ $title }}</h3>
    @if($date)
<p class="event-date">
    
    {{ \Carbon\Carbon::parse($block->content['date'])->translatedFormat('d F Y') }}
    @if(!empty($block->content['end_date']))
        - {{ \Carbon\Carbon::parse($block->content['end_date'])->translatedFormat('d F Y') }}
    @endif
    {{ $block->content['time'] ?  date('g:i A', strtotime($block->content['time'])) : '' }}
</p>
    @endif
    <p class="event-desc">{{ $description }}</p>
    @if($url)
        <a href="{{ $url }}" class="btn btn-dark" target="_blank">{!! 'Saber mas' !!}</a>
    @endif
</div>
</section>
@endif
@endforeach
@includeWhen(!empty($footer->content), 'admin.footer.show', ['footer' => $footer])
@endsection
