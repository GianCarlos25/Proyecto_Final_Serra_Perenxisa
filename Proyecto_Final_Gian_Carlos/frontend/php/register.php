<?php
include __DIR__ . "/../../backend/php/includes/header.inc.php";
include __DIR__ . "/../../backend/php/includes/nav_gest.inc.php";
?>
<main id="ru-join" aria-label="Registro - Únete a REUSEIT">
  <!-- Formulario (izquierda en desktop) -->
  <section class="rj-main">
    <div class="rj-card" role="region" aria-label="Formulario de registro">
      <header class="rj-head">
        <h1 class="rj-h1">Únete a REUSEIT</h1>
        <p class="rj-sub">Crea tu cuenta para publicar, chatear y gestionar tus ventas.</p>
      </header>

      <form id="rj-form" method="post" action="#" novalidate>
        <div class="rj-grid">
          <div class="rj-field">
            <label class="rj-label" for="rj-first">Nombre</label>
            <div class="rj-input"><input id="rj-first" name="first_name" type="text" placeholder="Tu nombre"
                maxlength="60" required></div>
            <p class="rj-msg" id="rj-first-msg" aria-live="polite"></p>
          </div>

          <div class="rj-field">
            <label class="rj-label" for="rj-last">Apellidos</label>
            <div class="rj-input"><input id="rj-last" name="last_name" type="text" placeholder="Tus apellidos"
                maxlength="60" required></div>
            <p class="rj-msg" id="rj-last-msg" aria-live="polite"></p>
          </div>
        </div>

        <div class="rj-field">
          <label class="rj-label" for="rj-phone">Número de teléfono</label>
          <div class="rj-input"><input id="rj-phone" name="phone" type="tel" inputmode="tel"
              placeholder="+34 612 345 678" maxlength="20" required></div>
          <p class="rj-msg" id="rj-phone-msg" aria-live="polite"></p>
        </div>

        <div class="rj-field">
          <label class="rj-label" for="rj-email">Correo electrónico</label>
          <div class="rj-input"><input id="rj-email" name="email" type="email" inputmode="email" autocomplete="email"
              placeholder="tucorreo@dominio.com" maxlength="254" required></div>
          <p class="rj-msg" id="rj-email-msg" aria-live="polite"></p>
        </div>

        <div class="rj-field">
          <label class="rj-label" for="rj-password">Contraseña</label>
          <div class="rj-input">
            <input id="rj-password" name="password" type="password" autocomplete="new-password"
              placeholder="Mínimo 6 caracteres" minlength="6" maxlength="72" required>
            <button type="button" class="rj-btn rj-ghost" id="rj-toggle" aria-label="Mostrar u ocultar contraseña"
              title="Mostrar u ocultar">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12Z" />
                <circle cx="12" cy="12" r="3" />
              </svg>
            </button>
          </div>
          <p class="rj-msg" id="rj-password-msg" aria-live="polite"></p>
        </div>

        <div class="rj-actions">
          <button class="rj-btn rj-primary" type="submit" id="rj-submit" disabled>Crear cuenta</button>
        </div>

        <!-- Divider + botón Google -->
        <div class="rj-divider"
          style="position:relative;text-align:center;color:var(--rj-muted,#64748b);font-size:.9rem;margin:.8rem 0;">
          <span aria-hidden="true"
            style="position:absolute;left:0;right:0;top:50%;height:1px;background:var(--rj-line,#e5e7eb);"></span>
          <span style="position:relative;background:#fff;padding:0 .5rem;">o continúa con</span>
        </div>

        <button class="rj-btn rj-google" type="button" id="rj-google" aria-label="Continuar con Google"
          data-url="/auth/google/redirect" style="width:100%;background:#fff;border:1px solid var(--rj-line,#e5e7eb);">
          <svg class="rj-g" viewBox="0 0 533.5 544.3" aria-hidden="true" style="width:18px;height:18px;">
            <path
              d="M533.5 278.4c0-18.5-1.7-36.3-4.8-53.6H272v101.4h147.2c-6.4 34.8-25.9 64.2-55.1 84l89.1 69c52.1-48 80.3-118.7 80.3-200.8z"
              fill="#4285F4" />
            <path
              d="M272 544.3c72.9 0 134.1-24.1 178.8-65.5l-89.1-69c-24.7 16.6-56.3 26.4-89.7 26.4-69 0-127.5-46.5-148.4-109.1l-92.2 71.1C66.3 486.7 162.1 544.3 272 544.3z"
              fill="#34A853" />
            <path
              d="M123.6 327.1c-5.7-16.6-9-34.5-9-52.9s3.3-36.3 9-52.9l-92.2-71.1C10.7 186.7 0 228.6 0 274.2s10.7 87.5 31.4 123.8l92.2-71z"
              fill="#FBBC05" />
            <path
              d="M272 107.7c39.6 0 75.3 13.6 103.5 40.3l77.6-77.6C406 25.2 344.9 0 272 0 162.1 0 66.3 57.6 31.4 150.4l92.2 71.1C144.8 154.2 203.3 107.7 272 107.7z"
              fill="#EA4335" />
          </svg>
          Continuar con Google
        </button>

        <noscript>
          <div style="margin-top:.6rem">
            <a class="rj-btn rj-google" href="/auth/google/redirect" rel="nofollow"
              style="display:inline-flex;width:100%;background:#fff;border:1px solid var(--rj-line,#e5e7eb);text-decoration:none;">
              Continuar con Google
            </a>
          </div>
        </noscript>

        <p class="rj-alt">¿Ya tienes cuenta? <a href="/frontend/php/login.php">Inicia sesión</a></p>
      </form>
    </div>
  </section>

  <!-- Hero (derecha en desktop) -->
  <aside class="rj-hero" aria-hidden="true">
    <div class="rj-hero-inner">
      <div class="rj-brand"><span class="rj-dot"></span><span>REUSEIT</span></div>
      <h2 class="rj-title">Compra y vende de forma segura</h2>
      <p class="rj-text">Sin complicaciones: publica en minutos, chatea al instante y recibe pagos protegidos.</p>
      <ul class="rj-bullets">
        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M20 6L9 17l-5-5" />
          </svg>Pagos protegidos</li>
        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M20 6L9 17l-5-5" />
          </svg>Mensajería en tiempo real</li>
        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M20 6L9 17l-5-5" />
          </svg>Recomendaciones inteligentes</li>
      </ul>
    </div>
  </aside>
</main>
<?php include __DIR__ . "/../../backend/php/includes/footer.inc.php"; ?>

<!-- JS al final del body -->
<script src="/frontend/js/navbar.js"></script>
<script src="/frontend/js/registro.js"></script>
</body>

</html>