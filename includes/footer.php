<!-- footer.php -->
<footer class="bg-dark text-light pt-5">
  <div class="container">
    <div class="row">
      <!-- About -->
      <div class="col-md-4 mb-4">
        <h5 class="text-uppercase">About ElectroZone</h5>
        <p>ElectroZone is your one-stop shop for all things electronics – smartphones, laptops, headsets, and more. Quality products, fast delivery, and great deals!</p>
      </div>

      <!-- Quick Links -->
      <div class="col-md-2 mb-4">
        <h5 class="text-uppercase">Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="index.php" class="text-light text-decoration-none">Home</a></li>
          <li><a href="products.php" class="text-light text-decoration-none">Products</a></li>
          <li><a href="contact.php" class="text-light text-decoration-none">Contact</a></li>
          <li><a href="admin/login.php" class="text-light text-decoration-none">Admin Login</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div class="col-md-3 mb-4">
        <h5 class="text-uppercase">Contact Us</h5>
        <p><i class="bi bi-envelope-fill"></i> support@electrozone.com</p>
        <p><i class="bi bi-telephone-fill"></i> +91-9876543210</p>
        <p><i class="bi bi-geo-alt-fill"></i> Pune, Maharashtra, India</p>
      </div>

      <!-- Newsletter -->
      <div class="col-md-3 mb-4">
        <h5 class="text-uppercase">Subscribe to Newsletter</h5>
        <form action="#">
          <div class="input-group mb-3">
            <input type="email" class="form-control" placeholder="Your Email" required>
            <button class="btn btn-primary" type="submit">Subscribe</button>
          </div>
        </form>

        <!-- Social Media Icons -->
        <div class="d-flex gap-3">
          <a href="#" class="text-light fs-4"><i class="bi bi-facebook"></i></a>
          <a href="#" class="text-light fs-4"><i class="bi bi-twitter"></i></a>
          <a href="#" class="text-light fs-4"><i class="bi bi-instagram"></i></a>
          <a href="#" class="text-light fs-4"><i class="bi bi-youtube"></i></a>
        </div>
      </div>
    </div>

    <!-- Bottom -->
    <div class="text-center py-3 border-top mt-4">
      <small>&copy; <?php echo date('Y'); ?> ElectroZone. All rights reserved.</small>
    </div>
  </div>

  <!-- Scroll-to-top -->
  <button onclick="scrollToTop()" class="btn btn-primary position-fixed bottom-0 end-0 m-4 rounded-circle" style="z-index: 999;">
    <i class="bi bi-arrow-up"></i>
  </button>
</footer>

<script>
  function scrollToTop() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }
</script>
