<?php
require_once __DIR__ . '/funciones.php';
$itemsEnCarrito = array_sum(getCart());
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Acerca de | NEW PC STORE</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="footer-stick">

<nav class="navbar navbar-expand-lg navbar-dark navbar-premium sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-uppercase" href="index.php">NEW PC STORE</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navx">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navx">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Productos</a></li>
        <li class="nav-item"><a class="nav-link active" href="about.php">Acerca de</a></li>
      </ul>
      <a class="btn btn-accent btn-carrito" href="carrito.php">
        <span class="badge text-bg-dark me-2"><?php echo (int)$itemsEnCarrito; ?></span>
        Carrito
      </a>
    </div>
  </div>
</nav>

<main class="container py-5">
  <h2 class="mb-4 text-center">Sobre NEW PC STORE</h2>

  <div class="row g-4">
    <div class="col-lg-7">
      <p>Somos una tienda de tecnología enfocada en laptops, smartphones y periféricos de alto rendimiento. Ofrecemos una experiencia de compra moderna, rápida y segura.</p>
      <ul>
        <li>Catálogo actualizado con imágenes.</li>
        <li>Carrito de compras con modificación de cantidades.</li>
        <li>Sesiones en PHP + MySQL.</li>
        <li>Diseño premium con Bootstrap 5 y CSS personalizado.</li>
      </ul>
    </div>
    <div class="col-lg-5">
      <div class="card rounded-lg">
        <div class="card-body">
          <h5 class="card-title">Contacto</h5>
          <p class="mb-2"><strong>Email:</strong> soporte@newpcstore.test</p>
          <p class="mb-2"><strong>Teléfono:</strong> +51 999 999 999</p>
          <p class="mb-0"><strong>Ubicación:</strong> Lima, Perú</p>
        </div>
      </div>
    </div>
  </div>
</main>

<footer class="text-white py-4 mt-5">
  <div class="container text-center">
    <h6 class="mb-1">NEW PC STORE</h6>
    <small>© <?php echo date('Y'); ?> — PHP + MySQL + Bootstrap</small>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
