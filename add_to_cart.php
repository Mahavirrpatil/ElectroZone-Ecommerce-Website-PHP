<?php
// add_to_cart.php (in project root)
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/includes/config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Please login first"]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
    exit;
}

$user_id    = (int)$_SESSION['user_id'];
$product_id = (int)($_POST['product_id'] ?? 0);
$quantity   = (int)($_POST['quantity'] ?? 1);
if ($product_id <= 0 || $quantity <= 0) {
    echo json_encode(["success" => false, "message" => "Invalid product/quantity"]);
    exit;
}

// ensure product exists (optional but good)
$chkP = $conn->prepare("SELECT id FROM products WHERE id=?");
$chkP->bind_param("i", $product_id);
$chkP->execute();
$exists = $chkP->get_result()->num_rows === 1;
$chkP->close();
if (!$exists) {
    echo json_encode(["success" => false, "message" => "Product not found"]);
    exit;
}

// if row exists, update; else insert
$chk = $conn->prepare("SELECT quantity FROM cart WHERE user_id=? AND product_id=?");
$chk->bind_param("ii", $user_id, $product_id);
$chk->execute();
$r = $chk->get_result();
$chk->close();

if ($r->num_rows > 0) {
    $upd = $conn->prepare("UPDATE cart SET quantity = quantity + ? WHERE user_id=? AND product_id=?");
    $upd->bind_param("iii", $quantity, $user_id, $product_id);
    $upd->execute();
    $upd->close();
    echo json_encode(["success" => true, "message" => "Quantity updated in cart"]);
} else {
    $ins = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?,?,?)");
    $ins->bind_param("iii", $user_id, $product_id, $quantity);
    $ins->execute();
    $ins->close();
    echo json_encode(["success" => true, "message" => "Item added to cart"]);
}
