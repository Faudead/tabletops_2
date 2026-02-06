<?php
declare(strict_types=1);

require_once __DIR__ . '/core.php';

function csrf_token(): string {
  if (empty(\['_csrf'])) {
    \['_csrf'] = bin2hex(random_bytes(16));
  }
  return \['_csrf'];
}

function csrf_verify(?string \): bool {
  return is_string(\) && !empty(\['_csrf']) && hash_equals(\['_csrf'], \);
}

function current_user(): ?array {
  if (empty(\['user_id'])) return null;
  \ = db()->prepare('SELECT id, email, display_name, role, active, must_change_password FROM users WHERE id = ? LIMIT 1');
  \->execute([ (int)\['user_id'] ]);
  \ = \->fetch();
  return \ ?: null;
}

function require_auth(): array {
  \ = current_user();
  if (!\ || (int)\['active'] !== 1) {
    flash_set('error', 'РџРѕС‚СЂС–Р±РЅРѕ СѓРІС–Р№С‚Рё РІ СЃРёСЃС‚РµРјСѓ.');
    redirect('/login');
  }
  return \;
}

function require_admin(): array {
  \ = require_auth();
  if ((\['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo '403 Forbidden';
    exit;
  }
  return \;
}

function login_attempt(string \, string \): bool {
  \ = db()->prepare('SELECT id, password_hash, active FROM users WHERE email = ? LIMIT 1');
  \->execute([\]);
  \ = \->fetch();
  if (!\) return false;
  if ((int)\['active'] !== 1) return false;
  if (!password_verify(\, (string)\['password_hash'])) return false;

  session_regenerate_id(true);
  \['user_id'] = (int)\['id'];
  return true;
}

function logout(): void {
  \ = [];
  if (ini_get('session.use_cookies')) {
    \ = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
      \['path'], \['domain'] ?? '',
      (bool)\['secure'], (bool)\['httponly']
    );
  }
  session_destroy();
}
