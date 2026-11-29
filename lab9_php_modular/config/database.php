<?php

function database(): PDO
{
    static $connection;

    if ($connection instanceof PDO) {
        return $connection;
    }

    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $portValue = getenv('DB_PORT') ?: '3306';
    $name = getenv('DB_NAME') ?: 'lab9_php_modular';
    $user = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASSWORD') ?: '';
    $port = filter_var($portValue, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]);

    if ($port === false) {
        throw new PDOException('DB_PORT harus berupa port MySQL yang valid.');
    }
    if (!preg_match('/\A[A-Za-z0-9_]{1,64}\z/', $name)) {
        throw new PDOException('DB_NAME hanya boleh berisi huruf, angka, dan garis bawah.');
    }

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
    try {
        $connection = new PDO($dsn, $user, $password, $options);
    } catch (PDOException $exception) {
        if ((int) ($exception->errorInfo[1] ?? 0) !== 1049) {
            throw $exception;
        }

        $server = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $password, $options);
        $quotedName = '`' . str_replace('`', '``', $name) . '`';
        $server->exec("CREATE DATABASE IF NOT EXISTS {$quotedName} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $connection = new PDO($dsn, $user, $password, $options);
    }

    if ($connection->query("SHOW TABLES LIKE 'users'")->fetchColumn() === false) {
        $connection->exec(
            'CREATE TABLE users (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(190) NOT NULL UNIQUE,
                password_hash VARCHAR(255) NOT NULL,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );
    }

    return $connection;
}
