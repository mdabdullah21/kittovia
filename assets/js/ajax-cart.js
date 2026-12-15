/**
 * Kittovia Live Cart Drawer & AJAX Add to Cart
 * Vanilla JS, Zero dependencies, High performance
 */

(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    const drawer = document.getElementById('kt-cart-drawer');
    const overlay = document.getElementById('kt-cart-overlay');
    const openBtns = document.querySelectorAll('.kt-cart-trigger');
    const closeBtns = document.querySelectorAll('.kt-close-cart');
    const cartCountBadges = document.querySelectorAll('.kt-cart-count');
    const drawerBody = document.getElementById('kt-cart-drawer-body');

    function openCart() {
      if (!drawer || !overlay) return;
      drawer.classList.add('kt-active');
      overlay.classList.add('kt-active');
      document.body.classList.add('kt-cart-open');
      drawer.setAttribute('aria-hidden', 'false');
    }

    function closeCart() {
      if (!drawer || !overlay) return;
      drawer.classList.remove('kt-active');
      overlay.classList.remove('kt-active');
      document.body.classList.remove('kt-cart-open');
      drawer.setAttribute('aria-hidden', 'true');
    }

    // Toggle events
    openBtns.forEach(btn => {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        openCart();
      });
    });

    closeBtns.forEach(btn => {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        closeCart();
      });
    });

    if (overlay) {
      overlay.addEventListener('click', closeCart);
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeCart();
    });

    // AJAX Add to Cart
    document.addEventListener('click', function (e) {
      const btn = e.target.closest('.kt-add-to-cart-ajax');
      if (!btn) return;

      e.preventDefault();
      const productId = btn.dataset.productId;
      const title = btn.dataset.title || '';
      const price = btn.dataset.price || '';
      const image = btn.dataset.image || '';

      const originalHtml = btn.innerHTML;
      btn.disabled = true;
      btn.classList.add('kt-loading');

      const formData = new FormData();
      formData.append('action', 'kittovia_add_to_cart');
      formData.append('product_id', productId);
      formData.append('title', title);
      formData.append('price', price);
      formData.append('image', image);
      formData.append('qty', 1);
      formData.append('nonce', window.kittoviaData ? window.kittoviaData.nonce : '');

      fetch(window.kittoviaData ? window.kittoviaData.ajaxUrl : '/wp-admin/admin-ajax.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
      })
      .then(res => res.json())
      .then(data => {
        btn.disabled = false;
        btn.classList.remove('kt-loading');

        if (data.success) {
          // Visual feedback
          btn.classList.add('kt-success');
          btn.innerHTML = `<span class="kt-check-icon">✓</span>`;
          setTimeout(() => {
            btn.classList.remove('kt-success');
            btn.innerHTML = originalHtml;
          }, 1400);

          // Update header badges
          cartCountBadges.forEach(badge => {
            badge.textContent = data.data.count;
            badge.classList.remove('kt-badge-bump');
            void badge.offsetWidth;
            badge.classList.add('kt-badge-bump');
          });

          // Update drawer body
          if (drawerBody && data.data.cart_html) {
            drawerBody.innerHTML = data.data.cart_html;
            // Re-bind any close cart buttons inside new html
            drawerBody.querySelectorAll('.kt-close-cart').forEach(b => b.addEventListener('click', closeCart));
          }

          // Open drawer to delight user
          openCart();
        }
      })
      .catch(err => {
        btn.disabled = false;
        btn.classList.remove('kt-loading');
        console.error('Error adding to cart:', err);
      });
    });
  });
})();
