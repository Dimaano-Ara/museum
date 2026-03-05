-- Migration: Enhanced Group Reservations System
-- Adds comprehensive status management, time slot control, cancellation tracking
-- Run Date: January 26, 2026

-- Drop existing table if testing, or use ALTER TABLE if production
-- ALTER TABLE `group_reservations` ... (for production use)
-- For fresh implementation, drop and recreate:

DROP TABLE IF EXISTS `group_reservations`;

CREATE TABLE `group_reservations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_name` VARCHAR(255) NOT NULL,
  `contact_person` VARCHAR(150) NOT NULL,
  `contact_email` VARCHAR(150) DEFAULT NULL,
  `contact_phone` VARCHAR(50) DEFAULT NULL,
  `visitors_count` INT DEFAULT 0,
  `visit_date` DATE NOT NULL,
  `visit_time` TIME NOT NULL,
  
  -- Status management
  `status` ENUM('pending', 'approved', 'cancelled_early', 'cancelled_late', 'no_show', 'completed') 
    NOT NULL DEFAULT 'pending',
  
  -- Time slot management
  `time_slot_id` VARCHAR(50) GENERATED ALWAYS AS (CONCAT(visit_date, '_', visit_time)) STORED,
  
  -- Cancellation tracking
  `cancelled_at` DATETIME DEFAULT NULL,
  `cancelled_by` VARCHAR(100) DEFAULT NULL COMMENT 'admin or user email who cancelled',
  `cancellation_reason` TEXT DEFAULT NULL,
  `is_emergency_override` BOOLEAN DEFAULT FALSE COMMENT 'Admin override for emergency cancellations',
  
  -- Penalty tracking for late cancellations
  `penalty_applied` BOOLEAN DEFAULT FALSE,
  `penalty_amount` DECIMAL(10,2) DEFAULT 0.00,
  
  -- Admin management
  `approved_by` VARCHAR(100) DEFAULT NULL COMMENT 'Admin username who approved',
  `approved_at` DATETIME DEFAULT NULL,
  `admin_notes` TEXT DEFAULT NULL,
  
  -- Additional fields
  `note` TEXT,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_time_slot` (`time_slot_id`, `status`),
  INDEX `idx_visit_date` (`visit_date`),
  INDEX `idx_status` (`status`),
  INDEX `idx_time_slot` (`time_slot_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create settings table for cancellation policy
CREATE TABLE IF NOT EXISTS `reservation_settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_value` TEXT NOT NULL,
  `description` TEXT,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default cancellation policy settings
INSERT INTO `reservation_settings` (`setting_key`, `setting_value`, `description`) VALUES
('cancellation_hours_threshold', '48', 'Hours before visit date to allow cancellation without penalty'),
('max_visitors_per_group', '60', 'Maximum number of visitors allowed per group'),
('late_cancellation_penalty', '500.00', 'Penalty amount for late cancellations'),
('time_slot_duration_minutes', '120', 'Duration of each time slot in minutes'),
('advance_booking_days', '3', 'Minimum days in advance required for booking');

-- Create audit log for tracking changes
CREATE TABLE IF NOT EXISTS `reservation_audit_log` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reservation_id` INT UNSIGNED NOT NULL,
  `action` VARCHAR(50) NOT NULL COMMENT 'created, approved, cancelled, status_changed, etc.',
  `old_status` VARCHAR(50) DEFAULT NULL,
  `new_status` VARCHAR(50) DEFAULT NULL,
  `performed_by` VARCHAR(100) DEFAULT NULL,
  `notes` TEXT,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_reservation_id` (`reservation_id`),
  FOREIGN KEY (`reservation_id`) REFERENCES `group_reservations`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
