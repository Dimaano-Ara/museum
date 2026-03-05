<?php
// Direct database check
define('PREVENT_DIRECT_ACCESS', TRUE);

try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=calapan_heritage;charset=utf8mb4",
        "root",
        ""
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>All Group Reservations</h2>";
    $stmt = $pdo->query("SELECT id, organization_name, visit_date, visit_time, status, created_at FROM group_reservations ORDER BY visit_date, visit_time");
    $all = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<pre>";
    print_r($all);
    echo "</pre>";
    
    echo "<hr>";
    echo "<h2>Checking Slot: 2026-01-31 09:00:00</h2>";
    
    $stmt = $pdo->prepare("SELECT * FROM group_reservations WHERE visit_date = ? AND visit_time = ? AND status IN ('pending', 'approved')");
    $stmt->execute(['2026-01-31', '09:00:00']);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Found: " . count($results) . " reservations<br>";
    echo "<pre>";
    print_r($results);
    echo "</pre>";
    
    if (count($results) == 0) {
        echo "<strong style='color: red;'>SLOT IS AVAILABLE (No matching records)</strong><br>";
    } else {
        echo "<strong style='color: green;'>SLOT IS BOOKED</strong><br>";
    }
    
    echo "<hr>";
    echo "<h2>All Time Slots Check for 2026-01-31</h2>";
    $slots = ['09:00:00', '11:00:00', '13:00:00', '15:00:00'];
    foreach ($slots as $slot) {
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM group_reservations WHERE visit_date = ? AND visit_time = ? AND status IN ('pending', 'approved')");
        $stmt->execute(['2026-01-31', $slot]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $status = $result['count'] > 0 ? "<strong style='color: red;'>BOOKED</strong>" : "<strong style='color: green;'>AVAILABLE</strong>";
        echo "$slot - $status (Count: {$result['count']})<br>";
    }
    
} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage();
}
