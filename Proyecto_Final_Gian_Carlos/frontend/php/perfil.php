<?php
// frontend/php/perfil/perfil.php

// INCLUDES (ruta correcta desde /frontend/php/perfil/)
include __DIR__ . "/../../backend/php/includes/header.inc.php";
include __DIR__ . "/../../backend/php/includes/nav_gest.inc.php";

/**
 * Perfil de PRUEBA (sin DB).
 */
$user = [
    "id" => 1,
    "nombre" => "María López",
    "alias" => "@mlops",
    "ubicacion" => "Madrid, España",
    "since" => "2023",
    "val" => 4.8,
    "ventas" => 27,
    "seguidores" => 132
];

// Iniciales para el avatar de texto
$iniciales = implode("", array_map(static function ($p) {
    return mb_strtoupper(mb_substr($p, 0, 1)); }, preg_split('/\s+/', $user["nombre"])));

$anuncios = [
    ["id" => 101, "titulo" => "iPhone 13 128GB", "precio" => "489 €"],
    ["id" => 102, "titulo" => "Monitor 27'' 144Hz", "precio" => "180 €"],
    ["id" => 103, "titulo" => "Silla gaming", "precio" => "95 €"],
    ["id" => 104, "titulo" => "Teclado mecánico", "precio" => "40 €"],
];
?>
<main id="ru-profile" class="ru-profile">
    <!-- Banner superior -->
    <section class="ru-cover" aria-hidden="true">
        <div class="ru-cover-grad"></div>
    </section>

    <!-- Cabecera del perfil -->
    <section class="ru-header">
        <div class="ru-header-left">
            <div class="ru-avatar" aria-label="Avatar de <?= htmlspecialchars($user['nombre']) ?>">
                <div class="ru-avatar-initials" aria-hidden="true"><?= htmlspecialchars($iniciales) ?></div>
                <button class="ru-btn ru-ghost ru-edit-photo" id="ru-edit-photo" type="button">Cambiar foto</button>
                <input type="file" id="ru-photo-input" accept="image/*" hidden>
            </div>

            <div class="ru-id">
                <h1 class="ru-h1"><?= htmlspecialchars($user['nombre']) ?></h1>
                <div class="ru-alias">
                    <?= htmlspecialchars($user['alias']) ?> · <span class="ru-dot"></span> Desde
                    <?= htmlspecialchars($user['since']) ?>
                </div>
                <div class="ru-meta">
                    <span class="ru-pill" title="Valoración media">★ <?= number_format($user['val'], 1) ?></span>
                    <span class="ru-pill"><?= (int) $user['ventas'] ?> ventas</span>
                    <span class="ru-pill"><?= (int) $user['seguidores'] ?> seguidores</span>
                    <span class="ru-place">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M12 21s-6-4.35-6-10a6 6 0 1 1 12 0c0 5.65-6 10-6 10Z" />
                            <circle cx="12" cy="11" r="2" />
                        </svg>
                        <?= htmlspecialchars($user['ubicacion']) ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="ru-header-right">
            <button class="ru-btn ru-primary" id="ru-btn-seguir" data-following="0">Seguir</button>
            <button class="ru-btn ru-ghost" id="ru-btn-editar">Editar perfil</button>
        </div>
    </section>

    <!-- Stats -->
    <section class="ru-stats">
        <div class="ru-stat">
            <span class="ru-stat-n"><?= (int) $user['ventas'] ?></span>
            <span class="ru-stat-l">Ventas</span>
        </div>
        <div class="ru-stat">
            <span class="ru-stat-n"><?= (int) $user['seguidores'] ?></span>
            <span class="ru-stat-l">Seguidores</span>
        </div>
        <div class="ru-stat">
            <span class="ru-stat-n"><?= number_format($user['val'], 1) ?></span>
            <span class="ru-stat-l">Valoración</span>
        </div>
    </section>

    <!-- Listado de productos (sin imágenes) -->
    <section class="ru-section">
        <header class="ru-sec-head">
            <h2 class="ru-h2">Artículos en venta</h2>
            <a class="ru-link" href="producto/producto.php">Ver todo</a>
        </header>

        <div class="ru-grid">
            <?php foreach ($anuncios as $a): ?>
                <a class="ru-card" href="producto/producto.php">
                    <figure class="ru-card-media ratio-4x3">
                        <div class="ru-thumb" aria-hidden="true"></div>
                    </figure>
                    <div class="ru-card-body">
                        <h3 class="ru-card-title"><?= htmlspecialchars($a['titulo']) ?></h3>
                        <div class="ru-price"><?= htmlspecialchars($a['precio']) ?></div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Ajustes rápidos -->
    <section class="ru-section">
        <header class="ru-sec-head">
            <h2 class="ru-h2">Ajustes rápidos</h2>
        </header>

        <div class="ru-quick">
            <div class="ru-quick-item">
                <div>
                    <strong>Ocultar mi ubicación</strong>
                    <p class="ru-sub">Solo se mostrará la ciudad aproximada</p>
                </div>
                <label class="ru-switch">
                    <input type="checkbox" id="ru-tog-ubic">
                    <span></span>
                </label>
            </div>
            <div class="ru-quick-item">
                <div>
                    <strong>Notificaciones push</strong>
                    <p class="ru-sub">Mensajes, ofertas y ventas</p>
                </div>
                <label class="ru-switch">
                    <input type="checkbox" id="ru-tog-push" checked>
                    <span></span>
                </label>
            </div>
        </div>
    </section>

    <!-- Modal editar perfil -->
    <dialog id="ru-modal" class="ru-modal">
        <form method="dialog" class="ru-modal-content" id="ru-edit-form">
            <header class="ru-modal-head">
                <h3 class="ru-h3">Editar perfil</h3>
                <button class="ru-x" type="button" id="ru-close">✕</button>
            </header>

            <div class="ru-field">
                <label class="ru-label" for="ru-nombre">Nombre</label>
                <input class="ru-text" id="ru-nombre" name="nombre" value="<?= htmlspecialchars($user['nombre']) ?>"
                    required maxlength="60">
            </div>

            <div class="ru-field">
                <label class="ru-label" for="ru-alias">Alias</label>
                <input class="ru-text" id="ru-alias" name="alias" value="<?= htmlspecialchars($user['alias']) ?>"
                    required pattern="^@[A-Za-z0-9_\.]{2,30}$">
                <small class="ru-hint">Empieza por @, mínimo 2 caracteres</small>
            </div>

            <div class="ru-field">
                <label class="ru-label" for="ru-ubi">Ubicación</label>
                <input class="ru-text" id="ru-ubi" name="ubicacion" value="<?= htmlspecialchars($user['ubicacion']) ?>"
                    maxlength="80">
            </div>

            <footer class="ru-modal-foot">
                <button class="ru-btn ru-ghost" value="cancel">Cancelar</button>
                <button class="ru-btn ru-primary" id="ru-save" value="save">Guardar</button>
            </footer>
        </form>
    </dialog>
</main>

<?php include __DIR__ . "/../../backend/php/includes/footer.inc.php"; ?>

<link rel="stylesheet" href="/frontend/css/perfil.css">
<script src="/frontend/js/perfil.js"></script>
</body>

</html>