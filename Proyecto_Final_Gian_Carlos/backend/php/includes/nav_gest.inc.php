<?php
$categories = $categories ?? ['Todo', 'Electrónica', 'Moda', 'Hogar y jardín', 'Deporte', 'Motor', 'Coleccionismo', 'Libros', 'Bebé y niño', 'Mascotas'];
$logoText = $logoText ?? 'REUSEIT';
$loginUrl = $loginUrl ?? '/frontend/php/login.php';
$signupUrl = $signupUrl ?? '/frontend/php/register.php';
?>
<header id="guestbar" class="ge-navbar" role="banner">
    <div class="ge-inner">
        <!-- LEFT -->
        <div class="ge-left">
            <!-- HAMBURGUESA -->
            <button class="ge-hamburger" id="ge-open" aria-label="Menú" aria-controls="ge-sheet" aria-expanded="false">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                </svg>
            </button>

            <!-- LOGO -->
            <a href="/frontend/php/home.php" class="ge-logo" aria-label="Inicio">
                <div class="ge-logo-badge">R</div>
                <span class="ge-logo-text"><?= htmlspecialchars($logoText) ?></span>
            </a>

            <!-- UBICACIÓN (desktop) -->
            <button class="ge-ghost" id="ge-changeLocation" aria-label="Cambiar ubicación">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M12 21s7-4.35 7-10a7 7 0 1 0-14 0c0 5.65 7 10 7 10z" stroke="currentColor"
                        stroke-width="2" />
                    <circle cx="12" cy="11" r="3" stroke="currentColor" stroke-width="2" />
                </svg>
                Cerca de mí
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                </svg>
            </button>
        </div>

        <!-- CENTER -->
        <form class="ge-search" role="search" id="ge-navSearchForm">
            <select class="ge-select" id="ge-navCat">
                <?php foreach ($categories as $cat): ?>
                    <option><?= htmlspecialchars($cat) ?></option>
                <?php endforeach; ?>
            </select>

            <div class="ge-input-wrap">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2" fill="none"></circle>
                    <path d="M21 21l-3.5-3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                </svg>
                <input class="ge-input" id="ge-navQ" type="search"
                    placeholder="Buscar en <?= htmlspecialchars($logoText) ?>…" aria-label="Buscar productos" />
            </div>

            <button class="ge-btn" type="submit">Buscar</button>
        </form>

        <!-- RIGHT -->
        <div class="ge-right">
            <button class="ge-post" id="ge-postBtn" data-login="<?= htmlspecialchars($loginUrl) ?>">Publicar</button>
            <div class="ge-auth-cta">
                <a class="ge-auth-btn outline" href="<?= htmlspecialchars($loginUrl) ?>">Iniciar sesión</a>
                <a class="ge-auth-btn solid" href="<?= htmlspecialchars($signupUrl) ?>">Crear cuenta</a>
            </div>
        </div>
    </div>
</header>

<!-- SHEET móvil -->
<div class="ge-sheet" id="ge-sheet" data-open="false" aria-hidden="true">
    <div class="ge-sheet-bg" id="ge-close" aria-hidden="true"></div>
    <aside class="ge-sheet-panel" role="dialog" aria-modal="true" aria-label="Menú principal">
        <div style="display:flex;align-items:center;justify-content:space-between">
            <div style="display:flex;align-items:center;gap:.55rem">
                <div class="ge-logo-badge" style="width:32px;height:32px;border-radius:10px;">R</div>
                <strong><?= htmlspecialchars($logoText) ?></strong>
            </div>
            <button class="ge-icon-btn" id="ge-closeX" aria-label="Cerrar menú">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                </svg>
            </button>
        </div>

        <div class="ge-divider"></div>

        <div class="ge-group">
            <h3>Buscar</h3>
            <div class="ge-row">
                <select class="ge-select" id="ge-navCatM">
                    <?php foreach ($categories as $cat): ?>
                        <option><?= htmlspecialchars($cat) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="ge-btn" id="ge-navSearchBtnM">Buscar</button>
            </div>
            <div class="ge-row">
                <div class="ge-input-wrap" style="flex:1">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2" fill="none"></circle>
                        <path d="M21 21l-3.5-3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                    </svg>
                    <input class="ge-input" id="ge-navQM" type="search"
                        placeholder="Buscar en <?= htmlspecialchars($logoText) ?>…">
                </div>
            </div>
        </div>

        <div class="ge-group">
            <h3>Acceso</h3>
            <a class="ge-auth-btn solid" href="<?= htmlspecialchars($signupUrl) ?>">Crear cuenta</a>
            <a class="ge-auth-btn outline" href="<?= htmlspecialchars($loginUrl) ?>">Iniciar sesión</a>
            <button class="ge-btn" id="ge-postBtnM" data-login="<?= htmlspecialchars($loginUrl) ?>">Publicar</button>
        </div>
    </aside>
</div>

   