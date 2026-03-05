<?php
// Check artifacts table structure
try {
    $pdo = new PDO('mysql:host=localhost;dbname=calapan_heritage;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    
    echo "Current artifacts table structure:\n";
    echo str_repeat("=", 70) . "\n";
    
    $stmt = $pdo->query('DESCRIBE artifacts');
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        printf("%-30s %-30s %s\n", $row['Field'], $row['Type'], $row['Null']);
    }
    
    echo "\n" . str_repeat("=", 70) . "\n";
    echo "Checking if 'additional_message' column exists...\n";
    
    $check = $pdo->query("SHOW COLUMNS FROM artifacts LIKE 'additional_message'");
    if ($check->rowCount() > 0) {
        echo "✓ Column 'additional_message' EXISTS\n";
    } else {
        echo "✗ Column 'additional_message' DOES NOT EXIST\n";
        echo "\nAdding column...\n";
        
        $pdo->exec("ALTER TABLE artifacts ADD COLUMN additional_message VARCHAR(500) NULL AFTER status");
        echo "✓ Column 'additional_message' added successfully!\n";
    }
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
