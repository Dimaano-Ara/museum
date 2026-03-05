<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class ArController extends Controller {

    public function __construct() {
        parent::__construct();
    }

    // Loads the AR page view
    // Accept an optional route parameter $id so both `/ar?id=1` and `/ar/1` work.
    public function index($id = null) {
        $data = [];
        $data['page_title'] = 'AR Experience - Calapan Heritage';
        // Allow opening the AR page for a specific artifact via ?id=123 or route /ar/{id}
        $artifact_id = null;
        // If a token is provided (e.g. /ar?token=abcd1234), resolve it to an artifact id
        $used_token = null;
        $model_logged = false; // track whether we've already logged via model to avoid duplicates
        if (isset($_GET['token']) && trim($_GET['token']) !== '') {
            $token = trim($_GET['token']);
            try {
                $this->call->model('Artifact_model');
                $artifact = $this->Artifact_model->get_artifact_by_token($token, 'ar');
                if ($artifact && isset($artifact['id'])) {
                    $artifact_id = intval($artifact['id']);
                    $used_token = $token;
                }
            } catch (\Throwable $_) {
                // ignore and fall back to other methods
            }

            // Temporary debug: always write token requests to runtime log so we
            // can confirm whether mobile requests reach the application.
            try {
                $logDir = realpath(__DIR__ . '/../../runtime/logs');
                if (! $logDir) {
                    $logDir = realpath(__DIR__ . '/../../runtime') . DIRECTORY_SEPARATOR . 'logs';
                }
                if ($logDir) {
                    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
                    $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
                    $artifactInfo = isset($artifact['id']) ? ('artifact_id=' . intval($artifact['id'])) : 'artifact_id=not_found';
                    $line = sprintf("%s\tTOKEN=%s\t%s\tIP=%s\tUA=%s\n", date('Y-m-d H:i:s'), $token, $artifactInfo, $ip, str_replace("\n", ' ', $ua));
                    @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $line, FILE_APPEND | LOCK_EX);
                }
            } catch (\Throwable $_) {
                // swallow - debugging must not break the app
            }

            // Model-based logging will be attempted later once the artifact row
            // has been loaded and $model_logged will be used to prevent duplicates.
            // Ensure `/ar?token=...` requests are recorded when the token
            // successfully resolves to an artifact. We attempt an immediate
            // insert here unless the request already carries `qr_logged=1`.
            try {
                if (isset($_GET['qr_logged'])) {
                    $model_logged = true;
                }

                if (! empty($used_token)) {
                    try {
                        // Refresh artifact lookup to be safe
                        $this->call->model('Artifact_model');
                        $artifact = $this->Artifact_model->get_artifact_by_token($used_token, 'ar');
                        if ($artifact && isset($artifact['id'])) {
                            $artifact_id = intval($artifact['id']);
                            $visitor_ip = $_SERVER['REMOTE_ADDR'] ?? null;
                            $ua = $_SERVER['HTTP_USER_AGENT'] ?? null;
                            $device_type = null;
                            if ($ua) {
                                if (stripos($ua, 'mobile') !== false || stripos($ua, 'android') !== false || stripos($ua, 'iphone') !== false) {
                                    $device_type = 'Mobile';
                                } elseif (stripos($ua, 'ipad') !== false || stripos($ua, 'tablet') !== false) {
                                    $device_type = 'Tablet';
                                } else {
                                    $device_type = 'Desktop';
                                }
                            }

                            // Attempt to insert via the model. If that fails, perform
                            // a direct DB insert as a fallback so token hits are
                            // always recorded.
                            $res = false;
                            $scanRecordInserted = false;
                            try {
                                if (isset($this->Artifact_model) && is_callable([$this->Artifact_model, 'log_qr_scan'])) {
                                    $res = $this->Artifact_model->log_qr_scan($artifact_id, 'AR Navigation', $visitor_ip, $device_type);
                                }
                                // Also log to artifact_scan_records table for reports
                                if (isset($this->Artifact_model) && is_callable([$this->Artifact_model, 'log_artifact_scan_record'])) {
                                    $scanRes = $this->Artifact_model->log_artifact_scan_record($artifact_id, 'qr_scan', $visitor_ip, $device_type);
                                    if ($scanRes) $scanRecordInserted = true;
                                }
                            } catch (\Throwable $_) {
                                $res = false;
                            }

                            // If model insertion did not succeed, try a direct DB insert
                            if (empty($res)) {
                                try {
                                    if (isset($this->Artifact_model) && isset($this->Artifact_model->db)) {
                                        $dataInsert = [
                                            'artifact_id' => (int)$artifact_id,
                                            'qr_type' => 'AR Navigation',
                                            'scan_date' => date('Y-m-d H:i:s'),
                                            'visitor_ip' => $visitor_ip,
                                            'device_type' => $device_type
                                        ];
                                        $dbres = $this->Artifact_model->db->table('qr_scans')->insert($dataInsert);
                                        $res = $dbres;
                                        // log fallback success
                                        try {
                                            $logDir = realpath(__DIR__ . '/../../runtime/logs');
                                            if (! $logDir) $logDir = realpath(__DIR__ . '/../../runtime') . DIRECTORY_SEPARATOR . 'logs';
                                            if ($logDir) {
                                                $line = sprintf("%s\tIMMEDIATE_DIRECT_INSERT\tartifact_id=%d\ttoken=%s\tresult=%s\n", date('Y-m-d H:i:s'), $artifact_id, $used_token, json_encode((array)$dbres));
                                                @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $line, FILE_APPEND | LOCK_EX);
                                            }
                                        } catch (\Throwable $_) {}
                                    }
                                } catch (\Throwable $e) {
                                    try {
                                        $logDir = realpath(__DIR__ . '/../../runtime/logs');
                                        if (! $logDir) $logDir = realpath(__DIR__ . '/../../runtime') . DIRECTORY_SEPARATOR . 'logs';
                                        if ($logDir) {
                                            $err = sprintf("%s\tIMMEDIATE_DIRECT_INSERT_ERROR\tartifact_id=%d\tmsg=%s\n", date('Y-m-d H:i:s'), $artifact_id, str_replace("\n", ' ', $e->getMessage()));
                                            @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $err, FILE_APPEND | LOCK_EX);
                                        }
                                    } catch (\Throwable $_) {}
                                }
                            }
                            
                            // Fallback for artifact_scan_records if not inserted via model
                            if (!$scanRecordInserted) {
                                try {
                                    $pdo = new PDO('mysql:host=localhost;dbname=calapan_heritage;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
                                    $stmt = $pdo->prepare('INSERT INTO artifact_scan_records (artifact_id, scan_date, visitor_ip, device_type, access_method) VALUES (?, ?, ?, ?, ?)');
                                    $ok = $stmt->execute([(int)$artifact_id, date('Y-m-d H:i:s'), $visitor_ip, $device_type, 'qr_scan']);
                                    if ($ok) $scanRecordInserted = true;
                                } catch (\Throwable $_) {
                                    // ignore fallback errors
                                }
                            }

                            // Mark as logged to avoid duplicate model insert later
                            if (! empty($res)) {
                                $model_logged = true;
                            }
                        }
                    } catch (\Throwable $_) {
                        // swallow
                    }
                }
            } catch (\Throwable $_) {
                // swallow
            }
        }
        if (!is_null($id)) {
            $artifact_id = intval($id);
        } elseif (isset($_GET['id'])) {
            $artifact_id = intval($_GET['id']);
        }
        $data['artifact_id'] = $artifact_id;

        // Attempt to load the artifact record so the view can expose its historical_context
        try {
            $this->call->model('Artifact_model');
            $artifact = isset($this->Artifact_model) && $artifact_id ? $this->Artifact_model->get_artifact_by_id($artifact_id) : null;
            $data['artifact'] = $artifact;

            // Log scans when the AR page is opened via a token from a QR code.
            // This ensures mobile scans that open `/ar?token=...` are recorded.
            if (!empty($used_token) && $artifact && isset($artifact['id'])) {
                try {
                    $visitor_ip = $_SERVER['REMOTE_ADDR'] ?? null;
                    $ua = $_SERVER['HTTP_USER_AGENT'] ?? null;
                    $device_type = null;
                    if ($ua) {
                        if (stripos($ua, 'mobile') !== false || stripos($ua, 'android') !== false || stripos($ua, 'iphone') !== false) {
                            $device_type = 'Mobile';
                        } elseif (stripos($ua, 'ipad') !== false || stripos($ua, 'tablet') !== false) {
                            $device_type = 'Tablet';
                        } else {
                            $device_type = 'Desktop';
                        }
                    }
                    // qr_type: mark as AR Navigation since this is the AR entrypoint
                    try {
                        $logDir = realpath(__DIR__ . '/../../runtime/logs');
                        if (! $logDir) {
                            $logDir = realpath(__DIR__ . '/../../runtime') . DIRECTORY_SEPARATOR . 'logs';
                        }
                        if ($logDir) {
                            $callable = is_object($this->Artifact_model) && is_callable([$this->Artifact_model, 'log_qr_scan']) ? 'yes' : 'no';
                            $pre = sprintf("%s\tLOG_CALL\tartifact_id=%d\tmodel_present=%s\tdevice=%s\n", date('Y-m-d H:i:s'), intval($artifact['id']), $callable, $device_type ?? 'null');
                            @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $pre, FILE_APPEND | LOCK_EX);
                        }
                    } catch (\Throwable $_) {}

                            // Decide whether we should log here. We want to avoid duplicate
                            // logs when the request was already logged by a redirecting
                            // handler (for example `Home::qr_info` / `Home::qr_ar`).
                            // Heuristic: if the HTTP referer is present and belongs to our
                            // own site, assume an internal redirect/navigation already
                            // recorded the scan and skip logging. Otherwise, log the
                            // access as a scan (covers QR scanner opens which typically
                            // have no Referer).
                            try {
                                $should_log = false;
                                $referer = $_SERVER['HTTP_REFERER'] ?? null;
                                if (!empty($used_token)) {
                                    // If opened via a token query param, prefer logging.
                                    $should_log = true;
                                } else {
                                    // No token: log when referer is empty or external
                                    if (empty($referer)) {
                                        $should_log = true;
                                    } else {
                                        // parse referer host and compare to our host
                                        $ref_host = @parse_url($referer, PHP_URL_HOST);
                                        $our_host = @parse_url((isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] : BASE_URL), PHP_URL_HOST);
                                        if ($ref_host === null || $our_host === null || strcasecmp($ref_host, $our_host) !== 0) {
                                            $should_log = true;
                                        }
                                    }
                                }

                                if ($should_log && empty($model_logged)) {
                                    $matched = null;
                                    try { $matched = isset($this->Artifact_model) && isset($this->Artifact_model->last_token_matched) ? $this->Artifact_model->last_token_matched : null; } catch (\Throwable $_) { $matched = null; }
                                    $qr_type_for_log = ($matched === 'ar') ? 'AR Navigation' : 'Information';
                                    $this->Artifact_model->log_qr_scan(intval($artifact['id']), $qr_type_for_log, $visitor_ip, $device_type);
                                }
                            } catch (\Throwable $_) {
                                // swallow - do not break the AR view
                            }
                } catch (\Throwable $_) {
                    // don't let logging break the AR page
                }
            }
        } catch (\Throwable $_) {
            // don't block the view if model lookup fails; view will fallback to default prompt
            $data['artifact'] = null;
        }

        $this->call->view('ar/index', $data);
    }

    /**
     * Public JSON endpoint to return artifact data for the AR page.
     * This intentionally does not require admin login so the AR client can fetch
     * the artifact's `historical_context` when the page was rendered without it.
     */
    public function artifact_json($id = null) {
        if (is_null($id) || !is_numeric($id)) {
            header('Content-Type: application/json', true, 400);
            echo json_encode(['error' => 'Missing or invalid artifact id']);
            return;
        }

        try {
            $this->call->model('Artifact_model');
            $artifact = isset($this->Artifact_model) ? $this->Artifact_model->get_artifact_by_id(intval($id)) : null;
        } catch (\Throwable $e) {
            $artifact = null;
        }

        // If the model failed to return an artifact, attempt a direct DB lookup
        if (! $artifact) {
            try {
                // Ensure a DB instance is available. This will initialize the DB if not already loaded.
                try { $this->call->database(); } catch (\Throwable $_) {}

                $db = null;
                try { $db = lava_instance()->db; } catch (\Throwable $_) { $db = null; }

                if ($db) {
                    $row = $db->table('artifacts')->where('id', intval($id))->get();
                    if ($row) {
                        $images = $db->table('artifact_images')
                            ->where('artifact_id', intval($id))
                            ->order_by('display_order', 'ASC')
                            ->get_all();
                        $row['images'] = $images;
                        $artifact = $row;
                    }
                }
            } catch (\Throwable $_) {
                // swallow – we'll return 404 below if still not found
            }
        }

        if (! $artifact) {
            header('Content-Type: application/json', true, 404);
            echo json_encode(['error' => 'Artifact not found']);
            return;
        }

        header('Content-Type: application/json');
        echo json_encode($artifact);
    }
}
?>