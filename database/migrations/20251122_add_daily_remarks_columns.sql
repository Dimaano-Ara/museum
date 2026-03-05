-- Migration: add columns to daily_remarks to support cleaned/moved/damaged and auto summary
ALTER TABLE `daily_remarks`
    ADD COLUMN `cleaned` TINYINT(1) DEFAULT 0 AFTER `maintenance_required`,
    ADD COLUMN `moved_to` VARCHAR(255) DEFAULT NULL AFTER `cleaned`,
    ADD COLUMN `damaged` TINYINT(1) DEFAULT 0 AFTER `moved_to`,
    ADD COLUMN `damage_photo` VARCHAR(500) DEFAULT NULL AFTER `damaged`,
    ADD COLUMN `auto_summary` TEXT DEFAULT NULL AFTER `damage_photo`;

-- Note: Run this migration against your database to add columns used by the app.
