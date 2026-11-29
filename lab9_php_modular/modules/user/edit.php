<?php
$id = request_id();
$errors = [];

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

$name = $user['name'];
$email = $user['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = post_value('name');
    $email = post_value('email');
    $password = $_POST['password'] ?? '';
    $password = is_string($password) ? $password : '';

    if ($name === '' || mb_strlen($name, 'UTF-8') > 100) {
        $errors[] = 'Nama wajib diisi dan maksimal 100 karakter.';
    }
    if (!validasiEmail($email) || strlen($email) > 190) {
        $errors[] = 'Masukkan alamat email yang valid (maksimal 190 karakter).';
    }
    if ($password !== '' && !validasiKataSandi($password)) {
        $errors[] = 'Kata sandi baru harus sepanjang 10 hingga 72 byte.';
    }

    if ($errors === []) {
        try {
            if ($password === '') {
                $statement = database()->prepare('UPDATE users SET name = :name, email = :email WHERE id = :id');
                $statement->execute(['name' => $name, 'email' => $email, 'id' => $id]);
            } else {
                $statement = database()->prepare('UPDATE users SET name = :name, email = :email, password_hash = :password_hash WHERE id = :id');
                $statement->execute([
                    'name' => $name,
                    'email' => $email,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                    'id' => $id,
                ]);
            }
            if ((int) current_user()['id'] === $id) {
                $_SESSION['user']['name'] = $name;
            }
            flash('Pengguna berhasil diperbarui.');
            redirect(route_url('users'));
        } catch (PDOException $exception) {
            if (is_duplicate_key($exception)) {
                $errors[] = 'Email tersebut sudah digunakan.';
            } else {
                throw $exception;
            }
        }
    }
}
?>
<section class="panel">
    <h1>Edit Pengguna</h1>
    <?php if ($errors !== []): ?>
        <div class="alert alert-error" role="alert">
            <?php foreach ($errors as $error): ?><p><?php echo e($error); ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>
    <form method="post" action="<?php echo e(route_url('user-edit', ['id' => $id])); ?>">
        <?php echo csrf_field(); ?>
        <label for="name">Nama</label>
        <input id="name" name="name" maxlength="100" required value="<?php echo e($name); ?>">

        <label for="email">Email</label>
        <input id="email" name="email" type="email" maxlength="190" required value="<?php echo e($email); ?>">

        <label for="password">Kata sandi baru (10-72 byte, kosongkan jika tidak diubah)</label>
        <input id="password" name="password" type="password" minlength="10" maxlength="72" autocomplete="new-password">

        <div class="actions">
            <button class="button" type="submit">Simpan Perubahan</button>
            <a class="button button-secondary" href="<?php echo e(route_url('users')); ?>">Batal</a>
        </div>
    </form>
</section>
