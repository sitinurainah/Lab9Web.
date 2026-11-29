<?php
$price = 250000.0;
$discountRate = 15.0;
$discountAmount = hitungDiskon($price, $discountRate);
$shortIntroduction = ringkasTeks(
    'Aplikasi ini menunjukkan penggunaan template PHP bersama, helper function, router aman, dan modul CRUD pengguna.',
    100
);
?>
<section class="panel">
    <h1>Home</h1>
    <p><?php echo e($shortIntroduction); ?></p>
    <p>Halaman Home, Profil, dan Kontak memakai header serta footer yang sama.</p>

    <div class="info-card">
        <h2>Contoh perhitungan diskon</h2>
        <p>Harga awal: <strong><?php echo e(formatRupiah($price)); ?></strong></p>
        <p>Diskon <?php echo e((string) $discountRate); ?>%: <strong><?php echo e(formatRupiah($discountAmount)); ?></strong></p>
        <p>Harga setelah diskon: <strong><?php echo e(formatRupiah($price - $discountAmount)); ?></strong></p>
    </div>

    <div class="actions">
        <a class="button" href="<?php echo e(route_url('profile')); ?>">Lihat Profil</a>
        <a class="button button-secondary" href="<?php echo e(route_url('contact')); ?>">Hubungi Kami</a>
        <?php if (is_logged_in()): ?>
            <a class="button button-secondary" href="<?php echo e(route_url('users')); ?>">Kelola Pengguna</a>
        <?php else: ?>
            <a class="button button-secondary" href="<?php echo e(route_url('login')); ?>">Login / Setup</a>
        <?php endif; ?>
    </div>
</section>
