<?php
declare(strict_types=1);

function order_database(): PDO
{
    static $connection = null;
    if ($connection instanceof PDO) {
        return $connection;
    }

    $host = getenv('FOODIEHUB_DB_HOST') ?: '127.0.0.1';
    $name = getenv('FOODIEHUB_DB_NAME') ?: 'foodiehub';
    $user = getenv('FOODIEHUB_DB_USER') ?: 'root';
    $password = getenv('FOODIEHUB_DB_PASSWORD');

    $connection = new PDO(
        "mysql:host={$host};dbname={$name};charset=utf8mb4",
        $user,
        $password === false ? '' : $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    return $connection;
}
