<section class="panel">
    <h1>Dashboard</h1>
    <?php if (is_logged_in()): ?>
        <p>Selamat datang, <?php echo e(current_user()['name']); ?>. Akun Anda sudah bisa mengelola pengguna.</p>
        <a class="button" href="<?php echo e(route_url('users')); ?>">Kelola Pengguna</a>
    <?php else: ?>
        <p>Silakan login untuk mengelola pengguna. Jika ini pertama kali menjalankan aplikasi, buat akun administrator terlebih dahulu.</p>
        <div class="actions">
            <a class="button" href="<?php echo e(route_url('login')); ?>">Login</a>
            <a class="button button-secondary" href="<?php echo e(route_url('setup')); ?>">Setup Administrator</a>
        </div>
    <?php endif; ?>
</section>
