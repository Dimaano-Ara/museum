<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class Email_sender {
    protected $config = [];

    public function __construct($config = []) {
        $this->config = is_array($config) ? $config : [];
    }

    /**
     * Send an HTML email using SMTP (best-effort) with fallback to saving HTML
     * Returns array: ['sent' => bool, 'saved_file' => string|null, 'error' => string|null]
     */
    public function send($to_email, $subject, $html_message, $from_name = 'Calapan Heritage', $from_email = 'no-reply@calapanheritage.ph') {
        $result = ['sent' => false, 'saved_file' => null, 'error' => null];

        // Load config override values if present
        $cfg = [
            'smtp_host' => $this->config['smtp_host'] ?? ($this->config['host'] ?? 'localhost'),
            'smtp_port' => intval($this->config['smtp_port'] ?? ($this->config['port'] ?? 587)),
            'smtp_user' => $this->config['smtp_user'] ?? '',
            'smtp_pass' => $this->config['smtp_pass'] ?? '',
            'from_email' => $this->config['from_email'] ?? $from_email,
            'from_name' => $this->config['from_name'] ?? $from_name,
        ];

        // Try SMTP if credentials available
        if (!empty($cfg['smtp_user']) && !empty($cfg['smtp_pass'])) {
            $remote = 'tcp://' . $cfg['smtp_host'] . ':' . $cfg['smtp_port'];
            $errno = 0; $errstr = '';
            $prev = set_error_handler(function(){});
            $fp = @stream_socket_client($remote, $errno, $errstr, 15);
            restore_error_handler();

            if ($fp) {
                try {
                    // read banner
                    fgets($fp, 515);
                    fputs($fp, "EHLO " . $cfg['smtp_host'] . "\r\n");
                    while ($line = fgets($fp, 515)) { if (isset($line[3]) && $line[3] == ' ') break; }
                    fputs($fp, "STARTTLS\r\n");
                    fgets($fp, 515);
                    @stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT);
                    fputs($fp, "EHLO " . $cfg['smtp_host'] . "\r\n");
                    while ($line = fgets($fp, 515)) { if (isset($line[3]) && $line[3] == ' ') break; }
                    fputs($fp, "AUTH LOGIN\r\n");
                    fgets($fp, 515);
                    fputs($fp, base64_encode($cfg['smtp_user']) . "\r\n");
                    fgets($fp, 515);
                    fputs($fp, base64_encode($cfg['smtp_pass']) . "\r\n");
                    $auth_response = fgets($fp, 515);
                    if (strpos($auth_response, '235') !== false) {
                        fputs($fp, "MAIL FROM: <" . $cfg['from_email'] . ">\r\n");
                        fgets($fp, 515);
                        fputs($fp, "RCPT TO: <" . $to_email . ">\r\n");
                        fgets($fp, 515);
                        fputs($fp, "DATA\r\n");
                        fgets($fp, 515);
                        $headers = "From: " . $cfg['from_name'] . " <" . $cfg['from_email'] . ">\r\n";
                        $headers .= "To: <" . $to_email . ">\r\n";
                        $headers .= "Subject: " . $subject . "\r\n";
                        $headers .= "MIME-Version: 1.0\r\n";
                        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
                        fputs($fp, $headers . "\r\n" . $html_message . "\r\n.\r\n");
                        fgets($fp, 515);
                        $result['sent'] = true;
                    } else {
                        $result['error'] = 'SMTP auth failed';
                    }
                    fputs($fp, "QUIT\r\n");
                    fclose($fp);
                } catch (Exception $e) {
                    $result['error'] = $e->getMessage();
                }
            } else {
                $result['error'] = "Connection failed: ($errno) $errstr";
            }
        }

        // If not sent, save HTML to runtime logs so admin can inspect
        if (!$result['sent']) {
            $runtimeLogs = realpath(__DIR__ . '/../../runtime/logs');
            if (! $runtimeLogs) {
                $runtimeRoot = realpath(__DIR__ . '/../../runtime');
                $runtimeLogs = $runtimeRoot . DIRECTORY_SEPARATOR . 'logs';
                if (!is_dir($runtimeLogs)) @mkdir($runtimeLogs, 0755, true);
            }
            $outDir = $runtimeLogs . DIRECTORY_SEPARATOR . 'outgoing_emails';
            if (!is_dir($outDir)) @mkdir($outDir, 0755, true);
            $safeRef = preg_replace('/[^A-Za-z0-9_\-]/', '', $subject);
            $filePath = $outDir . DIRECTORY_SEPARATOR . 'email_' . $safeRef . '_' . time() . '.html';
            @file_put_contents($filePath, $html_message);
            $result['saved_file'] = $filePath;
        }

        return $result;
    }
}

?>
