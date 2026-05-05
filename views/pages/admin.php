<?php $pageTitle = 'Admin Dashboard — SmartHome Store'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-10">

  <div class="flex flex-wrap items-center justify-between gap-4 mb-8 fade-up">
    <div class="flex items-center gap-3">
      <span class="text-xs font-bold px-2 py-0.5 rounded-md" style="background:rgba(239,68,68,.15);color:#f87171">ADMIN</span>
      <h1 class="font-display font-800 text-3xl">Dashboard</h1>
    </div>
    <a href="<?= APP_URL ?>/?page=admin&action=create" class="btn-primary px-5 py-2.5 rounded-xl font-display font-600 flex items-center gap-2 text-sm">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
      Add New Product
    </a>
  </div>

  <?php if (!empty($flash)): ?>
  <div class="mb-6 px-4 py-3 rounded-xl text-sm border fade-up"
       style="background: <?= $flash['type'] === 'success' ? 'rgba(52,211,153,.1)' : 'rgba(239,68,68,.1)' ?>;
              border-color: <?= $flash['type'] === 'success' ? 'rgba(52,211,153,.2)' : 'rgba(239,68,68,.2)' ?>;
              color: <?= $flash['type'] === 'success' ? '#34d399' : '#f87171' ?>">
    <?= htmlspecialchars($flash['msg']) ?>
  </div>
  <?php endif; ?>

  <div class="card border rounded-2xl overflow-hidden fade-up" style="border-color:var(--border); animation-delay:.1s">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse min-w-[600px]">
        <thead>
          <tr class="bg-[#0a1322] border-b text-xs uppercase tracking-wider text-slate-500 font-medium" style="border-color:var(--border)">
            <th class="p-4">Product</th>
            <th class="p-4">Price</th>
            <th class="p-4">Status</th>
            <th class="p-4 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y" style="divide-color:var(--border)">
          <?php if (empty($products)): ?>
          <tr>
            <td colspan="4" class="p-8 text-center text-slate-500">No products found.</td>
          </tr>
          <?php else: ?>
            <?php foreach ($products as $p): ?>
            <tr class="hover:bg-white/[0.02] transition-colors">
              <td class="p-4">
                <div class="flex items-center gap-3">
                  <div class="w-12 h-12 rounded-lg bg-[#0a1322] border overflow-hidden shrink-0" style="border-color:var(--border)">
                    <img src="<?= htmlspecialchars($p['image']) ?>" alt="" class="w-full h-full object-cover">
                  </div>
                  <div>
                    <a href="<?= APP_URL ?>/?page=product&id=<?= $p['id'] ?>" class="font-display font-600 text-sm hover:text-[var(--accent)] transition-colors line-clamp-1">
                      <?= htmlspecialchars($p['name']) ?>
                    </a>
                    <div class="text-xs text-slate-500 mt-0.5">ID: <?= $p['id'] ?></div>
                  </div>
                </div>
              </td>
              <td class="p-4 font-medium text-sm text-slate-300">
                $<?= number_format($p['price'], 2) ?>
              </td>
              <td class="p-4">
                <?php if ($p['in_stock']): ?>
                  <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md text-xs font-medium bg-emerald-400/10 text-emerald-400 border border-emerald-400/20">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> In Stock
                  </span>
                <?php else: ?>
                  <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md text-xs font-medium bg-red-400/10 text-red-400 border border-red-400/20">
                    <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span> Out of Stock
                  </span>
                <?php endif; ?>
              </td>
              <td class="p-4 text-right">
                <div class="flex items-center justify-end gap-2">
                  <a href="<?= APP_URL ?>/?page=admin&action=edit&id=<?= $p['id'] ?>" class="p-2 text-slate-400 hover:text-[var(--accent)] hover:bg-[var(--accent)]/10 rounded-lg transition-colors" title="Edit">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                  </a>
                  <form method="post" action="<?= APP_URL ?>/?page=admin&action=delete" onsubmit="return confirm('Are you sure you want to delete this product?');" class="m-0">
                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                    <button type="submit" class="p-2 text-slate-400 hover:text-red-400 hover:bg-red-400/10 rounded-lg transition-colors" title="Delete">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>