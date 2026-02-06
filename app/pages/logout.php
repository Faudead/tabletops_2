<?php
declare(strict_types=1);

if (\['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo '405 Method Not Allowed';
  exit;
}
if (!csrf_verify(\['csrf'] ?? null)) {
  flash_set('error', 'CSRF С‚РѕРєРµРЅ РЅРµРґС–Р№СЃРЅРёР№.');
  redirect('/dashboard');
}
logout();
flash_set('success', 'Р’Рё РІРёР№С€Р»Рё Р· СЃРёСЃС‚РµРјРё.');
redirect('/login');
