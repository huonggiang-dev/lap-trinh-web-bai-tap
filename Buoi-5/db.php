<?php
function db(): PDO {
    $config = require __DIR__ . '/config.php';
    return new PDO(
        'mysql:host=localhost;dbname=newsdb;charset=utf8mb4',
        $config['user'],
        $config['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
}