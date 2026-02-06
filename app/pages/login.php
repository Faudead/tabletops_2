<?php
declare(strict_types=1);

if (\['REQUEST_METHOD'] === 'POST') {
  if (!csrf_verify(\['csrf'] ?? null)) {
    flash_set('error', 'CSRF С‚РѕРєРµРЅ РЅРµРґС–Р№СЃРЅРёР№.');
    redirect('/login');
  }

  \ = trim((string)(\['email'] ?? ''));
  \  = (string)(\['password'] ?? '');

  if (\ === '' || \ === '') {
    flash_set('error', 'Р’РІРµРґРё email С– РїР°СЂРѕР»СЊ.');
    redirect('/login');
  }

  if (login_attempt(\, \)) {
    \ = current_user();
    if (\ && (int)\['must_change_password'] === 1) redirect('/password');
    redirect('/dashboard');
  }

  flash_set('error', 'РќРµРІС–СЂРЅРёР№ Р»РѕРіС–РЅ Р°Р±Рѕ РїР°СЂРѕР»СЊ.');
  redirect('/login');
}

\ = 'Р’С…С–Рґ';
ob_start();
?>
<div class="card">
  <h1>Р’С…С–Рґ</h1>
  <form method="post" action="/login">
    <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
    <label>Email</label>
    <input name="email" type="email" autocomplete="username" required>
    <label>РџР°СЂРѕР»СЊ</label>
    <input name="password" type="password" autocomplete="current-password" required>
    <div style="margin-top:12px;">
      <button type="submit">РЈРІС–Р№С‚Рё</button>
    </div>
  </form>
</div>
<?php
\ = ob_get_clean();
require __DIR__ . '/../views/layout.php';
