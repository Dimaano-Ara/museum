<?php
// tools/test_scan_record_db.php
// Diagnostic script for artifact_scan_records table

// DO NOT block direct access for this diagnostic script
include_once __DIR__ . '/../app/config/database.php';

// Use config from app/config/database.php
$db_host = $db['default']['hostname'] ?? 'localhost';
$db_name = $db['default']['database'] ?? 'app_dev_hihi';
$db_user = $db['default']['username'] ?? 'root';
$db_pass = $db['default']['password'] ?? '';
$db_charset = $db['default']['char_set'] ?? 'utf8mb4';

try {
    $dsn = "mysql:host=$db_host;dbname=$db_name;charset=$db_charset";
    $pdo = new PDO($dsn, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    echo "<h3>Connected to DB: $db_name</h3>";

    // Test insert
    $test_data = [
        'artifact_id' => 9999,
        'qr_type' => 'Test Insert',
        'scan_date' => date('Y-m-d H:i:s'),
        'visitor_ip' => '127.0.0.1',
        'device_type' => 'Diagnostic',
    ];
    $sql = "INSERT INTO artifact_scan_records (artifact_id, qr_type, scan_date, visitor_ip, device_type) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $ok = $stmt->execute(array_values($test_data));
    echo $ok ? "<p>Test insert succeeded.</p>" : "<p>Test insert failed.</p>";

    // Fetch last 10 records
    $sql = "SELECT * FROM artifact_scan_records ORDER BY scan_date DESC LIMIT 10";
    $rows = $pdo->query($sql)->fetchAll();
    echo "<h4>Last 10 scan records:</h4><pre>";
    print_r($rows);
    echo "</pre>";
} catch (Exception $e) {
    echo "<h3>DB Error:</h3><pre>" . $e->getMessage() . "</pre>";
}
?>
