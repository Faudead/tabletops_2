<?php
declare(strict_types=1);
/** @var string \ */
/** @var string \ */
?>
<!doctype html>
<html lang="uk">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= h(\ ?? 'Admin Panel') ?></title>
  <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
  <?php require __DIR__ . '/partials/header.php'; ?>
  <main class="container">
    <?php require __DIR__ . '/partials/flash.php'; ?>
    <?= \ ?>
  </main>
  <?php require __DIR__ . '/partials/footer.php'; ?>
  <script src="/assets/js/app.js"></script>
</body>
</html>
