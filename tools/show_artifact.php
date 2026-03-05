<?php
// Usage: php tools/show_artifact.php <id>
if ($argc < 2) {
    echo "Usage: php tools/show_artifact.php <artifact_id>\n";
    exit(1);
}
$id = (int)$argv[1];
$cfg = [
    'host' => '127.0.0.1',
    'port' => 3306,
    'db' => 'calapan_heritage',
    'user' => 'root',
    'pass' => ''
];
try {
    $dsn = "mysql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['db']};charset=utf8mb4";
    $pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $sql = "SELECT id, name, qr_token_info, qr_token_ar, qr_code_info, qr_code_ar FROM artifacts WHERE id = ? LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        echo "No artifact with id={$id}\n";
        exit(0);
    }
    echo json_encode($row, JSON_PRETTY_PRINT) . "\n";
} catch (Throwable $e) {
    fwrite(STDERR, "Error: " . $e->getMessage() . "\n");
    exit(2);
}
