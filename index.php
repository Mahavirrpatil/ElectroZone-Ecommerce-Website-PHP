<?php
session_start();
require_once("includes/config.php");

// Fetch 6 latest products for "Trending"
$products = $conn->query("SELECT id, name, category, price, image FROM products ORDER BY created_at DESC LIMIT 6");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>ElectroZone - Electronics Hub</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Icons (optional) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    .product-img { height: 240px; object-fit: cover; }
    .hero-video { height: 500px; object-fit: cover; }
    .navbar-brand img { height: 40px; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="images/logo.png" alt="ElectroZone Logo" class="me-2">
      <span class="fw-bold text-white">ElectroZone</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div id="nav" class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" target=blank href="products.php">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="cart.php"><i class="bi bi-cart4"></i> Cart</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        <?php if(isset($_SESSION['user_id'])): ?>
          <li class="nav-item"><a class="nav-link" href="dashboard.php">Hi, <?= htmlspecialchars($_SESSION['user_name']); ?></a></li>
          <li class="nav-item"><a class="nav-link" href="user/logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#userLoginModal">User Login</a></li>
        
          <li class="nav-item"><a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#adminLoginModal">Admin Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero -->
<section class="position-relative">
  <video autoplay muted loop class="w-100 hero-video">
    <source src="media/tech.mp4" type="video/mp4">
  </video>
  <div class="position-absolute top-50 start-50 translate-middle text-center text-white">
    <h1 class="display-3 fw-bold">Welcome to ElectroZone</h1>
    <p class="lead">Your One-Stop Shop for All Electronics</p>
    <a href="products.php" class="btn btn-lg btn-warning">Explore Now</a>
  </div>
</section>

<!-- Categories -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4">Shop by Category</h2>
    <div class="row text-center">
      <div class="col-md-4 mb-4">
        <div class="card">
          <img src="images/categories/smartphones.jpg" class="card-img-top" alt="Smartphones">
          <div class="card-body">
            <h5 class="card-title">Smartphones</h5>
            <a href="products.php?category=Mobile" class="btn btn-outline-primary">View All</a>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card">
          <img src="images/categories/laptops.jpg" class="card-img-top" alt="Laptops">
          <div class="card-body">
            <h5 class="card-title">Laptops</h5>
            <a href="products.php?category=Laptop" class="btn btn-outline-primary">View All</a>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card">
          <img src="images/categories/accessories.jpg" class="card-img-top" alt="Accessories">
          <div class="card-body">
            <h5 class="card-title">Accessories</h5>
            <a href="products.php?category=accessories" class="btn btn-outline-primary">View All</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Trending Products -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="mb-4 text-center">🔥 Trending Products</h2>
    <div class="row">
      <?php while ($p = $products->fetch_assoc()): ?>
        <div class="col-md-4 mb-4">
          <div class="card h-100 shadow-sm">
            <img src="admin/uploads/<?= htmlspecialchars($p['image']); ?>" class="card-img-top product-img" alt="<?= htmlspecialchars($p['name']); ?>">
            <div class="card-body text-center">
              <h5 class="card-title"><?= htmlspecialchars($p['name']); ?></h5>
              <p class="text-muted"><?= htmlspecialchars($p['category']); ?></p>
              <p class="fw-bold text-success">₹<?= $p['price']; ?></p>
              <button type="button"
                      class="btn btn-primary add-to-cart-btn"
                      data-id="<?= $p['id']; ?>">
                🛒 Add to Cart
              </button>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>

<!-- Simple Testimonials (optional from your DB) -->
<?php
$tq = @$conn->query("SELECT name, comment FROM testimonials WHERE status='approved' ORDER BY created_at DESC LIMIT 3");
if ($tq && $tq->num_rows): ?>
<section class="py-5 bg-light">
  <div class="container text-center">
    <h2 class="mb-4">What Our Customers Say</h2>
    <div class="row">
      <?php while($row = $tq->fetch_assoc()): ?>
        <div class="col-md-4">
          <div class="p-4 shadow-sm bg-white rounded">
            <p>“<?= htmlspecialchars($row['comment']) ?>”</p>
            <h6 class="mt-3">— <?= htmlspecialchars($row['name']) ?></h6>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>
<div class="text-center mb-4">
  <?php if(isset($_SESSION['user_id'])): ?>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addReviewModal">
      + Add Your Review
    </button>
  <?php else: ?>
    <p><a href="#" data-bs-toggle="modal" data-bs-target="#userLoginModal">Login</a> to add a review</p>
  <?php endif; ?>
</div>
<!--tsti-->
<?php
$reviews = $conn->query("SELECT r.comment, u.name 
                          FROM testimonials r 
                          JOIN users u ON r.user_id = u.id 
                          WHERE r.status = 'approved'
                          ORDER BY r.created_at DESC LIMIT 5");

if ($reviews && $reviews->num_rows > 0) {
    while ($rev = $reviews->fetch_assoc()) {
?>
  <div class="card mb-3">
    <div class="card-body">
      <p>"<?= htmlspecialchars($rev['comment']) ?>"</p>
      <small>- <?= htmlspecialchars($rev['name']) ?></small>
    </div>
  </div>
<?php
    }
} else {
    echo "<p class='text-center text-muted'>No reviews yet.</p>";
}
?>


<?php endif; ?>
<!-- Footer -->
<footer class="py-4 bg-dark text-white">
  <div class="container">
    <div class="row">
      <!-- About Section -->
       <div class="col-md-2 mb-4">
        <h5 class="text-uppercase">Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="index.php" class="text-light text-decoration-none">Home</a></li>
          <li><a href="products.php" class="text-light text-decoration-none">Products</a></li>
          <li><a href="contact.php" class="text-light text-decoration-none">Contact</a></li>
          <li><a href="admin/login.php" class="text-light text-decoration-none">Admin Login</a></li>
            <li><a href="cart.php" class="text-light text-decoration-none">Cart</a></li>
        </ul>
      </div>
      <div class="col-md-6 mb-3">
        <h6>About</h6>
        <p class="mb-1">
          Our mission at ElectroZone is simple — to power your life with innovation.  
          From cutting-edge gadgets to everyday essentials, we deliver electronics you can trust.
        </p>
        <p class="mb-0">
          Developed by <strong>Mahavir Ravindra Patil</strong> 
        </p>
      </div>
      

      <!-- Copyright -->
      <div class="col-md-6 text-md-end text-center">
        <small>&copy; <?= date('Y'); ?> ElectroZone. All rights reserved.</small>
      </div>
      
    </div>
  </div>
</footer>

<!--admin login-->
<div class="modal fade" id="adminLoginModal" tabindex="-1" aria-labelledby="adminLoginLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="admin/login.php" method="POST" class="modal-content"  target="_blank">
      <div class="modal-header">
        <h5 class="modal-title">Admin Login</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="text" name="username" class="form-control mb-3" placeholder="Admin Username" required>
        <input type="password" name="password" class="form-control" placeholder="Password" required>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Login</button>
      </div>
    </form>
  </div>
</div>
<!-- Login Modal -->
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
        <p class="mt-3 text-center">
          New user?
          <a href="#" id="openSignup">Create an account</a>
        </p>
      </div>
      <div class="modal-footer"><button type="submit" class="btn btn-primary">Login</button></div>
    </form>
  </div>
</div>

<!-- Signup Modal -->
<div class="modal fade" id="userSignupModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="signupForm" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Create New Account</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>
        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
        <input type="password" name="password" class="form-control" placeholder="Password" required>
      </div>
      <div class="modal-footer"><button type="submit" class="btn btn-success">Sign Up</button></div>
    </form>
  </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Open signup from login modal
document.getElementById('openSignup').addEventListener('click', function(e){
  e.preventDefault();
  const loginModal = bootstrap.Modal.getInstance(document.getElementById('userLoginModal'));
  if (loginModal) loginModal.hide();
  new bootstrap.Modal(document.getElementById('userSignupModal')).show();
});

// Handle login
document.getElementById("loginForm").addEventListener("submit", function(e){
  e.preventDefault();
  fetch("user/login.php", { method: "POST", body: new FormData(this) })
    .then(res => res.json())
    .then(data => {
      alert(data.message);
      if (data.success) location.reload();
    })
    .catch(() => alert("Login failed. Try again."));
});

// Handle signup
document.getElementById("signupForm").addEventListener("submit", function(e){
  e.preventDefault();
  fetch("user/register.php", { method: "POST", body: new FormData(this) })
    .then(res => res.json())
    .then(data => {
      alert(data.message);
      if (data.success) location.reload();
    })
    .catch(() => alert("Signup failed. Try again."));
});

// Add to Cart requires login
document.querySelectorAll(".add-to-cart-btn").forEach(btn => {
  btn.addEventListener("click", function(){
    const id = this.dataset.id;
    fetch("includes/check_login.php")
      .then(res => res.json())
      .then(data => {
        if (!data.loggedIn) {
          new bootstrap.Modal(document.getElementById('userLoginModal')).show();
          return;
        }
        // Logged-in → add via GET to session cart
        window.location.href = "cart.php?action=add&id=" + encodeURIComponent(id);
      })
      .catch(() => alert("Error checking login. Please try again."));
  });
});

</script>
<!-- Add Review Modal -->
<div class="modal fade" id="addReviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="reviewForm" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Your Review</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <textarea name="comment" class="form-control mb-3" rows="4" placeholder="Write your review..." required></textarea>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Submit Review</button>
      </div>
    </form>
  </div>
</div>
<!-- Add Review Modal -->
<div class="modal fade" id="addReviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="reviewForm" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Your Review</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <textarea name="comment" class="form-control mb-3" rows="4" placeholder="Write your review..." required></textarea>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Submit Review</button>
      </div>
    </form>
  </div>
</div>

<!-- ✅ Write script before closing body -->
<script>
document.getElementById("reviewForm").addEventListener("submit", function(e){
  e.preventDefault();
  fetch("user/add_review.php", { method: "POST", body: new FormData(this) })
    .then(res => res.json())
    .then(data => {
      alert(data.message);
      if (data.success) {
        location.reload(); // reload to show review after admin approval
      }
    })
    .catch(() => alert("Failed to submit review. Try again."));
});
</script>

</body>
</html>
