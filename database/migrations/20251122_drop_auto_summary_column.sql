-- Migration: drop auto_summary column from daily_remarks (we now store summary in `remarks`)
ALTER TABLE `daily_remarks`
    DROP COLUMN IF EXISTS `auto_summary`;

-- Note: Run this migration against your database to remove the unused column.
