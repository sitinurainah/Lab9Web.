<?php
$profileText = 'Aplikasi PHP Modular dibuat untuk latihan Pemrograman Web. Struktur proyek memisahkan konfigurasi database, helper, template tampilan, modul autentikasi, dan modul pengguna agar kode lebih mudah dirawat.';
$profileSummary = ringkasTeks($profileText, 150);
?>
<section class="panel">
    <h1>Profil</h1>
    <p><?php echo e($profileSummary); ?></p>
    <h2>Struktur aplikasi</h2>
    <ul class="feature-list">
        <li>Template header dan footer dipakai bersama.</li>
        <li>Helper fungsi terpusat di <code>helpers/functions.php</code>.</li>
        <li>Halaman diarahkan melalui router dengan daftar rute yang diizinkan.</li>
        <li>Modul pengguna hanya tersedia setelah login.</li>
    </ul>
    <a class="button" href="<?php echo e(route_url('contact')); ?>">Ke halaman Kontak</a>
</section>
