<?php
$errors = [];
$name = '';
$email = '';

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
    if (!validasiKataSandi($password)) {
        $errors[] = 'Kata sandi harus sepanjang 10 hingga 72 byte.';
    }

    if ($errors === []) {
        try {
            $statement = database()->prepare('INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)');
            $statement->execute([
                'name' => $name,
                'email' => $email,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            flash('Pengguna berhasil ditambahkan.');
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
    <h1>Tambah Pengguna</h1>
    <?php if ($errors !== []): ?>
        <div class="alert alert-error" role="alert">
            <?php foreach ($errors as $error): ?><p><?php echo e($error); ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>
    <form method="post" action="<?php echo e(route_url('user-add')); ?>">
        <?php echo csrf_field(); ?>
        <label for="name">Nama</label>
        <input id="name" name="name" maxlength="100" required value="<?php echo e($name); ?>">

        <label for="email">Email</label>
        <input id="email" name="email" type="email" maxlength="190" required value="<?php echo e($email); ?>">

        <label for="password">Kata sandi (10-72 byte)</label>
        <input id="password" name="password" type="password" minlength="10" maxlength="72" required autocomplete="new-password">

        <div class="actions">
            <button class="button" type="submit">Simpan Pengguna</button>
            <a class="button button-secondary" href="<?php echo e(route_url('users')); ?>">Batal</a>
        </div>
    </form>
</section>
