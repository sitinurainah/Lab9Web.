<?php
$pdo = database();
$hasUsers = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0;
$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = post_value('email');
    $password = $_POST['password'] ?? '';
    $password = is_string($password) ? $password : '';

    $user = false;
    if (validasiEmail($email) && strlen($password) <= 72) {
        $statement = $pdo->prepare('SELECT id, name, email, password_hash FROM users WHERE email = :email');
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();
    }

    if ($user !== false && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        unset($_SESSION['_csrf_token']);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
        ];
        flash('Login berhasil. Selamat datang, ' . $user['name'] . '.');
        redirect(route_url());
    }

    $error = 'Email atau kata sandi tidak cocok.';
}
?>
<section class="panel">
    <h1>Login</h1>
    <?php if (!$hasUsers): ?>
        <p>Belum ada akun. Buat akun administrator pertama untuk mulai menggunakan aplikasi.</p>
        <a class="button" href="<?php echo e(route_url('setup')); ?>">Setup Administrator</a>
    <?php else: ?>
        <?php if ($error !== ''): ?><div class="alert alert-error" role="alert"><?php echo e($error); ?></div><?php endif; ?>
        <form method="post" action="<?php echo e(route_url('login')); ?>">
            <?php echo csrf_field(); ?>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" maxlength="190" required autocomplete="username" value="<?php echo e($email); ?>">

            <label for="password">Kata sandi</label>
            <input id="password" name="password" type="password" maxlength="72" required autocomplete="current-password">

            <div class="actions">
                <button class="button" type="submit">Login</button>
            </div>
        </form>
    <?php endif; ?>
</section>
