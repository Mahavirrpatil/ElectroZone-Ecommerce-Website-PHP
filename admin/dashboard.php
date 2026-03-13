<?php
include '../includes/config.php';
include '../includes/functions.php';
redirectIfNotAdmin();

// Fetch data
$products = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
$users = $conn->query("SELECT id, name, email, created_at FROM users ORDER BY created_at DESC");
$orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link href="../css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
  <h2>Admin Dashboard</h2>

  <?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">✅ Product deleted successfully.</div>
  <?php elseif (isset($_GET['error'])): ?>
    <div class="alert alert-danger">❌ Failed to delete product.</div>
  <?php endif; ?>

  <div class="mb-3">
    <a href="reviews.php" class="btn btn-outline-secondary">Manage Reviews</a>
    <a href="add_product.php" class="btn btn-success">Add Product</a>
    <a href="logout.php" class="btn btn-outline-secondary">Logout</a>
  </div>

  <!-- Products Section -->
  <h3 class="mt-4">Products Management</h3>
  <table class="table table-striped">
    <thead>
      <tr>
        <th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Image</th><th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while($p = $products->fetch_assoc()): ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td><?= htmlspecialchars($p['name']) ?></td>
          <td><?= htmlspecialchars($p['category']) ?></td>
          <td>₹<?= $p['price'] ?></td>
          <td><img src="uploads/<?= $p['image'] ?>" width="60"></td>
          <td>
            <a href="delete_product.php?id=<?= $p['id'] ?>" 
               class="btn btn-danger btn-sm" 
               onclick="return confirm('Are you sure to delete this product?')">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <!-- Users Section -->
  <h3 class="mt-5">Users Management</h3>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Created At</th>
      </tr>
    </thead>
    <tbody>
      <?php while($u = $users->fetch_assoc()): ?>
        <tr>
          <td><?= $u['id'] ?></td>
          <td><?= htmlspecialchars($u['name']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td><?= $u['created_at'] ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <!-- Orders Section -->
  <h3 class="mt-5">Orders Management</h3>
  <table class="table table-hover">
    <thead>
      <tr>
        <th>Order ID</th><th>User ID</th><th>Total Amount</th><th>Created At</th>
      </tr>
    </thead>
    <tbody>
      <?php while($o = $orders->fetch_assoc()): ?>
        <tr>
          <td><?= $o['id'] ?></td>
          <td><?= $o['user_id'] ?></td>
          <td>₹<?= $o['total_amount'] ?></td>
          <td><?= $o['created_at'] ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

</body>
</html>
