<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
  echo "Your cart is empty.";
  exit();
}

$total = 0;
foreach ($cart as $item) {
  $total += $item['price'] * $item['qty'];
}

// Insert order
$conn->begin_transaction();
$stmt = $conn->prepare("INSERT INTO orders (user_id, total) VALUES (?, ?)");
$stmt->bind_param("id", $_SESSION['user_id'], $total);
$stmt->execute();
$order_id = $stmt->insert_id;

// Insert order items
$stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
foreach ($cart as $item) {
  $stmt_item->bind_param("iiid", $order_id, $item['id'], $item['qty'], $item['price']);
  $stmt_item->execute();
}
$conn->commit();

unset($_SESSION['cart']);
echo "Order placed successfully!";
?>
