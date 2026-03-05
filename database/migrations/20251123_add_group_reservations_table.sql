-- Migration: create group_reservations table
-- Run this SQL against your database to create the table for group reservations

CREATE TABLE IF NOT EXISTS `group_reservations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `organization_name` VARCHAR(255) NOT NULL,
  `contact_person` VARCHAR(150) NOT NULL,
  `contact_email` VARCHAR(150) DEFAULT NULL,
  `contact_phone` VARCHAR(50) DEFAULT NULL,
  `visitors_count` INT DEFAULT 0,
  `visit_date` DATE DEFAULT NULL,
  `visit_time` TIME DEFAULT NULL,
  `note` TEXT,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
