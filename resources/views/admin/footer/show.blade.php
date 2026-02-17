@if($footer)
<div class="footer-wrapper"> 
    <footer style="background-color: #333; color: {{ $footer->styles['color'] ?? '#fff' }}; padding: 40px 20px; font-size: {{ $footer->styles['font_size'] ?? '14px' }};">
        <div class="footer-top" style="display: flex; flex-wrap: wrap; justify-content: space-between; max-width: 1200px; margin: 0 auto;">

            {{-- LOGO Y SLOGAN --}}
            <div class="footer-brand" style="flex: 1 1 250px; margin: 10px;">
                @if(!empty($footer->content['logo']))
                    <img src="{{ asset($footer->content['logo']) }}" alt="Logo" style="max-width:150px;">
                @endif
                <p style="margin-top: 15px;">{{ $footer->content['text'] ?? '' }}</p>
            </div>

            {{-- ENLACES --}}
            <div class="footer-links" style="flex: 1 1 200px; margin: 10px;">
                <h4>Enlaces</h4>
                <ul style="list-style: none; padding: 0;">
                    @if(!empty($footer->content['links']) && is_array($footer->content['links']))
                        @foreach($footer->content['links'] as $link)
                            <li><a href="{{ $link['url'] ?? '#' }}" style="color: #ccc; text-decoration: none;">{{ $link['name'] ?? '' }}</a></li>
                        @endforeach
                    @endif
                </ul>
            </div>

            {{-- CONTACTO --}}
            <div class="footer-contact" style="flex: 1 1 250px; margin: 10px;">
                <h4>Contáctanos</h4>
                <p>{{ $footer->content['address'] ?? '' }}</p>
                <p>{{ $footer->content['phone'] ?? '' }}</p>
                <p>{{ $footer->content['email'] ?? '' }}</p>
            </div>

            {{-- REDES SOCIALES --}}
            <div class="footer-extra" style="flex: 1 1 250px; margin: 10px;">
                <h4>Síguenos</h4>
                <p>
                    @if(!empty($footer->content['social']) && is_array($footer->content['social']))
                        @foreach($footer->content['social'] as $social)
                            <a href="{{ $social['url'] ?? '#' }}" style="margin-right:10px;">
                                @if(!empty($social['icon']))
                                    <img src="{{ asset($social['icon']) }}" alt="{{ $social['name'] ?? '' }}" style="width:30px; height:30px;margin:5px;">
                                @else
                                    {{ $social['name'] ?? '' }}
                                @endif
                            </a>
                        @endforeach
                    @endif
                </p>
            </div>

        </div>

        <div class="footer-bottom" style="border-top:1px solid #444; padding-top:20px; margin-top:20px; text-align:center; font-size:0.9em; color:#aaa;">
            <p>© {{ date('Y') }} WorldwideGames. Todos los derechos reservados.</p>
        </div>
    </footer>
</div>

<button id="btn-back-to-top" title="Volver arriba">↑</button>

<script>
const btnBackToTop = document.getElementById('btn-back-to-top');
window.addEventListener('scroll', () => {
    btnBackToTop.style.display = window.pageYOffset > 300 ? 'block' : 'none';
});
btnBackToTop.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
});
</script>

<style>
.footer-wrapper {
    margin-bottom: -45px; 
}
#btn-back-to-top {
    position: fixed;
    bottom: 40px;
    right: 40px;
    z-index: 100;
    display: none;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 50%;
    width: 45px;
    height: 45px;
    font-size: 24px;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(0,0,0,0.3);
}
#btn-back-to-top:hover {
    background-color: #0056b3;
}
.footer-extra a {
    outline: none; 
    text-decoration: none; 
}
.footer-extra a:focus {
    outline: none; 
}
</style>

@else
<p style="text-align:center; padding:20px;">No hay footer configurado aún.</p>
@endif
