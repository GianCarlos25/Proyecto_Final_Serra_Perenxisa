<?php
// /backend/php/includes/footer.inc.php
$year = date('Y');
$brand = $brand ?? 'REUSEIT';
?>
<footer class="site-footer">
  <div class="footer-inner">
    <!-- Columna 1: logo + texto -->
    <div class="footer-brand">
      <a href="/" class="footer-logo">
        <div class="logo-badge">R</div>
        <span class="logo-text"><?= htmlspecialchars($brand) ?></span>
      </a>
      <p class="footer-desc">
        Plataforma para comprar y vender productos de segunda mano de forma sencilla, segura y cercana.
      </p>
    </div>

    <!-- Columna 2: enlaces -->
    <div class="footer-links">
      <h4>Enlaces</h4>
      <ul>
        <li><a href="/frontend/php/home.php">Inicio</a></li>
        <li><a href="#">Categorías</a></li>
        <li><a href="#">Publicar producto</a></li>
        <li><a href="#">Contacto</a></li>
      </ul>
    </div>

    <!-- Columna 3: redes sociales -->
    <div class="footer-social">
      <h4>Síguenos</h4>
      <div class="social-icons">
        <a href="#" aria-label="Instagram">
          <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
            <circle cx="17.5" cy="6.5" r="0.5" fill="currentColor" />
          </svg>
        </a>

        <a href="#" aria-label="Facebook">
          <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3.5l.5-4H14V7a1 1 0 0 1 1-1h3z" />
          </svg>
        </a>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <p>&copy; <?= $year ?> <?= htmlspecialchars($brand) ?> — Todos los derechos reservados.</p>
  </div>
</footer>

<!-- scripts comunes -->

<script src="../../frontend/js/navbar_guest.js" defer></script>
</body>

</html>