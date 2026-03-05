<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

/**
 * Role-Based Permissions Helper
 * Calapan Heritage System
 */

class Permissions {
    
    /**
     * Role hierarchy levels
     * Higher number = more permissions
     */
    private static $hierarchy = [
        'Viewer' => 1,   // Can only view, no edits
        'Curator' => 2,  // Can add/edit artifacts and remarks
        'Admin' => 3     // Full access including user management
    ];
    
    /**
     * Check if current user has required role or higher
     * 
     * @param string $required_role The minimum role needed
     * @return bool True if user has permission
     */
    public static function check($required_role) {
        // Get current user's role from session
        $user_role = $_SESSION['role'] ?? null;
        
        // If no role in session, deny access
        if (!$user_role) {
            return false;
        }
        
        // Get numeric levels
        $user_level = self::$hierarchy[$user_role] ?? 0;
        $required_level = self::$hierarchy[$required_role] ?? 999;
        
        return $user_level >= $required_level;
    }
    
    /**
     * Check if user is Admin
     */
    public static function isAdmin() {
        return ($_SESSION['role'] ?? '') === 'Admin';
    }
    
    /**
     * Check if user is Curator or higher
     */
    public static function isCurator() {
        return self::check('Curator');
    }
    
    /**
     * Check if user is Viewer (lowest level)
     */
    public static function isViewer() {
        return ($_SESSION['role'] ?? '') === 'Viewer';
    }
    
    /**
     * Require specific role or redirect with error
     * 
     * @param string $required_role
     * @param string $redirect_to Where to redirect if denied
     */
    public static function require($required_role, $redirect_to = 'admin') {
        if (!self::check($required_role)) {
            $_SESSION['error'] = 'Access denied. ' . $required_role . ' role required.';
            header('Location: ' . BASE_URL . $redirect_to);
            exit();
        }
    }
    
    /**
     * Check if user can perform specific action
     * 
     * @param string $action The action name
     * @return bool
     */
    public static function can($action) {
        $permissions = [
            // Admin actions
            'delete_artifact' => 'Curator',
            'delete_user' => 'Admin',
            'manage_users' => 'Admin',
            'change_roles' => 'Admin',
            'view_reports' => 'Curator',
            
            // Curator actions
            'add_artifact' => 'Curator',
            'edit_artifact' => 'Curator',
            'add_remark' => 'Curator',
            'edit_remark' => 'Curator',
            'generate_qr' => 'Curator',
            
            // Viewer actions (everyone can do these)
            'view_artifacts' => 'Viewer',
            'view_dashboard' => 'Viewer',
        ];
        
        $required_role = $permissions[$action] ?? 'Admin'; // Default to Admin if action not defined
        return self::check($required_role);
    }
    
    /**
     * Get user's current role
     */
    public static function getRole() {
        return $_SESSION['role'] ?? 'Guest';
    }
    
    /**
     * Get all available roles
     */
    public static function getAllRoles() {
        return array_keys(self::$hierarchy);
    }
    
    /**
     * Get role badge HTML for display
     */
    public static function getRoleBadge($role = null) {
        $role = $role ?? self::getRole();
        
        $badges = [
            'Admin' => '<span style="background: #BB6830; color: white; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;">👑 Admin</span>',
            'Curator' => '<span style="background: #284139; color: white; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;">✏️ Curator</span>',
            'Viewer' => '<span style="background: #F8D794; color: #284139; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;">👁️ Viewer</span>',
        ];
        
        return $badges[$role] ?? '<span style="color: #999;">Unknown</span>';
    }
}
