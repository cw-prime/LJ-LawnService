-- Migration 003: Add contact_submissions table for tracking and managing contact form leads
-- Date: 2025-10-20
-- Author: Phase 9 - Communication Features
-- Dependencies: Requires schema.sql to be imported first

CREATE TABLE IF NOT EXISTS contact_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL COMMENT 'Customer name from form',
    email VARCHAR(255) NOT NULL COMMENT 'Customer email',
    phone VARCHAR(20) NOT NULL COMMENT 'Customer phone',
    address VARCHAR(255) NOT NULL COMMENT 'Service address',
    service VARCHAR(50) NOT NULL COMMENT 'Service interested in',
    property_size ENUM('small', 'medium', 'large') NULL COMMENT 'Property size',
    message TEXT NULL COMMENT 'Customer message',
    ip_address VARCHAR(45) NULL COMMENT 'Submitter IP address',
    user_agent VARCHAR(255) NULL COMMENT 'Browser user agent',
    status ENUM('new', 'contacted', 'quoted', 'converted', 'declined') DEFAULT 'new' COMMENT 'Lead status',
    email_sent BOOLEAN DEFAULT FALSE COMMENT 'Whether notification email was sent',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Contact form submissions for lead tracking';

-- Rollback: DROP TABLE IF EXISTS contact_submissions;