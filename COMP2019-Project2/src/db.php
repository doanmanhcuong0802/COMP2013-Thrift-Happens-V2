<?php
declare(strict_types=1);

function connect(): PDO
{
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $name = getenv('DB_NAME') ?: 'comp2019';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS');

    if ($pass === false) {
        $pass = '';
    }

    $dsn = 'mysql:host=' . $host
        . ';dbname=' . $name
        . ';charset=utf8mb4';

    return new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}
