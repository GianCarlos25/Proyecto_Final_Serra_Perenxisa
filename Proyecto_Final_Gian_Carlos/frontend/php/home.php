<?php
include __DIR__ . "/../../backend/php/includes/header.inc.php";
include __DIR__ . "/../../backend/php/includes/nav_gest.inc.php";
?>

<!-- Placeholders básicos (no dependen de tu CSS) -->
<main id="home" class="home">
  <!-- ===== HERO ===== -->
  <section class="hero" aria-label="Campaña destacada">
    <div class="hero__inner">
      <div class="hero__copy">
        <h1>¿Quién necesita trastero teniendo <span class="brand">REUSEIT</span>?</h1>
        <p>Vende lo que no usas y encuentra gangas cerca de ti. Fácil, seguro y rápido.</p>
        <div class="hero__cta">
          <a class="btn btn--primary" href="producto/producto.php">Vende lo que no usas</a>
          <a class="btn btn--ghost" href="producto/producto.php">Explorar categorías</a>
        </div>
      </div>
      <div class="hero__media" aria-hidden="true">
        <!-- placeholder en vez de imagen -->
        <div class="ph ph--dashed"></div>
      </div>
    </div>
  </section>

  <!-- ===== CATEGORÍAS (scroll horizontal) ===== -->
  <section class="strip" aria-labelledby="strip-title">
    <div class="strip__head">
      <h2 id="strip-title">Explora por categorías</h2>
      <div class="strip__actions">
        <button class="navbtn" data-strip-prev aria-label="Anteriores">‹</button>
        <button class="navbtn" data-strip-next aria-label="Siguientes">›</button>
      </div>
    </div>

    <div class="scroller" data-scroller>
      <a class="chip" href="producto/producto.php">
        <span class="chip__img" aria-hidden="true"></span>
        <span class="chip__txt">Tecnología</span>
      </a>

      <a class="chip" href="producto/producto.php">
        <span class="chip__img" aria-hidden="true"></span>
        <span class="chip__txt">Motor</span>
      </a>

      <a class="chip" href="producto/producto.php">
        <span class="chip__img" aria-hidden="true"></span>
        <span class="chip__txt">Moda</span>
      </a>

      <a class="chip" href="producto/producto.php">
        <span class="chip__img" aria-hidden="true"></span>
        <span class="chip__txt">Hogar</span>
      </a>

      <a class="chip" href="producto/producto.php">
        <span class="chip__img" aria-hidden="true"></span>
        <span class="chip__txt">Deporte</span>
      </a>

      <a class="chip" href="producto/producto.php">
        <span class="chip__img" aria-hidden="true"></span>
        <span class="chip__txt">Juegos</span>
      </a>

      <a class="chip" href="producto/producto.php">
        <span class="chip__img" aria-hidden="true"></span>
        <span class="chip__txt">Coleccionismo</span>
      </a>

      <a class="chip" href="producto/producto.php">
        <span class="chip__img" aria-hidden="true"></span>
        <span class="chip__txt">Bebé y niño</span>
      </a>

      <a class="chip" href="producto/producto.php">
        <span class="chip__img" aria-hidden="true"></span>
        <span class="chip__txt">Mascotas</span>
      </a>
    </div>
  </section>

  <!-- ===== COLECCIONES DESTACADAS ===== -->
  <section class="collections">
    <h2>Vuelta al cole: todo en un solo lugar</h2>
    <div class="cards">
      <article class="card">
        <a href="producto/producto.php">
          <figure class="card__media ratio-4x3">
            <div class="ph ph--dashed"></div>
          </figure>
          <h3 class="card__title">Escritorios</h3>
          <p class="card__meta">+3.200 anuncios</p>
        </a>
      </article>

      <article class="card">
        <a href="producto/producto.php">
          <figure class="card__media ratio-4x3">
            <div class="ph ph--dashed"></div>
          </figure>
          <h3 class="card__title">Sillas de oficina</h3>
          <p class="card__meta">+8.100 anuncios</p>
        </a>
      </article>

      <article class="card">
        <a href="producto/producto.php">
          <figure class="card__media ratio-4x3">
            <div class="ph ph--dashed"></div>
          </figure>
          <h3 class="card__title">Mochilas</h3>
          <p class="card__meta">+5.600 anuncios</p>
        </a>
      </article>

      <article class="card">
        <a href="producto/producto.php">
          <figure class="card__media ratio-4x3">
            <div class="ph ph--dashed"></div>
          </figure>
          <h3 class="card__title">Portátiles</h3>
          <p class="card__meta">+12.000 anuncios</p>
        </a>
      </article>

      <article class="card">
        <a href="producto/producto.php">
          <figure class="card__media ratio-4x3">
            <div class="ph ph--dashed"></div>
          </figure>
          <h3 class="card__title">Tablets</h3>
          <p class="card__meta">+7.200 anuncios</p>
        </a>
      </article>
    </div>
  </section>

  <!-- ===== BANNER INTERMEDIO ===== -->
  <section class="banner">
    <div class="banner__inner">
      <div class="banner__copy">
        <h3>Protección REUSEIT</h3>
        <p>Paga y envía con seguridad con nuestro sistema protegido. Seguimiento y soporte en todo momento.</p>
        <a class="btn btn--primary" href="producto/producto.php">Cómo funciona</a>
      </div>
      <div class="banner__media" aria-hidden="true">
        <div class="ph ph--dashed ratio-4x3"></div>
      </div>
    </div>
  </section>

  <!-- ===== GRADE DE TECNOLOGÍA ===== -->
  <section class="grid" aria-labelledby="tech-title">
    <h2 id="tech-title">Equípate con la última tecnología</h2>
    <div class="grid__wrap">
      <a class="tile" href="producto/producto.php">
        <figure class="tile__media ratio-1x1">
          <div class="ph ph--dashed"></div>
        </figure>
        <div class="tile__text">
          <h3>Ordenadores</h3>
          <span class="muted">337.208 anuncios</span>
        </div>
      </a>

      <a class="tile" href="producto/producto.php">
        <figure class="tile__media ratio-1x1">
          <div class="ph ph--dashed"></div>
        </figure>
        <div class="tile__text">
          <h3>Tablets</h3>
          <span class="muted">72.382 anuncios</span>
        </div>
      </a>

      <a class="tile" href="producto/producto.php">
        <figure class="tile__media ratio-1x1">
          <div class="ph ph--dashed"></div>
        </figure>
        <div class="tile__text">
          <h3>Ebooks</h3>
          <span class="muted">6.752 anuncios</span>
        </div>
      </a>

      <a class="tile" href="producto/producto.php">
        <figure class="tile__media ratio-1x1">
          <div class="ph ph--dashed"></div>
        </figure>
        <div class="tile__text">
          <h3>Portátiles</h3>
          <span class="muted">120.011 anuncios</span>
        </div>
      </a>

      <a class="tile" href="producto/producto.php">
        <figure class="tile__media ratio-1x1">
          <div class="ph ph--dashed"></div>
        </figure>
        <div class="tile__text">
          <h3>Teclados</h3>
          <span class="muted">73.492 anuncios</span>
        </div>
      </a>
    </div>
  </section>

  <!-- ===== RUTINA/DEPORTE ===== -->
  <section class="grid" aria-labelledby="fitness-title">
    <h2 id="fitness-title">Renueva tu rutina</h2>
    <div class="grid__wrap">
      <a class="tile" href="producto/producto.php">
        <figure class="tile__media ratio-3x4">
          <div class="ph ph--dashed"></div>
        </figure>
        <div class="tile__text">
          <h3>Cinta de correr</h3>
        </div>
      </a>

      <a class="tile" href="producto/producto.php">
        <figure class="tile__media ratio-3x4">
          <div class="ph ph--dashed"></div>
        </figure>
        <div class="tile__text">
          <h3>Bici estática</h3>
        </div>
      </a>

      <a class="tile" href="producto/producto.php">
        <figure class="tile__media ratio-3x4">
          <div class="ph ph--dashed"></div>
        </figure>
        <div class="tile__text">
          <h3>Elíptica</h3>
        </div>
      </a>

      <a class="tile" href="producto/producto.php">
        <figure class="tile__media ratio-3x4">
          <div class="ph ph--dashed"></div>
        </figure>
        <div class="tile__text">
          <h3>Mancuernas</h3>
        </div>
      </a>

      <a class="tile" href="producto/producto.php">
        <figure class="tile__media ratio-3x4">
          <div class="ph ph--dashed"></div>
        </figure>
        <div class="tile__text">
          <h3>Pesas</h3>
        </div>
      </a>
    </div>
  </section>

  <!-- ===== CTA Final ===== -->
  <section class="cta">
    <div class="cta__box">
      <h2>Convierte tus cosas en dinero</h2>
      <p>Publicar un anuncio te lleva menos de 1 minuto. Sube fotos, pon precio y listo.</p>
      <a class="btn btn--primary" href="producto/producto.php">Publicar producto</a>
    </div>
  </section>

  <!-- ===== Promo App + Newsletter ===== -->
  <section class="promo">
    <div class="promo__app">
      <div class="promo__media" aria-hidden="true">
        <div class="ph ph--dashed ratio-4x3"></div>
      </div>
      <div class="promo__copy">
        <h3>Llévanos en el bolsillo</h3>
        <p>Recibe avisos, chatea y gestiona tus ventas desde la app.</p>
        <div class="storebadges">
          <a href="producto/producto.php" class="store">App Store</a>
          <a href="producto/producto.php" class="store">Google Play</a>
        </div>
      </div>
    </div>

    <form class="newsletter" action="producto/producto.php" method="post">
      <h3>Ofertas que merecen la pena</h3>
      <p>Suscríbete y recibe chollos cerca de ti.</p>
      <div class="newsletter__row">
        <input type="email" name="email" placeholder="tu@email.com" required>
        <button class="btn btn--primary" type="submit">Suscribirme</button>
      </div>
      <small class="muted">Al suscribirte aceptas nuestra política de privacidad.</small>
    </form>
  </section>
</main>

<?php include __DIR__ . "/../../backend/php/includes/footer.inc.php"; ?>

<!-- JS al final del body -->
<script src="../js/home.js"></script>
</body>

</html>