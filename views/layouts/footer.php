</main>

<!-- ── FOOTER ─────────────────────────────────────────────────── -->
<footer class="border-t mt-16" style="border-color:var(--border);background:var(--card)">
  <div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-1 md:grid-cols-4 gap-8">
    <div>
      <a href="<?= APP_URL ?>/" class="flex items-center gap-2 mb-3">
        <div class="w-10 h-10 bg-gradient-to-br from-[#00a8ff] to-[#192a56] text-white rounded-xl flex items-center justify-center font-bold text-lg">S</div>
        <span class="font-display font-800 text-lg leading-none">SmartHome</span>
      </a>
      <p class="text-sm text-slate-400 leading-relaxed">Premium electronics for modern living. Smart home solutions delivered to your door.</p>
    </div>
    <div>
      <h4 class="font-display font-600 text-sm mb-3 text-slate-200">Shop</h4>
      <ul class="space-y-2 text-sm text-slate-400">
        <li><a href="<?= APP_URL ?>/?page=catalog" class="hover:text-[var(--accent)] transition-colors">All Products</a></li>
        <li><a href="<?= APP_URL ?>/?page=catalog&category=smart-home" class="hover:text-[var(--accent)] transition-colors">Smart Home</a></li>
        <li><a href="<?= APP_URL ?>/?page=catalog&category=kitchen" class="hover:text-[var(--accent)] transition-colors">Kitchen</a></li>
        <li><a href="<?= APP_URL ?>/?page=catalog&category=security" class="hover:text-[var(--accent)] transition-colors">Security</a></li>
      </ul>
    </div>
    <div>
      <h4 class="font-display font-600 text-sm mb-3 text-slate-200">Account</h4>
      <ul class="space-y-2 text-sm text-slate-400">
        <li><a href="<?= APP_URL ?>/?page=auth&action=login" class="hover:text-[var(--accent)] transition-colors">Sign In</a></li>
        <li><a href="<?= APP_URL ?>/?page=auth&action=register" class="hover:text-[var(--accent)] transition-colors">Register</a></li>
        <li><a href="<?= APP_URL ?>/?page=cart" class="hover:text-[var(--accent)] transition-colors">My Cart</a></li>
      </ul>
    </div>
    <div>
      <h4 class="font-display font-600 text-sm mb-3 text-slate-200">Contact</h4>
      <ul class="space-y-2 text-sm text-slate-400">
        <li>support@smarthome.store</li>
        <li>+380000000</li>
      </ul>
    </div>
  </div>
  <div class="border-t text-center py-4 text-xs text-slate-500" style="border-color:var(--border)">
    © <?= date('Y') ?> SmartHome Store
  </div>
</footer>

<!-- ── TOAST ───────────────────────────────────────────────────── -->
<div id="toast" class="fixed bottom-6 right-6 z-[999] card rounded-xl px-5 py-3 text-sm font-medium shadow-2xl transition-all duration-300 translate-y-2 opacity-0 pointer-events-none flex items-center gap-3"></div>

<script>
const APP_URL_CART = '<?= APP_URL ?>';

function showToast(msg, type = 'success') {
  const t = document.getElementById('toast');
  t.innerHTML = `<span style="color:${type==='success'?'#00d4ff':'#ef4444'}">${type==='success'?'✓':'✗'}</span> ${msg}`;
  t.classList.remove('translate-y-2','opacity-0');
  t.classList.add('translate-y-0','opacity-100');
  setTimeout(() => {
    t.classList.add('translate-y-2','opacity-0');
    t.classList.remove('translate-y-0','opacity-100');
  }, 3000);
}

function updateCartBadge(count) {
  const badge = document.getElementById('cart-badge');
  if (!badge) return;
  badge.textContent = count;
  if (count > 0) { badge.classList.remove('hidden'); badge.classList.add('flex'); }
  else           { badge.classList.add('hidden');    badge.classList.remove('flex'); }
}

document.addEventListener('click', async function(e) {
  const btn = e.target.closest('[data-add-cart]');
  if (!btn) return;
  const pid = btn.dataset.addCart;
  const qty = parseInt(btn.dataset.qty || '1');
  btn.disabled = true;
  try {
    const fd = new FormData();
    fd.append('product_id', pid);
    fd.append('quantity', qty);
    const res  = await fetch(`${APP_URL_CART}/?page=cart&action=add`, { method: 'POST', body: fd });
    const data = await res.json();
    if (data.success) { updateCartBadge(data.cart_count); showToast('Added to cart!'); }
  } catch {}
  btn.disabled = false;
});
</script>
</body>
</html>