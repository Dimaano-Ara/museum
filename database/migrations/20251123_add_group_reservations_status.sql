-- Migration: add status, admin_note, confirmed_at to group_reservations
-- Run this SQL to update the group_reservations table

ALTER TABLE `group_reservations`
  ADD COLUMN `status` VARCHAR(20) NOT NULL DEFAULT 'pending',
  ADD COLUMN `admin_note` TEXT NULL,
  ADD COLUMN `confirmed_at` DATETIME NULL;
