<?php
session_start();
require_once("includes/config.php");

// ✅ Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    die("Cart is empty.");
}

$userId = (int) $_SESSION['user_id'];
$totalAmount = 0;

// ✅ Calculate total
foreach ($_SESSION['cart'] as $c) {
    $totalAmount += $c['price'] * $c['qty'];
}

// ✅ Begin transaction
$conn->begin_transaction();

try {
    // ✅ Insert into orders table
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, created_at) VALUES (?, ?, NOW())");
    $stmt->bind_param("id", $userId, $totalAmount);
    $stmt->execute();
    $orderId = $stmt->insert_id;
    $stmt->close();

                $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach ($_SESSION['cart'] as $c) {
                $stmt->bind_param("iiid", $orderId, $c['id'], $c['qty'], $c['price']);
                $stmt->execute();
            }

    

    // ✅ Commit transaction
    $conn->commit();

    // ✅ Clear cart
    unset($_SESSION['cart']);

    // Redirect to orders page
    header("Location: orders.php?success=1");
    exit;

} catch (Exception $e) {
    // ❌ Rollback if error
    $conn->rollback();
    die("Error placing orders: " . $e->getMessage());
}
?>
