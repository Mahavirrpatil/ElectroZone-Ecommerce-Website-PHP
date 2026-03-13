<?php
session_start();
require_once("includes/config.php");

// ✅ Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = (int) $_SESSION['user_id']; // cast to int for safety

// ✅ Fetch orders securely
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $userId);
$stmt->execute();
$orders = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Orders - ElectroZone</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">

  <h2 class="mb-4">🛍 My Orders</h2>

  <?php if ($orders->num_rows === 0): ?>
    <div class="alert alert-info">You haven’t placed any orders yet.</div>
  <?php else: ?>
    <div class="accordion" id="ordersAccordion">
      <?php while($o = $orders->fetch_assoc()): ?>
        <div class="accordion-item mb-3 shadow-sm">
          <h2 class="accordion-header" id="heading<?= $o['id'] ?>">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#order<?= $o['id'] ?>">
              <strong>Order #<?= $o['id'] ?></strong>  
              <span class="ms-3">Placed on: <?= date("d M Y, h:i A", strtotime($o['created_at'])) ?></span>
              <span class="ms-auto fw-bold text-success">₹<?= number_format($o['total_amount'], 2) ?></span>
            </button>
          </h2>
          <div id="order<?= $o['id'] ?>" class="accordion-collapse collapse" data-bs-parent="#ordersAccordion">
            <div class="accordion-body">
              <table class="table table-bordered table-sm">
                <thead class="table-light">
                  <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  // ✅ Fetch order items
                  $stmtItems = $conn->prepare("
                    SELECT oi.*, p.name 
                    FROM order_items oi 
                    JOIN products p ON oi.product_id = p.id 
                    WHERE oi.order_id = ?
                  ");
                  $stmtItems->bind_param("i", $o['id']);
                  $stmtItems->execute();
                  $items = $stmtItems->get_result();

                  while($it = $items->fetch_assoc()):
                  ?>
                  <tr>
                    <td><?= htmlspecialchars($it['name']) ?></td>
                    <td><?= $it['quantity'] ?></td>
                    <td>₹<?= number_format($it['price'], 2) ?></td>
                    <td>₹<?= number_format($it['price'] * $it['quantity'], 2) ?></td>
                  </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php endif; ?>

  <div class="mt-4">
    <a href="dashboard.php" class="btn btn-secondary">⬅ Back to Dashboard</a>
    <a href="products.php" class="btn btn-primary">🛒 Shop More</a>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
