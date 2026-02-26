<?php
/**
 * Database connection configuration for Ethiopharma.
 *
 * Credentials are loaded from environment variables:
 *   DB_HOST  — MySQL host (defaults to localhost)
 *   DB_NAME  — Database name (defaults to ethiopharma)
 *   DB_USER  — Database username  (required)
 *   DB_PASS  — Database credential (required)
 */

$config = [
    'host'   => getenv('DB_HOST') ?: 'localhost',
    'dbname' => getenv('DB_NAME') ?: 'ethiopharma',
    'user'   => getenv('DB_USER'),
    'cred'   => getenv('DB_PASS'),
];

foreach (['user', 'cred'] as $key) {
    if (empty($config[$key])) {
        die("Required environment variable is not set: $key");
    }
}

$dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $config['host'], $config['dbname']);

try {
    $pdo = new PDO($dsn, $config['user'], $config['cred'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}
