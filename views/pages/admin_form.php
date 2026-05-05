<?php
$isEdit = $product !== null;
$pageTitle = ($isEdit ? 'Edit: ' . $product['name'] : 'Add Product') . ' — Admin';
$formAction = $isEdit
    ? APP_URL . '/?page=admin&action=update&id=' . (int)$product['id']
    : APP_URL . '/?page=admin&action=store';

$v = fn(string $key, mixed $default = '') => htmlspecialchars(
    (string)($_POST[$key] ?? ($isEdit ? ($product[$key] ?? $default) : $default))
);
?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-3xl mx-auto px-4 py-10">

  <div class="flex items-center gap-2 text-xs text-slate-500 mb-6 fade-up">
    <a href="<?= APP_URL ?>/?page=admin" class="hover:text-[var(--accent)] transition-colors">← Admin Dashboard</a>
    <span>/</span>
    <span class="text-slate-300"><?= $isEdit ? 'Edit Product' : 'Add Product' ?></span>
  </div>

  <div class="flex items-center gap-3 mb-7 fade-up">
    <span class="text-xs font-bold px-2 py-0.5 rounded-md" style="background:rgba(239,68,68,.15);color:#f87171">ADMIN</span>
    <h1 class="font-display font-800 text-2xl">
      <?= $isEdit ? 'Edit Product <span class="text-slate-500 font-normal text-lg">#' . (int)$product['id'] . '</span>' : 'Add New Product' ?>
    </h1>
  </div>

  <?php if (!empty($flash) && $flash['type'] === 'error'): ?>
  <div class="mb-5 px-4 py-3 rounded-xl text-sm text-red-400 border fade-up"
       style="background:rgba(239,68,68,.08);border-color:rgba(239,68,68,.2)">
    <?= htmlspecialchars($flash['msg']) ?>
  </div>
  <?php endif; ?>

  <form method="post" action="<?= $formAction ?>" enctype="multipart/form-data" class="space-y-5 fade-up" style="animation-delay:.05s">

    <div>
      <label class="block text-xs font-medium text-slate-400 mb-1.5">Product Name *</label>
      <input type="text" name="name" required value="<?= $v('name') ?>"
             placeholder="e.g. Smart Hub Pro X"
             class="w-full px-4 py-2.5 rounded-xl border text-sm"/>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block text-xs font-medium text-slate-400 mb-1.5">Category *</label>
        <select name="category_id" required class="w-full px-4 py-2.5 rounded-xl border text-sm cursor-pointer">
          <option value="">— Select —</option>
          <?php
            $selectedCat = $_POST['category_id'] ?? ($isEdit ? $product['category_id'] : '');
          ?>
          <?php foreach ($categories as $cat): ?>
          <option value="<?= htmlspecialchars($cat['id']) ?>"
                  <?= $selectedCat === $cat['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($cat['name'] ?? 'Category ' . $cat['id']) ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-xs font-medium text-slate-400 mb-1.5">Price (USD) *</label>
        <div class="relative">
          <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm font-medium">$</span>
          <input type="number" name="price" required step="0.01" min="0.01"
                 value="<?= $v('price') ?>" placeholder="99.99"
                 class="w-full pl-8 pr-4 py-2.5 rounded-xl border text-sm"/>
        </div>
      </div>
    </div>

    <div>
      <label class="block text-xs font-medium text-slate-400 mb-1.5">
        Product Image <?= $isEdit ? '<span class="text-slate-600">(Leave blank to keep current)</span>' : '*' ?>
      </label>
      <div class="flex gap-3 items-center">
        <input type="file" name="image" id="img-upload" accept="image/*"
               <?= $isEdit ? '' : 'required' ?>
               onchange="previewLocalImg(this)"
               class="flex-1 px-4 py-2 rounded-xl border text-sm bg-[#0a1322] file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[var(--accent)] file:text-white hover:file:bg-[#0097e6] cursor-pointer"/>
        
        <div class="w-14 h-12 rounded-xl border overflow-hidden shrink-0 bg-[#0a1322] flex items-center justify-center"
             style="border-color:var(--border)">
          <img id="img-preview" src="<?= $isEdit ? htmlspecialchars($product['image']) : '' ?>"
               class="w-full h-full object-cover"
               onerror="this.style.display='none'; document.getElementById('img-ph').classList.remove('hidden');"
               style="<?= ($isEdit && $product['image']) ? '' : 'display:none' ?>"/>
          <span id="img-ph" class="text-xl <?= ($isEdit && $product['image']) ? 'hidden' : '' ?>">🖼️</span>
        </div>
      </div>
    </div>

    <div>
      <label class="block text-xs font-medium text-slate-400 mb-1.5">Description *</label>
      <textarea name="description" required rows="3"
                placeholder="Short product description shown on the product page…"
                class="w-full px-4 py-2.5 rounded-xl border text-sm resize-none"><?= $v('description') ?></textarea>
    </div>

    <div>
      <label class="block text-xs font-medium text-slate-400 mb-1.5">
        Key Features <span class="text-slate-600">— one per line</span>
      </label>
      <textarea name="features" rows="4"
                placeholder="WiFi & Bluetooth&#10;App Control&#10;Voice Assistant&#10;Energy Monitor"
                class="w-full px-4 py-2.5 rounded-xl border text-sm font-mono resize-none"><?php
        if ($isEdit && !isset($_POST['features'])) {
            $feats = is_array($product['features']) ? $product['features'] : json_decode($product['features'] ?: '[]', true);
            if (!is_array($feats)) $feats = [];
            echo htmlspecialchars(implode("\n", $feats));
        } else {
            echo htmlspecialchars($_POST['features'] ?? '');
        }
      ?></textarea>
    </div>

    <div class="flex items-end pb-1">
      <label class="flex items-center gap-3 cursor-pointer select-none">
        <div class="relative">
          <input type="checkbox" name="in_stock" id="in_stock_cb"
                 <?= ($isEdit ? (bool)$product['in_stock'] : !isset($_POST['name']) || isset($_POST['in_stock'])) ? 'checked' : '' ?>
                 class="sr-only peer"/>
          <div class="w-11 h-6 rounded-full transition-colors duration-200"
               style="background:var(--border)"
               id="toggle-bg"></div>
          <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform duration-200 peer-checked:translate-x-5"></div>
        </div>
        <span class="text-sm font-medium">In Stock</span>
      </label>
    </div>

    <div class="flex items-center gap-3 pt-3 border-t" style="border-color:var(--border)">
      <button type="submit"
              class="btn-primary px-8 py-2.5 rounded-xl font-display font-600 flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
        </svg>
        <?= $isEdit ? 'Save Changes' : 'Add Product' ?>
      </button>
      <a href="<?= APP_URL ?>/?page=admin"
         class="px-6 py-2.5 rounded-xl border text-sm text-slate-400 hover:text-slate-200 transition-colors"
         style="border-color:var(--border)">Cancel</a>
    </div>
  </form>
</div>

<script>
document.getElementById('in_stock_cb').addEventListener('change', function() {
  const bg = document.getElementById('toggle-bg');
  bg.style.background = this.checked
    ? 'linear-gradient(135deg,var(--accent),var(--accent2))'
    : 'var(--border)';
});

(function(){
  const cb = document.getElementById('in_stock_cb');
  const bg = document.getElementById('toggle-bg');
  if (cb && cb.checked) bg.style.background = 'linear-gradient(135deg,var(--accent),var(--accent2))';
})();

function previewLocalImg(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      const img = document.getElementById('img-preview');
      const ph = document.getElementById('img-ph');
      img.src = e.target.result;
      img.style.display = 'block';
      ph.classList.add('hidden');
    }
    reader.readAsDataURL(input.files[0]);
  }
}
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>