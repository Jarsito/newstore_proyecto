<?php
require_once __DIR__ . '/conexion.php';
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

/**
 * Convierte rutas tipo "img/Teclado Mecánico Logitech G Pro.jpg"
 * en URL seguras: segmenta por "/" y rawurlencode cada parte.
 */
function asset_url(string $path): string {
  $parts = explode('/', $path);
  $parts = array_map('rawurlencode', $parts);
  return implode('/', $parts);
}

// ===================== Productos =====================
function obtenerProductos(mysqli $db): array {
  $res = $db->query("SELECT id, nombre, descripcion, precio, imagen FROM productos ORDER BY id ASC");
  $out = [];
  if ($res) { while ($r = $res->fetch_assoc()) $out[] = $r; $res->free(); }
  return $out;
}

function obtenerProductoPorId(mysqli $db, int $id): ?array {
  $stmt = $db->prepare("SELECT id, nombre, descripcion, precio, imagen FROM productos WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $res = $stmt->get_result();
  $row = $res->fetch_assoc();
  $stmt->close();
  return $row ?: null;
}

// ===================== Carrito (sesión) =====================
function getCart(): array {
  if (!isset($_SESSION['cart'])) $_SESSION['cart'] = []; // id => qty
  return $_SESSION['cart'];
}

function addToCart(int $id, int $qty = 1): void {
  $qty = max(1, $qty);
  $cart = getCart();
  $cart[$id] = ($cart[$id] ?? 0) + $qty;
  $_SESSION['cart'] = $cart;
}

function updateCart(int $id, int $qty): void {
  $cart = getCart();
  if ($qty <= 0) unset($cart[$id]);
  else $cart[$id] = $qty;
  $_SESSION['cart'] = $cart;
}

function removeFromCart(int $id): void {
  $cart = getCart();
  unset($cart[$id]);
  $_SESSION['cart'] = $cart;
}

function emptyCart(): void {
  $_SESSION['cart'] = [];
}

function calcularTotal(mysqli $db): float {
  $cart = getCart();
  $total = 0.0;
  foreach ($cart as $id => $qty) {
    $p = obtenerProductoPorId($db, (int)$id);
    if ($p) $total += ((float)$p['precio']) * (int)$qty;
  }
  return $total;
}
