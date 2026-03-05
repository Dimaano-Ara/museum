-- Add user_id to track which user made the reservation
-- Run this after the initial migration

ALTER TABLE `group_reservations` 
ADD COLUMN `user_id` INT UNSIGNED DEFAULT NULL AFTER `id`,
ADD INDEX `idx_user_id` (`user_id`);

-- Optional: Add foreign key if users table exists
-- ALTER TABLE `group_reservations` 
-- ADD FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL;
