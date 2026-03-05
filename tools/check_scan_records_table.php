<?php
// Quick diagnostic script to check artifact_scan_records table
try {
    $pdo = new PDO('mysql:host=localhost;dbname=calapan_heritage;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    
    // Check if table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'artifact_scan_records'");
    $result = $stmt->fetch();
    
    if ($result) {
        echo "✓ Table EXISTS\n\n";
        
        // Show structure
        echo "Table Structure:\n";
        echo str_repeat("-", 50) . "\n";
        $stmt2 = $pdo->query('DESCRIBE artifact_scan_records');
        while($row = $stmt2->fetch(PDO::FETCH_ASSOC)) {
            printf("%-20s %-20s %s\n", $row['Field'], $row['Type'], $row['Null']);
        }
        
        // Count records
        $stmt3 = $pdo->query('SELECT COUNT(*) as cnt FROM artifact_scan_records');
        $count = $stmt3->fetch();
        echo "\nTotal records: " . $count['cnt'] . "\n";
        
        // Show recent records
        if ($count['cnt'] > 0) {
            echo "\nRecent 5 records:\n";
            echo str_repeat("-", 50) . "\n";
            $stmt4 = $pdo->query('SELECT * FROM artifact_scan_records ORDER BY scan_date DESC LIMIT 5');
            while($row = $stmt4->fetch(PDO::FETCH_ASSOC)) {
                echo "ID: {$row['id']}, Artifact: {$row['artifact_id']}, Date: {$row['scan_date']}, Method: {$row['access_method']}\n";
            }
        }
        
        // Test insert
        echo "\n" . str_repeat("=", 50) . "\n";
        echo "Testing INSERT...\n";
        $stmt5 = $pdo->prepare('INSERT INTO artifact_scan_records (artifact_id, scan_date, visitor_ip, device_type, access_method) VALUES (?, ?, ?, ?, ?)');
        $testResult = $stmt5->execute([1, date('Y-m-d H:i:s'), '127.0.0.1', 'Test', 'direct_link']);
        
        if ($testResult) {
            echo "✓ INSERT successful! Insert ID: " . $pdo->lastInsertId() . "\n";
            // Delete the test record
            $pdo->exec("DELETE FROM artifact_scan_records WHERE visitor_ip = '127.0.0.1' AND device_type = 'Test'");
            echo "✓ Test record cleaned up\n";
        } else {
            echo "✗ INSERT failed\n";
        }
        
    } else {
        echo "✗ Table DOES NOT EXIST\n";
        echo "\nRun this SQL to create it:\n";
        echo file_get_contents(__DIR__ . '/../database/migrations/20251123_create_artifact_scan_records.sql');
    }
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
