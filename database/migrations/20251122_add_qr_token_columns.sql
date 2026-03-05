-- Migration: add qr_token_info and qr_token_ar columns
ALTER TABLE `artifacts`
    ADD COLUMN `qr_token_info` VARCHAR(64) DEFAULT NULL,
    ADD COLUMN `qr_token_ar` VARCHAR(64) DEFAULT NULL;

-- Populate tokens from existing qr_code_info/qr_code_ar if present (extract last path segment)
UPDATE `artifacts`
SET qr_token_info = SUBSTRING_INDEX(qr_code_info, '/', -1)
WHERE qr_code_info IS NOT NULL AND qr_code_info <> '';

UPDATE `artifacts`
SET qr_token_ar = SUBSTRING_INDEX(qr_code_ar, '/', -1)
WHERE qr_code_ar IS NOT NULL AND qr_code_ar <> '';

-- Note: ensure to run this migration using your DB tool (phpMyAdmin, CLI, or migration runner).