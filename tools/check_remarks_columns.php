<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=calapan_heritage', 'root', '');
    $stmt = $pdo->query('DESCRIBE daily_remarks');
    echo "Daily Remarks Table Columns:\n";
    echo "============================\n";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo $row['Field'] . "\n";
    }
    
    echo "\n\nSample Data:\n";
    echo "============\n";
    $stmt2 = $pdo->query('SELECT * FROM daily_remarks LIMIT 1');
    $sample = $stmt2->fetch(PDO::FETCH_ASSOC);
    if ($sample) {
        foreach ($sample as $key => $value) {
            echo "$key: " . (strlen($value ?? '') > 50 ? substr($value, 0, 50) . '...' : ($value ?? 'NULL')) . "\n";
        }
    }
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
