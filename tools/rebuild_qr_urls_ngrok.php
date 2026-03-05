<?php
// CLI helper: rebuild stored qr_code_info and qr_code_ar from tokens using provided base
// Usage: php tools/rebuild_qr_urls_ngrok.php "https://your-ngrok-host/app-dev-hihi"

if (PHP_SAPI !== 'cli') {
    echo "This script must be run from the command line.\n";
    exit(1);
}

// Determine the base URL to use for rebuilding QR links. Prefer CLI arg,
// otherwise attempt to read `base_url` from app/config/config.php so the
// script can be run without an explicit parameter in local setups.
$base = '';
if ($argc >= 2) {
    $base = rtrim($argv[1], '/');
} else {
    $cfgPath = __DIR__ . '/../app/config/config.php';
    if (file_exists($cfgPath)) {
        // load config.php which defines $config array
        // define ROOT_DIR (used by config.php) and prevent direct access constant
        if (!defined('ROOT_DIR')) {
            define('ROOT_DIR', realpath(__DIR__ . '/..') . DIRECTORY_SEPARATOR);
        }
        if (!defined('PREVENT_DIRECT_ACCESS')) define('PREVENT_DIRECT_ACCESS', true);
        $config = array();
        include $cfgPath;
        if (!empty($config['base_url'])) {
            $base = rtrim($config['base_url'], '/');
        }
    }
}

if (empty($base) || !preg_match('#^https?://#i', $base)) {
    echo "Usage: php tools/rebuild_qr_urls_ngrok.php <base_url>\n";
    echo "Or set \$config['base_url'] in app/config/config.php and run without args.\n";
    echo "Example: php tools/rebuild_qr_urls_ngrok.php https://your-ngrok-host/app-dev-hihi\n";
    exit(1);
}

// Allow requiring config files that protect direct access
if (!defined('PREVENT_DIRECT_ACCESS')) define('PREVENT_DIRECT_ACCESS', true);
require __DIR__ . '/../app/config/database.php';

if (!isset($database) || !isset($database['main'])) {
    echo "Failed to read database config from app/config/database.php\n";
    exit(1);
}

$db = $database['main'];
$host = $db['hostname'] ?? 'localhost';
$port = $db['port'] ?? '3306';
$user = $db['username'] ?? 'root';
$pass = $db['password'] ?? '';
$name = $db['database'] ?? '';
$charset = $db['charset'] ?? 'utf8mb4';

$dsn = "mysql:host={$host};port={$port};dbname={$name};charset={$charset}";
try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Exception $e) {
    echo "Failed to connect to database: " . $e->getMessage() . "\n";
    exit(1);
}

echo "Connected to database '{$name}' on {$host}:{$port}\n";

// Fetch artifacts
$stmt = $pdo->query("SELECT id, qr_token_ar, qr_token_info, qr_code_ar, qr_code_info FROM artifacts");
$rows = $stmt->fetchAll();

$updateSql = "UPDATE artifacts SET qr_code_ar = :ar, qr_code_info = :info WHERE id = :id";
$updateStmt = $pdo->prepare($updateSql);

$updated = 0;
$skipped = 0;
foreach ($rows as $r) {
    $id = $r['id'];
    // Build distinct URLs:
    // - info: prefer qr_token_info -> /qr/info/{token}
    // - ar:   prefer qr_token_ar   -> /qr/ar/{token}
    $infoToken = !empty($r['qr_token_info']) ? $r['qr_token_info'] : null;
    $arToken = !empty($r['qr_token_ar']) ? $r['qr_token_ar'] : null;

    // If neither token is present, skip
    if (empty($infoToken) && empty($arToken)) {
        $skipped++;
        continue;
    }

    // Prefer using the public token handlers to centralize logging
    if (!empty($infoToken)) {
        $newInfo = $base . '/qr/info/' . rawurlencode($infoToken);
    } elseif (!empty($arToken)) {
        // fallback: use AR token for info URL if only AR token exists
        $newInfo = $base . '/qr/info/' . rawurlencode($arToken);
    } else {
        $newInfo = '';
    }

    if (!empty($arToken)) {
        $newAr = $base . '/qr/ar/' . rawurlencode($arToken);
    } elseif (!empty($infoToken)) {
        // fallback: use info token for ar URL if only info token exists
        $newAr = $base . '/qr/ar/' . rawurlencode($infoToken);
    } else {
        $newAr = '';
    }

    // Only update if different
    if (($r['qr_code_ar'] ?? '') !== $newAr || ($r['qr_code_info'] ?? '') !== $newInfo) {
        $updateStmt->execute([':ar' => $newAr, ':info' => $newInfo, ':id' => $id]);
        $updated++;
    } else {
        $skipped++;
    }
}

echo "Rebuilt QR URLs: {$updated} updated, {$skipped} skipped (no token or already matching).\n";
exit(0);
