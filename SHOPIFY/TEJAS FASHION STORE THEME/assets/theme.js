/*
  Theme JS
  Handles: variant selection + dynamic price, quantity selector,
  AJAX add-to-cart, sticky mobile add-to-cart bar, sort-form auto submit,
  lazy-load fallback for older browsers.
*/
(function () {
  'use strict';

  /* -----------------------------------------------------------
     Collection sort - auto-submit on change
  ----------------------------------------------------------- */
  var sortSelect = document.querySelector('[data-sort-select]');
  if (sortSelect) {
    sortSelect.addEventListener('change', function () {
      this.form.submit();
    });
  }

  /* -----------------------------------------------------------
     Quantity selectors (works for every instance on the page,
     including multiple rows on the cart page)
  ----------------------------------------------------------- */
  document.querySelectorAll('[data-quantity-selector]').forEach(function (wrapper) {
    var input = wrapper.querySelector('[data-quantity-input]');
    var decrease = wrapper.querySelector('[data-quantity-decrease]');
    var increase = wrapper.querySelector('[data-quantity-increase]');
    var min = parseInt(input.getAttribute('min') || '1', 10);

    decrease.addEventListener('click', function () {
      var value = Math.max(min, parseInt(input.value || '1', 10) - 1);
      input.value = value;
      input.dispatchEvent(new Event('change', { bubbles: true }));
    });

    increase.addEventListener('click', function () {
      var value = parseInt(input.value || '1', 10) + 1;
      input.value = value;
      input.dispatchEvent(new Event('change', { bubbles: true }));
    });
  });

  /* -----------------------------------------------------------
     Cart page: update quantities via AJAX without a full submit
  ----------------------------------------------------------- */
  var cartForm = document.querySelector('.cart__form');
  if (cartForm) {
    cartForm.querySelectorAll('[data-quantity-input]').forEach(function (input) {
      input.addEventListener('change', function () {
        var line = this.getAttribute('data-line');
        var quantity = parseInt(this.value || '0', 10);
        fetch('/cart/change.js', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ line: line, quantity: quantity })
        })
          .then(function (res) { return res.json(); })
          .then(function () { window.location.reload(); })
          .catch(function (err) { console.error('Cart update failed', err); });
      });
    });
  }

  /* -----------------------------------------------------------
     Product form: variant selection + dynamic price update
  ----------------------------------------------------------- */
  var productSection = document.querySelector('[data-product-json]');
  if (productSection) {
    var productData = JSON.parse(productSection.getAttribute('data-product-json'));
    var form = productSection.querySelector('[data-product-form]');
    var variantIdInput = productSection.querySelector('[data-variant-id-input]');
    var addToCartButton = productSection.querySelector('[data-add-to-cart-button]');
    var buttonPriceEl = productSection.querySelector('[data-button-price]');
    var stickyBar = productSection.querySelector('[data-sticky-atc]');
    var stickyPriceEl = productSection.querySelector('[data-sticky-price]');
    var stickyButton = productSection.querySelector('[data-sticky-add-to-cart-button]');

    function money(cents) {
      return (cents / 100).toLocaleString(undefined, { style: 'currency', currency: (window.Shopify && Shopify.currency && Shopify.currency.active) || 'USD' });
    }

    function getSelectedOptions() {
      var selected = [];
      productSection.querySelectorAll('fieldset[data-option-index]').forEach(function (fieldset) {
        var checked = fieldset.querySelector('[data-option-value]:checked');
        selected.push(checked ? checked.value : null);
      });
      return selected;
    }

    function findMatchingVariant(options) {
      return productData.variants.find(function (variant) {
        return variant.options.every(function (opt, i) { return opt === options[i]; });
      });
    }

    function updateUI(variant) {
      if (!variant) return;
      variantIdInput.value = variant.id;

      var priceWrapper = productSection.querySelector('[data-price-wrapper]');
      if (priceWrapper) {
        var onSale = variant.compare_at_price && variant.compare_at_price > variant.price;
        priceWrapper.classList.toggle('price--on-sale', onSale);
        priceWrapper.innerHTML = onSale
          ? '<span class="badge badge--sale">Sale</span>' +
            '<s class="price__compare-at">' + money(variant.compare_at_price) + '</s>' +
            '<span class="price__sale">' + money(variant.price) + '</span>'
          : '<span class="price__regular">' + money(variant.price) + '</span>';
      }

      if (buttonPriceEl) buttonPriceEl.textContent = money(variant.price);
      if (stickyPriceEl) stickyPriceEl.textContent = money(variant.price);

      var available = variant.available;
      [addToCartButton, stickyButton].forEach(function (btn) {
        if (!btn) return;
        btn.disabled = !available;
        btn.textContent = available ? 'Add to cart' : 'Sold out';
      });
    }

    productSection.querySelectorAll('[data-option-value]').forEach(function (input) {
      input.addEventListener('change', function () {
        var variant = findMatchingVariant(getSelectedOptions());
        updateUI(variant);
      });
    });

    /* AJAX add to cart */
    function ajaxAddToCart(e) {
      e.preventDefault();
      var formData = new FormData(form);
      fetch('/cart/add.js', {
        method: 'POST',
        headers: { Accept: 'application/json' },
        body: formData
      })
        .then(function (res) { return res.json(); })
        .then(function () {
          document.dispatchEvent(new CustomEvent('cart:updated'));
        })
        .catch(function (err) { console.error('Add to cart failed', err); });
    }

    if (form) form.addEventListener('submit', ajaxAddToCart);
    if (stickyButton) {
      stickyButton.addEventListener('click', function () {
        var formData = new FormData(form);
        fetch('/cart/add.js', { method: 'POST', headers: { Accept: 'application/json' }, body: formData })
          .then(function (res) { return res.json(); })
          .then(function () { document.dispatchEvent(new CustomEvent('cart:updated')); });
      });
    }

    /* Sticky add-to-cart bar visibility (mobile) - toggles once main ATC scrolls out of view */
    if (stickyBar && addToCartButton) {
      stickyBar.hidden = false;
      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          stickyBar.classList.toggle('is-visible', !entry.isIntersecting);
        });
      }, { threshold: 0 });
      observer.observe(addToCartButton);
    }
  }

  /* -----------------------------------------------------------
     Native lazy-loading fallback (older Safari/older browsers)
  ----------------------------------------------------------- */
  if (!('loading' in HTMLImageElement.prototype)) {
    var script = document.createElement('script');
    script.src = 'https://cdnjs.cloudflare.com/ajax/libs/lazysizes/5.3.2/lazysizes.min.js';
    document.body.appendChild(script);
  }
})();
