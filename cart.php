<?php
session_start();
require_once("includes/config.php");

// Ensure cart array exists
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// Add item
if (isset($_GET['action']) && $_GET['action'] === "add" && isset($_GET['id'])) {
  $id = (int)$_GET['id'];
  $res = $conn->query("SELECT id, name, price FROM products WHERE id=$id LIMIT 1");
  if ($res && $res->num_rows === 1) {
    $p = $res->fetch_assoc();
    // If same product exists, increase quantity
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
      if ((int)$item['id'] === $id) {
        $item['qty'] += 1;
        $found = true;
        break;
      }
    }
    if (!$found) {
      $_SESSION['cart'][] = ["id"=>$p['id'], "name"=>$p['name'], "price"=>$p['price'], "qty"=>1];
    }
  }
  header("Location: cart.php");
  exit;
}

// Remove one line item
if (isset($_GET['action']) && $_GET['action']==="remove" && isset($_GET['id'])) {
  $rid = (int)$_GET['id'];
  foreach ($_SESSION['cart'] as $k=>$item) {
    if ((int)$item['id'] === $rid) {
      unset($_SESSION['cart'][$k]);
      break;
    }
  }
  $_SESSION['cart'] = array_values($_SESSION['cart']);
  header("Location: cart.php");
  exit;
}

// Clear cart
if (isset($_GET['action']) && $_GET['action']==="clear") {
  $_SESSION['cart'] = [];
  header("Location: cart.php");
  exit;
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $c) $total += ($c['price'] * $c['qty']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Cart - ElectroZone</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
  <h2 class="mb-4">Your Cart</h2>

  <?php if (empty($_SESSION['cart'])): ?>
    <div class="alert alert-info">Your cart is empty.</div>
    <a href="products.php" class="btn btn-primary">Browse Products</a>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Product</th>
            <th style="width:120px">Qty</th>
            <th style="width:140px">Price</th>
            <th style="width:140px">Subtotal</th>
            <th style="width:110px"></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($_SESSION['cart'] as $c): ?>
            <tr>
              <td><?= htmlspecialchars($c['name']) ?></td>
              <td><?= (int)$c['qty'] ?></td>
              <td>₹<?= number_format($c['price'], 2) ?></td>
              <td>₹<?= number_format($c['price'] * $c['qty'], 2) ?></td>
              <td>
                <a class="btn btn-sm btn-outline-danger" href="cart.php?action=remove&id=<?= (int)$c['id'] ?>">Remove</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr>
            <th colspan="3" class="text-end">Total:</th>
            <th>₹<?= number_format($total, 2) ?></th>
            <th></th>
          </tr>
        </tfoot>
      </table>
    </div>

    <div class="d-flex gap-2">
      <a href="products.php" class="btn btn-secondary">Continue Shopping</a>
      <a href="cart.php?action=clear" class="btn btn-danger">Clear Cart</a>
      <a href="checkout.php" class="btn btn-success ">Checkout</a>
    </div>
  <?php endif; ?>
</body>
</html>
