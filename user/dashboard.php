<?php
session_start();
include '../includes/config.php';

// ✅ Redirect if user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ✅ Fetch user profile
$stmt = $conn->prepare("SELECT name, email, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// ✅ Fetch cart items
$cartQuery = $conn->prepare("SELECT p.id, p.name, p.price, c.quantity 
                             FROM cart c 
                             JOIN products p ON c.product_id = p.id 
                             WHERE c.user_id = ?");
$cartQuery->bind_param("i", $user_id);
$cartQuery->execute();
$cartResult = $cartQuery->get_result();
$cartItems = $cartResult->fetch_all(MYSQLI_ASSOC);
$cartQuery->close();

// ✅ Fetch shopping history (orders)
$orderQuery = $conn->prepare("SELECT o.id, o.total_amount, o.created_at 
                              FROM orders o 
                              WHERE o.user_id = ? 
                              ORDER BY o.created_at DESC");
$orderQuery->bind_param("i", $user_id);
$orderQuery->execute();
$orderResult = $orderQuery->get_result();
$orders = $orderResult->fetch_all(MYSQLI_ASSOC);
$orderQuery->close();

// ✅ Fetch products for shopping
$productQuery = $conn->query("SELECT id, name, price, image FROM products ORDER BY id DESC LIMIT 6");
$products = $productQuery->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">ElectroZone</a>
    <div class="d-flex">
        <a href="../logout.php" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-5">

    <!-- Welcome Section -->
    <div class="mb-4 text-center">
        <h2>Welcome, <?= htmlspecialchars($user['name']); ?> 👋</h2>
        <p class="text-muted">Glad to see you back!</p>
    </div>

    <div class="row g-4">
        <!-- Profile Info -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white"><i class="bi bi-person-circle"></i> Profile Information</div>
                <div class="card-body">
                    <p><strong>Name:</strong> <?= htmlspecialchars($user['name']); ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']); ?></p>
                    <p><strong>Member Since:</strong> <?= date("d M Y", strtotime($user['created_at'])); ?></p>
                </div>
            </div>
        </div>

        <!-- Cart Info -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white"><i class="bi bi-cart4"></i> My Cart</div>
                <div class="card-body">
                    <?php if (count($cartItems) > 0): ?>
                        <ul class="list-group">
                            <?php foreach ($cartItems as $item): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?= htmlspecialchars($item['name']); ?> (x<?= $item['quantity']; ?>)
                                    <span>₹<?= number_format($item['price'] * $item['quantity'], 2); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <a href="checkout.php" class="btn btn-success mt-3 w-100">Proceed to Checkout</a>
                    <?php else: ?>
                        <p>Your cart is empty.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Shopping History -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark"><i class="bi bi-bag-check"></i> Shopping History</div>
                <div class="card-body" style="max-height:250px; overflow-y:auto;">
                    <?php if (count($orders) > 0): ?>
                        <ul class="list-group">
                            <?php foreach ($orders as $order): ?>
                                <li class="list-group-item">
                                    <strong>Order #<?= $order['id']; ?></strong> <br>
                                    ₹<?= number_format($order['total_amount'], 2); ?> <br>
                                    <small><?= date("d M Y H:i", strtotime($order['created_at'])); ?></small>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>No orders yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Section -->
    <div class="mt-5">
        <h3 class="mb-4 text-center">🛒 Shop Latest Products</h3>
        <div class="row g-4">
            <?php foreach ($products as $product): ?>
                <div class="col-md-4">
                    <div class="card shadow-sm h-100">
                        <img src="../uploads/<?= htmlspecialchars($product['image']); ?>" class="card-img-top" style="height:200px; object-fit:cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($product['name']); ?></h5>
                            <p class="card-text fw-bold">₹<?= number_format($product['price'], 2); ?></p>
                            <form method="POST" action="add_to_cart.php" class="mt-auto">
                                <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</div>
</body>
</html>
