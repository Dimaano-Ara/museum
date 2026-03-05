<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class Home extends Controller {
    
    public function __construct() {
        parent::__construct();
        $this->call->model('Artifact_model');
    }
    
    /**
     * Landing page - Visitor Homepage
     */
    public function index() {
        $data['page_title'] = 'OrMin Heritage Museum - Museum Information System';
        $this->call->view('landing', $data);
    }
    
    /**
     * Display all artifacts
     */
    public function artifacts() {
        $this->call->model('Artifact_model');
        $data['page_title'] = 'Artifacts - OrMin Heritage Museum';
        $data['artifacts'] = $this->Artifact_model->get_all_artifacts();
        $this->call->view('artifacts', $data);
    }
    
    /**
     * Display single artifact details
     */
    public function artifact($id = 1) {
        $this->call->model('Artifact_model');
        $data['page_title'] = 'Artifact Details - OrMin Heritage Museum';
        $data['artifact'] = $this->Artifact_model->get_artifact_by_id($id);
        
        if (!$data['artifact']) {
            // If artifact not found, redirect to artifacts page
            redirect('artifacts');
            return;
        }

        // Format images array for view
        if (isset($data['artifact']['images']) && is_array($data['artifact']['images'])) {
            $data['artifact']['images'] = array_column($data['artifact']['images'], 'image_url');
        } else {
            // Fallback to main image if no gallery images
            $data['artifact']['images'] = [$data['artifact']['image']];
        }

        // Always log an information scan and record in artifact_scan_records
        try {
            $ip = $_SERVER['REMOTE_ADDR'] ?? null;
            $ua = $_SERVER['HTTP_USER_AGENT'] ?? null;
            $device = null;
            if ($ua) {
                if (stripos($ua, 'mobile') !== false || stripos($ua, 'android') !== false || stripos($ua, 'iphone') !== false) {
                    $device = 'Mobile';
                } elseif (stripos($ua, 'ipad') !== false || stripos($ua, 'tablet') !== false) {
                    $device = 'Tablet';
                } else {
                    $device = 'Desktop';
                }
            }
            // Log before calling model method
            $logDir = realpath(__DIR__ . '/../../runtime/logs');
            if (! $logDir) $logDir = realpath(__DIR__ . '/../../runtime') . DIRECTORY_SEPARATOR . 'logs';
            if ($logDir) {
                $line = sprintf("%s\tCONTROLLER_ARTIFACT_SCAN_RECORD_CALL\tid=%d\tip=%s\tdevice=%s\n", date('Y-m-d H:i:s'), (int)$id, $ip, $device);
                @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $line, FILE_APPEND | LOCK_EX);
            }
            if (isset($this->Artifact_model)) {
                try { $this->Artifact_model->log_qr_scan((int)$id, 'Information', $ip, $device); } catch (\Throwable $_) { /* swallow */ }
                try {
                    if ($logDir) {
                        $pre = sprintf("%s\tCONTROLLER_PRE_SCAN_RECORD\tid=%d\tmodel_exists=%s\n", date('Y-m-d H:i:s'), (int)$id, isset($this->Artifact_model) ? 'yes' : 'no');
                        @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $pre, FILE_APPEND | LOCK_EX);
                    }
                    $result = $this->Artifact_model->log_artifact_scan_record((int)$id, 'direct_link', $ip, $device);
                    if ($logDir) {
                        $line = sprintf("%s\tCONTROLLER_ARTIFACT_SCAN_RECORD_RESULT\tid=%d\tresult=%s\n", date('Y-m-d H:i:s'), (int)$id, json_encode($result));
                        @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $line, FILE_APPEND | LOCK_EX);
                    }
                } catch (\Throwable $e) {
                    if ($logDir) {
                        $err = sprintf("%s\tCONTROLLER_ARTIFACT_SCAN_RECORD_ERROR\tid=%d\tmsg=%s\ttrace=%s\n", date('Y-m-d H:i:s'), (int)$id, str_replace("\n", ' ', $e->getMessage()), str_replace("\n", '|', $e->getTraceAsString()));
                        @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $err, FILE_APPEND | LOCK_EX);
                    }
                }
            } else {
                if ($logDir) {
                    $err = sprintf("%s\tCONTROLLER_MODEL_NOT_LOADED\tid=%d\n", date('Y-m-d H:i:s'), (int)$id);
                    @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $err, FILE_APPEND | LOCK_EX);
                }
            }
        } catch (\Throwable $_) {
            // do not block the view on logging errors
        }

        $this->call->view('artifact_detail', $data);
    }
    
    /**
     * About page
     */
    public function about() {
        $data['page_title'] = 'About - OrMin Heritage Museum';
        $this->call->view('about', $data);
    }
    
    /**
     * Contact page - GET and POST
     */
    public function contact() {
        $data['page_title'] = 'Contact - OrMin Heritage Museum';
        
        // Handle POST request (form submission)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validate input
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $subject = trim($_POST['subject'] ?? '');
            $message = trim($_POST['message'] ?? '');
            
            // Validation
            if (empty($name) || empty($email) || empty($subject) || empty($message)) {
                $data['error_message'] = 'All fields are required. Please fill out the form completely.';
                $this->call->view('contact', $data);
                return;
            }
            
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $data['error_message'] = 'Please provide a valid email address.';
                $this->call->view('contact', $data);
                return;
            }
            
            // Prepare email
            $this->call->library('Email_sender');
            
            // Load email config
            require(APP_DIR . 'config/email.php');
            $email_sender = new Email_sender($config);
            
            // Create HTML email body
            $html_message = '
            <!DOCTYPE html>
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background: linear-gradient(135deg, #284139 0%, #1e3a32 100%); color: #f8d794; padding: 30px; text-align: center; border-radius: 8px 8px 0 0; }
                    .content { background: #ffffff; padding: 30px; border: 1px solid #ddd; border-top: none; }
                    .field { margin-bottom: 20px; }
                    .field-label { font-weight: bold; color: #284139; margin-bottom: 5px; }
                    .field-value { padding: 10px; background: #f8f9f8; border-left: 3px solid #284139; }
                    .footer { background: #f8f9f8; padding: 20px; text-align: center; font-size: 12px; color: #666; border-radius: 0 0 8px 8px; }
                </style>
            </head>
            <body>
                <div class="container">
                    <div class="header">
                        <h1>New Contact Form Submission</h1>
                        <p>OrMin Heritage Museum</p>
                    </div>
                    <div class="content">
                        <div class="field">
                            <div class="field-label">From:</div>
                            <div class="field-value">' . htmlspecialchars($name) . '</div>
                        </div>
                        <div class="field">
                            <div class="field-label">Email:</div>
                            <div class="field-value">' . htmlspecialchars($email) . '</div>
                        </div>
                        <div class="field">
                            <div class="field-label">Subject:</div>
                            <div class="field-value">' . htmlspecialchars($subject) . '</div>
                        </div>
                        <div class="field">
                            <div class="field-label">Message:</div>
                            <div class="field-value">' . nl2br(htmlspecialchars($message)) . '</div>
                        </div>
                        <div class="field">
                            <div class="field-label">Submitted:</div>
                            <div class="field-value">' . date('F j, Y g:i A') . '</div>
                        </div>
                    </div>
                    <div class="footer">
                        <p>This is an automated message from the OrMin Heritage Museum contact form.</p>
                    </div>
                </div>
            </body>
            </html>
            ';
            
            // Send email to admin
            $result = $email_sender->send(
                $config['from_email'], // Send to admin email
                'Contact Form: ' . $subject,
                $html_message,
                'OrMin Heritage Museum Contact',
                'no-reply@calapanheritage.ph'
            );
            
            if ($result['sent']) {
                $data['success_message'] = 'Thank you for your message! We have received your inquiry and will get back to you shortly.';
                // Clear form data on success
                unset($_POST);
            } else {
                $data['success_message'] = 'Your message has been received! Due to technical constraints, we have saved your inquiry and will respond via email soon.';
                // Still show success to user even if email wasn't sent (it's saved to file)
            }
        }
        
        $this->call->view('contact', $data);
    }
    
    /**
     * QR Scan page - for artifact information
     */
    public function scan() {
        $data['page_title'] = 'Scan QR Code - OrMin Heritage Museum';
        $this->call->view('scan', $data);
    }

    /**
     * Public QR info handler: resolve token to artifact and log scan, then show artifact page
     */
    public function qr_info($token = null) {
        if (empty($token)) {
            redirect('/');
            return;
        }

        $this->call->model('Artifact_model');
        $artifact = $this->Artifact_model->get_artifact_by_token($token, 'info');
        if (! $artifact) {
            // not found
            redirect('/');
            return;
        }

        // Log scan (best-effort) and record in artifact_scan_records. Try model insert first; if it fails,
        // fallback to a direct DB insert to ensure the hit is recorded.
        $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : null;
        $ua = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : null;
        $res = false;
        $logDir = realpath(__DIR__ . '/../../runtime/logs');
        if (! $logDir) $logDir = realpath(__DIR__ . '/../../runtime') . DIRECTORY_SEPARATOR . 'logs';
        $scanRecordInserted = false;
        try {
            if (isset($this->Artifact_model)) {
                $res = $this->Artifact_model->log_qr_scan($artifact['id'], 'Information', $ip, $ua);
                if ($logDir) {
                    $line = sprintf("%s\tCONTROLLER_CALL_LOG_ARTIFACT_SCAN_RECORD\tartifact_id=%d\n", date('Y-m-d H:i:s'), (int)$artifact['id']);
                    @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $line, FILE_APPEND | LOCK_EX);
                }
                $result = $this->Artifact_model->log_artifact_scan_record($artifact['id'], 'qr_scan', $ip, $ua);
                if ($logDir) {
                    $line = sprintf("%s\tCONTROLLER_RESULT_LOG_ARTIFACT_SCAN_RECORD\tartifact_id=%d\tresult=%s\n", date('Y-m-d H:i:s'), (int)$artifact['id'], json_encode($result));
                    @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $line, FILE_APPEND | LOCK_EX);
                }
                if ($result) $scanRecordInserted = true;
            }
        } catch (\Throwable $_) {
            $res = false;
        }
        // Fallback direct insert if not inserted
        if (! $scanRecordInserted) {
            try {
                $pdo = new PDO('mysql:host=localhost;dbname=calapan_heritage;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
                $stmt = $pdo->prepare('INSERT INTO artifact_scan_records (artifact_id, scan_date, visitor_ip, device_type, access_method) VALUES (?, ?, ?, ?, ?)');
                $ok = $stmt->execute([
                    (int)$artifact['id'],
                    date('Y-m-d H:i:s'),
                    $ip,
                    $ua,
                    'qr_scan'
                ]);
                if ($logDir) {
                    $line = sprintf("%s\tCONTROLLER_DIRECT_SCAN_RECORD_INSERT\tartifact_id=%d\tok=%s\n", date('Y-m-d H:i:s'), (int)$artifact['id'], $ok ? '1' : '0');
                    @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $line, FILE_APPEND | LOCK_EX);
                }
            } catch (\Throwable $e) {
                if ($logDir) {
                    $err = sprintf("%s\tCONTROLLER_DIRECT_SCAN_RECORD_ERROR\tartifact_id=%d\tmsg=%s\n", date('Y-m-d H:i:s'), (int)$artifact['id'], str_replace("\n", ' ', $e->getMessage()));
                    @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $err, FILE_APPEND | LOCK_EX);
                }
            }
        }

        if (empty($res)) {
            try {
                if (isset($this->Artifact_model) && isset($this->Artifact_model->db)) {
                    $dataInsert = [
                        'artifact_id' => (int)$artifact['id'],
                        'qr_type' => 'Information',
                        'scan_date' => date('Y-m-d H:i:s'),
                        'visitor_ip' => $ip,
                        'device_type' => $ua
                    ];
                    $dbres = $this->Artifact_model->db->table('qr_scans')->insert($dataInsert);
                    try {
                        $logDir = realpath(__DIR__ . '/../../runtime/logs');
                        if (! $logDir) $logDir = realpath(__DIR__ . '/../../runtime') . DIRECTORY_SEPARATOR . 'logs';
                        if ($logDir) {
                            $line = sprintf("%s\tIMMEDIATE_DIRECT_INSERT\tartifact_id=%d\tqr_type=Information\tresult=%s\n", date('Y-m-d H:i:s'), (int)$artifact['id'], json_encode((array)$dbres));
                            @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $line, FILE_APPEND | LOCK_EX);
                        }
                    } catch (\Throwable $_) {}
                    // Also record in artifact_scan_records
                    try { $this->Artifact_model->log_artifact_scan_record($artifact['id'], 'qr_scan', $ip, $ua); } catch (\Throwable $_) { /* swallow */ }
                }
            } catch (\Throwable $e) {
                try {
                    $logDir = realpath(__DIR__ . '/../../runtime/logs');
                    if (! $logDir) $logDir = realpath(__DIR__ . '/../../runtime') . DIRECTORY_SEPARATOR . 'logs';
                    if ($logDir) {
                        $err = sprintf("%s\tIMMEDIATE_DIRECT_INSERT_ERROR\tartifact_id=%d\tmsg=%s\n", date('Y-m-d H:i:s'), (int)$artifact['id'], str_replace("\n", ' ', $e->getMessage()));
                        @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $err, FILE_APPEND | LOCK_EX);
                    }
                } catch (\Throwable $_) {}
            }
        }

        // If the artifact has an AR token/experience available, prefer redirecting
        // to the AR camera page so scanned codes open the AR view. Fall back to
        // the artifact details page when AR is not available.
        $queryFlag = '?qr_logged=1';
        if (!empty($artifact['qr_token_ar']) || !empty($artifact['qr_code_ar'])) {
            header('Location: ' . BASE_URL . 'ar/' . $artifact['id'] . $queryFlag);
            exit();
        }

        // Default: redirect to artifact public page with flag so downstream
        // handlers know the scan was already recorded and skip additional logs.
        header('Location: ' . BASE_URL . 'artifact/' . $artifact['id'] . $queryFlag);
        exit();
    }

    /**
     * Public QR AR handler: resolve token, log scan, and redirect to AR route
     */
    public function qr_ar($token = null) {
        if (empty($token)) {
            redirect('/');
            return;
        }

        $this->call->model('Artifact_model');
        $artifact = $this->Artifact_model->get_artifact_by_token($token, 'ar');
        if (! $artifact) {
            redirect('/');
            return;
        }

        $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : null;
        $ua = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : null;
        $res = false;
        $logDir = realpath(__DIR__ . '/../../runtime/logs');
        if (! $logDir) $logDir = realpath(__DIR__ . '/../../runtime') . DIRECTORY_SEPARATOR . 'logs';
        $scanRecordInserted = false;
        try {
            if (isset($this->Artifact_model)) {
                $res = $this->Artifact_model->log_qr_scan($artifact['id'], 'AR Navigation', $ip, $ua);
                if ($logDir) {
                    $line = sprintf("%s\tCONTROLLER_CALL_LOG_ARTIFACT_SCAN_RECORD\tartifact_id=%d\n", date('Y-m-d H:i:s'), (int)$artifact['id']);
                    @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $line, FILE_APPEND | LOCK_EX);
                }
                $result = $this->Artifact_model->log_artifact_scan_record($artifact['id'], 'qr_scan', $ip, $ua);
                if ($logDir) {
                    $line = sprintf("%s\tCONTROLLER_RESULT_LOG_ARTIFACT_SCAN_RECORD\tartifact_id=%d\tresult=%s\n", date('Y-m-d H:i:s'), (int)$artifact['id'], json_encode($result));
                    @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $line, FILE_APPEND | LOCK_EX);
                }
                if ($result) $scanRecordInserted = true;
            }
        } catch (\Throwable $_) {
            $res = false;
        }
        // Fallback direct insert if not inserted
        if (! $scanRecordInserted) {
            try {
                $pdo = new PDO('mysql:host=localhost;dbname=calapan_heritage;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
                $stmt = $pdo->prepare('INSERT INTO artifact_scan_records (artifact_id, scan_date, visitor_ip, device_type, access_method) VALUES (?, ?, ?, ?, ?)');
                $ok = $stmt->execute([
                    (int)$artifact['id'],
                    date('Y-m-d H:i:s'),
                    $ip,
                    $ua,
                    'qr_scan'
                ]);
                if ($logDir) {
                    $line = sprintf("%s\tCONTROLLER_DIRECT_SCAN_RECORD_INSERT\tartifact_id=%d\tok=%s\n", date('Y-m-d H:i:s'), (int)$artifact['id'], $ok ? '1' : '0');
                    @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $line, FILE_APPEND | LOCK_EX);
                }
            } catch (\Throwable $e) {
                if ($logDir) {
                    $err = sprintf("%s\tCONTROLLER_DIRECT_SCAN_RECORD_ERROR\tartifact_id=%d\tmsg=%s\n", date('Y-m-d H:i:s'), (int)$artifact['id'], str_replace("\n", ' ', $e->getMessage()));
                    @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $err, FILE_APPEND | LOCK_EX);
                }
            }
        }

        if (empty($res)) {
            try {
                if (isset($this->Artifact_model) && isset($this->Artifact_model->db)) {
                    $dataInsert = [
                        'artifact_id' => (int)$artifact['id'],
                        'qr_type' => 'AR Navigation',
                        'scan_date' => date('Y-m-d H:i:s'),
                        'visitor_ip' => $ip,
                        'device_type' => $ua
                    ];
                    $dbres = $this->Artifact_model->db->table('qr_scans')->insert($dataInsert);
                    try {
                        $logDir = realpath(__DIR__ . '/../../runtime/logs');
                        if (! $logDir) $logDir = realpath(__DIR__ . '/../../runtime') . DIRECTORY_SEPARATOR . 'logs';
                        if ($logDir) {
                            $line = sprintf("%s\tIMMEDIATE_DIRECT_INSERT\tartifact_id=%d\tqr_type=AR Navigation\tresult=%s\n", date('Y-m-d H:i:s'), (int)$artifact['id'], json_encode((array)$dbres));
                            @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $line, FILE_APPEND | LOCK_EX);
                        }
                    } catch (\Throwable $_) {}
                    // Also record in artifact_scan_records
                    try { $this->Artifact_model->log_artifact_scan_record($artifact['id'], 'qr_scan', $ip, $ua); } catch (\Throwable $_) { /* swallow */ }
                }
            } catch (\Throwable $e) {
                try {
                    $logDir = realpath(__DIR__ . '/../../runtime/logs');
                    if (! $logDir) $logDir = realpath(__DIR__ . '/../../runtime') . DIRECTORY_SEPARATOR . 'logs';
                    if ($logDir) {
                        $err = sprintf("%s\tIMMEDIATE_DIRECT_INSERT_ERROR\tartifact_id=%d\tmsg=%s\n", date('Y-m-d H:i:s'), (int)$artifact['id'], str_replace("\n", ' ', $e->getMessage()));
                        @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $err, FILE_APPEND | LOCK_EX);
                    }
                } catch (\Throwable $_) {}
            }
        }

        // Redirect to AR experience (public)
        // append a flag to indicate the scan was logged so the AR page does not
        // log it again during internal navigation
        header('Location: ' . BASE_URL . 'ar/' . $artifact['id'] . '?qr_logged=1');
        exit();
    }
}
?>
