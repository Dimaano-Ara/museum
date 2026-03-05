<?php
// Fix stored qr_code_info and qr_code_ar values that are relative (e.g. "/ar?token=...")
// Usage: php tools/fix_qr_urls.php

$configPath = __DIR__ . '/../app/config/config.php';
$base = null;
if (file_exists($configPath)) {
    $content = file_get_contents($configPath);
    if (preg_match('/\$config\s*\[\s*["\']base_url["\']\s*\]\s*=\s*["\'](.*?)["\']\s*;/', $content, $m)) {
        $base = $m[1];
    }
}

if (empty($base)) {
    fwrite(STDERR, "Could not determine base_url from app/config/config.php. Please edit this script to set \$base manually.\n");
    exit(2);
}

$base = rtrim($base, '/');
echo "Using base: {$base}\n";

$dbCfg = [
    'host' => '127.0.0.1',
    'port' => 3306,
    'db' => 'calapan_heritage',
    'user' => 'root',
    'pass' => ''
];

try {
    $dsn = "mysql:host={$dbCfg['host']};port={$dbCfg['port']};dbname={$dbCfg['db']};charset=utf8mb4";
    $pdo = new PDO($dsn, $dbCfg['user'], $dbCfg['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    // Update qr_code_info where it starts with /ar?token or ar?token
    $updates = 0;
    $stmt = $pdo->prepare("SELECT id, qr_code_info, qr_code_ar FROM artifacts WHERE (qr_code_info LIKE '/ar?token=%' OR qr_code_info LIKE 'ar?token=%' OR qr_code_ar LIKE '/ar?token=%' OR qr_code_ar LIKE 'ar?token=%')");
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        $id = $r['id'];
        $info = $r['qr_code_info'];
        $ar = $r['qr_code_ar'];
        $newInfo = $info;
        $newAr = $ar;
        if (!empty($info) && (strpos($info, 'ar?token=') === 0 || strpos($info, '/ar?token=') === 0)) {
            // ensure leading slash exists for concatenation
            if ($info[0] !== '/') $info = '/' . $info;
            $newInfo = $base . $info;
        }
        if (!empty($ar) && (strpos($ar, 'ar?token=') === 0 || strpos($ar, '/ar?token=') === 0)) {
            if ($ar[0] !== '/') $ar = '/' . $ar;
            $newAr = $base . $ar;
        }
        if ($newInfo !== $r['qr_code_info'] || $newAr !== $r['qr_code_ar']) {
            $u = $pdo->prepare('UPDATE artifacts SET qr_code_info = ?, qr_code_ar = ? WHERE id = ?');
            $u->execute([$newInfo, $newAr, $id]);
            echo "Updated artifact id={$id}\n";
            $updates++;
        }
    }

    echo "Done. Updated {$updates} rows.\n";
} catch (Throwable $e) {
    fwrite(STDERR, "Error: " . $e->getMessage() . "\n");
    exit(3);
}
