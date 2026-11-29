<?php
$contactEmail = 'kontak@example.com';
$isContactEmailValid = validasiEmail($contactEmail);
?>
<section class="panel">
    <h1>Kontak</h1>
    <p>Gunakan informasi kontak berikut untuk menghubungi pengelola aplikasi.</p>
    <?php if ($isContactEmailValid): ?>
        <p>Email contoh: <a href="mailto:<?php echo e($contactEmail); ?>"><?php echo e($contactEmail); ?></a></p>
    <?php else: ?>
        <p class="alert alert-error">Alamat email kontak belum valid.</p>
    <?php endif; ?>
    <p class="muted">Ganti alamat contoh ini dengan alamat email kontak yang sebenarnya.</p>
</section>
