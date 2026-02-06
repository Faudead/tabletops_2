<?php
declare(strict_types=1);

return [
  'GET' => [
    '/' => 'home',
    '/login' => 'login',
    '/dashboard' => 'dashboard',
    '/password' => 'password',
    '/admin' => 'admin',
    '/admin/users' => 'admin_users',
    '/setup' => 'setup',
  ],
  'POST' => [
    '/login' => 'login',
    '/logout' => 'logout',
    '/password' => 'password',
    '/admin/users/create' => 'admin_users',
    '/admin/users/reset-password' => 'admin_users',
    '/admin/users/toggle-active' => 'admin_users',
    '/setup' => 'setup',
  ],
];
