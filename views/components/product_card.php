<div class="product-card card rounded-2xl overflow-hidden flex flex-col group relative">
  
  <?php if (($_SESSION['user_role'] ?? '') === 'admin'): ?>
  <div class="absolute top-2 right-2 z-10 flex gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
    <a href="<?= APP_URL ?>/?page=admin&action=edit&id=<?= htmlspecialchars($product['id']) ?>" 
       class="w-8 h-8 flex items-center justify-center bg-white/90 text-slate-800 rounded-lg hover:bg-[var(--accent)] hover:text-white shadow backdrop-blur transition-colors" title="Edit">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
    </a>
    <form method="post" action="<?= APP_URL ?>/?page=admin&action=delete" onsubmit="return confirm('Are you sure you want to delete this product?');" class="m-0">
      <input type="hidden" name="id" value="<?= htmlspecialchars($product['id']) ?>">
      <button type="submit" class="w-8 h-8 flex items-center justify-center bg-red-500/90 text-white rounded-lg hover:bg-red-600 shadow backdrop-blur transition-colors" title="Delete">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </form>
  </div>
  <?php endif; ?>

  <div class="relative overflow-hidden bg-[#0a1322]">
    <a href="<?= APP_URL ?>/?page=product&id=<?= htmlspecialchars($product['id']) ?>">
      <img src="<?= htmlspecialchars($product['image']) ?>"
           alt="<?= htmlspecialchars($product['name']) ?>"
           class="w-full h-48 object-cover transition-transform duration-300 group-hover:scale-105"/>
    </a>
    <?php if (!$product['in_stock']): ?>
    <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
      <span class="bg-slate-700 text-slate-300 text-sm font-medium px-3 py-1 rounded-lg">Out of Stock</span>
    </div>
    <?php endif; ?>
  </div>

  <div class="p-4 flex flex-col flex-1">
    <a href="<?= APP_URL ?>/?page=product&id=<?= htmlspecialchars($product['id']) ?>">
      <h3 class="font-display font-600 text-sm mb-1 hover:text-[var(--accent)] transition-colors line-clamp-2 leading-snug">
        <?= htmlspecialchars($product['name']) ?>
      </h3>
    </a>

    <div class="flex items-baseline gap-2 mt-auto mb-3">
      <span class="font-display font-700 text-lg" style="color:var(--accent)">$<?= number_format($product['price'], 2) ?></span>
    </div>

    <?php if ($product['in_stock']): ?>
    <button data-add-cart="<?= htmlspecialchars($product['id']) ?>"
            class="btn-primary w-full py-2 rounded-xl text-sm flex items-center justify-center gap-2">
      <img src="<?= APP_URL ?>/assets/cart.svg" alt="cart">
      Add to Cart
    </button>
    <?php else: ?>
    <button disabled class="w-full py-2 rounded-xl text-sm bg-slate-700 text-slate-400 cursor-not-allowed">Out of Stock</button>
    <?php endif; ?>
  </div>
</div>

<script>
function changeQty(delta) {
  const inp = document.getElementById('qty-input');
  let val = parseInt(inp.value) + delta;
  if (val < 1) val = 1;
  if (val > 99) val = 99;
  inp.value = val;
  document.getElementById('add-to-cart-btn').dataset.qty = val;
}

function syncQty() {
  const inp = document.getElementById('qty-input');
  document.getElementById('add-to-cart-btn').dataset.qty = inp.value;
}
document.getElementById('qty-input')?.addEventListener('change', syncQty);

document.getElementById('add-to-cart-btn')?.addEventListener('click', async function(e) {
  e.preventDefault();
  e.stopImmediatePropagation(); 
  
  const btn = this;
  const pid = btn.dataset.addCart;
  const qty = btn.dataset.qty;

  const originalText = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = 'Adding...';

  const fd = new FormData();
  fd.append('product_id', pid);
  fd.append('quantity', qty);

  try {
    const res = await fetch('<?= APP_URL ?>/?page=cart&action=add', { method: 'POST', body: fd });
    const data = await res.json();
    
    if (data.success) {
      const badge = document.getElementById('cart-badge');
      if (badge) {
        badge.innerText = data.cart_count;
        badge.classList.remove('hidden');
        badge.classList.add('flex');
      }
      
      btn.innerHTML = '✓ Added to Cart';
      setTimeout(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
      }, 2000);
    }
  } catch (error) {
    console.error('Add to cart failed:', error);
    btn.disabled = false;
    btn.innerHTML = 'Error!';
  }
});
</script>