<?php
declare(strict_types=1);

function app_config(): array {
  static \ = null;
  if (\ !== null) return \;

  \ = require __DIR__ . '/../config/config.php';
  \ = __DIR__ . '/../config/config.local.php';
  if (is_file(\)) {
    \ = require \;
    \ = array_replace_recursive(\, \);
  } else {
    \ = \;
  }
  return \;
}

function db(): PDO {
  static \ = null;
  if (\) return \;

  \ = app_config()['db'];
  \ = sprintf('mysql:host=%s;dbname=%s;charset=%s', \['host'], \['name'], \['charset']);
  \ = new PDO(\, \['user'], \['pass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
  return \;
}

function session_start_once(): void {
  if (session_status() === PHP_SESSION_ACTIVE) return;
  \ = app_config()['session'];
  session_name(\['name']);
  session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => (bool)\['secure'],
    'httponly' => (bool)\['httponly'],
    'samesite' => (string)\['samesite'],
  ]);
  session_start();
}

function h(string \): string { return htmlspecialchars(\, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function redirect(string \): void {
  header('Location: ' . \);
  exit;
}

function flash_set(string \, string \): void {
  \['_flash'][\] = \;
}

function flash_get(string \): ?string {
  if (!isset(\['_flash'][\])) return null;
  \ = \['_flash'][\];
  unset(\['_flash'][\]);
  return \;
}
