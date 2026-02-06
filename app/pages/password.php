<?php
declare(strict_types=1);

\ = require_auth();

if (\['REQUEST_METHOD'] === 'POST') {
  if (!csrf_verify(\['csrf'] ?? null)) {
    flash_set('error', 'CSRF С‚РѕРєРµРЅ РЅРµРґС–Р№СЃРЅРёР№.');
    redirect('/password');
  }

  \ = (string)(\['password1'] ?? '');
  \ = (string)(\['password2'] ?? '');

  if (\ === '' || \ === '') {
    flash_set('error', 'Р—Р°РїРѕРІРЅРё РѕР±РёРґРІР° РїРѕР»СЏ РїР°СЂРѕР»СЏ.');
    redirect('/password');
  }
  if (\ !== \) {
    flash_set('error', 'РџР°СЂРѕР»С– РЅРµ СЃРїС–РІРїР°РґР°СЋС‚СЊ.');
    redirect('/password');
  }
  if (strlen(\) < 8) {
    flash_set('error', 'РџР°СЂРѕР»СЊ РјР°С” Р±СѓС‚Рё РјС–РЅС–РјСѓРј 8 СЃРёРјРІРѕР»С–РІ.');
    redirect('/password');
  }

  \ = password_hash(\, PASSWORD_DEFAULT);
  \ = db()->prepare('UPDATE users SET password_hash=?, must_change_password=0, updated_at=NOW() WHERE id=?');
  \->execute([\, (int)\['id']]);

  flash_set('success', 'РџР°СЂРѕР»СЊ Р·РјС–РЅРµРЅРѕ.');
  redirect('/dashboard');
}

\ = 'Р—РјС–РЅР° РїР°СЂРѕР»СЋ';
ob_start();
?>
<div class="card">
  <h1>Р—РјС–РЅР° РїР°СЂРѕР»СЋ</h1>
  <form method="post" action="/password">
    <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
    <label>РќРѕРІРёР№ РїР°СЂРѕР»СЊ</label>
    <input name="password1" type="password" autocomplete="new-password" required>
    <label>РџРѕРІС‚РѕСЂРё РЅРѕРІРёР№ РїР°СЂРѕР»СЊ</label>
    <input name="password2" type="password" autocomplete="new-password" required>
    <div style="margin-top:12px;">
      <button type="submit">Р—Р±РµСЂРµРіС‚Рё</button>
    </div>
  </form>
</div>
<?php
\ = ob_get_clean();
require __DIR__ . '/../views/layout.php';
