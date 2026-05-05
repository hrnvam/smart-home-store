<?php $pageTitle = 'Catalog — SmartHome Store'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
      <div class="text-xs text-slate-500 mb-1">
        <a href="<?= APP_URL ?>/" class="hover:text-[var(--accent)]">Home</a> / Catalog
        <?php if ($category): ?>/ <span class="text-slate-300"><?= htmlspecialchars(array_values(array_filter($categories, fn($c) => $c['id'] === $category))[0]['name'] ?? $category) ?></span><?php endif; ?>
        <?php if ($search): ?>/ Search: <span class="text-slate-300"><?= htmlspecialchars($search) ?></span><?php endif; ?>
      </div>
      <h1 class="font-display font-700 text-2xl">
        <?php if ($search): ?>Results for "<?= htmlspecialchars($search) ?>"
        <?php elseif ($category): ?><?= htmlspecialchars(array_values(array_filter($categories, fn($c) => $c['id'] === $category))[0]['name'] ?? $category) ?>
        <?php else: ?>All Products<?php endif; ?>
        <span class="text-base font-normal text-slate-400 ml-2">(<?= count($products) ?>)</span>
      </h1>
    </div>

    <div class="flex items-center gap-3 flex-wrap">
      <form method="get" class="flex items-center gap-2">
        <input type="hidden" name="page" value="catalog"/>
        <?php if ($category): ?><input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>"/><?php endif; ?>
        <?php if ($search): ?><input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>"/><?php endif; ?>
        <label class="text-xs text-slate-400">Sort:</label>
        <select name="sort" onchange="this.form.submit()" class="text-sm border rounded-lg px-3 py-1.5 cursor-pointer">
          <option value="price_asc"  <?= $sort==='price_asc'  ?'selected':'' ?>>Price: Low→High</option>
          <option value="price_desc" <?= $sort==='price_desc' ?'selected':'' ?>>Price: High→Low</option>
        </select>
      </form>
    </div>
  </div>

  <div class="flex gap-6">
    <aside class="hidden md:block w-52 shrink-0">
      <div class="card border rounded-2xl p-4" style="border-color:var(--border)">
        <h3 class="font-display font-600 text-sm mb-3 text-slate-200">Categories</h3>
        <ul class="space-y-1 text-sm">
          <li>
            <a href="<?= APP_URL ?>/?page=catalog" class="block px-2 py-1.5 rounded-lg transition-colors <?= !$category ? 'text-[var(--accent)] bg-[rgba(0,212,255,.08)]' : 'text-slate-400 hover:text-[var(--accent)]' ?>">
              All Products
            </a>
          </li>
          <?php foreach ($categories as $cat): ?>
          <li>
            <a href="<?= APP_URL ?>/?page=catalog&category=<?= htmlspecialchars($cat['id']) ?>"
               class="flex items-center gap-2 px-2 py-1.5 rounded-lg transition-colors <?= $category===$cat['id'] ? 'text-[var(--accent)] bg-[rgba(0,212,255,.08)]' : 'text-slate-400 hover:text-[var(--accent)]' ?>">
              <?= htmlspecialchars($cat['name']) ?>
            </a>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </aside>

    <div class="flex-1">
      <div class="flex gap-2 overflow-x-auto pb-2 mb-4 md:hidden">
        <a href="<?= APP_URL ?>/?page=catalog" class="shrink-0 px-3 py-1 rounded-full text-xs border <?= !$category ? 'btn-primary border-transparent' : 'border-[var(--border)] text-slate-400' ?>">All</a>
        <?php foreach ($categories as $cat): ?>
        <a href="<?= APP_URL ?>/?page=catalog&category=<?= htmlspecialchars($cat['id']) ?>"
           class="shrink-0 px-3 py-1 rounded-full text-xs border <?= $category===$cat['id'] ? 'btn-primary border-transparent' : 'border-[var(--border)] text-slate-400' ?>">
        </a>
        <?php endforeach; ?>
      </div>

      <?php if (empty($products)): ?>
      <div class="text-center py-20 text-slate-500">
        <div class="text-5xl mb-4">🔍</div>
        <div class="font-display font-600 text-lg mb-2">No products found</div>
        <a href="<?= APP_URL ?>/?page=catalog" class="text-[var(--accent)] hover:underline text-sm">Clear filters</a>
      </div>
      <?php else: ?>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        <?php foreach ($products as $product): ?>
        <?php include __DIR__ . '/../components/product_card.php'; ?>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
