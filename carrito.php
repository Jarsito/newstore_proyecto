<?php
require_once __DIR__ . '/funciones.php';

$action = $_GET['action'] ?? null;

if ($action === 'add' && isset($_GET['id'])) {
  addToCart((int)$_GET['id'], (int)($_POST['qty'] ?? 1));
  header("Location: carrito.php");
  exit;
}
if ($action === 'update' && isset($_POST['id'], $_POST['qty'])) {
  updateCart((int)$_POST['id'], (int)$_POST['qty']);
  header("Location: carrito.php");
  exit;
}
if ($action === 'remove' && isset($_GET['id'])) {
  removeFromCart((int)$_GET['id']);
  header("Location: carrito.php");
  exit;
}
if ($action === 'empty') {
  emptyCart();
  header("Location: carrito.php");
  exit;
}

$cart = getCart();
$itemsEnCarrito = array_sum($cart);
$total = calcularTotal($mysqli);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Carrito | NEW PC STORE</title>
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
        <li class="nav-item"><a class="nav-link" href="about.php">Acerca de</a></li>
      </ul>
      <a class="btn btn-accent btn-carrito" href="carrito.php">
        <span class="badge text-bg-dark me-2"><?php echo (int)$itemsEnCarrito; ?></span>
        Carrito
      </a>
    </div>
  </div>
</nav>

<main class="container py-5">
  <h2 class="mb-4 text-center">Tu Carrito</h2>

  <?php if (empty($cart)): ?>
    <div class="alert alert-info">Tu carrito está vacío.</div>
    <a href="index.php" class="btn btn-primary">Ir a comprar</a>
  <?php else: ?>
    <div class="row g-4">
      <!-- Lista -->
      <div class="col-lg-8">
        <div class="list-group rounded-lg">
          <?php foreach ($cart as $id => $qty): ?>
            <?php $p = obtenerProductoPorId($mysqli, (int)$id); if (!$p) continue; $sub = ((float)$p['precio'])*(int)$qty; ?>
            <div class="list-group-item cart-item d-flex align-items-center gap-3">
              <div class="cart-item-image">
                <img src="<?php echo asset_url($p['imagen']); ?>" alt="">
              </div>
              <div class="flex-grow-1">
                <h6 class="mb-1"><?php echo htmlspecialchars($p['nombre']); ?></h6>
                <small class="text-muted"><?php echo htmlspecialchars($p['descripcion']); ?></small>
              </div>
              <div class="text-end">
                <div class="mb-1 fw-500">S/ <?php echo number_format((float)$p['precio'], 2); ?></div>
                <form action="carrito.php?action=update" method="post" class="d-flex align-items-center gap-2">
                  <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
                  <input type="number" name="qty" class="form-control cart-qty" min="0" value="<?php echo (int)$qty; ?>" style="width:90px">
                  <button class="btn btn-outline-secondary btn-sm" type="submit">Actualizar</button>
                </form>
                <div class="mt-2"><a class="link text-danger" href="carrito.php?action=remove&id=<?php echo (int)$id; ?>">Eliminar</a></div>
              </div>
              <div class="ms-3 text-end fw-bold" style="width:140px">S/ <?php echo number_format($sub, 2); ?></div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="d-flex justify-content-between mt-3">
          <a href="carrito.php?action=empty" class="btn btn-outline-danger">Vaciar carrito</a>
          <a href="finalizar.php" class="btn btn-primary">Finalizar compra</a>
        </div>
      </div>

      <!-- Resumen -->
      <div class="col-lg-4">
        <div class="order-summary-sticky">
          <div class="card order-summary-card">
            <div class="card-body">
              <h5 class="card-title mb-3">Resumen</h5>
              <div class="d-flex justify-content-between">
                <span>Artículos</span>
                <strong><?php echo (int)$itemsEnCarrito; ?></strong>
              </div>
              <hr>
              <div class="d-flex justify-content-between fs-5">
                <span>Total</span>
                <strong>S/ <?php echo number_format($total, 2); ?></strong>
              </div>
              <a href="finalizar.php" class="btn btn-accent w-100 mt-3">Ir a pagar</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>
</main>

<footer class="text-white py-4 mt-5">
  <div class="container text-center">
    <h6 class="mb-1">NEW PC STORE</h6>
    <small>© <?php echo date('Y'); ?> — Carrito con sesiones en PHP + MySQL</small>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
