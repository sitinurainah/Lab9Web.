<?php
$pdo = database();
$errors = [];
$name = '';
$email = '';
$hasUsers = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$hasUsers) {
    verify_csrf();
    $name = post_value('name');
    $email = post_value('email');
    $password = $_POST['password'] ?? '';
    $password = is_string($password) ? $password : '';
    $confirmation = $_POST['password_confirmation'] ?? '';
    $confirmation = is_string($confirmation) ? $confirmation : '';

    if ($name === '' || mb_strlen($name, 'UTF-8') > 100) {
        $errors[] = 'Nama wajib diisi dan maksimal 100 karakter.';
    }
    if (!validasiEmail($email) || strlen($email) > 190) {
        $errors[] = 'Masukkan alamat email yang valid.';
    }
    if (!validasiKataSandi($password)) {
        $errors[] = 'Kata sandi harus sepanjang 10 hingga 72 byte.';
    }
    if ($password !== $confirmation) {
        $errors[] = 'Konfirmasi kata sandi tidak cocok.';
    }

    if ($errors === []) {
        $lock = (int) $pdo->query("SELECT GET_LOCK('lab9_php_modular_first_admin', 5)")->fetchColumn();
        if ($lock !== 1) {
            $errors[] = 'Setup sedang digunakan. Silakan coba lagi.';
        } else {
            try {
                $hasUsers = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0;
                if ($hasUsers) {
                    $errors[] = 'Akun administrator sudah dibuat. Silakan login.';
                } else {
                    $statement = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)');
                    $statement->execute([
                        'name' => $name,
                        'email' => $email,
                        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                    ]);
                    $_SESSION['user'] = [
                        'id' => (int) $pdo->lastInsertId(),
                        'name' => $name,
                        'email' => $email,
                    ];
                    unset($_SESSION['_csrf_token']);
                    session_regenerate_id(true);
                }
            } finally {
                $pdo->query("SELECT RELEASE_LOCK('lab9_php_modular_first_admin')");
            }

            if (!$hasUsers && $errors === []) {
                flash('Akun administrator berhasil dibuat.');
                redirect(route_url());
            }
        }
    }
}
?>
<section class="panel">
    <h1>Setup Administrator</h1>
    <?php if ($hasUsers): ?>
        <p>Akun administrator sudah dibuat. Setup awal tidak dapat dijalankan kembali.</p>
        <a class="button" href="<?php echo e(route_url('login')); ?>">Ke halaman login</a>
    <?php else: ?>
        <p>Buat akun pertama. Halaman setup akan terkunci setelah akun berhasil dibuat.</p>
        <?php if ($errors !== []): ?>
            <div class="alert alert-error" role="alert">
                <?php foreach ($errors as $error): ?><p><?php echo e($error); ?></p><?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form method="post" action="<?php echo e(route_url('setup')); ?>">
            <?php echo csrf_field(); ?>
            <label for="name">Nama</label>
            <input id="name" name="name" maxlength="100" required value="<?php echo e($name); ?>">

            <label for="email">Email</label>
            <input id="email" name="email" type="email" maxlength="190" required autocomplete="username" value="<?php echo e($email); ?>">

            <label for="password">Kata sandi (10-72 byte)</label>
            <input id="password" name="password" type="password" minlength="10" maxlength="72" required autocomplete="new-password">

            <label for="password_confirmation">Ulangi kata sandi</label>
            <input id="password_confirmation" name="password_confirmation" type="password" minlength="10" maxlength="72" required autocomplete="new-password">

            <div class="actions">
                <button class="button" type="submit">Buat Administrator</button>
            </div>
        </form>
    <?php endif; ?>
</section>
