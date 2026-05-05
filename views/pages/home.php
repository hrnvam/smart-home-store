<?php $pageTitle = 'SmartHome Store'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<!-- ── HERO ───────────────────────────────────────────────────── -->
<section class="relative overflow-hidden" style="background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('<?= APP_URL ?>/assets/home-back.jpeg'); background-size: cover; background-position: center;">
  <!-- BG mesh -->
  <div class="absolute inset-0 pointer-events-none" style="background: radial-gradient(ellipse 60% 50% at 70% 50%, rgba(0,212,255,.07), transparent), radial-gradient(ellipse 40% 40% at 20% 60%, rgba(124,58,237,.08), transparent)"></div>
  <div class="absolute top-0 left-0 w-full h-px" style="background:linear-gradient(90deg,transparent,var(--accent),transparent)"></div>

  <div class="max-w-7xl mx-auto px-4 py-20 md:py-28 flex flex-col md:flex-row items-center gap-12">
    <div class="fade-up bg-black/40 backdrop-blur-sm border border-white/10 rounded-[2rem] p-10 max-w-2xl w-full">
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border text-xs font-medium mb-5 text-[var(--accent)]" style="border-color:rgba(0,212,255,.3);background:rgba(0,212,255,.06)">
        Smart Living Starts Here
      </div>
      <h1 class="font-display font-800 text-4xl md:text-6xl leading-none mb-5">
        Power Your<br/>
        <span style="background:linear-gradient(90deg,var(--accent),var(--accent2));-webkit-background-clip:text;-webkit-text-fill-color:transparent">Smart Home</span>
      </h1>
      <p class="text-slate-400 text-lg max-w-md mb-8 leading-relaxed">
        From intelligent thermostats to 4K security cameras — everything you need for a connected, efficient home.
      </p>
      <div class="flex flex-wrap gap-3">
        <a href="<?= APP_URL ?>/?page=catalog" class="btn-primary px-7 py-3 rounded-xl text-base">Shop Now</a>
      </div>
    </div>
  </div>
</section>

<!-- ── CATEGORIES ─────────────────────────────────────────────── -->
<section class="max-w-7xl mx-auto px-4 py-14">
  <h2 class="font-display font-700 text-2xl mb-8 fade-up">Shop by Category</h2>
  <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
    <?php foreach ($categories as $cat): ?>
    <a href="<?= APP_URL ?>/?page=catalog&category=<?= htmlspecialchars($cat['id']) ?>"
       class="card border rounded-2xl p-4 flex flex-col items-center gap-2 text-center hover:border-[var(--accent)] hover:text-[var(--accent)] transition-all group fade-up" style="border-color:var(--border)">
      <span class="text-xs font-medium text-slate-300 group-hover:text-[var(--accent)] transition-colors"><?= htmlspecialchars($cat['name']) ?></span>
    </a>
    <?php endforeach; ?>
  </div>
</section>

<!-- ── FEATURED PRODUCTS ──────────────────────────────────────── -->
<section class="max-w-7xl mx-auto px-4 pb-14">
  <div class="flex items-center justify-between mb-8">
    <h2 class="font-display font-700 text-2xl fade-up">Featured Products</h2>
    <a href="<?= APP_URL ?>/?page=catalog" class="text-sm text-[var(--accent)] hover:underline">View all →</a>
  </div>
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
    <?php foreach ($featured as $product): ?>
    <?php include __DIR__ . '/../components/product_card.php'; ?>
    <?php endforeach; ?>
  </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
