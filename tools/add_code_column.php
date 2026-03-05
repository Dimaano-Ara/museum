<?php
// Check if code column exists and add if needed
$pdo = new PDO('mysql:host=localhost;dbname=calapan_heritage;charset=utf8mb4', 'root', '');

echo "Checking for 'code' column...\n";
$stmt = $pdo->query("SHOW COLUMNS FROM artifacts LIKE 'code'");
if ($stmt->rowCount() > 0) {
    echo "✓ Column 'code' already exists\n";
} else {
    echo "✗ Column 'code' does not exist. Adding...\n";
    $pdo->exec("ALTER TABLE artifacts ADD COLUMN code VARCHAR(100) NULL AFTER id");
    echo "✓ Column 'code' added successfully!\n";
}
