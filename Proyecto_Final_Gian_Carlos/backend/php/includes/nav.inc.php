<?php
// /partials/navbar.php

// Defaults (puedes sobreescribirlos antes del include)
$categories = $categories ?? [
  'Todo',
  'Electrónica',
  'Moda',
  'Hogar y jardín',
  'Deporte',
  'Motor',
  'Coleccionismo',
  'Libros',
  'Bebé y niño',
  'Mascotas'
];
$logoText = $logoText ?? 'REUSEIT';
$userName = $userName ?? 'Tú';
$userInitial = mb_strtoupper(mb_substr($userName, 0, 1));
?>
<header class="navbar" role="banner">
  <div class="nav-inner">
    <!-- LEFT -->
    <div class="left">
      <!-- Mobile menu -->
      <button class="hamburger" id="openMenu" aria-label="Abrir menú">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
        </svg>
      </button>

      <!-- Logo -->
      <a href="/frontend/php/home.php" class="logo" aria-label="Inicio">
        <div class="logo-badge">R</div>
        <span class="logo-text"><?= htmlspecialchars($logoText) ?></span>
      </a>

      <!-- Ubicación (desktop) -->
      <button class="ghost" id="changeLocation" aria-label="Cambiar ubicación">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M12 21s7-4.35 7-10a7 7 0 1 0-14 0c0 5.65 7 10 7 10z" stroke="currentColor" stroke-width="2"
            fill="none" />
          <circle cx="12" cy="11" r="3" stroke="currentColor" stroke-width="2" fill="none" />
        </svg>
        Cerca de mí
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
        </svg>
      </button>
    </div>

    <!-- CENTER: search -->
    <form class="search" role="search" id="navSearchForm">
      <select class="select" id="navCat">
        <?php foreach ($categories as $cat): ?>
          <option><?= htmlspecialchars($cat) ?></option>
        <?php endforeach; ?>
      </select>
      <div class="input-wrap">
        <svg viewBox="0 0 24 24" aria-hidden="true">
          <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2" fill="none"></circle>
          <path d="M21 21l-3.5-3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
        </svg>
        <input class="input" id="navQ" type="search" placeholder="Buscar en <?= htmlspecialchars($logoText) ?>…"
          aria-label="Buscar productos" />
      </div>
      <button class="btn" type="submit">Buscar</button>
    </form>

    <!-- RIGHT -->
    <div class="right">
      <button class="post" id="postBtn">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
        </svg>
        Publicar
      </button>

      <button class="icon-btn" aria-label="Mensajes">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M21 12a8 8 0 1 1-3.3-6.5L21 5l-.5 3.3A8 8 0 0 1 21 12z" stroke="currentColor" stroke-width="2"
            fill="none" />
          <path d="M7 13h6M7 9h10" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
        </svg>
      </button>

      <button class="icon-btn" aria-label="Favoritos">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
          <path d="M12 21s-7-4.35-7-10a5 5 0 0 1 9-3 5 5 0 0 1 9 3c0 5.65-7 10-7 10z" />
        </svg>
      </button>

      <button class="icon-btn" aria-label="Notificaciones">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M18 8a6 6 0 10-12 0c0 7-3 7-3 7h18s-3 0-3-7" stroke="currentColor" stroke-width="2" fill="none" />
          <path d="M9 19a3 3 0 006 0" stroke="currentColor" stroke-width="2" />
        </svg>
      </button>

      <div class="avatar" title="<?= htmlspecialchars($userName) ?>"><?= htmlspecialchars($userInitial) ?></div>
    </div>
  </div>
</header>

<!-- Menú móvil -->
<div class="sheet" id="sheet" aria-hidden="true">
  <div class="sheet-bg" id="closeMenu"></div>
  <aside class="sheet-panel" role="dialog" aria-modal="true" aria-label="Menú">
    <div style="display:flex;align-items:center;justify-content:space-between">
      <div style="display:flex;align-items:center;gap:.55rem">
        <div class="logo-badge" style="width:32px;height:32px;border-radius:10px;">R</div>
        <strong><?= htmlspecialchars($logoText) ?></strong>
      </div>
      <button class="icon-btn" id="closeX" aria-label="Cerrar menú">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
        </svg>
      </button>
    </div>

    <div class="divider"></div>

    <div class="group">
      <h3>Buscar</h3>
      <div class="row">
        <select class="select" id="navCatM">
          <?php foreach ($categories as $cat): ?>
            <option><?= htmlspecialchars($cat) ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn" id="navSearchBtnM">Buscar</button>
      </div>
      <div class="row">
        <div class="input-wrap" style="flex:1">
          <svg viewBox="0 0 24 24" aria-hidden="true" style="left:.65rem;top:50%">
            <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2" fill="none"></circle>
            <path d="M21 21l-3.5-3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
          </svg>
          <input class="input" id="navQM" type="search" placeholder="Buscar en <?= htmlspecialchars($logoText) ?>…" />
        </div>
      </div>
    </div>

    <div class="group">
      <h3>Ubicación</h3>
      <button class="ghost"
        style="justify-content:flex-start;padding:.6rem .7rem;border:1px solid var(--line);border-radius:12px"
        id="changeLocationM">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true" style="margin-right:.4rem">
          <path d="M12 21s7-4.35 7-10a7 7 0 1 0-14 0c0 5.65 7 10 7 10z" stroke="currentColor" stroke-width="2"
            fill="none" />
          <circle cx="12" cy="11" r="3" stroke="currentColor" stroke-width="2" fill="none" />
        </svg>
        Cerca de mí
      </button>
    </div>

    <div class="group">
      <h3>Acciones</h3>
      <button class="btn" id="postBtnM">Publicar</button>
    </div>
  </aside>
</div>