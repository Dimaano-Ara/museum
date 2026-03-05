<?php
// Verify that scans are being recorded properly
try {
    $pdo = new PDO('mysql:host=localhost;dbname=calapan_heritage;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    
    echo "Latest 10 scan records:\n";
    echo str_repeat("=", 80) . "\n";
    
    $stmt = $pdo->query('SELECT * FROM artifact_scan_records ORDER BY scan_date DESC LIMIT 10');
    $count = 0;
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $count++;
        printf("%d. ID:%d | Artifact:%d | Date:%s | Method:%s | IP:%s\n", 
            $count, 
            $row['id'], 
            $row['artifact_id'], 
            $row['scan_date'], 
            $row['access_method'],
            $row['visitor_ip'] ?? 'N/A'
        );
    }
    
    if ($count === 0) {
        echo "No records found.\n";
    }
    
    echo "\n" . str_repeat("=", 80) . "\n";
    echo "Scans recorded TODAY (" . date('Y-m-d') . "):\n";
    $stmt2 = $pdo->query("SELECT COUNT(*) as cnt FROM artifact_scan_records WHERE DATE(scan_date) = CURDATE()");
    $today = $stmt2->fetch();
    echo "Total: " . $today['cnt'] . "\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
