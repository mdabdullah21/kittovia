/**
 * Kittovia Core UI Interactions
 * Mobile navigation, accordions, search modal, swatches, quantity steppers
 */

(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    // Mobile Menu Toggle
    const menuToggle = document.getElementById('kt-mobile-menu-toggle');
    const mobileMenu = document.getElementById('kt-mobile-nav');

    if (menuToggle && mobileMenu) {
      menuToggle.addEventListener('click', function () {
        const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
        menuToggle.setAttribute('aria-expanded', !isExpanded);
        mobileMenu.classList.toggle('kt-active');
        document.body.classList.toggle('kt-menu-open');
      });
    }

    // Search Modal Toggle
    const searchTrigger = document.querySelector('.kt-search-trigger');
    const searchModal = document.getElementById('kt-search-modal');
    const searchClose = document.querySelector('.kt-close-search');
    const searchInput = document.querySelector('.kt-search-field');

    if (searchTrigger && searchModal) {
      searchTrigger.addEventListener('click', function (e) {
        e.preventDefault();
        searchModal.classList.add('kt-active');
        if (searchInput) setTimeout(() => searchInput.focus(), 100);
      });

      if (searchClose) {
        searchClose.addEventListener('click', function () {
          searchModal.classList.remove('kt-active');
        });
      }

      searchModal.addEventListener('click', function (e) {
        if (e.target === searchModal) searchModal.classList.remove('kt-active');
      });

      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && searchModal.classList.contains('kt-active')) {
          searchModal.classList.remove('kt-active');
        }
      });
    }

    // Accordions (Product details, Shipping, FAQ)
    const accordionTriggers = document.querySelectorAll('.kt-accordion-header');
    accordionTriggers.forEach(header => {
      header.addEventListener('click', function () {
        const item = header.closest('.kt-accordion-item');
        const content = item.querySelector('.kt-accordion-content');
        const isExpanded = header.getAttribute('aria-expanded') === 'true';

        // Toggle current
        header.setAttribute('aria-expanded', !isExpanded);
        item.classList.toggle('kt-open');

        if (!isExpanded) {
          content.style.maxHeight = content.scrollHeight + 'px';
        } else {
          content.style.maxHeight = null;
        }
      });
    });

    // Quantity Stepper (+ / -)
    document.addEventListener('click', function (e) {
      const stepBtn = e.target.closest('.kt-qty-btn');
      if (!stepBtn) return;

      const stepper = stepBtn.closest('.kt-quantity-stepper');
      if (!stepper) return;

      const input = stepper.querySelector('input[type="number"]');
      if (!input) return;

      let currentVal = parseInt(input.value, 10) || 1;
      const min = parseInt(input.min, 10) || 1;
      const max = parseInt(input.max, 10) || 999;

      if (stepBtn.classList.contains('kt-qty-plus')) {
        if (currentVal < max) input.value = currentVal + 1;
      } else if (stepBtn.classList.contains('kt-qty-minus')) {
        if (currentVal > min) input.value = currentVal - 1;
      }

      // Trigger change event for listeners
      input.dispatchEvent(new Event('change', { bubbles: true }));
    });

    // Swatches (Color selection on product cards or single product)
    document.addEventListener('click', function (e) {
      const swatch = e.target.closest('.kt-swatch');
      if (!swatch) return;

      const parent = swatch.closest('.kt-swatches-group');
      if (!parent) return;

      parent.querySelectorAll('.kt-swatch').forEach(s => s.classList.remove('kt-active'));
      swatch.classList.add('kt-active');

      const colorName = swatch.dataset.color;
      const targetLabel = parent.querySelector('.kt-selected-color-label');
      if (targetLabel && colorName) {
        targetLabel.textContent = colorName;
      }
    });

    // Reviews Horizontal Scroll Controls (if present)
    const reviewsRow = document.querySelector('.kt-reviews-snap-row');
    const scrollPrev = document.querySelector('.kt-scroll-prev');
    const scrollNext = document.querySelector('.kt-scroll-next');

    if (reviewsRow && scrollPrev && scrollNext) {
      scrollPrev.addEventListener('click', function () {
        reviewsRow.scrollBy({ left: -320, behavior: 'smooth' });
      });
      scrollNext.addEventListener('click', function () {
        reviewsRow.scrollBy({ left: 320, behavior: 'smooth' });
      });
    }
  });
})();
