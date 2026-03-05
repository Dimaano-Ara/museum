<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class Artifact_model extends Model {
        /**
         * Log an artifact scan record (artifact_id, access_method)
         */
        public function log_artifact_scan_record($artifact_id, $access_method = 'qr_scan', $visitor_ip = null, $device_type = null) {
            $data = [
                'artifact_id' => (int)$artifact_id,
                'scan_date' => date('Y-m-d H:i:s'),
                'visitor_ip' => $visitor_ip,
                'device_type' => $device_type,
                'access_method' => $access_method
            ];
            $logDir = realpath(__DIR__ . '/../../runtime/logs');
            if (! $logDir) $logDir = realpath(__DIR__ . '/../../runtime') . DIRECTORY_SEPARATOR . 'logs';
            if ($logDir) {
                $line = sprintf("%s\tMODEL_ARTIFACT_SCAN_RECORD_ENTRY\tartifact_id=%d\taccess_method=%s\n", date('Y-m-d H:i:s'), (int)$artifact_id, $access_method);
                @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $line, FILE_APPEND | LOCK_EX);
            }
            $logDir = realpath(__DIR__ . '/../../runtime/logs');
            if (! $logDir) $logDir = realpath(__DIR__ . '/../../runtime') . DIRECTORY_SEPARATOR . 'logs';
            if ($logDir) {
                $line = sprintf("%s\tMODEL_ARTIFACT_SCAN_RECORD_ATTEMPT\tartifact_id=%d\taccess_method=%s\n", date('Y-m-d H:i:s'), (int)$artifact_id, $access_method);
                @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $line, FILE_APPEND | LOCK_EX);
            }
            if (!isset($this->db) || !is_object($this->db)) {
                if ($logDir) {
                    $err = sprintf("%s\tMODEL_ARTIFACT_SCAN_RECORD_DB_ERROR\tartifact_id=%d\tmsg=No database connection in Artifact_model\n", date('Y-m-d H:i:s'), (int)$artifact_id);
                    @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $err, FILE_APPEND | LOCK_EX);
                }
                return false;
            }
            try {
                $result = $this->db->table('artifact_scan_records')->insert($data);
                if ($logDir) {
                    $line = sprintf("%s\tSCAN_RECORD_INSERT\tartifact_id=%d\taccess_method=%s\tresult=%s\n", date('Y-m-d H:i:s'), (int)$artifact_id, $access_method, json_encode((array)$result));
                    @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $line, FILE_APPEND | LOCK_EX);
                }
                return $result;
            } catch (\Throwable $e) {
                if ($logDir) {
                    $err = sprintf("%s\tSCAN_RECORD_INSERT_ERROR\tartifact_id=%d\taccess_method=%s\tmsg=%s\n", date('Y-m-d H:i:s'), (int)$artifact_id, $access_method, str_replace("\n", ' ', $e->getMessage()));
                    @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $err, FILE_APPEND | LOCK_EX);
                }
                return false;
            }
        }
    // Which token column was matched by the last token lookup ('info'|'ar')
    public $last_token_matched = null;
    
    public function __construct() {
        parent::__construct();
        $this->call->database();
        // Track which token column was matched by the last token lookup
        $this->last_token_matched = null; // 'info' or 'ar' or null
    }

    /**
     * Ensure all artifacts have QR tokens and URLs; returns array with counts
     */
    public function ensure_all_qr_codes() {
        $rows = $this->get_all_artifacts();
        $updated = 0;
        $created = 0;
        foreach ($rows as $r) {
            $beforeTokenInfo = isset($r['qr_token_info']) ? $r['qr_token_info'] : null;
            $beforeTokenAr = isset($r['qr_token_ar']) ? $r['qr_token_ar'] : null;
            $artifact = $this->ensure_qr_codes($r['id']);
            if ($artifact) {
                if (empty($beforeTokenInfo) && !empty($artifact['qr_token_info'])) $created++;
                if (empty($beforeTokenAr) && !empty($artifact['qr_token_ar'])) $created++;
                // count any updates
                if ($artifact) $updated++;
            }
        }
        return ['checked' => count($rows), 'updated' => $updated, 'created' => $created];
    }
    /**
     * Get daily remarks joined with artifact names
     */
    public function get_daily_remarks($limit = null, $search = null, $date = null, $author = null, $status = null) {
        $sql = "SELECT dr.*, a.name AS artifact_name FROM daily_remarks dr LEFT JOIN artifacts a ON a.id = dr.artifact_id";
        $conds = [];
        $params = [];

        if (!empty($search)) {
            $conds[] = "(a.name LIKE ? OR dr.remarks LIKE ? OR dr.checked_by LIKE ?)";
            $like = '%' . $search . '%';
            $params[] = $like; $params[] = $like; $params[] = $like;
        }

        if (!empty($date)) {
            // Expecting date in YYYY-MM-DD format
            $conds[] = "DATE(dr.remark_date) = ?";
            $params[] = $date;
        }

        if (!empty($author)) {
            $conds[] = "dr.checked_by = ?";
            $params[] = $author;
        }

        if (!empty($status)) {
            $conds[] = "dr.status = ?";
            $params[] = $status;
        }

        if (!empty($conds)) {
            $sql .= ' WHERE ' . implode(' AND ', $conds);
        }

        $sql .= ' ORDER BY dr.remark_date DESC';

        if (is_numeric($limit) && $limit > 0) {
            $sql .= " LIMIT " . (int)$limit;
        }

        $stmt = $this->db->raw($sql, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get distinct remark authors for filter dropdown
     */
    public function get_remark_authors() {
        $stmt = $this->db->raw("SELECT DISTINCT checked_by FROM daily_remarks WHERE checked_by IS NOT NULL AND checked_by <> '' ORDER BY checked_by ASC");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $vals = [];
        foreach ($rows as $r) {
            if (!empty($r['checked_by'])) $vals[] = $r['checked_by'];
        }
        return $vals;
    }

    /**
     * Insert a daily remark row
     */
    public function add_daily_remark($data) {
        // Filter $data to only include columns that actually exist in the table.
        try {
            $stmt = $this->db->raw("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'daily_remarks' AND TABLE_SCHEMA = DATABASE()");
            $cols = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $valid = [];
            foreach ($cols as $c) {
                if (isset($c['COLUMN_NAME'])) $valid[] = $c['COLUMN_NAME'];
            }
            if (!empty($valid)) {
                $data = array_intersect_key($data, array_flip($valid));
            }
        } catch (Exception $e) {
            // If the INFORMATION_SCHEMA query fails for any reason, fall back to inserting raw data.
        }

        return $this->db->table('daily_remarks')->insert($data);
    }

    /**
     * Get a single daily remark by id
     */
    public function get_daily_remark($id) {
        $stmt = $this->db->raw("SELECT * FROM daily_remarks WHERE id = ? LIMIT 1", [(int)$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Update a daily remark row
     */
    public function update_daily_remark($id, $data) {
        return $this->db->table('daily_remarks')->where('id', (int)$id)->update($data);
    }

    /**
     * Delete a daily remark row
     */
    public function delete_daily_remark($id) {
        return $this->db->table('daily_remarks')->where('id', (int)$id)->delete();
    }

    /**
     * Update remark status (Pending/Completed)
     */
    public function update_remark_status($id, $status) {
        return $this->db->table('daily_remarks')
            ->where('id', (int)$id)
            ->update(['status' => $status]);
    }

    /**
     * Simple artifact id/name list for selects
     */
    public function get_artifact_list() {
        $stmt = $this->db->raw("SELECT id, name FROM artifacts ORDER BY name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get all artifacts
     */
    public function get_all_artifacts() {
        return $this->db->table('artifacts')
            ->order_by('date_added', 'DESC')
            ->get_all();
    }
    
    /**
     * Get artifact by ID with images
     */
    public function get_artifact_by_id($id) {
        // Get artifact details
        $artifact = $this->db->table('artifacts')
            ->where('id', $id)
            ->get();
        
        if ($artifact) {
            // Get artifact images
            $images = $this->db->table('artifact_images')
                ->where('artifact_id', $id)
                ->order_by('display_order', 'ASC')
                ->get_all();
            
            $artifact['images'] = $images;
        }
        
        return $artifact;
    }
    
    /**
     * Get artifacts by category
     */
    public function get_artifacts_by_category($category) {
        return $this->db->table('artifacts')
            ->where('category', $category)
            ->order_by('date_added', 'DESC')
            ->get_all();
    }

    /**
     * Get filtered artifacts (search, category, status)
     */
    public function get_filtered_artifacts($search = null, $category = null, $status = null) {
        $sql = "SELECT * FROM artifacts";
        $conds = [];
        $params = [];

        if (!empty($search)) {
            $conds[] = "code LIKE ?";
            $like = '%' . $search . '%';
            $params[] = $like;
        }

        if (!empty($category)) {
            $conds[] = "category = ?";
            $params[] = $category;
        }

        if (!empty($status)) {
            $conds[] = "status = ?";
            $params[] = $status;
        }

        if (!empty($conds)) {
            $sql .= ' WHERE ' . implode(' AND ', $conds);
        }

        $sql .= ' ORDER BY date_added DESC';

        $stmt = $this->db->raw($sql, $params);
        // raw() returns a PDOStatement - fetch all rows as associative arrays
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get distinct categories for filter dropdown
     */
    public function get_categories() {
        $stmt = $this->db->raw("SELECT DISTINCT category FROM artifacts WHERE category IS NOT NULL AND category <> '' ORDER BY category ASC");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $vals = [];
        foreach ($rows as $r) {
            if (isset($r['category'])) $vals[] = $r['category'];
        }
        return $vals;
    }

    /**
     * Get distinct status values for filter dropdown
     */
    public function get_statuses() {
        $stmt = $this->db->raw("SELECT DISTINCT status FROM artifacts WHERE status IS NOT NULL AND status <> '' ORDER BY status ASC");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $vals = [];
        foreach ($rows as $r) {
            if (isset($r['status'])) $vals[] = $r['status'];
        }
        return $vals;
    }
    
    /**
     * Search artifacts
     */
    public function search_artifacts($keyword) {
        return $this->db->raw("
            SELECT * FROM artifacts 
            WHERE name LIKE ? 
            OR description LIKE ? 
            OR category LIKE ?
            OR period LIKE ?
            ORDER BY date_added DESC
        ", ['%'.$keyword.'%', '%'.$keyword.'%', '%'.$keyword.'%', '%'.$keyword.'%']);
    }
    
    /**
     * Add new artifact
     */
    public function add_artifact($data) {
        return $this->db->table('artifacts')->insert($data);
    }
    
    /**
     * Update artifact
     */
    public function update_artifact($id, $data) {
        return $this->db->table('artifacts')
            ->where('id', $id)
            ->update($data);
    }
    
    /**
     * Delete artifact
     */
    public function delete_artifact($id) {
        return $this->db->table('artifacts')
            ->where('id', $id)
            ->delete();
    }
    
    /**
     * Get artifact statistics
     */
    public function get_statistics() {
        $stats = [];
        
        // Total artifacts
        $stats['total'] = (int) $this->db->table('artifacts')->count();

        // By status
        $stats['complete'] = (int) $this->db->table('artifacts')
            ->where('status', 'Complete')
            ->count();

        $stats['incomplete'] = (int) $this->db->table('artifacts')
            ->where('status', 'Incomplete')
            ->count();

        // By QR status
        $stats['qr_active'] = (int) $this->db->table('artifacts')
            ->where('qr_status', 'Active')
            ->count();
        
        return $stats;
    }

    /**
     * Get recent artifacts limited by $limit
     */
    public function get_recent_artifacts($limit = 5) {
        return $this->db->table('artifacts')
            ->order_by('date_added', 'DESC')
            ->limit($limit)
            ->get_all();
    }

    /**
     * Count pending remarks (approximate using maintenance_required flag)
     */
    public function count_pending_remarks() {
        $stmt = $this->db->raw("SELECT COUNT(*) AS cnt FROM daily_remarks WHERE status = 'Pending'");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return isset($row['cnt']) ? (int)$row['cnt'] : 0;
    }

    /**
     * Get QR scans summary grouped by artifact and type
     */
    public function get_qr_scans_summary($limit = 20) {
        $sql = "SELECT a.id AS artifact_id, a.name AS artifact_name, q.qr_type, COUNT(q.id) AS scans_count
                FROM qr_scans q
                LEFT JOIN artifacts a ON a.id = q.artifact_id
                GROUP BY q.artifact_id, q.qr_type
                ORDER BY scans_count DESC";

        if (is_numeric($limit) && $limit > 0) {
            $sql .= " LIMIT " . (int)$limit;
        }

        $stmt = $this->db->raw($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get scan summary grouped by artifact from artifact_scan_records
     * @param int $limit
     * @return array
     */
    public function get_scan_records_summary($limit = 20) {
        $sql = "SELECT a.id AS artifact_id, a.name AS artifact_name, COUNT(s.id) AS scans
                FROM artifact_scan_records s
                LEFT JOIN artifacts a ON a.id = s.artifact_id
                GROUP BY s.artifact_id
                ORDER BY scans DESC";

        if (is_numeric($limit) && $limit > 0) {
            $sql .= " LIMIT " . (int)$limit;
        }

        $stmt = $this->db->raw($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Return full list of scan records joined with artifact name
     * @param int|null $limit optional limit for number of rows (null = all)
     * @return array
     */
    public function get_all_scan_records($limit = null) {
        $sql = "SELECT s.id, s.artifact_id, a.name AS artifact_name, s.scan_date, s.visitor_ip, s.device_type, s.access_method
                FROM artifact_scan_records s
                LEFT JOIN artifacts a ON a.id = s.artifact_id
                ORDER BY s.scan_date DESC";

        if (is_numeric($limit) && $limit > 0) {
            $sql .= " LIMIT " . (int)$limit;
        }

        $stmt = $this->db->raw($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get total scan count for a single artifact from artifact_scan_records
     * @param int $artifact_id
     * @return int
     */
    public function get_scan_count($artifact_id) {
        $stmt = $this->db->raw("SELECT COUNT(*) AS cnt FROM artifact_scan_records WHERE artifact_id = ?", [(int)$artifact_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return isset($row['cnt']) ? (int)$row['cnt'] : 0;
    }

    /**
     * Get top scanned artifacts in the past N days
     *
     * @param int $days number of days to look back (default 1)
     * @param int $limit number of rows to return
     * @return array
     */
    public function get_top_scanned($days = 1, $limit = 10) {
        $days = (int)$days;
        if ($days <= 0) $days = 1;
        $limit = (int)$limit;
        if ($limit <= 0) $limit = 10;

        $sql = "SELECT a.id AS artifact_id, a.name AS artifact_name, COUNT(q.id) AS scans
                FROM qr_scans q
                LEFT JOIN artifacts a ON a.id = q.artifact_id
                WHERE q.scan_date >= DATE_SUB(CURDATE(), INTERVAL " . $days . " DAY)
                GROUP BY q.artifact_id
                ORDER BY scans DESC
                LIMIT " . $limit;

        $stmt = $this->db->raw($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get top scanned artifacts in the past N days from artifact_scan_records
     * @param int $days number of days to look back (default 1)
     * @param int $limit number of rows to return
     * @return array
     */
    public function get_top_scanned_from_scan_records($days = 1, $limit = 10) {
        $days = (int)$days;
        if ($days <= 0) $days = 1;
        $limit = (int)$limit;
        if ($limit <= 0) $limit = 10;
        $sql = "SELECT a.id AS artifact_id, a.name AS artifact_name, COUNT(s.id) AS scans
                FROM artifact_scan_records s
                LEFT JOIN artifacts a ON a.id = s.artifact_id
                WHERE s.scan_date >= DATE_SUB(CURDATE(), INTERVAL " . $days . " DAY)
                GROUP BY s.artifact_id
                ORDER BY scans DESC
                LIMIT " . $limit;
        $stmt = $this->db->raw($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Check if a generated token already exists in either qr_code_info or qr_code_ar
     */
    public function qr_token_exists($token) {
        $stmt = $this->db->raw("SELECT COUNT(*) AS cnt FROM artifacts WHERE qr_token_info = ? OR qr_token_ar = ?", [$token, $token]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return isset($row['cnt']) && (int)$row['cnt'] > 0;
    }

    /**
     * Ensure an artifact has qr_code_info and qr_code_ar values; generate and persist if missing.
     * Returns the updated artifact row.
     */
    public function ensure_qr_codes($artifact_id) {
        $artifact = $this->get_artifact_by_id($artifact_id);
        if (! $artifact) return null;

        $updated = false;

        if (empty($artifact['qr_token_info'])) {
            // generate unique token
            $token = bin2hex(random_bytes(8));
            // avoid collisions (very unlikely)
            $tries = 0;
            while ($this->qr_token_exists($token) && $tries < 6) {
                $token = bin2hex(random_bytes(8));
                $tries++;
            }
            $this->update_artifact($artifact_id, ['qr_token_info' => $token]);
            $updated = true;
        }

        if ($updated) {
            // reload artifact
            $artifact = $this->get_artifact_by_id($artifact_id);
        }

        // Do NOT automatically set stored `qr_code_info` / `qr_code_ar` to
        // the local `BASE_URL`. Previously this function would populate the
        // stored QR URLs when they were empty using `BASE_URL`, which caused
        // visits to the admin QR page to unintentionally write `http://localhost/...`
        // into the database. Instead, only ensure tokens are present here and
        // leave the stored QR URLs alone so an explicit admin action (rebuild)
        // can set them to a public base (for example an ngrok URL).

        return $artifact;
    }

    /**
     * Regenerate QR tokens for an artifact. Overwrites existing tokens and URLs.
     * If $preserve_old is true, this function could be extended to store previous tokens
     * in a history table; currently it simply replaces the token columns.
     * Returns updated artifact array or null on failure.
     */
    public function regenerate_qr_tokens($artifact_id) {
        $artifact = $this->get_artifact_by_id($artifact_id);
        if (! $artifact) return null;

        // generate fresh tokens (avoid collision)
        $tokenInfo = bin2hex(random_bytes(8));
        $tries = 0;
        while ($this->qr_token_exists($tokenInfo) && $tries < 6) {
            $tokenInfo = bin2hex(random_bytes(8));
            $tries++;
        }

        $tokenAr = bin2hex(random_bytes(8));
        $tries = 0;
        while ($this->qr_token_exists($tokenAr) && $tries < 6) {
            $tokenAr = bin2hex(random_bytes(8));
            $tries++;
        }

        $base = rtrim(defined('BASE_URL') ? BASE_URL : '/', '\/');
        // Build a unified AR URL and set both stored QR links to it. Keep tokens
        // separate in their respective columns, but make the clickable/scannable
        // URLs identical to simplify scanning behavior.
        $arUrl = $base . '/ar?token=' . $tokenAr;

        $update = [
            'qr_token_info' => $tokenInfo,
            // intentionally set both qr_code_info and qr_code_ar to the AR URL
            'qr_code_info' => $arUrl,
            'qr_token_ar' => $tokenAr,
            'qr_code_ar' => $arUrl
        ];

        $res = $this->update_artifact($artifact_id, $update);
        if ($res === false) return null;

        return $this->get_artifact_by_id($artifact_id);
    }

    /**
     * Get most recent scan timestamp for an artifact, or null if none
     */
    public function get_last_scan_timestamp($artifact_id) {
        $stmt = $this->db->raw("SELECT scan_date FROM artifact_scan_records WHERE artifact_id = ? ORDER BY scan_date DESC LIMIT 1", [(int)$artifact_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row && isset($row['scan_date']) ? $row['scan_date'] : null;
    }

    /**
     * Find artifact by token and type
     * @param string $token
     * @param string $type 'info' or 'ar'
     * @return array|null
     */
    public function get_artifact_by_token($token, $type = 'info') {
        if (empty($token)) return null;
        // Attempt lookup by the preferred column first (based on $type),
        // but if not found, fallback to searching either token column. This
        // makes token resolution robust even if tokens were previously stored
        // in a different column.
        $preferred = ($type === 'ar') ? 'qr_token_ar' : 'qr_token_info';
        $this->last_token_matched = null;
        $stmt = $this->db->raw("SELECT * FROM artifacts WHERE " . $preferred . " = ? LIMIT 1", [$token]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            // preferred column matched
            $this->last_token_matched = ($preferred === 'qr_token_ar') ? 'ar' : 'info';
            return $row;
        }

        // Fallback: search either column
        $stmt2 = $this->db->raw("SELECT * FROM artifacts WHERE qr_token_ar = ? OR qr_token_info = ? LIMIT 1", [$token, $token]);
        $row2 = $stmt2->fetch(PDO::FETCH_ASSOC);
        if ($row2) {
            // determine which column actually matches the provided token
            if (isset($row2['qr_token_ar']) && $row2['qr_token_ar'] === $token) {
                $this->last_token_matched = 'ar';
            } elseif (isset($row2['qr_token_info']) && $row2['qr_token_info'] === $token) {
                $this->last_token_matched = 'info';
            } else {
                $this->last_token_matched = null;
            }
            return $row2;
        }

        return null;
    }

    /**
     * Log a QR scan (artifact_id, type)
     */
    public function log_qr_scan($artifact_id, $qr_type = 'Information', $visitor_ip = null, $device_type = null) {
        $data = [
            'artifact_id' => (int)$artifact_id,
            'qr_type' => $qr_type,
            'scan_date' => date('Y-m-d H:i:s'),
            'visitor_ip' => $visitor_ip,
            'device_type' => $device_type
        ];

        // Immediate entry log so we can see the method was invoked and with what parameters
        try {
            $logDir = realpath(__DIR__ . '/../../runtime/logs');
            if (! $logDir) {
                $logDir = realpath(__DIR__ . '/../../runtime') . DIRECTORY_SEPARATOR . 'logs';
            }
            if ($logDir) {
                $entry = sprintf("%s\tLOG_ENTER\tartifact_id=%d\tqr_type=%s\tvisitor_ip=%s\tdevice_type=%s\n", date('Y-m-d H:i:s'), (int)$artifact_id, $qr_type, $visitor_ip ?? 'null', $device_type ?? 'null');
                @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $entry, FILE_APPEND | LOCK_EX);
            }
        } catch (\Throwable $_) {
            // ignore logging errors
        }

        try {
            $res = $this->db->table('qr_scans')->insert($data);

            // Log success for debugging (include the returned result)
            try {
                if (!isset($logDir)) {
                    $logDir = realpath(__DIR__ . '/../../runtime/logs');
                    if (! $logDir) $logDir = realpath(__DIR__ . '/../../runtime') . DIRECTORY_SEPARATOR . 'logs';
                }
                $line = sprintf("%s\tLOG_INSERT\tartifact_id=%d\tresult=%s\tdata=%s\n", date('Y-m-d H:i:s'), (int)$artifact_id, json_encode((array)$res), json_encode($data));
                @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $line, FILE_APPEND | LOCK_EX);
            } catch (\Throwable $_) {
                // ignore logging errors
            }

            return $res;
        } catch (\Throwable $e) {
            // Log the DB error so we can debug why insertion failed (include data)
            try {
                if (!isset($logDir)) {
                    $logDir = realpath(__DIR__ . '/../../runtime/logs');
                    if (! $logDir) $logDir = realpath(__DIR__ . '/../../runtime') . DIRECTORY_SEPARATOR . 'logs';
                }
                $err = sprintf("%s\tLOG_ERROR\tartifact_id=%d\tmessage=%s\tdata=%s\n", date('Y-m-d H:i:s'), (int)$artifact_id, str_replace("\n", ' ', $e->getMessage()), json_encode($data));
                @file_put_contents($logDir . DIRECTORY_SEPARATOR . 'log.txt', $err, FILE_APPEND | LOCK_EX);
            } catch (\Throwable $_) {
                // ignore logging errors
            }
            return false;
        }
    }

    /**
     * Get monthly activity for artifact additions for the past N months
     */
    public function get_monthly_activity($months = 6) {
        $months = (int)$months;
        if ($months <= 0) $months = 6;
        // Use a literal integer in the INTERVAL clause because prepared statement
        // placeholders are not allowed inside INTERVAL expressions in many MySQL/MariaDB
        // versions. Casting to int above ensures safety.
        $sql = "SELECT DATE_FORMAT(date_added, '%Y-%m') AS `year_month`, COUNT(*) AS added
            FROM artifacts
            WHERE date_added >= DATE_SUB(CURDATE(), INTERVAL " . (int)$months . " MONTH)
            GROUP BY DATE_FORMAT(date_added, '%Y-%m')
            ORDER BY DATE_FORMAT(date_added, '%Y-%m') ASC";

        $stmt = $this->db->raw($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Category breakdown counts
     */
    public function get_category_breakdown() {
        $stmt = $this->db->raw("SELECT category, COUNT(*) AS cnt FROM artifacts WHERE category IS NOT NULL AND category <> '' GROUP BY category ORDER BY cnt DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Condition status breakdown
     */
    public function get_condition_breakdown() {
        $stmt = $this->db->raw("SELECT condition_status AS `condition`, COUNT(*) AS cnt FROM artifacts GROUP BY condition_status");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
