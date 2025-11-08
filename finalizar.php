<?php
require_once __DIR__ . '/funciones.php';

// Variables
$mensaje = null;
$error = null;
$itemsEnCarrito = array_sum(getCart());
$total = calcularTotal($mysqli);
$cart = getCart();

// Si el formulario fue enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['realizar_pedido'])) {
    $nombre = trim($_POST['nombre']);
    $apellidos = trim($_POST['apellidos']);
    $pais = trim($_POST['pais']);
    $direccion = trim($_POST['direccion']);
    $ciudad = trim($_POST['ciudad']);
    $provincia = trim($_POST['provincia']);
    $codigo_postal = trim($_POST['codigo_postal']);
    $telefono = trim($_POST['telefono']);
    $correo = trim($_POST['correo']);
    $notas = trim($_POST['notas']);
    $metodo_pago = trim($_POST['metodo_pago']);

    if ($nombre && $apellidos && $pais && $direccion && $ciudad && $provincia && $codigo_postal && $correo && !empty($cart)) {
        // Insertar pedido
        $stmt = $mysqli->prepare("INSERT INTO pedidos (nombre, apellidos, pais, direccion, ciudad, provincia, codigo_postal, telefono, correo, notas, metodo_pago) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssssss", $nombre, $apellidos, $pais, $direccion, $ciudad, $provincia, $codigo_postal, $telefono, $correo, $notas, $metodo_pago);
        $stmt->execute();
        $pedido_id = $stmt->insert_id;
        $stmt->close();

        // Insertar detalles del pedido
        foreach ($cart as $id_producto => $cantidad) {
            $producto = obtenerProductoPorId($mysqli, (int)$id_producto);
            if ($producto) {
                $precio_unitario = $producto['precio'];
                $stmt_detalle = $mysqli->prepare("INSERT INTO detalle_pedido (pedido_id, producto_id, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
                $stmt_detalle->bind_param("iiid", $pedido_id, $id_producto, $cantidad, $precio_unitario);
                $stmt_detalle->execute();
                $stmt_detalle->close();
            }
        }

        // Vaciar carrito
        emptyCart();
        $mensaje = "✅ ¡Compra registrada con éxito! Gracias por tu pedido, $nombre.";
    } else {
        $error = "Por favor, completa todos los campos obligatorios y asegúrate de tener productos en el carrito.";
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Finalizar compra | NEW PC STORE</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="footer-stick">

<!-- NAVBAR -->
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
  <h2 class="mb-4 text-center">Finalizar compra</h2>

  <?php if ($mensaje): ?>
    <div class="alert alert-success rounded-lg text-center"><?php echo htmlspecialchars($mensaje); ?></div>
    <div class="text-center">
      <a class="btn btn-accent" href="index.php">Volver a la tienda</a>
    </div>
  <?php elseif ($error): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
  <?php else: ?>
    <?php if (empty($cart)): ?>
      <div class="alert alert-info">Tu carrito está vacío. <a href="index.php" class="alert-link">Ir a comprar</a>.</div>
    <?php else: ?>
    <div class="row g-4">
      <!-- FORMULARIO DE FACTURACIÓN -->
      <div class="col-lg-8">
        <div class="card checkout-card">
          <div class="card-header"><strong>Detalles de facturación</strong></div>
          <div class="card-body">
            <form method="post" class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Nombre*</label>
                <input type="text" name="nombre" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Apellidos*</label>
                <input type="text" name="apellidos" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">País / Región*</label>
                <input type="text" name="pais" class="form-control" value="Perú" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Provincia*</label>
                <input type="text" name="provincia" class="form-control" required>
              </div>
              <div class="col-12">
                <label class="form-label">Dirección*</label>
                <input type="text" name="direccion" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Ciudad*</label>
                <input type="text" name="ciudad" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Código Postal*</label>
                <input type="text" name="codigo_postal" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Teléfono</label>
                <input type="text" name="telefono" class="form-control">
              </div>
              <div class="col-md-6">
                <label class="form-label">Correo electrónico*</label>
                <input type="email" name="correo" class="form-control" required>
              </div>
              <div class="col-12">
                <label class="form-label">Notas del pedido</label>
                <textarea name="notas" rows="2" class="form-control" placeholder="Notas u observaciones adicionales..."></textarea>
              </div>
          </div>
        </div>
      </div>

      <!-- RESUMEN DEL PEDIDO -->
      <div class="col-lg-4">
        <div class="card order-summary-card">
          <div class="card-body">
            <h5 class="card-title mb-3">Tu pedido</h5>
            <ul class="list-group mb-3">
              <?php foreach ($cart as $id => $qty): ?>
                <?php $p = obtenerProductoPorId($mysqli, (int)$id); if (!$p) continue; ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  <div>
                    <?php echo htmlspecialchars($p['nombre']); ?>
                    <small class="text-muted d-block">x<?php echo $qty; ?></small>
                  </div>
                  <span>S/ <?php echo number_format($p['precio'] * $qty, 2); ?></span>
                </li>
              <?php endforeach; ?>
            </ul>

            <div class="d-flex justify-content-between mb-3">
              <strong>Total</strong>
              <strong>S/ <?php echo number_format($total, 2); ?></strong>
            </div>

            <div class="mb-3">
              <label class="form-label d-block mb-2">Método de pago</label>
              <div class="form-check mb-2">
                <input class="form-check-input" type="radio" name="metodo_pago" id="banco" value="Transferencia bancaria" checked>
                <label class="form-check-label" for="banco">
                  Transferencia bancaria directa
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="metodo_pago" id="reembolso" value="Contra reembolso">
                <label class="form-check-label" for="reembolso">
                  Contra reembolso
                </label>
              </div>
            </div>

            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" id="terminos" required>
              <label class="form-check-label" for="terminos">
                Acepto los términos y condiciones
              </label>
            </div>

            <button type="submit" name="realizar_pedido" class="btn btn-accent w-100">REALIZAR PEDIDO</button>
            </form>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>
  <?php endif; ?>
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
