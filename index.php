<?php
require_once __DIR__ . '/funciones.php';
$productos = obtenerProductos($mysqli);
$itemsEnCarrito = array_sum(getCart());
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>NEW PC STORE | Catálogo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-premium sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-uppercase" href="index.php">NEW PC STORE</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navx">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navx">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link active" href="index.php">Productos</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">Acerca de</a></li>
      </ul>
      <form class="d-none d-lg-flex me-3" role="search">
        <input class="form-control navbar-search" type="search" placeholder="Buscar...">
      </form>
      <a class="btn btn-accent btn-carrito" href="carrito.php">
        <span class="badge text-bg-dark me-2"><?php echo (int)$itemsEnCarrito; ?></span>
        Carrito
      </a>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="py-5 hero-premium" style="background: linear-gradient(135deg,#1a1a2e 0%,#16213e 100%);">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-7 text-white">
        <h1 class="hero-title mb-3">Potencia tu mundo con tecnología de punta</h1>
        <p class="hero-subtitle">Laptops, smartphones y periféricos seleccionados para el máximo rendimiento.</p>
        <a href="#catalogo" class="btn btn-accent mt-2">Ver catálogo</a>
      </div>
      <div class="col-lg-5">
        <div class="card hero-card rounded-lg">
          <div class="card-body">
            <h5 class="mb-2">Ofertas de temporada</h5>
            <p class="mb-3 text-muted">Encuentra precios especiales en marcas top.</p>
            <a href="#catalogo" class="btn btn-primary">Explorar</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CATÁLOGO -->
<main id="catalogo" class="container py-5">
  <h2 class="mb-4 text-center">Tecnología destacada</h2>

  <?php if (empty($productos)): ?>
    <div class="alert alert-info">No hay productos. Verifica la base <code>newpcstore_db</code> y la tabla <code>productos</code>.</div>
  <?php else: ?>
    <div class="grid">
      <?php foreach ($productos as $p): ?>
        <div class="card product-card">
          <div class="product-image-container">
            <span class="badge bg-accent badge-overlay">Nuevo</span>
            <img src="<?php echo asset_url($p['imagen']); ?>" alt="<?php echo htmlspecialchars($p['nombre']); ?>">
          </div>
          <div class="card-body">
            <h5 class="card-title"><?php echo htmlspecialchars($p['nombre']); ?></h5>
            <p class="text-muted"><?php echo htmlspecialchars($p['descripcion']); ?></p>
            <p class="fw-bold text-danger fs-5">S/ <?php echo number_format((float)$p['precio'], 2); ?></p>
            <form action="carrito.php?action=add&id=<?php echo (int)$p['id']; ?>" method="post" class="d-flex gap-2">
              <input type="number" name="qty" class="form-control" min="1" value="1" required>
              <button type="submit" class="btn btn-accent">Agregar</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>

<!-- FOOTER -->
<footer class="text-white py-4 mt-5">
  <div class="container text-center">
    <h6 class="mb-1">NEW PC STORE</h6>
    <small>© <?php echo date('Y'); ?> — Tienda de tecnología en PHP + MySQL + Bootstrap</small>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
