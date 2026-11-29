<?php
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/config/database.php';
start_session();

$requestedPage = $_GET['page'] ?? 'home';
$page = is_string($requestedPage) ? $requestedPage : 'home';
$routes = [
    'home' => __DIR__ . '/views/home.php',
    'dashboard' => __DIR__ . '/views/dashboard.php',
    'profile' => __DIR__ . '/views/profile.php',
    'contact' => __DIR__ . '/views/contact.php',
    'users' => __DIR__ . '/modules/user/list.php',
    'user-add' => __DIR__ . '/modules/user/add.php',
    'user-edit' => __DIR__ . '/modules/user/edit.php',
    'user-delete' => __DIR__ . '/modules/user/delete.php',
    'login' => __DIR__ . '/modules/auth/login.php',
    'logout' => __DIR__ . '/modules/auth/logout.php',
    'setup' => __DIR__ . '/modules/auth/setup.php',
];
$pageExists = isset($routes[$page]);
$protectedPages = ['users', 'user-add', 'user-edit', 'user-delete'];

if (!$pageExists) {
    http_response_code(404);
    $page = 'not-found';
    $routeFile = __DIR__ . '/views/404.php';
} elseif (in_array($page, $protectedPages, true) && !is_logged_in()) {
    flash('Silakan login untuk mengakses modul pengguna.', 'error');
    redirect(route_url('login'));
} elseif ($page === 'login' && is_logged_in()) {
    redirect(route_url('home'));
} else {
    $routeFile = $routes[$page];
}

try {
    ob_start();
    require $routeFile;
    $content = (string) ob_get_clean();
} catch (PDOException $exception) {
    if (ob_get_level() > 0) {
        ob_end_clean();
    }
    error_log($exception->getMessage());
    http_response_code(500);
    $content = '<section class="panel"><h1>Database belum dapat diakses</h1><p>Pastikan MySQL XAMPP aktif dan pengaturan DB_HOST, DB_PORT, DB_NAME, DB_USER, serta DB_PASSWORD sudah benar.</p></section>';
}

require __DIR__ . '/views/header.php';
echo $content;
require __DIR__ . '/views/footer.php';
