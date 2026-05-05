<?php $pageTitle = 'Create Account — SmartHome Store'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="min-h-[calc(100vh-4rem)] flex items-center justify-center px-4 py-16">

  <div class="fixed inset-0 pointer-events-none" style="background:radial-gradient(ellipse 60% 60% at 50% 40%, rgba(124,58,237,.05), transparent)"></div>

  <div class="w-full max-w-md fade-up">

    <div class="card border rounded-2xl p-8" style="border-color:rgba(124,58,237,.2);box-shadow:0 0 30px rgba(124,58,237,.12)">

      <!-- Header -->
      <div class="flex flex-col items-center mb-8">
        <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-4" style="background:linear-gradient(135deg,var(--accent2),var(--accent))">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/>
          </svg>
        </div>
        <h1 class="font-display font-800 text-2xl mb-1">Create Account</h1>
        <p class="text-sm text-slate-400">Join SmartHome Store today</p>
      </div>

      <!-- Error -->
      <?php if (!empty($error)): ?>
      <div class="mb-5 px-4 py-3 rounded-xl text-sm text-red-400 border" style="background:rgba(239,68,68,.08);border-color:rgba(239,68,68,.2)">
        <span class="mr-1">⚠️</span><?= htmlspecialchars($error) ?>
      </div>
      <?php endif; ?>

      <!-- Form -->
      <form method="post" action="<?= APP_URL ?>/?page=auth&action=register" class="space-y-4" id="reg-form">

        <div>
          <label class="block text-xs font-medium text-slate-400 mb-1.5">Full Name</label>
          <input type="text" name="name" required autocomplete="name"
                 value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                 placeholder="John Smith"
                 class="w-full px-4 py-2.5 rounded-xl border text-sm"/>
        </div>

        <div>
          <label class="block text-xs font-medium text-slate-400 mb-1.5">Email Address</label>
          <input type="email" name="email" required autocomplete="email"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                 placeholder="you@example.com"
                 class="w-full px-4 py-2.5 rounded-xl border text-sm"/>
        </div>

        <div>
          <label class="block text-xs font-medium text-slate-400 mb-1.5">Password</label>
          <div class="relative">
            <input type="password" name="password" id="pwd-1" required
                   placeholder="At least 6 characters"
                   oninput="checkStrength(this.value)"
                   class="w-full pl-4 pr-10 py-2.5 rounded-xl border text-sm"/>
            <button type="button" onclick="togglePwd('pwd-1')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300 transition-colors">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
              </svg>
            </button>
          </div>
        </div>

        <div>
          <label class="block text-xs font-medium text-slate-400 mb-1.5">Confirm Password</label>
          <div class="relative">
            <input type="password" name="confirm" id="pwd-2" required
                   placeholder="Repeat password"
                   class="w-full pl-4 pr-10 py-2.5 rounded-xl border text-sm"/>
            <button type="button" onclick="togglePwd('pwd-2')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300 transition-colors">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
              </svg>
            </button>
          </div>
          <p id="match-msg" class="text-xs mt-1 hidden"></p>
        </div>

        <button type="submit" class="btn-primary w-full py-3 rounded-xl font-display font-600 text-base mt-1">
          Create Account
        </button>

      </form>

      <!-- Divider -->
      <div class="flex items-center gap-3 my-6">
        <div class="flex-1 h-px" style="background:var(--border)"></div>
        <span class="text-xs text-slate-500">Already have an account?</span>
        <div class="flex-1 h-px" style="background:var(--border)"></div>
      </div>

      <a href="<?= APP_URL ?>/?page=auth&action=login"
         class="block w-full py-3 rounded-xl text-center text-sm font-display font-600 border text-slate-300 hover:text-[var(--accent)] hover:border-[var(--accent)] transition-colors"
         style="border-color:var(--border)">
        Sign In Instead
      </a>

    </div>
  </div>
</div>

<script>
function togglePwd(id) {
  const f = document.getElementById(id);
  f.type = f.type === 'password' ? 'text' : 'password';
}

function checkStrength(val) {
  const bar = document.getElementById('strength-bar');
  const lbl = document.getElementById('strength-label');
  let score = 0;
  if (val.length >= 6) score++;
  if (val.length >= 10) score++;
  if (/[A-Z]/.test(val)) score++;
  if (/[0-9]/.test(val)) score++;
  if (/[^A-Za-z0-9]/.test(val)) score++;

  const levels = [
    { w: '20%', color: '#ef4444', label: 'Very weak' },
    { w: '40%', color: '#f97316', label: 'Weak' },
    { w: '60%', color: '#eab308', label: 'Fair' },
    { w: '80%', color: '#22c55e', label: 'Strong' },
    { w: '100%', color: '#00d4ff', label: 'Very strong' },
  ];
  const lvl = levels[Math.max(0, score - 1)] || levels[0];
  bar.style.width = val ? lvl.w : '0%';
  bar.style.background = lvl.color;
  lbl.textContent = val ? lvl.label : '';
  lbl.style.color = lvl.color;
}

document.getElementById('pwd-2').addEventListener('input', function() {
  const msg = document.getElementById('match-msg');
  const p1 = document.getElementById('pwd-1').value;
  if (!this.value) { msg.classList.add('hidden'); return; }
  msg.classList.remove('hidden');
  if (this.value === p1) {
    msg.textContent = 'Passwords match';
    msg.style.color = '#22c55e';
  } else {
    msg.textContent = 'Passwords do not match';
    msg.style.color = '#ef4444';
  }
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
