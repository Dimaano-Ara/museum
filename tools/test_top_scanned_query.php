<?php
// Test the exact query used by admin reports
$pdo = new PDO('mysql:host=localhost;dbname=calapan_heritage;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

$stmt = $pdo->query("
    SELECT a.id, a.name AS artifact_name, COUNT(s.id) AS scans
    FROM artifact_scan_records s
    LEFT JOIN artifacts a ON a.id = s.artifact_id
    WHERE s.scan_date >= DATE_SUB(CURDATE(), INTERVAL 1 DAY)
    GROUP BY s.artifact_id
    ORDER BY scans DESC
    LIMIT 10
");

echo "Top Scanned Today (same query as admin_reports.php):\n";
echo str_repeat("=", 60) . "\n";
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    printf("%-40s: %d scans\n", $row['artifact_name'], $row['scans']);
}
