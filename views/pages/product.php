<?php $pageTitle = htmlspecialchars($product['name']) . ' — SmartHome Store'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">

  <div class="text-xs text-slate-500 mb-8 flex items-center gap-2 flex-wrap">
    <a href="<?= APP_URL ?>/" class="hover:text-[var(--accent)] transition-colors">Home</a>
    <span>/</span>
    <a href="<?= APP_URL ?>/?page=catalog" class="hover:text-[var(--accent)] transition-colors">Catalog</a>
    <span>/</span>
    <a href="<?= APP_URL ?>/?page=catalog&category=<?= htmlspecialchars($product['category']) ?>" class="hover:text-[var(--accent)] transition-colors">
      <?php
        $catName = array_values(array_filter(
          (new CatalogModel())->getCategories(),
          fn($c) => $c['id'] === $product['category']
        ))[0]['name'] ?? $product['category'];
        echo htmlspecialchars($catName);
      ?>
    </a>
    <span>/</span>
    <span class="text-slate-300"><?= htmlspecialchars($product['name']) ?></span>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mb-16">

    <div class="fade-up">
      <div class="card border rounded-2xl overflow-hidden relative bg-[#0a1322] aspect-[4/3]" style="border-color:var(--border)">
        <img src="<?= htmlspecialchars($product['image']) ?>"
             alt="<?= htmlspecialchars($product['name']) ?>"
             class="w-full h-full object-cover"/>
        <?php if ($product['badge']): ?>
          <?php $badgeClass = match(strtolower($product['badge'])) {
            'sale' => 'badge-sale', 'new' => 'badge-new',
            'popular','bestseller' => 'badge-bestseller',
            'hot deal','hot' => 'badge-hot', 'premium' => 'badge-premium',
            default => 'badge-new'
          }; ?>
          <span class="absolute top-4 left-4 <?= $badgeClass ?> text-white text-xs font-bold px-3 py-1 rounded-lg">
            <?= htmlspecialchars($product['badge']) ?>
          </span>
        <?php endif; ?>
        <?php if (!$product['in_stock']): ?>
          <div class="absolute inset-0 bg-black/60 flex items-center justify-center">
            <span class="text-white font-display font-700 text-xl">Out of Stock</span>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="fade-up flex flex-col" style="animation-delay:.1s">
      <div class="mb-2">
        <span class="text-xs font-medium px-2 py-0.5 rounded-md border" style="border-color:rgba(0,212,255,.3);color:var(--accent);background:rgba(0,212,255,.06)">
          <?= htmlspecialchars($catName) ?>
        </span>
      </div>

      <h1 class="font-display font-800 text-3xl leading-tight mb-3"><?= htmlspecialchars($product['name']) ?></h1>

      <div class="flex items-baseline gap-3 mb-6">
        <span class="font-display font-800 text-4xl" style="color:var(--accent)">
          $<?= number_format($product['price'], 2) ?>
        </span>
      </div>

      <p class="text-slate-400 leading-relaxed mb-6"><?= htmlspecialchars($product['description']) ?></p>

      <div class="mb-7">
        <h3 class="font-display font-600 text-sm mb-3 text-slate-200">Key Features</h3>
        <div class="grid grid-cols-2 gap-2">
          <?php foreach ($product['features'] as $feat): ?>
          <div class="flex items-center gap-2 text-sm text-slate-300">
            <span class="w-5 h-5 rounded-full flex items-center justify-center shrink-0" style="background:rgba(0,212,255,.12)">
              <svg class="w-3 h-3" style="color:var(--accent)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
              </svg>
            </span>
            <?= htmlspecialchars($feat) ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="flex items-center gap-2 mb-6">
        <?php if ($product['in_stock']): ?>
          <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shadow-[0_0_6px_rgba(52,211,153,.6)]"></span>
          <span class="text-sm text-emerald-400 font-medium">In Stock — Ready to ship</span>
        <?php else: ?>
          <span class="w-2.5 h-2.5 rounded-full bg-red-400"></span>
          <span class="text-sm text-red-400 font-medium">Out of Stock</span>
        <?php endif; ?>
      </div>

      <?php if ($product['in_stock']): ?>
      <div class="flex gap-3 items-center">
        <div class="flex items-center border rounded-xl overflow-hidden" style="border-color:var(--border)">
          <button onclick="changeQty(-1)" class="w-10 h-11 text-slate-300 hover:text-[var(--accent)] hover:bg-[rgba(0,212,255,.07)] transition-colors text-lg font-bold">−</button>
          <input id="qty-input" type="number" value="1" min="1" max="99"
                 class="w-12 h-11 text-center text-sm border-0 bg-transparent font-medium"/>
          <button onclick="changeQty(1)" class="w-10 h-11 text-slate-300 hover:text-[var(--accent)] hover:bg-[rgba(0,212,255,.07)] transition-colors text-lg font-bold">+</button>
        </div>
        <button id="add-to-cart-btn"
                data-add-cart="<?= htmlspecialchars($product['id']) ?>"
                data-qty="1"
                onclick="syncQty()"
                class="btn-primary flex-1 py-3 rounded-xl font-display font-600 flex items-center justify-center gap-2 text-base">
          <img src="<?= APP_URL ?>/assets/cart.svg" alt="cart">
          Add to Cart
        </button>
      </div>
      <?php else: ?>
      <button disabled class="w-full py-3 rounded-xl bg-slate-700 text-slate-400 cursor-not-allowed font-display font-600 text-base">
        Out of Stock
      </button>
      <?php endif; ?>
    </div>
  </div>

  <?php if (!empty($related)): ?>
  <div class="fade-up">
    <h2 class="font-display font-700 text-2xl mb-6">Related Products</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-5">
      <?php foreach ($related as $product): ?>
        <?php include __DIR__ . '/../components/product_card.php'; ?>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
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
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
