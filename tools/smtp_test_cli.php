<?php
// Simple SMTP handshake tester for CLI
// Place in your project and run: php tools\smtp_test_cli.php

chdir(__DIR__ . '/..');
$config = [];
$emailConfigPath = __DIR__ . '/../app/config/email.php';
if (file_exists($emailConfigPath)) {
    // Allow including guarded config by defining the guard constant
    if (!defined('PREVENT_DIRECT_ACCESS')) define('PREVENT_DIRECT_ACCESS', true);
    include $emailConfigPath; // expects $config array
}
$cfg = [];
if (isset($config) && is_array($config)) $cfg = $config;
if (empty($cfg) || empty($cfg['smtp_host'])) {
    echo "No SMTP configuration found in app/config/email.php\n";
    exit(1);
}
$host = $cfg['smtp_host'];
$port = isset($cfg['smtp_port']) ? intval($cfg['smtp_port']) : 587;
$user = $cfg['smtp_user'] ?? '';
$pass = $cfg['smtp_pass'] ?? '';
$from = $cfg['from_email'] ?? $user;

echo "SMTP Test\n";
echo "Host: $host:$port\n";
echo "User: " . ($user ? $user : '(none)') . "\n";

$remote = 'tcp://' . $host . ':' . $port;
$errno = 0; $errstr = '';
$prev = set_error_handler(function(){});
$fp = @stream_socket_client($remote, $errno, $errstr, 10);
restore_error_handler();

if (! $fp) {
    echo "Connection failed: ($errno) $errstr\n";
    echo "Make sure PHP can reach $host:$port from this machine and that openssl is enabled in php.ini.\n";
    exit(2);
}

function read_lines($fp) {
    $out = '';
    while ($line = fgets($fp, 515)) {
        $out .= $line;
        if (isset($line[3]) && $line[3] === ' ') break;
    }
    return $out;
}

// read banner
$banner = fgets($fp, 515);
echo "Banner: " . trim($banner) . "\n";

fputs($fp, "EHLO local\r\n");
$ehlo = read_lines($fp);
echo "EHLO response:\n$ehlo\n";

if (stripos($ehlo, 'STARTTLS') !== false) {
    fputs($fp, "STARTTLS\r\n");
    $r = fgets($fp, 515);
    echo "STARTTLS resp: " . trim($r) . "\n";
    $ok = @stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT);
    echo "Enable crypto: " . ($ok ? 'OK' : 'FAILED') . "\n";
    if ($ok) {
        fputs($fp, "EHLO local\r\n");
        $ehlo2 = read_lines($fp);
        echo "EHLO after TLS:\n$ehlo2\n";
        $ehlo = $ehlo2;
    }
}

// Attempt AUTH LOGIN if username provided
if (!empty($user)) {
    fputs($fp, "AUTH LOGIN\r\n");
    $r = fgets($fp, 515); echo "AUTH resp: " . trim($r) . "\n";
    fputs($fp, base64_encode($user) . "\r\n");
    $r = fgets($fp, 515); echo "User resp: " . trim($r) . "\n";
    fputs($fp, base64_encode($pass) . "\r\n");
    $r = fgets($fp, 515); echo "Pass resp: " . trim($r) . "\n";
    if (strpos($r, '235') !== false) {
        echo "Authentication successful.\n";
    } else {
        echo "Authentication failed or not accepted.\n";
    }
}

fputs($fp, "QUIT\r\n");
fclose($fp);

echo "Done.\n";
