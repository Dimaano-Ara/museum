-- Migration: Fix unique_time_slot constraint
-- Allow multiple no_show/cancelled/completed entries for same time slot
-- Run Date: January 28, 2026

-- Drop the old constraint that includes status
ALTER TABLE `group_reservations` 
DROP INDEX `unique_time_slot`;

-- Add index without uniqueness (for performance)
ALTER TABLE `group_reservations`
ADD INDEX `idx_time_slot_status` (`time_slot_id`, `status`);
