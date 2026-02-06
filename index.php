<?php
declare(strict_types=1);

require_once __DIR__ . '/app/core.php';
require_once __DIR__ . '/app/auth.php';

session_start_once();

\ = require __DIR__ . '/app/routes.php';

\ = \['REQUEST_METHOD'] ?? 'GET';
\ = parse_url(\['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if (\ !== '/' && str_ends_with(\, '/')) {
  \ = rtrim(\, '/');
}

\ = \[\][\] ?? null;
if (\ === null) {
  http_response_code(404);
  echo '404 Not Found';
  exit;
}

\ = __DIR__ . '/app/pages/' . \ . '.php';
if (!is_file(\)) {
  http_response_code(500);
  echo '500 Missing page: ' . htmlspecialchars(\);
  exit;
}

require \;
