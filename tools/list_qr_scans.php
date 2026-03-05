<?php
// Usage: php tools/list_qr_scans.php [limit]
$limit = isset($argv[1]) && is_numeric($argv[1]) ? (int)$argv[1] : 20;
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
    $sql = "SELECT id, artifact_id, qr_type, scan_date, visitor_ip, device_type FROM qr_scans ORDER BY scan_date DESC LIMIT ?";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (empty($rows)) {
        echo "No QR scan rows found.\n";
        exit(0);
    }
    echo json_encode($rows, JSON_PRETTY_PRINT) . "\n";
} catch (Throwable $e) {
    fwrite(STDERR, "Error: " . $e->getMessage() . "\n");
    exit(2);
}
