<?php $pageTitle = 'Your Cart — SmartHome Store'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-6xl mx-auto px-4 py-10">

  <div class="flex items-center gap-3 mb-8 fade-up">
    <h1 class="font-display font-800 text-3xl">Your Cart</h1>
    <?php $totalItems = array_sum(array_column($cartItems, 'quantity')); ?>
    <?php if ($totalItems > 0): ?>
      <span class="px-3 py-0.5 rounded-full text-sm font-medium btn-primary"><?= $totalItems ?> item<?= $totalItems !== 1 ? 's' : '' ?></span>
    <?php endif; ?>
  </div>

  <?php if (empty($cartItems)): ?>
  <div class="text-center py-24 fade-up">
    <div class="w-24 h-24 rounded-full mx-auto mb-6 flex items-center justify-center" style="background:rgba(0,212,255,.07)">
      <img src="<?= APP_URL ?>/assets/cart.svg" alt="cart" class="w-12 h-12">
    </div>
    <h2 class="font-display font-700 text-2xl mb-2 text-slate-300">Your cart is empty</h2>
    <p class="text-slate-500 mb-8">Looks like you haven't added anything yet.</p>
    <a href="<?= APP_URL ?>/?page=catalog" class="btn-primary px-8 py-3 rounded-xl inline-block font-display font-600">Browse Products</a>
  </div>

  <?php else: ?>
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <div class="lg:col-span-2 space-y-4" id="cart-items-container">
      <?php foreach ($cartItems as $item):
        $p = $productMap[$item['product_id']] ?? null;
        if (!$p) continue;
        $lineTotal = $p['price'] * $item['quantity'];
      ?>
      <div class="cart-item card border rounded-2xl p-4 flex gap-4 items-center fade-up" style="border-color:var(--border)" data-product-id="<?= htmlspecialchars($item['product_id']) ?>">
        <a href="<?= APP_URL ?>/?page=product&id=<?= htmlspecialchars($p['id']) ?>" class="shrink-0">
          <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="w-20 h-20 rounded-xl object-cover bg-[#0a1322]"/>
        </a>

        <div class="flex-1 min-w-0">
          <a href="<?= APP_URL ?>/?page=product&id=<?= htmlspecialchars($p['id']) ?>">
            <h3 class="font-display font-600 text-sm leading-snug mb-1 hover:text-[var(--accent)] transition-colors line-clamp-2">
              <?= htmlspecialchars($p['name']) ?>
            </h3>
          </a>
          <?php if ($p['in_stock']): ?>
            <span class="text-xs text-emerald-400">✓ In Stock</span>
          <?php else: ?>
            <span class="text-xs text-red-400">Out of Stock</span>
          <?php endif; ?>

          <div class="md:hidden mt-1 font-display font-700 text-base line-total-mobile" data-pid="<?= htmlspecialchars($item['product_id']) ?>" style="color:var(--accent)">
            $<?= number_format($lineTotal, 2) ?>
          </div>
        </div>

        <div class="flex items-center border rounded-xl shrink-0" style="border-color:var(--border)">
          <button class="qty-btn w-8 h-9 text-slate-400 hover:text-[var(--accent)] transition-colors font-bold text-base" data-pid="<?= htmlspecialchars($item['product_id']) ?>" data-delta="-1">−</button>
          <input type="number" value="<?= (int)$item['quantity'] ?>" min="1" max="99" class="qty-input w-10 h-9 text-center text-sm border-0 bg-transparent font-medium" data-pid="<?= htmlspecialchars($item['product_id']) ?>"/>
          <button class="qty-btn w-8 h-9 text-slate-400 hover:text-[var(--accent)] transition-colors font-bold text-base" data-pid="<?= htmlspecialchars($item['product_id']) ?>" data-delta="1">+</button>
        </div>

        <div class="hidden md:block font-display font-700 text-base text-right shrink-0 w-24 line-total-desktop" data-pid="<?= htmlspecialchars($item['product_id']) ?>" style="color:var(--accent)">
          $<?= number_format($lineTotal, 2) ?>
        </div>

        <button class="remove-btn shrink-0 p-1.5 text-slate-500 hover:text-red-400 transition-colors rounded-lg hover:bg-red-400/10" data-pid="<?= htmlspecialchars($item['product_id']) ?>" title="Remove">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
        </button>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="fade-up" style="animation-delay:.1s">
      <div class="card border rounded-2xl p-6 sticky top-20" style="border-color:var(--border)">
        <h2 class="font-display font-700 text-lg mb-5">Order Summary</h2>

        <div class="space-y-3 text-sm mb-5">
          <div class="flex justify-between text-slate-400">
            <span>Subtotal</span>
            <span id="summary-subtotal">$<?= number_format($subtotal, 2) ?></span>
          </div>
          <div class="flex justify-between text-slate-400">
            <span>Shipping</span>
            <span id="summary-shipping" class="text-emerald-400"><?= $subtotal >= 99 ? 'FREE' : '$9.99' ?></span>
          </div>
          <div class="border-t pt-3 flex justify-between font-display font-700 text-base" style="border-color:var(--border)">
            <span>Total</span>
            <span style="color:var(--accent)" id="summary-total">
              $<?= number_format($subtotal + ($subtotal >= 99 ? 0 : 9.99), 2) ?>
            </span>
          </div>
        </div>

        <?php if (isset($_SESSION['user_id'])): ?>
          <button id="checkout-btn" class="btn-primary w-full py-3 rounded-xl font-display font-600 flex items-center justify-center gap-2 text-base">
            Order
          </button>
        <?php else: ?>
          <a href="<?= APP_URL ?>/?page=auth&action=login" class="btn-primary w-full py-3 rounded-xl font-display font-600 flex items-center justify-center gap-2 text-base">
            Sign in to Order
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <div id="order-success-modal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm">
    <div class="card p-8 rounded-2xl max-w-sm w-full text-center fade-up mx-4 shadow-2xl border" style="border-color:var(--border)">
      <div class="w-20 h-20 rounded-full bg-emerald-400/20 text-emerald-400 flex items-center justify-center mx-auto mb-5">
        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
      </div>
      <h3 class="text-2xl font-display font-bold mb-2">Order Confirmed!</h3>
      <p class="text-slate-400 mb-8">Thank you for your purchase. Your smart home is about to get smarter.</p>
      <a href="<?= APP_URL ?>/" class="btn-primary block w-full py-3 rounded-xl font-display font-600">Back to Home</a>
    </div>
  </div>

</div>

<script>
const APP_URL_CART = '<?= APP_URL ?>';

document.querySelectorAll('.qty-btn').forEach(btn => {
  btn.addEventListener('click', async () => {
    const pid = btn.dataset.pid;
    const delta = parseInt(btn.dataset.delta);
    const input = document.querySelector(`.qty-input[data-pid="${pid}"]`);
    let newQty = parseInt(input.value) + delta;
    if (newQty < 1) newQty = 1;
    input.value = newQty;
    await updateCartItem(pid, newQty);
  });
});

document.querySelectorAll('.qty-input').forEach(inp => {
  inp.addEventListener('change', async () => {
    let v = parseInt(inp.value);
    if (isNaN(v) || v < 1) { v = 1; inp.value = 1; }
    await updateCartItem(inp.dataset.pid, v);
  });
});

document.querySelectorAll('.remove-btn').forEach(btn => {
  btn.addEventListener('click', async () => {
    const pid = btn.dataset.pid;
    const fd = new FormData();
    fd.append('product_id', pid);
    const res = await fetch(`${APP_URL_CART}/?page=cart&action=remove`, { method: 'POST', body: fd });
    const data = await res.json();
    if (data.success) {
      const row = document.querySelector(`.cart-item[data-product-id="${pid}"]`);
      if (row) {
        row.style.transition = 'opacity .3s, transform .3s';
        row.style.opacity = '0';
        row.style.transform = 'translateX(20px)';
        setTimeout(() => { 
            row.remove(); 
            updateTotalsUI(data);
            checkEmpty(); 
        }, 300);
      }
    }
  });
});

function updateTotalsUI(data) {
  const badge = document.getElementById('cart-badge');
  if(badge) {
    badge.innerText = data.cart_count;
    data.cart_count > 0 ? badge.classList.replace('hidden', 'flex') : badge.classList.replace('flex', 'hidden');
  }

  const subTotalEl = document.getElementById('summary-subtotal');
  const totalEl = document.getElementById('summary-total');
  const shippingEl = document.getElementById('summary-shipping');

  if(subTotalEl) subTotalEl.innerText = '$' + data.subtotal;
  if(totalEl) totalEl.innerText = '$' + data.total;
  if(shippingEl) shippingEl.innerText = data.shipping;
}

async function updateCartItem(pid, qty) {
  const fd = new FormData();
  fd.append('product_id', pid);
  fd.append('quantity', qty);
  const res = await fetch(`${APP_URL_CART}/?page=cart&action=update`, { method: 'POST', body: fd });
  const data = await res.json();
  
  if (data.success) {
    updateTotalsUI(data);

    if (data.line_totals && data.line_totals[pid]) {
      const desktopLine = document.querySelector(`.line-total-desktop[data-pid="${pid}"]`);
      const mobileLine = document.querySelector(`.line-total-mobile[data-pid="${pid}"]`);
      const formattedPrice = '$' + data.line_totals[pid].toFixed(2);
      
      if (desktopLine) desktopLine.innerText = formattedPrice;
      if (mobileLine) mobileLine.innerText = formattedPrice;
    }
  }
}

function checkEmpty() {
  const remaining = document.querySelectorAll('.cart-item');
  if (remaining.length === 0) location.reload();
}

document.getElementById('checkout-btn')?.addEventListener('click', async function() {
    this.disabled = true;
    this.innerHTML = 'Processing...';

    try {
        const res = await fetch(`${APP_URL_CART}/?page=cart&action=checkout_ajax`, { method: 'POST' });
        const data = await res.json();

        if (data.success) {
            document.getElementById('order-success-modal').classList.remove('hidden');
            
            document.getElementById('cart-badge')?.classList.add('hidden'); 
            
            this.innerHTML = 'Order';
        }
    } catch (error) {
        console.error('Order error:', error);
        this.disabled = false;
        this.innerHTML = 'Error. Try again';
    }
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>