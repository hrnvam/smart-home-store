<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= htmlspecialchars($pageTitle ?? APP_NAME) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet"/>
  <style>
    :root {
      --accent: #00a8ff;
      --accent2: #192a56;
      --dark: #080c14;
      --card: #0f1724;
      --border: #1e2d42;
    }
    * { box-sizing: border-box; }
    body { font-family: 'DM Sans', sans-serif; background: var(--dark); color: #e2e8f0; }
    h1,h2,h3,h4,.font-display { font-family: 'Syne', sans-serif; }
    .accent { color: var(--accent); }
    .card { background: var(--card); border: 1px solid var(--border); }
    .btn-primary {
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      color: #fff; font-family: 'Syne', sans-serif; font-weight: 600;
      letter-spacing: .03em; transition: opacity .2s, transform .15s;
    }
    .btn-primary:hover { opacity: .9; transform: translateY(-1px); }
    .btn-danger {
      background: linear-gradient(135deg, #ef4444, #b91c1c);
      color: #fff; font-family: 'Syne', sans-serif; font-weight: 600;
      transition: opacity .2s, transform .15s;
    }
    .btn-danger:hover { opacity: .9; transform: translateY(-1px); }
    .product-card { transition: transform .2s, box-shadow .2s; }
    .product-card:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(0,212,255,.12); }
    .badge-sale { background: #ef4444; }
    .badge-new  { background: var(--accent2); }
    .badge-popular { background: #f59e0b; }
    .badge-bestseller { background: #10b981; }
    .badge-hot { background: #ef4444; }
    .badge-premium { background: var(--accent2); }
    .nav-link { transition: color .15s; }
    .nav-link:hover { color: var(--accent); }
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: var(--dark); }
    ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 3px; }
    .glow { box-shadow: 0 0 30px rgba(0,212,255,.18); }
    @keyframes fadeUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:none; } }
    .fade-up { animation: fadeUp .4s ease both; }
    input, select, textarea {
      background: #0a1322 !important;
      border-color: var(--border) !important;
      color: #e2e8f0 !important;
    }
    input:focus, select:focus, textarea:focus {
      border-color: var(--accent) !important;
      outline: none;
      box-shadow: 0 0 0 2px rgba(0,212,255,.15);
    }
    .admin-badge {
      background: linear-gradient(135deg,#f59e0b,#d97706);
      color: #000; font-size: 0.6rem; font-weight: 700;
      padding: 1px 5px; border-radius: 4px; letter-spacing:.05em;
    }
  </style>
</head>
<body class="min-h-screen flex flex-col">

<?php
$userId    = $_SESSION['user_id'] ?? null;
$userRole  = $_SESSION['user_role'] ?? 'guest';
if ($userId) {
    $cartModel = new CartModel();
    $cartCount = $cartModel->countItems($userId);
} else {
    $cartCount = CartModel::sessionCount();
}
$currentPage = $_GET['page'] ?? 'home';
?>

<header class="sticky top-0 z-50 border-b relative" style="background:rgba(8,12,20,.95);backdrop-filter:blur(12px);border-color:var(--border)">
  <div class="max-w-7xl mx-auto px-4 flex items-center gap-4 h-16">

    <a href="<?= APP_URL ?>/" class="flex items-center gap-2 mr-4 shrink-0">
      <div class="w-10 h-10 bg-gradient-to-br from-[#00a8ff] to-[#192a56] text-white rounded-xl flex items-center justify-center font-bold text-lg">S</div>
      <span class="font-display font-800 text-lg leading-none">SmartHome</span>
    </a>

    <form action="<?= APP_URL ?>/" method="get" class="flex-1 max-w-md hidden md:flex">
      <input type="hidden" name="page" value="catalog"/>
      <div class="relative w-full">
        <input type="text" name="search" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
               placeholder="Search products…"
               class="w-full pl-4 pr-10 py-2 rounded-lg border text-sm"/>
        <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-[var(--accent)]">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/></svg>
        </button>
      </div>
    </form>

    <nav class="hidden md:flex items-center gap-5 ml-4 text-sm font-medium text-slate-300">
      <a href="<?= APP_URL ?>/"              class="nav-link <?= $currentPage==='home'    ? 'text-[var(--accent)]' : '' ?>">Home</a>
      <a href="<?= APP_URL ?>/?page=catalog" class="nav-link <?= $currentPage==='catalog' ? 'text-[var(--accent)]' : '' ?>">Catalog</a>
      <?php if ($userRole === 'admin'): ?>
      <a href="<?= APP_URL ?>/?page=admin" class="nav-link flex items-center gap-1.5 <?= $currentPage==='admin' ? 'text-[var(--accent)]' : '' ?>">
        <span class="admin-badge">ADMIN</span> Panel
      </a>
      <?php endif; ?>
    </nav>

    <div class="flex items-center gap-3 ml-auto">
      <a href="<?= APP_URL ?>/?page=cart" class="hidden md:flex relative p-2 text-slate-300 hover:text-[var(--accent)] transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 0a2 2 0 100 4 2 2 0 000-4z"/></svg>
        <span id="cart-badge" class="absolute -top-0.5 -right-0.5 w-5 h-5 rounded-full btn-primary <?= $cartCount > 0 ? 'flex' : 'hidden' ?> items-center justify-center text-xs font-bold"><?= $cartCount ?></span>
      </a>

      <?php if ($userId): ?>
      <div class="relative group">
        <button class="flex items-center gap-2 text-sm text-slate-300 hover:text-[var(--accent)] transition-colors">
          <div class="w-8 h-8 rounded-full btn-primary flex items-center justify-center font-bold text-xs">
            <?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?>
          </div>
          <?php if ($userRole === 'admin'): ?>
          <span class="admin-badge hidden md:inline">ADMIN</span>
          <?php endif; ?>
        </button>
        <div class="absolute right-0 top-full mt-2 w-48 card rounded-xl shadow-2xl py-1 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
          <div class="px-3 py-2 text-xs text-slate-400 border-b" style="border-color:var(--border)"><?= htmlspecialchars($_SESSION['user_name']) ?></div>
          <?php if ($userRole === 'admin'): ?>
          <a href="<?= APP_URL ?>/?page=admin_form" class="block px-3 py-2 text-sm text-yellow-400 hover:text-yellow-300 transition-colors">⚙ Admin Panel</a>
          <?php endif; ?>
          <a href="<?= APP_URL ?>/?page=auth&action=logout" class="block px-3 py-2 text-sm text-red-400 hover:text-red-300 transition-colors">Sign Out</a>
        </div>
      </div>
      <?php else: ?>
      <a href="<?= APP_URL ?>/?page=auth&action=login" class="btn-primary px-4 py-1.5 rounded-lg text-sm hidden md:inline-block">Sign In</a>
      <a href="<?= APP_URL ?>/?page=auth&action=login" class="md:hidden text-slate-300 hover:text-[var(--accent)]">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
      </a>
      <?php endif; ?>

      <button id="mobile-menu-btn" class="md:hidden p-2 text-slate-300">
        <svg id="burger-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
        <svg id="close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>
  </div>

  <div id="mobile-menu" class="hidden md:hidden absolute top-full left-0 w-full bg-[var(--card)] border-b shadow-xl py-4 px-4 flex-col gap-4 z-40" style="border-color:var(--border);">
    
    <form action="<?= APP_URL ?>/" method="get" class="w-full">
      <input type="hidden" name="page" value="catalog"/>
      <div class="relative w-full">
        <input type="text" name="search" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
               placeholder="Search products…"
               class="w-full pl-4 pr-10 py-2 rounded-lg border text-sm"/>
        <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-[var(--accent)]">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/></svg>
        </button>
      </div>
    </form>

    <nav class="flex flex-col gap-3 text-base font-medium text-slate-300">
      <a href="<?= APP_URL ?>/" class="nav-link <?= $currentPage==='home' ? 'text-[var(--accent)]' : '' ?>">Home</a>
      <a href="<?= APP_URL ?>/?page=catalog" class="nav-link <?= $currentPage==='catalog' ? 'text-[var(--accent)]' : '' ?>">Catalog</a>
      <?php if ($userRole === 'admin'): ?>
      <a href="<?= APP_URL ?>/?page=admin" class="nav-link flex items-center gap-2 <?= $currentPage==='admin' ? 'text-[var(--accent)]' : '' ?>">
        <span class="admin-badge">ADMIN</span> Panel
      </a>
      <?php endif; ?>
      <hr style="border-color:var(--border)">
      <a href="<?= APP_URL ?>/?page=cart" class="nav-link flex items-center justify-between">
        <span>Cart</span>
        <span class="px-2 py-0.5 rounded-full btn-primary <?= $cartCount > 0 ? 'inline-block' : 'hidden' ?> text-xs font-bold"><?= $cartCount ?></span>
      </a>
    </nav>
  </div>
</header>

<main class="flex-1">

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');
    const burgerIcon = document.getElementById('burger-icon');
    const closeIcon = document.getElementById('close-icon');

    btn.addEventListener('click', () => {
      menu.classList.toggle('hidden');
      menu.classList.toggle('flex');

      burgerIcon.classList.toggle('hidden');
      closeIcon.classList.toggle('hidden');
    });
  });
</script>