<?php
declare(strict_types=1);

\ = require_admin();
\ = db();

if (\['REQUEST_METHOD'] === 'POST') {
  if (!csrf_verify(\['csrf'] ?? null)) {
    flash_set('error', 'CSRF С‚РѕРєРµРЅ РЅРµРґС–Р№СЃРЅРёР№.');
    redirect('/admin/users');
  }

  \ = (string)(\['action'] ?? '');

  if (\ === 'create') {
    \ = trim((string)(\['email'] ?? ''));
    \  = trim((string)(\['display_name'] ?? ''));
    \  = (string)(\['role'] ?? 'user');
    \ = (string)(\['temp_password'] ?? '');

    if (\ === '' || \ === '') {
      flash_set('error', 'Email С– С‚РёРјС‡Р°СЃРѕРІРёР№ РїР°СЂРѕР»СЊ РѕР±РѕРІКјСЏР·РєРѕРІС–.');
      redirect('/admin/users');
    }
    if (!in_array(\, ['user','admin'], true)) \ = 'user';

    \ = password_hash(\, PASSWORD_DEFAULT);

    \ = \->prepare("INSERT INTO users (email, password_hash, display_name, role, active, must_change_password, created_at, updated_at) VALUES (?,?,?,?,1,1,NOW(),NOW())");
    try {
      \->execute([\, \, \, \]);
      flash_set('success', 'РљРѕСЂРёСЃС‚СѓРІР°С‡Р° СЃС‚РІРѕСЂРµРЅРѕ. РџРµСЂРµРґР°Р№ Р№РѕРјСѓ email + С‚РёРјС‡Р°СЃРѕРІРёР№ РїР°СЂРѕР»СЊ.');
    } catch (Throwable \) {
      flash_set('error', 'РќРµ РІРґР°Р»РѕСЃСЏ СЃС‚РІРѕСЂРёС‚Рё РєРѕСЂРёСЃС‚СѓРІР°С‡Р° (РјРѕР¶Р»РёРІРѕ, email РІР¶Рµ С–СЃРЅСѓС”).');
    }
    redirect('/admin/users');
  }

  if (\ === 'reset_password') {
    \ = (int)(\['id'] ?? 0);
    \ = (string)(\['temp_password'] ?? '');
    if (\ <= 0 || \ === '') {
      flash_set('error', 'ID С– С‚РёРјС‡Р°СЃРѕРІРёР№ РїР°СЂРѕР»СЊ РѕР±РѕРІКјСЏР·РєРѕРІС–.');
      redirect('/admin/users');
    }
    \ = password_hash(\, PASSWORD_DEFAULT);
    \ = \->prepare('UPDATE users SET password_hash=?, must_change_password=1, updated_at=NOW() WHERE id=?');
    \->execute([\, \]);
    flash_set('success', 'РџР°СЂРѕР»СЊ СЃРєРёРЅСѓС‚Рѕ.');
    redirect('/admin/users');
  }

  if (\ === 'toggle_active') {
    \ = (int)(\['id'] ?? 0);
    if (\ <= 0) {
      flash_set('error', 'РќРµРєРѕСЂРµРєС‚РЅРёР№ ID.');
      redirect('/admin/users');
    }
    if (\ === (int)\['id']) {
      flash_set('error', 'РќРµ РјРѕР¶РЅР° РІРёРјРєРЅСѓС‚Рё СЃР°РјСѓ СЃРµР±Рµ.');
      redirect('/admin/users');
    }
    \ = \->prepare('UPDATE users SET active = IF(active=1,0,1), updated_at=NOW() WHERE id=?');
    \->execute([\]);
    flash_set('success', 'РЎС‚Р°С‚СѓСЃ РєРѕСЂРёСЃС‚СѓРІР°С‡Р° Р·РјС–РЅРµРЅРѕ.');
    redirect('/admin/users');
  }

  flash_set('error', 'РќРµРІС–РґРѕРјР° РґС–СЏ.');
  redirect('/admin/users');
}

\ = \->query('SELECT id, email, display_name, role, active, must_change_password, created_at FROM users ORDER BY id DESC')->fetchAll();

\ = 'РљРѕСЂРёСЃС‚СѓРІР°С‡С–';
ob_start();
?>
<div class="card">
  <h1>РљРѕСЂРёСЃС‚СѓРІР°С‡С–</h1>

  <h2 style="margin-top:16px;">РЎС‚РІРѕСЂРёС‚Рё РєРѕСЂРёСЃС‚СѓРІР°С‡Р°</h2>
  <form method="post" action="/admin/users/create">
    <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
    <input type="hidden" name="action" value="create">

    <label>Email</label>
    <input name="email" type="email" required>

    <label>Display name (РѕРїС†С–Р№РЅРѕ)</label>
    <input name="display_name" type="text">

    <label>Role</label>
    <select name="role">
      <option value="user">user</option>
      <option value="admin">admin</option>
    </select>

    <label>РўРёРјС‡Р°СЃРѕРІРёР№ РїР°СЂРѕР»СЊ</label>
    <input name="temp_password" type="text" required>

    <div style="margin-top:12px;">
      <button type="submit">РЎС‚РІРѕСЂРёС‚Рё</button>
    </div>
  </form>
</div>

<div class="card">
  <h2>РЎРїРёСЃРѕРє</h2>
  <table border="1" cellpadding="6" cellspacing="0">
    <tr>
      <th>ID</th><th>Email</th><th>Name</th><th>Role</th><th>Active</th><th>Must change</th><th>Actions</th>
    </tr>
    <?php foreach (\ as \): ?>
      <tr>
        <td><?= (int)\['id'] ?></td>
        <td><?= h((string)\['email']) ?></td>
        <td><?= h((string)\['display_name']) ?></td>
        <td><?= h((string)\['role']) ?></td>
        <td><?= (int)\['active'] ?></td>
        <td><?= (int)\['must_change_password'] ?></td>
        <td>
          <form method="post" action="/admin/users/reset-password" style="display:inline">
            <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
            <input type="hidden" name="action" value="reset_password">
            <input type="hidden" name="id" value="<?= (int)\['id'] ?>">
            <input name="temp_password" type="text" placeholder="new temp pass" required>
            <button type="submit">Reset</button>
          </form>

          <form method="post" action="/admin/users/toggle-active" style="display:inline">
            <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
            <input type="hidden" name="action" value="toggle_active">
            <input type="hidden" name="id" value="<?= (int)\['id'] ?>">
            <button type="submit"><?= ((int)\['active'] === 1) ? 'Disable' : 'Enable' ?></button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>
<?php
\ = ob_get_clean();
require __DIR__ . '/../views/layout.php';
