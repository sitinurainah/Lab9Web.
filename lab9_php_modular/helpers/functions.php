<?php

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function formatRupiah(float $amount): string
{
    if (!is_finite($amount)) {
        throw new InvalidArgumentException('Jumlah rupiah harus berupa angka yang valid.');
    }

    return 'Rp ' . number_format($amount, 0, ',', '.');
}

function hitungDiskon(float $price, float $percentage): float
{
    if (!is_finite($price) || $price < 0) {
        throw new InvalidArgumentException('Harga harus berupa angka positif atau nol.');
    }
    if (!is_finite($percentage) || $percentage < 0 || $percentage > 100) {
        throw new InvalidArgumentException('Persentase diskon harus berada di antara 0 dan 100.');
    }

    return round($price * ($percentage / 100));
}

function validasiEmail(string $email): bool
{
    return filter_var(trim($email), FILTER_VALIDATE_EMAIL) !== false;
}

function validasiKataSandi(string $password): bool
{
    $length = strlen($password);

    return $length >= 10 && $length <= 72;
}

function ringkasTeks(string $text, int $maxLength = 120): string
{
    if ($maxLength < 4) {
        throw new InvalidArgumentException('Batas ringkasan minimal 4 karakter.');
    }
    if (mb_strlen($text, 'UTF-8') <= $maxLength) {
        return $text;
    }

    return rtrim(mb_substr($text, 0, $maxLength - 3, 'UTF-8')) . '...';
}

function app_base_path(): string
{
    $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    $directory = dirname($scriptName);

    return $directory === '/' || $directory === '.' ? '' : rtrim($directory, '/');
}

function asset_url(string $path): string
{
    return app_base_path() . '/' . ltrim($path, '/');
}

function route_url(string $page = 'home', array $parameters = []): string
{
    $paths = [
        'home' => '/home',
        'dashboard' => '/dashboard',
        'profile' => '/profil',
        'contact' => '/kontak',
        'users' => '/pengguna',
        'user-add' => '/pengguna/tambah',
        'login' => '/login',
        'logout' => '/logout',
        'setup' => '/setup',
    ];

    if (in_array($page, ['user-edit', 'user-delete'], true)) {
        $id = filter_var($parameters['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            return app_base_path() . '/not-found';
        }
        unset($parameters['id']);
        $action = $page === 'user-edit' ? 'edit' : 'hapus';
        $path = '/pengguna/' . $id . '/' . $action;
    } else {
        $path = $paths[$page] ?? '/not-found';
    }

    $url = app_base_path() . $path;
    if ($parameters !== []) {
        $url .= '?' . http_build_query($parameters);
    }

    return $url;
}

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function redirect(string $url): void
{
    header('Location: ' . $url, true, 303);
    exit;
}

function flash(string $message, string $type = 'success'): void
{
    $_SESSION['_flash'] = [
        'message' => $message,
        'type' => in_array($type, ['success', 'error'], true) ? $type : 'error',
    ];
}

function take_flash(): ?array
{
    $message = $_SESSION['_flash'] ?? null;
    unset($_SESSION['_flash']);

    if (
        !is_array($message)
        || !isset($message['message'], $message['type'])
        || !is_string($message['message'])
        || !in_array($message['type'], ['success', 'error'], true)
    ) {
        return null;
    }

    return $message;
}

function render_flash(): string
{
    $notice = take_flash();
    if ($notice === null) {
        return '';
    }

    $role = $notice['type'] === 'error' ? 'alert' : 'status';

    return '<div class="alert alert-' . e($notice['type']) . '" role="' . $role . '">' .
        e($notice['message']) . '</div>';
}

function csrf_field(): string
{
    if (!isset($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }

    return '<input type="hidden" name="_csrf_token" value="' . e($_SESSION['_csrf_token']) . '">';
}

function verify_csrf(): void
{
    $submittedToken = $_POST['_csrf_token'] ?? null;
    $sessionToken = $_SESSION['_csrf_token'] ?? null;

    if (!is_string($submittedToken) || !is_string($sessionToken) || !hash_equals($sessionToken, $submittedToken)) {
        http_response_code(419);
        exit('Permintaan tidak valid atau sesi telah berakhir. Silakan kembali dan coba lagi.');
    }
}

function is_logged_in(): bool
{
    return isset($_SESSION['user']) && is_array($_SESSION['user']);
}

function current_user(): ?array
{
    return is_logged_in() ? $_SESSION['user'] : null;
}

function post_value(string $key): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value) ? trim($value) : '';
}

function request_id(): ?int
{
    $value = $_GET['id'] ?? null;
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    return $id === false ? null : $id;
}

function is_duplicate_key(PDOException $exception): bool
{
    return isset($exception->errorInfo[1]) && (int) $exception->errorInfo[1] === 1062;
}
