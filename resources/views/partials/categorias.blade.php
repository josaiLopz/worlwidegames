<div class="categorias-wrap">
  <div class="categoria-filtros">
      <button class="filtro-btn activo" data-tipo="producto">Categorías</button>
      <button class="filtro-btn" data-tipo="servicio">Servicios</button>
      <!-- <button class="filtro-btn" data-tipo="todos">Mostrar todos</button> -->
  </div>

  <div class="categorias-grid" id="categoriasGrid">
      @foreach($categorias as $categoria)
          <div class="categoria-card"
               title="Ver {{ $categoria->nombre }}"
               data-url="#"
               data-tipo="{{ $categoria->tipo }}"> {{-- producto o servicio --}}
              <img src="/{{ $categoria->portada }}" 
                   alt="{{ $categoria->nombre }}"
                   style="background: {{ $categoria->color ?? '#ffffff' }};">
              <h3>{{ $categoria->nombre }}</h3>
          </div>
      @endforeach
  </div>

  <button class="cat-nav cat-prev" type="button" aria-label="Anterior" hidden>‹</button>
  <button class="cat-nav cat-next" type="button" aria-label="Siguiente" hidden>›</button>
</div>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500&display=swap" rel="stylesheet">

<style>

.categoria-filtros{
  display: flex;
  justify-content: center;
  gap: 12px;
  margin-bottom: 14px;
}
.filtro-btn {
  padding: 8px 18px;
  border: 2.5px solid #000;      
  border-radius: 6px;           
  background: #fff;            
  color: #000;                  
  cursor: pointer;
  font-weight: 500;
  transition: all .2s ease;
}

.filtro-btn:hover {
  background: #000;             
  color: #fff;                  
}

.filtro-btn.activo {
  background: #000;             
  color: #fff;                 
  border-color: #000;           
}


.categorias-wrap{
  position: relative;
  padding: 12px 40px; 
}

.categorias-grid{
   display: flex;
  gap: 18px;
  overflow-x: hidden;
  scroll-snap-type: x mandatory;
  justify-content:center;
  padding: 6px 0;
  max-width: calc((180px + px) * 5); 
  margin: 0 auto;
}
.categorias-grid::-webkit-scrollbar{ height: 8px; }
.categorias-grid::-webkit-scrollbar-thumb{ background:#dcdcdc; border-radius:999px; }
.categorias-grid::-webkit-scrollbar-track{ background: transparent; }

.categoria-card{
  display: flex;              
  flex-direction: column;
  align-items: center;
  justify-content: flex-start;
  flex: 0 0 auto;             
  width: 180px;
  text-align: center;
  cursor: pointer;
  scroll-snap-align: start;
  user-select: none;
  text-decoration: none;
  color: inherit;
}

.categoria-card img{
  width: 160px;
  height: 160px;
  border-radius: 50%;
  object-fit: contain;
  background: #fff;                   
  border: 1px solid #eeeeee;
  padding: 18px;                      
  display: block;
  margin: 0 auto 10px;
  transition: transform .2s ease, box-shadow .2s ease;
  box-shadow: 0 4px 12px rgba(0,0,0,.08);
}

.categoria-card:hover img{
  transform: translateY(-3px);
  box-shadow: 0 8px 20px rgba(0,0,0,.12);
}

.categoria-card h3{
  font-family: 'Playfair Display', serif;
  font-size: 1.05rem;
  margin: 0;
  color: #2c2c2c;
}

.cat-nav{
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  width: 38px;
  height: 38px;
  border-radius: 999px;
  border: 1px solid #e6e6e6;
  background: #fff;
  box-shadow: 0 2px 8px rgba(0,0,0,.12);
  display: grid;
  place-items: center;
  font-size: 22px;
  line-height: 1;
  cursor: pointer;
  z-index: 5;
}
.cat-prev{ left: 8px; }
.cat-next{ right: 8px; }
.cat-nav:hover{ background:#f8f9fa; }

@media (max-width: 576px){
  .categoria-card{ width: 150px; }
  .categoria-card img{ width: 140px; height: 140px; padding: 14px; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const grid = document.getElementById('categoriasGrid');
  const prevBtn = document.querySelector('.cat-prev');
  const nextBtn = document.querySelector('.cat-next');
  const filtros = document.querySelectorAll('.filtro-btn');
  if (!grid) return;

  let filtroActivo = null; 

  const visibleCards = () => Array.from(grid.querySelectorAll('.categoria-card'))
    .filter(card => card.style.display !== 'none');

  const updateArrowsVisibility = () => {
    const visible = visibleCards();
    const showArrows = visible.length > 6;
    if (showArrows) {
      grid.style.overflowX = 'auto';
      prevBtn?.removeAttribute('hidden');
      nextBtn?.removeAttribute('hidden');
    } else {
       grid.style.overflowX = 'hidden'; 
      prevBtn?.setAttribute('hidden', '');
      nextBtn?.setAttribute('hidden', '');
    }
  };

  const step = () => {
    const card = visibleCards()[0] || grid.querySelector('.categoria-card');
    return card ? (card.getBoundingClientRect().width + parseFloat(getComputedStyle(grid).gap || 18)) * 3 : 600;
  };

  filtros.forEach(btn => {
    btn.addEventListener('click', () => {
      const tipo = btn.dataset.tipo;

      if (filtroActivo === tipo) {
        filtroActivo = null;
        filtros.forEach(b => b.classList.remove('activo'));
        document.querySelectorAll('.categoria-card').forEach(card => card.style.display = 'none');
        updateArrowsVisibility();
        return;
      }

      filtroActivo = tipo;
      filtros.forEach(b => b.classList.remove('activo'));
      btn.classList.add('activo');

      document.querySelectorAll('.categoria-card').forEach(card => {
        if (tipo === 'todos') {
          card.style.display = 'flex';
        } else {
          card.style.display = (card.dataset.tipo === tipo) ? 'flex' : 'none';
        }
      });

      grid.scrollTo({ left: 0, behavior: 'smooth' });
      updateArrowsVisibility();
    });
  });

  if (filtros.length) filtros[0].click();

  grid.addEventListener('click', e => {
    const card = e.target.closest('.categoria-card');
    if (!card) return;
    const url = card.dataset.url;
    if (url && url !== '#') window.location.href = url;
  });

  prevBtn?.addEventListener('click', () => grid.scrollBy({ left: -step(), behavior: 'smooth' }));
  nextBtn?.addEventListener('click', () => grid.scrollBy({ left: step(), behavior: 'smooth' }));

  window.addEventListener('resize', updateArrowsVisibility);
  updateArrowsVisibility();
});
</script>

