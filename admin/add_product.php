<?php
include '../includes/config.php';
include '../includes/functions.php';
redirectIfNotAdmin();

$msg = '';

if (isset($_POST['add'])) {
  $name = $_POST['name'];
  $category = $_POST['category'];
  $price = $_POST['price'];
  $img = $_FILES['image'];

  // Ensure uploads directory exists
  $uploadDir = "../uploads/";
  if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
  }

  $target = $uploadDir . basename($img['name']);

  if (move_uploaded_file($img['tmp_name'], $target)) {
    $stmt = $conn->prepare("INSERT INTO products (name, category, price, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $name, $category, $price, $img['name']);
    $stmt->execute();
    $msg = "✅ Product added successfully.";
    
header("Location: dashboard.php");
exit;
  } else {
    $msg = "❌ Failed to upload image.";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Product</title>
  <link href="../css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
  <h2 class="mb-4">Add New Product</h2>

  <?php if (!empty($msg)): ?>
    <div class="alert alert-info"><?= $msg ?></div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    <input name="name" class="form-control mb-2" placeholder="Product Name" required>
    <input name="category" class="form-control mb-2" placeholder="Category" required>
    <input name="price" type="number" step="0.01" class="form-control mb-2" placeholder="Price" required>
    <input name="image" type="file" accept="image/*" class="form-control mb-3" required>
    <button name="add" class="btn btn-primary">Add Product</button>
  </form>
</body>
</html>
