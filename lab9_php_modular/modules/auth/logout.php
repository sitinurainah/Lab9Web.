<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(route_url('dashboard'));
}

verify_csrf();
$_SESSION = [];
session_destroy();
setcookie(session_name(), '', [
    'expires' => time() - 3600,
    'path' => '/',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);
redirect(route_url('login'));
