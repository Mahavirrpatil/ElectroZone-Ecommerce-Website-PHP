<!-- index.html -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ElectroZone - Electronics Hub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
  <style>
    .video-bg {
      position: relative;
      overflow: hidden;
      height: 100vh;
    }
    .video-bg video {
      width: 100%;
      height: 100%;
      object-fit: cover;
      position: absolute;
      top: 0;
      left: 0;
      z-index: -1;
    }
    .hero-content {
      position: relative;
      z-index: 1;
      color: white;
      text-align: center;
      top: 50%;
      transform: translateY(-50%);
    }
    .category-img {
      cursor: pointer;
      transition: transform 0.3s ease;
    }
    .category-img:hover {
      transform: scale(1.05);
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
      <a class="navbar-brand" href="index.php">ElectroZone</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>
          <li class="nav-item"><a class="nav-link" href="cart.php"><i class="bi bi-cart4"></i> Cart</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section with Background Video -->
  <div class="video-bg">
    <video autoplay muted loop>
      <source src="media/tech.mp4" type="video/mp4">
    </video>
    <div class="hero-content">
      <h1 class="display-3">Welcome to ElectroZone</h1>
      <p class="lead">Your One-Stop Shop for All Electronics</p>
      <a href="products.php" class="btn btn-lg btn-warning">Explore Products</a>
    </div>
  </div>

  <!-- Categories Section -->
  <section class="py-5 bg-white">
    <div class="container text-center">
      <h2 class="mb-4">Shop by Category</h2>
      <div class="row">
        <div class="col-md-4 mb-4">
          <a href="products.php?category=smartphone">
            <img src="images/categories/smartphones.jpg" class="img-fluid category-img rounded" alt="Smartphones" />
            <h4 class="mt-2">Smartphones</h4>
          </a>
        </div>
        <div class="col-md-4 mb-4">
          <a href="products.php?category=laptop">
            <img src="images/categories/laptops.jpg" class="img-fluid category-img rounded" alt="Laptops" />
            <h4 class="mt-2">Laptops</h4>
          </a>
        </div>
        <div class="col-md-4 mb-4">
          <a href="products.php?category=accessories">
            <img src="images/categories/accessories.jpg" class="img-fluid category-img rounded" alt="Accessories" />
            <h4 class="mt-2">Accessories</h4>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
   
  <footer class="bg-dark text-white text-center py-3">
    <div class="container">
      &copy; 2025 ElectroZone. All rights reserved.
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
