<?php
declare(strict_types=1);

require_once __DIR__ . '/../core.php';
require_once __DIR__ . '/../auth.php';

session_start_once();

\ = app_config();
\ = (string)(\['setup']['key'] ?? '');
\ = (string)(\['key'] ?? '');

if (\ === '' || \ === '' || !hash_equals(\, \)) {
  http_response_code(403);
  echo '403 Forbidden (bad setup key)';
  exit;
}

\ = (int)db()->query("SELECT COUNT(*) AS c FROM users WHERE role='admin'")->fetch()['c'];
if (\ > 0) {
  http_response_code(403);
  echo '403 Forbidden (admin already exists). Remove /setup route and file.';
  exit;
}

if (\['REQUEST_METHOD'] === 'POST') {
  if (!csrf_verify(\['csrf'] ?? null)) {
    flash_set('error', 'CSRF С‚РѕРєРµРЅ РЅРµРґС–Р№СЃРЅРёР№.');
    redirect('/setup?key=' . urlencode(\));
  }

  \ = trim((string)(\['email'] ?? ''));
  \  = trim((string)(\['display_name'] ?? 'Admin'));
  \ = (string)(\['password1'] ?? '');
  \ = (string)(\['password2'] ?? '');

  if (!filter_var(\, FILTER_VALIDATE_EMAIL)) {
    flash_set('error', 'РќРµРєРѕСЂРµРєС‚РЅРёР№ email.');
    redirect('/setup?key=' . urlencode(\));
  }
  if (\ === '' || \ !== \ || strlen(\) < 8) {
    flash_set('error', 'РџР°СЂРѕР»СЊ: РјС–РЅС–РјСѓРј 8 СЃРёРјРІРѕР»С–РІ С– РѕР±РёРґРІР° РїРѕР»СЏ РјР°СЋС‚СЊ СЃРїС–РІРїР°СЃС‚Рё.');
    redirect('/setup?key=' . urlencode(\));
  }

  \ = password_hash(\, PASSWORD_DEFAULT);
  \ = db()->prepare("INSERT INTO users (email, password_hash, display_name, role, active, must_change_password, created_at, updated_at)
                          VALUES (?, ?, ?, 'admin', 1, 0, NOW(), NOW())");
  \->execute([\, \, \]);

  session_regenerate_id(true);
  \['user_id'] = (int)db()->lastInsertId();

  flash_set('success', 'РђРґРјС–РЅР° СЃС‚РІРѕСЂРµРЅРѕ. РўР•РџР•Р : РІРёРґР°Р»Рё app/pages/setup.php С– РїСЂРёР±РµСЂРё /setup Р· routes.php');
  redirect('/admin');
}

\ = 'Setup: РїРµСЂС€РёР№ Р°РґРјС–РЅ';
ob_start();
?>
<div class="card">
  <h1>Setup: СЃС‚РІРѕСЂРµРЅРЅСЏ РїРµСЂС€РѕРіРѕ Р°РґРјС–РЅР°</h1>
  <p><strong>РџС–СЃР»СЏ СЃС‚РІРѕСЂРµРЅРЅСЏ Р°РґРјС–РЅР°</strong> РІРёРґР°Р»Рё <code>app/pages/setup.php</code> С– РјР°СЂС€СЂСѓС‚ <code>/setup</code>.</p>
  <form method="post" action="/setup?key=<?= h(urlencode(\)) ?>">
    <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
    <label>Email</label>
    <input name="email" type="email" required>
    <label>Display name</label>
    <input name="display_name" type="text" value="Admin">
    <label>РџР°СЂРѕР»СЊ</label>
    <input name="password1" type="password" required>
    <label>РџРѕРІС‚РѕСЂРё РїР°СЂРѕР»СЊ</label>
    <input name="password2" type="password" required>
    <div style="margin-top:12px;">
      <button type="submit">РЎС‚РІРѕСЂРёС‚Рё Р°РґРјС–РЅР°</button>
    </div>
  </form>
</div>
<?php
\ = ob_get_clean();
require __DIR__ . '/../views/layout.php';
