document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".add-to-cart-btn").forEach(btn => {
    btn.addEventListener("click", function() {
      let productId = this.dataset.id;
      let productName = this.dataset.name;
      let productPrice = parseFloat(this.dataset.price);

      // ✅ Check if user is logged in
      fetch("includes/check_login.php")
        .then(res => res.json())
        .then(data => {
          if (!data.success) {
            alert("⚠️ Please login before adding to cart!");
            // Optionally open login modal
            let modal = new bootstrap.Modal(document.getElementById("userLoginModal"));
            modal.show();
            return;
          }

          // ✅ If logged in → Add to localStorage cart
          let cart = JSON.parse(localStorage.getItem("cart") || "[]");
          cart.push({ id: productId, name: productName, price: productPrice });
          localStorage.setItem("cart", JSON.stringify(cart));

          alert("✅ Added to Cart!");
        });
    });
  });
});

function addToCart(productId, name, price) {
    // Check if user is logged in
    fetch("check_login.php")
        .then(res => res.json())
        .then(data => {
            if (!data.loggedIn) {
                // If not logged in → redirect to login page
                alert("Please login to add items to your cart.");
                window.location.href = "login.php";
            } else {
                // User is logged in → add to cart via AJAX
                fetch("add_to_cart.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: "product_id=" + productId + "&quantity=1"
                })
                .then(res => res.text())
                .then(msg => {
                    alert(msg); // show success/failure message
                });
            }
        });
}
