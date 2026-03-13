window.onload = () => {
  const links = document.querySelectorAll('nav .nav-link[href="cart.php"], nav .nav-link[href="cart.html"]');
  const countSpan = document.createElement('span');
  links.forEach(link => {
    const span = document.createElement('span');
    span.id = 'cart-count';
    span.className = 'ms-1 badge bg-light text-dark';
    link.appendChild(span);
    const update = () => {
      const count = JSON.parse(localStorage.getItem('cart') || '[]').length;
      span.innerText = count;
    };
    update();
    setInterval(update, 500);
  });
};
