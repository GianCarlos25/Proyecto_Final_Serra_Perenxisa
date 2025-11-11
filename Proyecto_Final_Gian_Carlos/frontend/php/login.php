<?php

include __DIR__ . "/../../backend/php/includes/header.inc.php";
include __DIR__ . "/../../backend/php/includes/nav_gest.inc.php";
?>

<main id="ru-auth" aria-label="Página de autenticación">
    <aside class="ru-hero" aria-hidden="true">
        <div class="ru-hero-inner">
            <div class="ru-hero-logo" aria-label="REUSEIT logo">
                <span class="ru-dot"></span>
                <span>REUSEIT</span>
            </div>
            <h2 class="ru-hero-title">Compra y vende de forma segura</h2>
            <p class="ru-hero-text">Accede a tu cuenta para publicar artículos, chatear y seguir tus ventas.</p>
            <ul class="ru-hero-bullets">
                <li>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 6L9 17l-5-5" />
                    </svg>
                    Pagos protegidos
                </li>
                <li>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 6L9 17l-5-5" />
                    </svg>
                    Mensajería en tiempo real
                </li>
                <li>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 6L9 17l-5-5" />
                    </svg>
                    Recomendaciones inteligentes
                </li>
            </ul>
        </div>
    </aside>

    <!-- ... cabecera y hero igual que antes ... -->

    <section class="ru-main">
        <div class="ru-card" role="region" aria-label="Formulario de inicio de sesión">
            <header class="ru-card-head">
                <div>
                    <h1 class="ru-h1">Inicia sesión</h1>
                    <p class="ru-sub">Bienvenido de vuelta. Nos alegra verte por aquí 👋</p>
                </div>

            </header>

            <form id="ru-form" action="/perfil.php" novalidate>
                <!-- EMAIL -->
                <div class="ru-field">
                    <label class="ru-label" for="ru-email">Correo electrónico</label>
                    <div class="ru-input" data-field="email">
                        <svg class="ru-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <path d="M3 7l9 6 9-6" />
                        </svg>
                        <input id="ru-email" name="email" type="email" inputmode="email" autocomplete="email"
                            placeholder="tucorreo@dominio.com" maxlength="254" required
                            pattern="^[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}$" />
                    </div>
                    <p class="ru-msg" id="ru-email-msg" aria-live="polite"></p>
                </div>

                <!-- PASSWORD -->
                <div class="ru-field">
                    <label class="ru-label" for="ru-password">Contraseña</label>
                    <div class="ru-input" data-field="password">
                        <svg class="ru-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect width="18" height="11" x="3" y="11" rx="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                        <input id="ru-password" name="password" type="password" autocomplete="current-password"
                            placeholder="••••••••" minlength="6" maxlength="72" required
                            pattern="^[A-Za-z0-9!@#$%^&*()_+\-=\[\]{}|:,.?/~]{6,72}$" />
                        <button type="button" class="ru-btn ru-ghost" id="ru-toggle"
                            aria-label="Mostrar u ocultar contraseña" title="Mostrar u ocultar">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </button>
                    </div>
                    <div class="ru-row ru-between">
                        <label class="ru-check">
                            <input type="checkbox" name="remember" value="1" /> Mantener sesión iniciada
                        </label>
                        <a href="#" class="ru-hint">¿Has olvidado la contraseña?</a>
                    </div>
                    <p class="ru-msg" id="ru-password-msg" aria-live="polite"></p>
                </div>

                <!-- BOTONES -->
                <div class="ru-actions">
                    <button class="ru-btn ru-primary" type="submit" id="ru-submit"><a href="/frontend/php/perfil.php">Entrar</a></button>
                    <div class="ru-divider">o continúa con</div>
                    <button class="ru-btn ru-google" type="button" id="ru-google" aria-label="Continuar con Google">
                        <svg class="ru-g" viewBox="0 0 533.5 544.3" aria-hidden="true">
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
                </div>
            </form>


            <div class="ru-foot">
                <span>¿No tienes cuenta?</span>
                <a href="/frontend/php/register.php">Crear una cuenta</a>
            </div>
        </div>
    </section>

    <!-- ... footer y script igual ... -->

</main>

<?php include __DIR__ . "/../../backend/php/includes/footer.inc.php"; ?>

<!-- JS al final del body -->
<script src="/frontend/js/inicio_sesion.js"></script>
<script src="/frontend/js/navbar.js"></script>
</body>

</html>