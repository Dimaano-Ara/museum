-- =====================================================
-- Calapan Heritage - Authentication Features Migration
-- Date: 2024
-- Purpose: Add Google OAuth, Password Reset, Remember Me, Roles, and MFA support
-- =====================================================

USE calapan_heritage;

-- =====================================================
-- 1. Update users table with new columns
-- =====================================================

-- Add Google OAuth ID
ALTER TABLE users 
ADD COLUMN google_id VARCHAR(255) NULL UNIQUE AFTER password,
ADD INDEX idx_google_id (google_id);

-- Modify role column to use ENUM (if not already)
-- Note: Update existing role values to match ENUM if needed
-- Run this query to check current role values first:
-- SELECT DISTINCT role FROM users;

-- Add MFA columns
ALTER TABLE users 
ADD COLUMN mfa_enabled TINYINT(1) DEFAULT 0 AFTER role,
ADD COLUMN mfa_secret VARCHAR(255) NULL AFTER mfa_enabled;

-- =====================================================
-- 2. Create password_reset_tokens table
-- =====================================================

CREATE TABLE IF NOT EXISTS password_reset_tokens (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    token VARCHAR(255) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_token (token),
    INDEX idx_user_id (user_id),
    INDEX idx_expires_at (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 3. Create remember_tokens table
-- =====================================================

CREATE TABLE IF NOT EXISTS remember_tokens (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    token VARCHAR(255) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_token (token),
    INDEX idx_user_id (user_id),
    INDEX idx_expires_at (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 4. Create backup_codes table (for MFA recovery)
-- =====================================================

CREATE TABLE IF NOT EXISTS backup_codes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    code VARCHAR(50) NOT NULL,
    used TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    used_at DATETIME NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 5. Create login_history table (optional - for security auditing)
-- =====================================================

CREATE TABLE IF NOT EXISTS login_history (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_agent VARCHAR(500) NULL,
    login_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    login_method ENUM('password', 'google', 'remember_me') DEFAULT 'password',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_login_time (login_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 6. Update existing users to have default role (if column exists)
-- =====================================================

-- If you want all existing users to be Admins:
UPDATE users SET role = 'Admin' WHERE role IS NULL OR role = '';

-- =====================================================
-- 7. Cleanup queries (optional - for maintenance)
-- =====================================================

-- Delete expired password reset tokens (run periodically)
-- DELETE FROM password_reset_tokens WHERE expires_at < NOW();

-- Delete expired remember me tokens (run periodically)
-- DELETE FROM remember_tokens WHERE expires_at < NOW();

-- =====================================================
-- 8. Test queries
-- =====================================================

-- Verify new columns in users table
-- DESCRIBE users;

-- Verify new tables
-- SHOW TABLES LIKE '%tokens';

-- Check user roles
-- SELECT id, username, email, role, mfa_enabled FROM users;

-- =====================================================
-- NOTES FOR IMPLEMENTATION:
-- =====================================================

/*
1. GOOGLE OAUTH SETUP:
   - Go to Google Cloud Console: https://console.cloud.google.com/
   - Create a new project or select existing
   - Enable Google+ API
   - Create OAuth 2.0 Client ID credentials
   - Add authorized redirect URI: http://localhost/app-dev%20hihi/auth/google/callback
   - Copy Client ID and Client Secret to Auth.php

2. EMAIL CONFIGURATION:
   - For password reset emails, configure SMTP in LavaLust
   - Options: Gmail SMTP, SendGrid, Mailgun, or PHPMailer
   - Update config/email.php with SMTP settings
   - Test email sending before deploying

3. REMEMBER ME SECURITY:
   - Tokens are stored with HttpOnly flag to prevent XSS
   - Tokens expire after 30 days
   - Old tokens are deleted when new ones are created
   - Consider implementing token rotation for better security

4. USER ROLES:
   - Current system supports: Admin, Curator, Viewer
   - Implement role-based access control in controllers
   - Add middleware to check permissions before actions
   - Update UI to show/hide features based on role

5. MFA IMPLEMENTATION:
   - Options: Email codes (simpler) or TOTP (Google Authenticator)
   - For TOTP, use a library like: https://github.com/PHPGangsta/GoogleAuthenticator
   - Store encrypted MFA secrets in database
   - Implement backup codes for account recovery

6. SECURITY BEST PRACTICES:
   - Always use HTTPS in production
   - Implement rate limiting for login attempts
   - Log failed login attempts
   - Use CSRF tokens for forms
   - Sanitize all user inputs
   - Keep tokens unpredictable (use random_bytes)
*/

-- =====================================================
-- END OF MIGRATION
-- =====================================================
