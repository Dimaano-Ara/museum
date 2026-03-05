-- Add user_type to distinguish group reservation users from regular users
-- Run this migration to support separate authentication

ALTER TABLE `users` 
ADD COLUMN `user_type` ENUM('regular', 'group_organizer', 'admin') DEFAULT 'regular' AFTER `email`,
ADD COLUMN `organization` VARCHAR(255) NULL AFTER `last_name`,
ADD COLUMN `phone` VARCHAR(20) NULL AFTER `organization`;

-- Add index for faster lookups
ALTER TABLE `users` 
ADD INDEX `idx_user_type` (`user_type`);

-- Update existing users to have proper types (optional)
-- UPDATE `users` SET `user_type` = 'admin' WHERE `role` = 'admin' OR `is_admin` = 1;
