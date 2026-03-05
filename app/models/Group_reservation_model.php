<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class Group_reservation_model extends Model {

    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_CANCELLED_EARLY = 'cancelled_early';
    const STATUS_CANCELLED_LATE = 'cancelled_late';
    const STATUS_NO_SHOW = 'no_show';
    const STATUS_COMPLETED = 'completed';

    public function __construct() {
        parent::__construct();
        $this->call->database();
    }

    /**
     * Create a new group reservation with pending status
     */
    public function create($data) {
        $data['status'] = isset($data['status']) ? $data['status'] : self::STATUS_PENDING;
        $data['created_at'] = date('Y-m-d H:i:s');
        
        $result = $this->db->table('group_reservations')->insert($data);
        
        if ($result) {
            // Get the last inserted ID using LavaLust's method
            $reservation_id = $this->db->last_id();
            $this->log_audit($reservation_id, 'created', null, self::STATUS_PENDING, 
                           $data['contact_email'] ?? 'system', 'Reservation created');
            return $reservation_id;
        }
        
        return false;
    }

    /**
     * Get all reservations (optionally paginated and filtered)
     */
    public function get_all($limit = null, $offset = null, $status = null) {
        $q = $this->db->table('group_reservations');
        
        if ($status !== null) {
            $q = $q->where('status', $status);
        }
        
        $q = $q->order_by('visit_date', 'ASC')->order_by('visit_time', 'ASC');
        
        if ($limit !== null) {
            if ($offset !== null) $q = $q->limit(intval($limit), intval($offset));
            else $q = $q->limit(intval($limit));
        }
        
        return $q->get_all();
    }

    /**
     * Get reservation by id
     */
    public function get_by_id($id) {
        return $this->db->table('group_reservations')->where('id', intval($id))->get();
    }

    /**
     * Get reservations by user ID
     */
    public function get_by_user($user_id) {
        return $this->db->table('group_reservations')
            ->where('user_id', intval($user_id))
            ->order_by('created_at', 'DESC')
            ->get_all();
    }

    /**
     * Update reservation row
     */
    public function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->table('group_reservations')->where('id', intval($id))->update($data);
    }

    /**
     * Check if a time slot is available for booking
     * A slot is available if there's no pending or approved reservation for that date/time
     */
    public function is_slot_available($date, $time) {
        if (empty($date) || empty($time)) return false;
        
        // Use raw SQL to check for both PENDING and APPROVED reservations
        $sql = "SELECT * FROM group_reservations 
                WHERE visit_date = ? 
                AND visit_time = ? 
                AND status IN ('pending', 'approved')";
        
        $stmt = $this->db->raw($sql, [$date, $time]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Debug logging
        error_log("Checking slot availability - Date: $date, Time: $time");
        error_log("Found " . count($results) . " reservations");
        if (count($results) > 0) {
            foreach ($results as $r) {
                error_log("Reservation ID: {$r['id']}, Status: {$r['status']}, Date: {$r['visit_date']}, Time: {$r['visit_time']}");
            }
        }
        
        // Slot is available if no existing reservations found
        return count($results) == 0;
    }

    /**
     * Find reservations for a given date/time slot
     */
    public function find_by_slot($date, $time, $exclude_id = null) {
        if (empty($date)) return false;
        $time = $time ?? '';
        
        // Build query to find pending or approved reservations at this time slot
        $sql = "SELECT * FROM group_reservations 
                WHERE visit_date = ? 
                AND visit_time = ? 
                AND status IN ('pending', 'approved')";
        
        $bindings = [$date, $time];
        
        if ($exclude_id !== null) {
            $sql .= " AND id != ?";
            $bindings[] = intval($exclude_id);
        }
        
        $sql .= " LIMIT 1";
        
        $stmt = $this->db->raw($sql, $bindings);
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return !empty($result) ? $result[0] : false;
    }

    /**
     * Approve a reservation
     */
    public function approve($id, $admin_username, $admin_notes = null) {
        $reservation = $this->get_by_id($id);
        if (!$reservation) return false;
        
        $old_status = $reservation['status'];
        
        // Check if slot is still available (excluding this reservation)
        $conflict = $this->find_by_slot($reservation['visit_date'], $reservation['visit_time'], $id);
        if ($conflict) {
            // Slot already taken by another pending or approved reservation
            return false;
        }
        
        $data = [
            'status' => self::STATUS_APPROVED,
            'approved_by' => $admin_username,
            'approved_at' => date('Y-m-d H:i:s')
        ];
        
        if ($admin_notes !== null) {
            $data['admin_notes'] = $admin_notes;
        }
        
        $result = $this->update($id, $data);
        
        if ($result) {
            $this->log_audit($id, 'approved', $old_status, self::STATUS_APPROVED, 
                           $admin_username, $admin_notes);
        }
        
        return $result;
    }

    /**
     * Cancel a reservation with early/late determination
     */
    public function cancel($id, $cancelled_by, $reason = null, $is_emergency_override = false) {
        $reservation = $this->get_by_id($id);
        if (!$reservation) return ['success' => false, 'message' => 'Reservation not found'];
        
        if (!in_array($reservation['status'], [self::STATUS_PENDING, self::STATUS_APPROVED])) {
            return ['success' => false, 'message' => 'Cannot cancel reservation with status: ' . $reservation['status']];
        }
        
        $old_status = $reservation['status'];
        
        // Determine if cancellation is early or late
        $visit_datetime = strtotime($reservation['visit_date'] . ' ' . $reservation['visit_time']);
        $now = time();
        $hours_until_visit = ($visit_datetime - $now) / 3600;
        
        // Get cancellation threshold from settings
        $threshold_hours = $this->get_setting('cancellation_hours_threshold', 48);
        
        $is_early = ($hours_until_visit >= $threshold_hours) || $is_emergency_override;
        $new_status = $is_early ? self::STATUS_CANCELLED_EARLY : self::STATUS_CANCELLED_LATE;
        
        $data = [
            'status' => $new_status,
            'cancelled_at' => date('Y-m-d H:i:s'),
            'cancelled_by' => $cancelled_by,
            'cancellation_reason' => $reason,
            'is_emergency_override' => $is_emergency_override ? 1 : 0
        ];
        
        // Apply penalty for late cancellation
        if (!$is_early) {
            $penalty_amount = $this->get_setting('late_cancellation_penalty', 500.00);
            $data['penalty_applied'] = 1;
            $data['penalty_amount'] = $penalty_amount;
        }
        
        $result = $this->update($id, $data);
        
        if ($result) {
            $notes = $reason . ($is_emergency_override ? ' [Emergency Override]' : '');
            $this->log_audit($id, 'cancelled', $old_status, $new_status, $cancelled_by, $notes);
            
            return [
                'success' => true, 
                'is_early' => $is_early,
                'penalty' => !$is_early ? $data['penalty_amount'] : 0,
                'hours_until_visit' => $hours_until_visit
            ];
        }
        
        return ['success' => false, 'message' => 'Failed to update reservation'];
    }

    /**
     * Mark reservation as no-show
     */
    public function mark_no_show($id, $admin_username, $notes = null) {
        $reservation = $this->get_by_id($id);
        if (!$reservation) return false;
        
        $old_status = $reservation['status'];
        
        $data = [
            'status' => self::STATUS_NO_SHOW,
            'admin_notes' => $notes
        ];
        
        $result = $this->update($id, $data);
        
        if ($result) {
            $this->log_audit($id, 'marked_no_show', $old_status, self::STATUS_NO_SHOW, 
                           $admin_username, $notes);
        }
        
        return $result;
    }

    /**
     * Mark reservation as completed
     */
    public function mark_completed($id, $admin_username, $notes = null) {
        $reservation = $this->get_by_id($id);
        if (!$reservation) return false;
        
        $old_status = $reservation['status'];
        
        $data = [
            'status' => self::STATUS_COMPLETED,
            'admin_notes' => $notes
        ];
        
        $result = $this->update($id, $data);
        
        if ($result) {
            $this->log_audit($id, 'marked_completed', $old_status, self::STATUS_COMPLETED, 
                           $admin_username, $notes);
        }
        
        return $result;
    }

    /**
     * Get available time slots for a given date
     */
    public function get_available_slots($date, $time_slots = null) {
        if ($time_slots === null) {
            // Default time slots
            $time_slots = [
                '09:00:00', '11:00:00', '13:00:00', '15:00:00'
            ];
        }
        
        $available = [];
        foreach ($time_slots as $slot) {
            if ($this->is_slot_available($date, $slot)) {
                $available[] = $slot;
            }
        }
        
        return $available;
    }

    /**
     * Get setting from reservation_settings table
     */
    public function get_setting($key, $default = null) {
        $setting = $this->db->table('reservation_settings')
            ->where('setting_key', $key)
            ->get();
            
        return $setting ? $setting['setting_value'] : $default;
    }

    /**
     * Update setting
     */
    public function update_setting($key, $value) {
        $existing = $this->db->table('reservation_settings')
            ->where('setting_key', $key)
            ->get();
            
        if ($existing) {
            return $this->db->table('reservation_settings')
                ->where('setting_key', $key)
                ->update(['setting_value' => $value, 'updated_at' => date('Y-m-d H:i:s')]);
        } else {
            return $this->db->table('reservation_settings')
                ->insert(['setting_key' => $key, 'setting_value' => $value]);
        }
    }

    /**
     * Log audit trail
     */
    private function log_audit($reservation_id, $action, $old_status, $new_status, $performed_by, $notes = null) {
        return $this->db->table('reservation_audit_log')->insert([
            'reservation_id' => $reservation_id,
            'action' => $action,
            'old_status' => $old_status,
            'new_status' => $new_status,
            'performed_by' => $performed_by,
            'notes' => $notes,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get audit log for a reservation
     */
    public function get_audit_log($reservation_id) {
        return $this->db->table('reservation_audit_log')
            ->where('reservation_id', intval($reservation_id))
            ->order_by('created_at', 'DESC')
            ->get_all();
    }

    /**
     * Get statistics for dashboard
     */
    public function get_statistics() {
        $stats = [];
        
        // Total count
        $result = $this->db->table('group_reservations')->get_all();
        $stats['total'] = is_array($result) ? count($result) : 0;
        
        // Pending count
        $result = $this->db->table('group_reservations')
            ->where('status', self::STATUS_PENDING)->get_all();
        $stats['pending'] = is_array($result) ? count($result) : 0;
        
        // Approved count
        $result = $this->db->table('group_reservations')
            ->where('status', self::STATUS_APPROVED)->get_all();
        $stats['approved'] = is_array($result) ? count($result) : 0;
        
        // Cancelled early count
        $result = $this->db->table('group_reservations')
            ->where('status', self::STATUS_CANCELLED_EARLY)->get_all();
        $stats['cancelled_early'] = is_array($result) ? count($result) : 0;
        
        // Cancelled late count
        $result = $this->db->table('group_reservations')
            ->where('status', self::STATUS_CANCELLED_LATE)->get_all();
        $stats['cancelled_late'] = is_array($result) ? count($result) : 0;
        
        // No show count
        $result = $this->db->table('group_reservations')
            ->where('status', self::STATUS_NO_SHOW)->get_all();
        $stats['no_show'] = is_array($result) ? count($result) : 0;
        
        // Completed count
        $result = $this->db->table('group_reservations')
            ->where('status', self::STATUS_COMPLETED)->get_all();
        $stats['completed'] = is_array($result) ? count($result) : 0;
            
        return $stats;
    }

    /**
     * Check if user is currently banned from making reservations
     * Returns false if not banned, or the ban expiry date if banned
     */
    public function is_user_banned($user_id) {
        $user = $this->db->table('users')
            ->where('id', intval($user_id))
            ->get();
        
        if (!$user || !isset($user['banned_until']) || $user['banned_until'] === null) {
            return false;
        }
        
        // Check if ban has expired
        $ban_until = strtotime($user['banned_until']);
        $now = time();
        
        if ($ban_until > $now) {
            // User is still banned
            return $user['banned_until'];
        } else {
            // Ban has expired, clear it
            $this->db->table('users')
                ->where('id', intval($user_id))
                ->update(['banned_until' => null]);
            return false;
        }
    }
}
?>
