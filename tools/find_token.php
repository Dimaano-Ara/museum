<?php
// Usage: php tools/find_token.php <token>
if ($argc < 2) {
    echo "Usage: php tools/find_token.php <token>\n";
    exit(1);
}
$token = $argv[1];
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
    $sql = "SELECT id, name, qr_token_info, qr_token_ar, qr_code_info, qr_code_ar FROM artifacts WHERE qr_token_info = ? OR qr_token_ar = ? LIMIT 10";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$token, $token]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (empty($rows)) {
        echo "No artifact found for token: {$token}\n";
        exit(0);
    }
    echo json_encode($rows, JSON_PRETTY_PRINT) . "\n";
} catch (Throwable $e) {
    fwrite(STDERR, "Error: " . $e->getMessage() . "\n");
    exit(2);
}
