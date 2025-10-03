<div class="categorias-grid">
    @foreach($categorias as $categoria)
        <div class="categoria-card">
            <img src="/{{ $categoria->portada }}" alt="{{ $categoria->nombre }}">
            <h3>{{ $categoria->nombre }}</h3>
        </div>
    @endforeach
</div>

<!-- Importar fuente elegante -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500&display=swap" rel="stylesheet">

<style>
.categorias-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, auto));
    gap: 25px;
    padding: 20px;
    justify-content: center; /* centra el grid */
}

.categoria-card {
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    text-align: center;
    padding: 20px;
    width: 100%;
    max-width: 320px;
    transition: transform 0.2s ease-in-out;
}

/* Colores pastel diferentes */
.categoria-card:nth-child(1n) { background-color: #fde2e4; }
.categoria-card:nth-child(2n) { background-color: #e2f0cb; }
.categoria-card:nth-child(3n) { background-color: #cde8f6; }
.categoria-card:nth-child(4n) { background-color: #fff1ba; }
.categoria-card:nth-child(5n) { background-color: #e6d0f4; }

.categoria-card:hover {
    transform: translateY(-8px);
}

.categoria-card img {
    width: 100%;
    height: 200px;
    object-fit: contain;
    background: #fff;
    border-radius: 6px;
    margin-bottom: 12px;
    padding: 5px;
}

.categoria-card h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    margin: 0;
    color: #2c2c2c;
}
</style>
