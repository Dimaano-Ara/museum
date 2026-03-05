<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class User_model extends Model {
    
    public function __construct() {
        parent::__construct();
        $this->call->database();
    }
    
    /**
     * Login user
     */
    public function login($email, $password) {
        $user = $this->db->table('users')
                         ->where('email', $email)
                         ->get();
        
        if ($user) {
            // Verify password
            if (password_verify($password, $user['password'])) {
                return $user;
            }
        }
        
        return false;
    }
    
    /**
     * Check if email exists
     */
    public function email_exists($email) {
        $result = $this->db->table('users')
                           ->where('email', $email)
                           ->get();
        return $result ? true : false;
    }
    
    /**
     * Create new user
     */
    public function create_user($data) {
        return $this->db->table('users')->insert($data);
    }
    
    /**
     * Get user by ID
     */
    public function get_user_by_id($id) {
        return $this->db->table('users')
                        ->where('id', $id)
                        ->get();
    }
    
    /**
     * Update user
     */
    public function update_user($id, $data) {
        return $this->db->table('users')
                        ->where('id', $id)
                        ->update($data);
    }
    
    /**
     * Update user password
     */
    public function update_password($user_id, $hashed_password) {
        return $this->db->table('users')
                        ->where('id', $user_id)
                        ->update(['password' => $hashed_password]);
    }
    
    /**
     * Delete user
     */
    public function delete_user($id) {
        return $this->db->table('users')
                        ->where('id', $id)
                        ->delete();
    }
    
    /**
     * Get user by email
     */
    public function get_by_email($email) {
        return $this->db->table('users')
                        ->where('email', $email)
                        ->get();
    }
    
    /**
     * Save password reset token
     */
    public function save_reset_token($user_id, $token, $expires_at) {
        // Delete any existing tokens for this user
        $this->db->table('password_reset_tokens')->where('user_id', $user_id)->delete();
        
        // Insert new token
        return $this->db->table('password_reset_tokens')->insert([
            'user_id' => $user_id,
            'token' => $token,
            'expires_at' => $expires_at,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    /**
     * Verify reset token
     */
    public function verify_reset_token($token) {
        $result = $this->db->table('password_reset_tokens')
            ->where('token', $token)
            ->where('expires_at', '>', date('Y-m-d H:i:s'))
            ->get();
        
        if ($result) {
            return $this->get_user_by_id($result['user_id']);
        }
        
        return false;
    }
    
    /**
     * Delete reset token
     */
    public function delete_reset_token($user_id) {
        return $this->db->table('password_reset_tokens')
            ->where('user_id', $user_id)
            ->delete();
    }
    
    /**
     * Save remember me token
     */
    public function save_remember_token($user_id, $token, $expires_at) {
        // Delete any existing tokens for this user
        $this->db->table('remember_tokens')->where('user_id', $user_id)->delete();
        
        // Insert new token
        return $this->db->table('remember_tokens')->insert([
            'user_id' => $user_id,
            'token' => $token,
            'expires_at' => $expires_at,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    /**
     * Verify remember me token
     */
    public function verify_remember_token($token) {
        $result = $this->db->table('remember_tokens')
            ->where('token', $token)
            ->where('expires_at', '>', date('Y-m-d H:i:s'))
            ->get();
        
        if ($result) {
            return $this->get_user_by_id($result['user_id']);
        }
        
        return false;
    }
    
    /**
     * Delete remember me token
     */
    public function delete_remember_token($user_id) {
        return $this->db->table('remember_tokens')
            ->where('user_id', $user_id)
            ->delete();
    }
    
    /**
     * Update user role
     */
    public function update_role($user_id, $role) {
        return $this->db->table('users')
            ->where('id', $user_id)
            ->update(['role' => $role]);
    }

    /**
     * Get all registered usernames for dropdowns
     */
    public function get_all_usernames() {
        $stmt = $this->db->raw("SELECT username FROM users WHERE username IS NOT NULL AND username <> '' ORDER BY username ASC");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $vals = [];
        foreach ($rows as $r) {
            if (!empty($r['username'])) $vals[] = $r['username'];
        }
        return $vals;
    }
}
?>
