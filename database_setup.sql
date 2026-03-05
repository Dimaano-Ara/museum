-- Calapan Heritage Museum Database Setup
-- Created: November 11, 2025

-- Create Database
CREATE DATABASE IF NOT EXISTS `calapan_heritage` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `calapan_heritage`;

-- ========================================
-- Artifacts Table
-- ========================================
CREATE TABLE IF NOT EXISTS `artifacts` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `period` VARCHAR(100) DEFAULT NULL,
  `material` VARCHAR(255) DEFAULT NULL,
  `origin` VARCHAR(255) DEFAULT NULL,
  `condition_status` ENUM('Excellent', 'Good', 'Fair', 'Poor') DEFAULT 'Good',
  `description` TEXT,
  `historical_context` TEXT,
  `image` VARCHAR(500) DEFAULT NULL,
  `qr_code_info` VARCHAR(500) DEFAULT NULL,
  `qr_code_ar` VARCHAR(500) DEFAULT NULL,
  `qr_status` ENUM('Active', 'Inactive', 'Pending') DEFAULT 'Pending',
  `status` ENUM('Complete', 'Incomplete', 'Under Review') DEFAULT 'Incomplete',
  `location_in_museum` VARCHAR(255) DEFAULT NULL,
  `date_added` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `date_updated` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` INT(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_category` (`category`),
  INDEX `idx_status` (`status`),
  INDEX `idx_qr_status` (`qr_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- Artifact Images Table (Multiple images per artifact)
-- ========================================
CREATE TABLE IF NOT EXISTS `artifact_images` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `artifact_id` INT(11) NOT NULL,
  `image_url` VARCHAR(500) NOT NULL,
  `is_primary` TINYINT(1) DEFAULT 0,
  `caption` VARCHAR(255) DEFAULT NULL,
  `display_order` INT(3) DEFAULT 0,
  `date_added` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`artifact_id`) REFERENCES `artifacts`(`id`) ON DELETE CASCADE,
  INDEX `idx_artifact_id` (`artifact_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- Daily Remarks Table
-- ========================================
CREATE TABLE IF NOT EXISTS `daily_remarks` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `artifact_id` INT(11) NOT NULL,
  `remark_date` DATE NOT NULL,
  `condition_check` ENUM('Excellent', 'Good', 'Fair', 'Poor', 'Needs Attention') DEFAULT 'Good',
  `remarks` TEXT NOT NULL,
  `maintenance_required` TINYINT(1) DEFAULT 0,
  `temperature` DECIMAL(5,2) DEFAULT NULL,
  `humidity` DECIMAL(5,2) DEFAULT NULL,
  `checked_by` VARCHAR(100) NOT NULL,
  `created_by` INT(11) DEFAULT NULL,
  `date_added` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`artifact_id`) REFERENCES `artifacts`(`id`) ON DELETE CASCADE,
  INDEX `idx_artifact_id` (`artifact_id`),
  INDEX `idx_remark_date` (`remark_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- Admin Users Table
-- ========================================
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `role` ENUM('Admin', 'Curator', 'Viewer') DEFAULT 'Viewer',
  `status` ENUM('Active', 'Inactive', 'Suspended') DEFAULT 'Active',
  `last_login` TIMESTAMP NULL,
  `date_created` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `date_updated` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_username` (`username`),
  INDEX `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- QR Code Scans Log (Track visitor engagement)
-- ========================================
CREATE TABLE IF NOT EXISTS `qr_scans` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `artifact_id` INT(11) NOT NULL,
  `qr_type` ENUM('Information', 'AR Navigation') NOT NULL,
  `scan_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `visitor_ip` VARCHAR(45) DEFAULT NULL,
  `device_type` VARCHAR(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`artifact_id`) REFERENCES `artifacts`(`id`) ON DELETE CASCADE,
  INDEX `idx_artifact_id` (`artifact_id`),
  INDEX `idx_scan_date` (`scan_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- Insert Sample Data
-- ========================================

-- Insert sample artifacts
INSERT INTO `artifacts` (`name`, `category`, `period`, `material`, `origin`, `condition_status`, `description`, `historical_context`, `image`, `qr_status`, `status`, `location_in_museum`) VALUES
('Ancient Pottery Collection', 'Ceramic Arts', 'Pre-colonial Era (10th-16th Century)', 'Terracotta Clay', 'Calapan City, Oriental Mindoro', 'Excellent', 
'A remarkable collection of pre-colonial pottery showcasing the advanced ceramic techniques and artistic sensibilities of early Calapan settlers.', 
'This collection represents the sophisticated ceramic traditions of pre-colonial Calapan communities. The pottery pieces demonstrate advanced knowledge of clay preparation, firing techniques, and decorative artistry that was typical of early Filipino settlements.',
'https://images.unsplash.com/photo-1565365387948-1c4497acae6b?w=800&h=800&fit=crop', 
'Active', 'Complete', 'Gallery A - Section 1'),

('Traditional Textile', 'Textiles & Weaving', 'Spanish Colonial Period (1565-1898)', 'Cotton, Natural Dyes', 'Calapan Province, Mindoro', 'Good', 
'Intricate weaving patterns representing the fusion of indigenous and Spanish colonial influences in textile production.', 
'These textiles showcase the blending of pre-colonial weaving traditions with Spanish colonial aesthetics. The patterns reveal stories of cultural adaptation and resistance during the colonial period.',
'https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=800&h=800&fit=crop', 
'Active', 'Complete', 'Gallery B - Section 2'),

('Historical Document', 'Documents & Manuscripts', 'American Period (1898-1946)', 'Paper, Ink', 'Calapan Municipal Archives', 'Fair', 
'Original manuscripts detailing Calapan\'s transformation during the American colonial era, including administrative records and civic development plans.', 
'These documents provide invaluable insights into the modernization of Calapan during the American period. They record infrastructure development, educational reforms, and the establishment of local governance structures.',
'https://images.unsplash.com/photo-1582637795881-a6961c52b66c?w=800&h=800&fit=crop', 
'Active', 'Complete', 'Document Archive - Room C');

-- Insert sample artifact images
INSERT INTO `artifact_images` (`artifact_id`, `image_url`, `is_primary`, `display_order`) VALUES
(1, 'https://images.unsplash.com/photo-1565365387948-1c4497acae6b?w=400&h=400&fit=crop', 1, 1),
(1, 'https://images.unsplash.com/photo-1578749556568-bc2c40e68b61?w=400&h=400&fit=crop', 0, 2),
(1, 'https://images.unsplash.com/photo-1582582621959-48d27397dc69?w=400&h=400&fit=crop', 0, 3),
(1, 'https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=400&h=400&fit=crop', 0, 4),

(2, 'https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=400&h=400&fit=crop', 1, 1),
(2, 'https://images.unsplash.com/photo-1565365387948-1c4497acae6b?w=400&h=400&fit=crop', 0, 2),
(2, 'https://images.unsplash.com/photo-1582637795881-a6961c52b66c?w=400&h=400&fit=crop', 0, 3),

(3, 'https://images.unsplash.com/photo-1582637795881-a6961c52b66c?w=400&h=400&fit=crop', 1, 1),
(3, 'https://images.unsplash.com/photo-1578749556568-bc2c40e68b61?w=400&h=400&fit=crop', 0, 2),
(3, 'https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=400&h=400&fit=crop', 0, 3);

-- Insert default admin user (password: admin123)
INSERT INTO `users` (`username`, `email`, `password`, `full_name`, `role`, `status`) VALUES
('admin', 'admin@calapanheritage.ph', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'Admin', 'Active');

-- Insert sample daily remarks
INSERT INTO `daily_remarks` (`artifact_id`, `remark_date`, `condition_check`, `remarks`, `maintenance_required`, `temperature`, `humidity`, `checked_by`) VALUES
(1, CURDATE(), 'Excellent', 'Pottery collection in pristine condition. No signs of deterioration. Display case temperature and humidity levels optimal.', 0, 22.5, 45.2, 'Maria Santos'),
(2, CURDATE(), 'Good', 'Textile showing minor fading but overall stable. Recommend reducing light exposure by 10%.', 0, 21.8, 50.5, 'Juan Dela Cruz'),
(3, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Fair', 'Documents showing age-related yellowing. Preservation treatment recommended within next quarter.', 1, 20.5, 48.0, 'Ana Reyes');

