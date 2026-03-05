<?php
// Simple CLI migration runner — adds Pending and Draft to artifacts.status enum
define('PREVENT_DIRECT_ACCESS', true);
require_once __DIR__ . '/../app/config/database.php';

if (!isset($database['main'])) {
    echo "Database configuration not found in app/config/database.php\n";
    exit(1);
}

$db = $database['main'];
$driver = strtolower($db['driver']);
try {
    if ($driver === 'mysql') {
        $dsn = "mysql:host={$db['hostname']};dbname={$db['database']};port={$db['port']};charset={$db['charset']}";
    } else {
        echo "This migration runner currently supports MySQL only.\n";
        exit(1);
    }

    $pdo = new PDO($dsn, $db['username'], $db['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $sql = file_get_contents(__DIR__ . '/../database/migrations/20251120_add_status_values.sql');
    if ($sql === false) {
        echo "Migration SQL not found.\n";
        exit(1);
    }

    echo "Applying migration: add Pending and Draft to artifacts.status...\n";
    $pdo->exec($sql);
    echo "Migration applied successfully.\n";
} catch (PDOException $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
    exit(1);
}
