<?php
declare(strict_types=1);

\ = require_auth();

\ = 'РљР°Р±С–РЅРµС‚';
ob_start();
?>
<div class="card">
  <h1>РљР°Р±С–РЅРµС‚</h1>
  <p>Р’С–С‚Р°СЋ, <?= h((string)(\['display_name'] ?? \['email'])) ?>.</p>
</div>
<?php
\ = ob_get_clean();
require __DIR__ . '/../views/layout.php';
