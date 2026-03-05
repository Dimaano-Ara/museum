<?php
/**
 * Add status column to daily_remarks table
 */

try {
    $pdo = new PDO('mysql:host=localhost;dbname=calapan_heritage;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    
    echo "Connected to database.\n";
    
    // Check if status column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM daily_remarks LIKE 'status'");
    $exists = $stmt->fetch();
    
    if ($exists) {
        echo "Status column already exists.\n";
    } else {
        // Add status column after checked_by
        $pdo->exec("ALTER TABLE daily_remarks ADD COLUMN status ENUM('Pending', 'Completed') DEFAULT 'Pending' AFTER checked_by");
        echo "✓ Added status column to daily_remarks table.\n";
    }
    
    echo "\nMigration completed successfully!\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
