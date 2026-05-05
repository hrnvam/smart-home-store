<?php $pageTitle = 'Sign In — SmartHome Store'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="min-h-[calc(100vh-4rem)] flex items-center justify-center px-4 py-16">

  <!-- BG glow -->
  <div class="fixed inset-0 pointer-events-none" style="background:radial-gradient(ellipse 60% 60% at 50% 40%, rgba(0,212,255,.05), transparent)"></div>

  <div class="w-full max-w-md fade-up">

    <!-- Card -->
    <div class="card border rounded-2xl p-8 glow" style="border-color:rgba(0,212,255,.15)">

      <!-- Logo mark -->
      <div class="flex flex-col items-center mb-8">
        <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-4" style="background:linear-gradient(135deg,var(--accent),var(--accent2))">
          S
        </div>
        <h1 class="font-display font-800 text-2xl mb-1">Welcome back</h1>
        <p class="text-sm text-slate-400">Sign in to your SmartHome account</p>
      </div>

      <!-- Error -->
      <?php if (!empty($error)): ?>
      <div class="mb-5 px-4 py-3 rounded-xl text-sm text-red-400 border" style="background:rgba(239,68,68,.08);border-color:rgba(239,68,68,.2)">
        <span class="mr-1">⚠️</span><?= htmlspecialchars($error) ?>
      </div>
      <?php endif; ?>

      <!-- Form -->
      <form method="post" action="<?= APP_URL ?>/?page=auth&action=login" class="space-y-4">

        <div>
          <label class="block text-xs font-medium text-slate-400 mb-1.5">Email Address</label>
          <input type="email" name="email" required autocomplete="email"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                 placeholder="you@example.com"
                 class="w-full px-4 py-2.5 rounded-xl border text-sm"/>
        </div>

        <div>
          <div class="flex items-center justify-between mb-1.5">
            <label class="text-xs font-medium text-slate-400">Password</label>
          </div>
          <div class="relative">
            <input type="password" name="password" id="pwd-field" required autocomplete="current-password"
                   placeholder="••••••••"
                   class="w-full pl-4 pr-10 py-2.5 rounded-xl border text-sm"/>
            <button type="button" onclick="togglePwd('pwd-field','eye-1')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300 transition-colors">
              <svg id="eye-1" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
              </svg>
            </button>
          </div>
        </div>

        <button type="submit" class="btn-primary w-full py-3 rounded-xl font-display font-600 text-base mt-2">
          Sign In
        </button>

      </form>

      <!-- Divider -->
      <div class="flex items-center gap-3 my-6">
        <div class="flex-1 h-px" style="background:var(--border)"></div>
        <span class="text-xs text-slate-500">New to SmartHome?</span>
        <div class="flex-1 h-px" style="background:var(--border)"></div>
      </div>

      <a href="<?= APP_URL ?>/?page=auth&action=register"
         class="block w-full py-3 rounded-xl text-center text-sm font-display font-600 border text-slate-300 hover:text-[var(--accent)] hover:border-[var(--accent)] transition-colors"
         style="border-color:var(--border)">
        Create an Account
      </a>

    </div>

    <!-- Demo hint -->
    <div class="mt-4 text-center text-xs text-slate-600">
      Demo admin: <span class="text-slate-500">admin@smarthome.store</span> / <span class="text-slate-500">admin123</span>
    </div>
  </div>
</div>

<script>
function togglePwd(fieldId, eyeId) {
  const f = document.getElementById(fieldId);
  f.type = f.type === 'password' ? 'text' : 'password';
}
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
