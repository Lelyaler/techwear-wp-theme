(function () {
  const cfg = window.TechwearStoreConfig || { restUrl: '/wp-json/techwear/v1', nonce: '' };
  const grid = document.getElementById('tw-product-grid');
  const searchInput = document.getElementById('tw-search');
  const sortSelect = document.getElementById('tw-sort');
  const filterBtns = document.querySelectorAll('.tw-filter-btn');
  const drawer = document.getElementById('tw-cart-drawer');
  const cartOpen = document.getElementById('tw-cart-open');
  const cartClose = document.getElementById('tw-cart-close');
  const cartCount = document.getElementById('tw-cart-count');
  const cartItemsEl = document.getElementById('tw-cart-items');
  const cartTotalEl = document.getElementById('tw-cart-total');
  const checkoutForm = document.getElementById('tw-checkout-form');
  const checkoutStatus = document.getElementById('tw-checkout-status');

  let activeCategory = 'ALL';
  let cart = [];
  try {
    cart = JSON.parse(localStorage.getItem('tw_wp_cart') || '[]');
  } catch (e) {
    cart = [];
  }

  function escapeHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function saveCart() {
    localStorage.setItem('tw_wp_cart', JSON.stringify(cart));
    renderCart();
  }

  function renderCart() {
    const count = cart.reduce((sum, item) => sum + item.qty, 0);
    const total = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
    if (cartCount) cartCount.textContent = String(count);
    if (cartTotalEl) cartTotalEl.textContent = '$' + total;
    if (!cartItemsEl) return;

    if (!cart.length) {
      cartItemsEl.innerHTML = '<p style="color:#87909c">Loadout is empty.</p>';
      return;
    }

    cartItemsEl.innerHTML = cart
      .map(
        (item, idx) => `
      <div class="tw-cart-row">
        <div>
          <strong>${escapeHtml(item.name)}</strong><br />
          <small style="color:#87909c">${escapeHtml(item.size)} × ${item.qty}</small>
        </div>
        <div>
          <span>$${item.price * item.qty}</span>
          <button type="button" data-remove="${idx}" style="margin-left:8px;background:none;border:none;color:#ff2a85;cursor:pointer">✕</button>
        </div>
      </div>`
      )
      .join('');
  }

  async function fetchProducts() {
    if (!grid) return;
    const params = new URLSearchParams({
      category: activeCategory,
      q: searchInput ? searchInput.value.trim() : '',
      sort: sortSelect ? sortSelect.value : 'default',
    });

    const res = await fetch(`${cfg.restUrl}/products?${params.toString()}`);
    if (!res.ok) return;
    const data = await res.json();
    const products = data.products || [];

    if (!products.length) {
      grid.innerHTML = '<p style="color:#87909c">No gear matched your filter.</p>';
      return;
    }

    grid.innerHTML = products
      .map(
        (item) => `
      <article class="tw-card" data-product-id="${item.id}">
        ${item.image ? `<div class="tw-card__media"><img class="tw-card__img" src="${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}" loading="lazy" /></div>` : ''}
        <div class="tw-card__meta">
          <span class="tw-card__badge">${escapeHtml(item.badge || item.category)}</span>
          <span class="tw-card__material">${escapeHtml(item.material || '')}</span>
        </div>
        <h2 class="tw-card__title">${escapeHtml(item.name)}</h2>
        <p class="tw-card__desc">${escapeHtml(item.description || '')}</p>
        <ul class="tw-card__specs">${(item.specs || []).map((s) => `<li>${escapeHtml(s)}</li>`).join('')}</ul>
        <div class="tw-card__footer">
          <strong class="tw-card__price">$${item.price}</strong>
          <button type="button" class="tw-btn tw-btn--add"
            data-add-id="${item.id}"
            data-add-name="${escapeHtml(item.name)}"
            data-add-price="${item.price}"
            data-add-size="${escapeHtml((item.sizes && item.sizes[0]) || 'ONE-SIZE')}">
            + Add to Loadout
          </button>
        </div>
      </article>`
      )
      .join('');
  }

  filterBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      filterBtns.forEach((b) => b.classList.remove('is-active'));
      btn.classList.add('is-active');
      activeCategory = btn.dataset.category || 'ALL';
      fetchProducts();
    });
  });

  if (searchInput) {
    let timer;
    searchInput.addEventListener('input', () => {
      clearTimeout(timer);
      timer = setTimeout(fetchProducts, 250);
    });
  }
  if (sortSelect) sortSelect.addEventListener('change', fetchProducts);

  document.addEventListener('click', (e) => {
    const addBtn = e.target.closest('[data-add-id]');
    if (addBtn) {
      const id = Number(addBtn.dataset.addId);
      const name = addBtn.dataset.addName || '';
      const price = Number(addBtn.dataset.addPrice || 0);
      const size = addBtn.dataset.addSize || 'ONE-SIZE';
      const existing = cart.find((c) => c.id === id && c.size === size);
      if (existing) existing.qty += 1;
      else cart.push({ id, name, price, size, qty: 1 });
      saveCart();
      if (drawer) drawer.classList.add('is-open');
      return;
    }

    const remBtn = e.target.closest('[data-remove]');
    if (remBtn) {
      cart.splice(Number(remBtn.dataset.remove), 1);
      saveCart();
    }
  });

  if (cartOpen && drawer) cartOpen.addEventListener('click', () => drawer.classList.add('is-open'));
  if (cartClose && drawer) cartClose.addEventListener('click', () => drawer.classList.remove('is-open'));

  if (checkoutForm) {
    checkoutForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (!cart.length) return;
      const fd = new FormData(checkoutForm);
      if (checkoutStatus) checkoutStatus.textContent = 'Transmitting order...';

      const res = await fetch(`${cfg.restUrl}/orders`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-WP-Nonce': cfg.nonce || '',
        },
        body: JSON.stringify({
          customer_name: fd.get('customer_name'),
          customer_email: fd.get('customer_email'),
          items: cart,
        }),
      });

      const data = await res.json();
      if (res.ok) {
        cart = [];
        saveCart();
        checkoutForm.reset();
        if (checkoutStatus) checkoutStatus.textContent = `Order #${data.order_id} confirmed ($${data.total}).`;
      } else {
        if (checkoutStatus) checkoutStatus.textContent = data.message || 'Order error.';
      }
    });
  }

  renderCart();
})();
