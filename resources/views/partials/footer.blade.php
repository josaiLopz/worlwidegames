<style>
    #btn-back-to-top {
  position: fixed;
  bottom: 40px;
  right: 40px;
  z-index: 100;
  display: none; /* oculto por defecto */
  background-color: #007bff;
  color: white;
  border: none;
  border-radius: 50%;
  width: 45px;
  height: 45px;
  font-size: 24px;
  cursor: pointer;
  box-shadow: 0 2px 6px rgba(0,0,0,0.3);
  transition: opacity 0.3s ease;
}

#btn-back-to-top:hover {
  background-color: #0056b3;
}
footer {
  margin-bottom: -110px;
}
html, body {
  height: 100%;
  margin: 0;
}
.wrapper {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}
.content {
  flex: 1;
}
</style>
<button id="btn-back-to-top" title="Volver arriba">↑</button>
<footer style="background-color: #333; color: #fff; padding: 40px 20px;">
    <div class="footer-top" style="display: flex; flex-wrap: wrap; justify-content: space-between; max-width: 1200px; margin: 0 auto;">
      <!-- Columna de la marca -->
      <div class="footer-brand" style="flex: 1 1 250px; margin: 10px;">
        <img src="/ruta/a/tu-logo.png" alt="worldwidegames" style="max-width: 150px;">
        <p style="margin-top: 15px;">Slogan.</p>
      </div>
  
      <!-- Columna enlaces útiles -->
      <div class="footer-links" style="flex: 1 1 200px; margin: 10px;">
        <h4>Enlaces</h4>
        <ul style="list-style: none; padding: 0;">
          <li><a href="/servicios" style="color: #ccc; text-decoration: none;">Servicios</a></li>
          <li><a href="/sobre-nosotros" style="color: #ccc; text-decoration: none;">Sobre nosotros</a></li>
          <li><a href="/blog" style="color: #ccc; text-decoration: none;">Blog</a></li>
          <li><a href="/contacto" style="color: #ccc; text-decoration: none;">Contacto</a></li>
        </ul>
      </div>
  
      <!-- Columna contacto -->
      <div class="footer-contact" style="flex: 1 1 250px; margin: 10px;">
        <h4>Contáctanos</h4>
        <p>Dirección: Calle Falsa 123, Ciudad, País</p>
        <p>Tel: +52</p>
        <p>Email: contacto@worldwidegames.com</p>
      </div>
  
      <!-- Columna redes / newsletter -->
      <div class="footer-extra" style="flex: 1 1 250px; margin: 10px;">
        <h4>Síguenos</h4>
        <p>
          <a href="https://facebook.com/tuempresa" style="color: #ccc; margin-right: 10px;">Facebook</a>
          <!-- <a href="https://twitter.com/tuempresa" style="color: #ccc; margin-right: 10px;">Twitter</a> -->
          <a href="https://instagram.com/tuempresa" style="color: #ccc;">Instagram</a>
        </p>
        <!-- <h4>Newsletter</h4>
        <form action="/suscribirse" method="post">
          <input type="email" name="email" placeholder="Tu correo" required style="padding: 8px; width: 80%; max-width: 200px;">
          <button type="submit" style="padding: 8px 12px; background-color: #007bff; color: white; border: none; cursor: pointer;">Suscribir</button>
        </form> -->
      </div>
    </div>
  
    <div class="footer-bottom" style="border-top: 1px solid #444; padding-top: 20px; margin-top: 20px; text-align: center; font-size: 0.9em; color: #aaa;">
      <p>© 2025 worldwidegames. Todos los derechos reservados.</p>
      <p>
        <a href="/privacidad" style="color: #aaa; text-decoration: none; margin-right: 15px;">Privacidad</a> |
        <a href="/terminos" style="color: #aaa; text-decoration: none;">Términos de servicio</a>
      </p>
    </div>
  </footer>
  <script>
  const btnBackToTop = document.getElementById('btn-back-to-top');

  window.addEventListener('scroll', () => {
    if (window.pageYOffset > 300) {
      btnBackToTop.style.display = 'block';
    } else {
      btnBackToTop.style.display = 'none';
    }
  });

  // Al hacer clic, ir hacia arriba suavemente
  btnBackToTop.addEventListener('click', () => {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });
  </script>