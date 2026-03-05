-- Migration: Add Pending and Draft to artifacts.status enum
ALTER TABLE `artifacts`
MODIFY `status` ENUM('Complete','Incomplete','Under Review','Pending','Draft') DEFAULT 'Incomplete';
