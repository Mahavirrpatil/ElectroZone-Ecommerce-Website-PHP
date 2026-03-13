<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: index.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Dashboard - ElectroZone</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
  <h2 class="mb-4">Welcome, <?= htmlspecialchars($_SESSION['user_name']); ?> 👋</h2>

  <div class="list-group">
    <a href="products.php" class="list-group-item list-group-item-action">Browse Products</a>
    <a href="cart.php" class="list-group-item list-group-item-action">My Cart</a>
    <a href="orders.php" class="list-group-item list-group-item-action ">Order History</a>
    <a href="user/logout.php" class="list-group-item list-group-item-action text-danger">Logout</a>
  </div>
</body>
</html>
