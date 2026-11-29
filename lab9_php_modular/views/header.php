<?php
$requestedPage = $_GET['page'] ?? 'home';
$activePage = is_string($requestedPage) ? $requestedPage : 'home';
$activePage = $activePage === 'dashboard' ? 'home' : $activePage;
$currentUser = current_user();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi PHP Modular</title>
    <link rel="stylesheet" href="<?php echo e(asset_url('assets/css/style.css')); ?>">
</head>
<body>
<div class="container">
    <header class="site-header">
        <a class="brand" href="<?php echo e(route_url('home')); ?>">Aplikasi PHP Modular</a>
        <p>Pemrograman Web Modular</p>
    </header>

    <nav class="site-nav" aria-label="Navigasi utama">
        <a href="<?php echo e(route_url('home')); ?>"<?php echo $activePage === 'home' ? ' aria-current="page"' : ''; ?>>Home</a>
        <a href="<?php echo e(route_url('profile')); ?>"<?php echo $activePage === 'profile' ? ' aria-current="page"' : ''; ?>>Profil</a>
        <a href="<?php echo e(route_url('contact')); ?>"<?php echo $activePage === 'contact' ? ' aria-current="page"' : ''; ?>>Kontak</a>
        <?php if ($currentUser !== null): ?>
            <a href="<?php echo e(route_url('users')); ?>"<?php echo in_array($activePage, ['users', 'user-add', 'user-edit', 'user-delete'], true) ? ' aria-current="page"' : ''; ?>>Pengguna</a>
            <span class="nav-user">Masuk sebagai <?php echo e($currentUser['name']); ?></span>
            <form class="nav-logout" method="post" action="<?php echo e(route_url('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button class="link-button" type="submit">Logout</button>
            </form>
        <?php else: ?>
            <a href="<?php echo e(route_url('login')); ?>"<?php echo $activePage === 'login' ? ' aria-current="page"' : ''; ?>>Login</a>
        <?php endif; ?>
    </nav>

    <main>
        <?php echo render_flash(); ?>
