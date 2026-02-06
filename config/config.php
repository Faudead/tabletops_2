<?php
declare(strict_types=1);

return [
  'app' => [
    'env' => 'dev', // dev|prod
  ],
  'db' => [
    'host' => 'localhost',
    'name' => 'your_db_name',
    'user' => 'your_db_user',
    'pass' => 'your_db_pass',
    'charset' => 'utf8mb4',
  ],
  'session' => [
    'name' => 'tt_sess',
    'secure' => (!empty(\['HTTPS']) && \['HTTPS'] !== 'off'),
    'httponly' => true,
    'samesite' => 'Lax',
  ],
  'setup' => [
    # IMPORTANT: set a long random key here for /setup?key=...
    'key' => 'CHANGE_ME_LONG_RANDOM_KEY',
  ],
];
