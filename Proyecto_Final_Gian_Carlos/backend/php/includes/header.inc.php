<?php
// /partials/header.php
if (!isset($pageTitle)) {
  $pageTitle = 'REUSEIT';
}
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="/frontend/css/navbar.css">
  <link rel="stylesheet" href="/frontend/css/navbar_gest.css">
  <link rel="stylesheet" href="/frontend/css/footer.css">
  <link rel="stylesheet" href="/frontend/css/index.css">
  <link rel="stylesheet" href="/frontend/css/producto.css">
  <link rel="stylesheet" href="/frontend/css/inicio_sesion.css">
  <link rel="stylesheet" href="/frontend/css/registro.css">
  <link rel="stylesheet" href="/frontend/css/home.css">
</head>

<body>