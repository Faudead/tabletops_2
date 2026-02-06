<?php
declare(strict_types=1);

\ = require_admin();

\ = 'РђРґРјС–РЅРєР°';
ob_start();
?>
<div class="card">
  <h1>РђРґРјС–РЅРєР°</h1>
  <p>РљРµСЂСѓРІР°РЅРЅСЏ РєРѕСЂРёСЃС‚СѓРІР°С‡Р°РјРё: <a href="/admin/users">/admin/users</a></p>
</div>
<?php
\ = ob_get_clean();
require __DIR__ . '/../views/layout.php';
