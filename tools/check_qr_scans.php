<?php
// Allow safe include of the app config (app/config/database.php)
if (!defined('PREVENT_DIRECT_ACCESS')) {
    define('PREVENT_DIRECT_ACCESS', true);
}
require __DIR__ . '/../app/config/database.php';

if (!isset($database['main'])) {
    echo "ERROR: DB config not found\n";
    exit(1);
}
$db = $database['main'];
$host = $db['hostname'] ?? '127.0.0.1';
$port = $db['port'] ?? '3306';
$user = $db['username'] ?? '';
$pass = $db['password'] ?? '';
$name = $db['database'] ?? '';
$charset = $db['charset'] ?? 'utf8mb4';

$dsn = "mysql:host={$host};port={$port};dbname={$name};charset={$charset}";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Exception $e) {
    echo "DB CONNECT ERROR: " . $e->getMessage() . "\n";
    exit(1);
}

$artifactId = 7;
$stmt = $pdo->prepare('SELECT id, artifact_id, qr_type, scan_date, visitor_ip, device_type FROM qr_scans WHERE artifact_id = ? ORDER BY scan_date DESC LIMIT 50');
$stmt->execute([$artifactId]);
$rows = $stmt->fetchAll();

echo "Connected to DB: {$name} @ {$host}:{$port}\n";
echo "Rows found: " . count($rows) . "\n\n";
if (count($rows) > 0) {
    foreach ($rows as $r) {
        echo implode(" | ", [$r['id'] ?? '', $r['artifact_id'], $r['qr_type'] ?? '', $r['scan_date'] ?? '', $r['visitor_ip'] ?? '', $r['device_type'] ?? '']) . "\n";
    }
} else {
    echo "No rows returned for artifact_id={$artifactId}\n";
}

// Also show table columns
$cols = $pdo->query('SHOW COLUMNS FROM qr_scans')->fetchAll(PDO::FETCH_ASSOC);
echo "\nTable columns:\n";
foreach ($cols as $c) {
    echo $c['Field'] . " \t" . $c['Type'] . " \t" . $c['Null'] . "\n";
}

?>