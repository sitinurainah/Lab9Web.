<?php
$id = request_id();

if ($id === null) {
    http_response_code(400);
    ?>
    <section class="panel"><h1>Permintaan tidak valid</h1><p>ID pengguna tidak valid.</p></section>
    <?php
    return;
}

$statement = database()->prepare('SELECT id, name, email FROM users WHERE id = :id');
$statement->execute(['id' => $id]);
$user = $statement->fetch();

if ($user === false) {
    http_response_code(404);
    ?>
    <section class="panel"><h1>Pengguna tidak ditemukan</h1><p><a href="<?php echo e(route_url('users')); ?>">Kembali ke daftar pengguna</a></p></section>
    <?php
    return;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if ((int) current_user()['id'] === $id) {
        flash('Anda tidak dapat menghapus akun yang sedang digunakan.', 'error');
    } else {
        $statement = database()->prepare('DELETE FROM users WHERE id = :id');
        $statement->execute(['id' => $id]);
        flash('Pengguna berhasil dihapus.');
    }
    redirect(route_url('users'));
}
?>
<section class="panel">
    <h1>Hapus Pengguna</h1>
    <p>Yakin ingin menghapus akun <strong><?php echo e($user['name']); ?></strong> (<?php echo e($user['email']); ?>)?</p>
    <form method="post" action="<?php echo e(route_url('user-delete', ['id' => $id])); ?>" data-confirm="Hapus pengguna ini secara permanen?">
        <?php echo csrf_field(); ?>
        <div class="actions">
            <button class="button button-danger" type="submit">Hapus Pengguna</button>
            <a class="button button-secondary" href="<?php echo e(route_url('users')); ?>">Batal</a>
        </div>
    </form>
</section>
