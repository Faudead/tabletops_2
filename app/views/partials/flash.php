<?php
declare(strict_types=1);
\ = flash_get('error');
\  = flash_get('success');
?>
<?php if (\): ?>
  <div class="flash flash-error"><?= h(\) ?></div>
<?php endif; ?>
<?php if (\): ?>
  <div class="flash flash-success"><?= h(\) ?></div>
<?php endif; ?>
