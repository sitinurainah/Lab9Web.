<?php
$users = database()->query('SELECT id, name, email, created_at FROM users ORDER BY id DESC')->fetchAll();
?>
<section class="panel">
    <h1>Daftar Pengguna</h1>
    <p>Jumlah pengguna: <?php echo count($users); ?></p>
    <p><a class="button" href="<?php echo e(route_url('user-add')); ?>">Tambah Pengguna</a></p>

    <?php if ($users === []): ?>
        <p>Belum ada pengguna.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Nama</th><th>Email</th><th>Dibuat</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo e($user['name']); ?></td>
                            <td><?php echo e($user['email']); ?></td>
                            <td><?php echo e($user['created_at']); ?></td>
                            <td class="table-actions">
                                <a href="<?php echo e(route_url('user-edit', ['id' => $user['id']])); ?>">Edit</a>
                                <?php if ((int) $user['id'] !== (int) current_user()['id']): ?>
                                    <form method="post" action="<?php echo e(route_url('user-delete', ['id' => $user['id']])); ?>" data-confirm="Hapus pengguna ini?">
                                        <?php echo csrf_field(); ?>
                                        <button class="link-button danger" type="submit">Hapus</button>
                                    </form>
                                <?php else: ?>
                                    <span class="muted">Akun Anda</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
