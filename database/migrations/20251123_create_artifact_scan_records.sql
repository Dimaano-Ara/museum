-- Migration: Create artifact_scan_records table
CREATE TABLE IF NOT EXISTS artifact_scan_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    artifact_id INT NOT NULL,
    scan_date DATETIME NOT NULL,
    visitor_ip VARCHAR(64),
    device_type VARCHAR(64),
    access_method ENUM('qr_scan', 'direct_link') NOT NULL DEFAULT 'qr_scan',
    INDEX idx_artifact_id (artifact_id),
    FOREIGN KEY (artifact_id) REFERENCES artifacts(id) ON DELETE CASCADE
);