<?php
session_start();
require_once("includes/config.php");

$q     = $_GET['q'] ?? '';
$cat   = $_GET['category'] ?? '';
$order = $_GET['sort'] ?? '';

$where = "WHERE 1=1";
if ($q !== '')   $where .= " AND name LIKE '%" . $conn->real_escape_string($q) . "%'";
if ($cat !== '') $where .= " AND category = '" . $conn->real_escape_string($cat) . "'";
$order_by = $order === 'low' ? 'price ASC' : ($order === 'high' ? 'price DESC' : 'created_at DESC');

$sql = "SELECT id, name, category, price, image FROM products $where ORDER BY $order_by";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Products - ElectroZone</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>.product-img{height:220px;object-fit:cover;}</style>
</head>
<body class="container py-5">
  <h2 class="mb-4">Products</h2>

  <form class="row g-3 mb-4" method="GET">
    <div class="col-md-4">
      <input name="q" class="form-control" placeholder="Search..." value="<?= htmlspecialchars($q) ?>">
    </div>
    <div class="col-md-3">
      <select name="category" class="form-select">
        <option value="">All Categories</option>
        <option value="Mobile"  <?= $cat=='Mobile'?'selected':'' ?>>Mobile</option>
        <option value="Laptop"  <?= $cat=='Laptop'?'selected':'' ?>>Laptop</option>
        <option value="accessories" <?= $cat=='accessories'?'selected':'' ?>>Accessories</option>
      </select>
    </div>
    <div class="col-md-3">
      <select name="sort" class="form-select">
        <option value="">Sort by</option>
        <option value="low"  <?= $order=='low'?'selected':'' ?>>Price – Low to High</option>
        <option value="high" <?= $order=='high'?'selected':'' ?>>Price – High to Low</option>
      </select>
    </div>
    <div class="col-md-2">
      <button class="btn btn-primary w-100">Filter</button>
    </div>
  </form>

  <div class="row">
    <?php while ($p = $result->fetch_assoc()): ?>
      <div class="col-md-4 mb-4">
        <div class="card h-100">
          <img src="admin/uploads/<?= htmlspecialchars($p['image']) ?>" class="card-img-top product-img" alt="<?= htmlspecialchars($p['name']) ?>">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
            <p class="card-text text-muted"><?= htmlspecialchars($p['category']) ?></p>
            <p class="fw-bold">₹<?= $p['price'] ?></p>
            <button type="button"
                    class="btn btn-success add-to-cart-btn"
                    data-id="<?= $p['id'] ?>">
              🛒 Add to Cart
            </button>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

  <!-- Login Modal (re-used) -->
  <div class="modal fade" id="userLoginModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form id="loginForm" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">User Login</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
          <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-primary">Login</button></div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  // Login submit
  document.getElementById("loginForm").addEventListener("submit", function(e){
    e.preventDefault();
    fetch("user/login.php",{method:"POST", body:new FormData(this)})
      .then(r=>r.json())
      .then(d=>{ alert(d.message); if(d.success) location.reload(); });
  });

  // Add to cart -> requires login
  document.querySelectorAll(".add-to-cart-btn").forEach(btn=>{
    btn.addEventListener("click", function(){
      const id=this.dataset.id;
      fetch("includes/check_login.php")
        .then(r=>r.json())
        .then(d=>{
          if(!d.loggedIn){
            new bootstrap.Modal(document.getElementById('userLoginModal')).show();
            return;
          }
          window.location.href="cart.php?action=add&id="+encodeURIComponent(id);
        })
        .catch(()=>alert("Error. Please try again."));
    });
  });
  </script>
</body>
</html>
