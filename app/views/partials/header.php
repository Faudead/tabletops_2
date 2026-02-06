<?php
declare(strict_types=1);
\ = current_user();
?>
<header class="topbar">
  <div class="brand"><a href="/">Admin Panel</a></div>
  <nav class="nav">
    <?php if (\): ?>
      <a href="/dashboard">РљР°Р±С–РЅРµС‚</a>
      <a href="/password">РџР°СЂРѕР»СЊ</a>
      <?php if ((\['role'] ?? '') === 'admin'): ?>
        <a href="/admin">РђРґРјС–РЅ</a>
        <a href="/admin/users">РљРѕСЂРёСЃС‚СѓРІР°С‡С–</a>
      <?php endif; ?>
      <form method="post" action="/logout" style="display:inline">
        <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
        <button type="submit">Р’РёР№С‚Рё</button>
      </form>
    <?php else: ?>
      <a href="/login">РЈРІС–Р№С‚Рё</a>
    <?php endif; ?>
  </nav>
</header>
