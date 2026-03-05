-- Migration: Add user ban system for group reservations
-- Date: 2026-01-27
-- Description: Add banned_until column to users table to track penalties

-- Add banned_until column to users table
ALTER TABLE `users` ADD COLUMN `banned_until` DATETIME NULL DEFAULT NULL AFTER `status`;

-- Add index for faster ban checks
ALTER TABLE `users` ADD INDEX `idx_banned_until` (`banned_until`);

-- Add comment for the column
ALTER TABLE `users` MODIFY COLUMN `banned_until` DATETIME NULL DEFAULT NULL COMMENT 'Date until user is banned from making reservations';
