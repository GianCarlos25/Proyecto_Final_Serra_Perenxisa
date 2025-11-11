<?php
// /frontend/php/producto/producto.php

// punto de anclaje al raíz del proyecto
$ROOT = realpath(__DIR__ . '/../../../');

// incluye header/nav/footer desde backend
include $ROOT . "/backend/php/includes/header.inc.php";
include $ROOT . "/backend/php/includes/nav_gest.inc.php";
?>
<main class="product-page">
  <nav class="breadcrumbs" aria-label="breadcrumbs">
    <a href="/">Inicio</a>
    <span aria-hidden="true">›</span>
    <a href="/categorias/electronica">Electrónica</a>
    <span aria-hidden="true">›</span>
    <span aria-current="page">Nintendo Switch OLED (Blanca)</span>
  </nav>

  <section class="product-layout">
    <div class="gallery">
      <div class="gallery__main">
        <img id="imgMain" src="/img//switch2.png" alt="Nintendo Switch OLED blanca" />
      </div>
      <div class="gallery__thumbs" role="list">
        <button class="thumb is-active" data-src="/img//switch.png" aria-label="Foto 1">
          <img src="/img//switch.png" alt="">
        </button>
        <button class="thumb" data-src="/img//switch2.png" aria-label="Foto 2">
          <img src="/img//switch2.png" alt="">
        </button>
        <button class="thumb" data-src="/img/switch3.png"" aria-label="Foto 3">
          <img src="/img/switch3.png" alt="">
        </button>
        <button class="thumb" data-src="/img/switch4.png" aria-label="Foto 4">
          <img src="/img/switch4.png" alt="">
        </button>
      </div>
    </div>

    <aside class="details">
      <h1 class="title">Nintendo Switch OLED (Blanca) + 2 mandos</h1>
      <div class="meta">
        <span class="badge badge--success">Como nuevo</span>
        <span class="dot"></span><span>Publicado hace 3 horas</span>
        <span class="dot"></span><button class="link sm" type="button">Cerca de mí</button>
      </div>

      <div class="price-row">
        <span class="price">€259</span>
        <span class="price-note">Con envio €280</span>
      </div>

      <div class="actions">
        <button class="btn btn--primary">Contactar</button>
        <button class="btn btn--primary" aria-pressed="false" id="btnFav">❤ Guardar</button>
        <button class="btn btn--primary" id="btnShare">↗ Compartir</button>
      </div>

      <ul class="highlights">
        <li>Incluye caja original y cargador</li>
        <li>Pantalla OLED 7” sin rayones</li>
        <li>Batería en buen estado (88%)</li>
      </ul>

      <div class="ship">
        <h3>Entrega</h3>
        <ul class="Entrega">
          <li>Recogida en mano (Centro, Madrid)</li>
          <li>Envío a península (+€5,24)</li>
        </ul>
      </div>

      <div class="seller">
        <div class="seller__id">
          <div class="avatar">R</div>
          <div>
            <div class="seller__name">Raquel G.</div>
            <div class="seller__stats">23 ventas · ⭐ 4,9</div>
          </div>
        </div>
        <a class="btn btn--primary" href="/usuario/raquel">Ver perfil</a>
      </div>
    </aside>
  </section>

  <section class="tabs">
    <input type="radio" id="tab-desc" name="tabs" checked>
    <label for="tab-desc">Descripción</label>
    <input type="radio" id="tab-specs" name="tabs">
    <label for="tab-specs">Especificaciones</label>
    <input type="radio" id="tab-qa" name="tabs">
    <label for="tab-qa">Preguntas</label>

    <div class="tab-panels">
      <div class="panel">
        <p>Vendo Switch OLED blanca. Muy poco uso (fue regalo)…</p>
        <ul class="bullets">
          <li>Factura de 2024 (garantía hasta 11/2026)</li>
          <li>Firmware actualizado</li>
          <li>No acepto cambios</li>
        </ul>
        <div class="safety">🔒 Consejo: reuníos en lugar público…</div>
      </div>

      <div class="panel">
        <dl class="specs">
          <div><dt>Estado</dt><dd>Como nuevo</dd></div>
          <div><dt>Color</dt><dd>Blanco</dd></div>
          <div><dt>Almacenamiento</dt><dd>64 GB</dd></div>
          <div><dt>Incluye</dt><dd>Caja, base, cables, 2 mandos extra</dd></div>
          <div><dt>Modelo</dt><dd>HEG-001</dd></div>
        </dl>
      </div>

      <div class="panel">
        <form class="qa">
          <label for="q">¿Tienes dudas sobre el producto?</label>
          <div class="qa__row">
            <input id="q" type="text" placeholder="Escribe tu pregunta al vendedor…">
            <button class="btn btn--primary" type="button">Enviar</button>
          </div>
        </form>
        <ul class="qa__list">
          <li><b>Marcos:</b> ¿Tiene algún pixel muerto? <div class="muted">hace 1 hora</div></li>
          <li><b>Raquel (vendedora):</b> Nada, pantalla perfecta. <div class="muted">hace 58 min</div></li>
        </ul>
      </div>
    </div>
  </section>
   
  
  <section class="more">
    <h2>Más de este vendedor</h2>
    <!--
    <div class="grid-cards">
      <article class="card">
        <a href="/producto/mandos-pro">
          <img src="/img/demo/pro-controller.jpg" alt="">
          <div class="card__body">
            <h3 class="card__title">Mando Pro (como nuevo)</h3>
            <div class="card__meta"><span class="price sm">€39</span> <span class="dot"></span> <span class="muted">Madrid</span></div>
          </div>
        </a>
      </article>

      <article class="card">
        <a href="/producto/funda">
          <img src="/img/demo/case.jpg" alt="">
          <div class="card__body">
            <h3 class="card__title">Funda rígida Switch</h3>
            <div class="card__meta"><span class="price sm">€9</span> <span class="dot"></span> <span class="muted">Madrid</span></div>
          </div>
        </a>
      </article>
    </div>
    -->
  </section>
</main>

<?php include $ROOT . "/backend/php/includes/footer.inc.php"; ?>

<!-- JS al final del body -->
<script src="/frontend/js/navbar.js"></script>
<script src="/frontend/js/producto.js"></script>
</body>
</html>
