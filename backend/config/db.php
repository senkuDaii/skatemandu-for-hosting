<?php
// Database configuration for Skatemandu


$DB_CONFIG = [
    'host' => '127.0.0.1',
    'dbname' => 'skatemandu',
    'user' => 'root',
    'pass' => '',
    'charset' => 'utf8mb4',
];

function getPDO(): PDO
{
    global $DB_CONFIG;

    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', $DB_CONFIG['host'], $DB_CONFIG['dbname'], $DB_CONFIG['charset']);

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $pdo = new PDO($dsn, $DB_CONFIG['user'], $DB_CONFIG['pass'], $options);
    } catch (PDOException $e) {
        die('Database connection failed: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
    }

    return $pdo;
}
