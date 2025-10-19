-- Migration 001: Add rate_limits table
-- Purpose: Support rate limiting for login attempts, form submissions, etc.
-- Date: 2025-10-19
-- Author: Phase 3 - Security Foundation
-- Dependencies: Requires schema.sql to be imported first

CREATE TABLE IF NOT EXISTS rate_limits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    identifier VARCHAR(255) NOT NULL COMMENT 'IP address, email, or user ID',
    attempt_count INT DEFAULT 1 COMMENT 'Number of attempts',
    first_attempt_time DATETIME NOT NULL COMMENT 'Time of first attempt in window',
    last_attempt_time DATETIME NOT NULL COMMENT 'Time of most recent attempt',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_identifier (identifier),
    INDEX idx_last_attempt (last_attempt_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Rate limiting tracking for security';

-- Rollback: DROP TABLE IF EXISTS rate_limits;

/*
 * Usage Notes:
 *
 * This table is used by check_rate_limit(), record_rate_limit_attempt(), and
 * reset_rate_limit() functions in includes/security.php
 *
 * Identifier format examples:
 * - Login attempts: 'login_[email]' or 'login_ip_[ip_address]'
 * - Contact form: 'contact_[ip_address]'
 * - Password reset: 'password_reset_[email]'
 *
 * Old entries should be cleaned up periodically (entries older than max time window)
 * Consider adding a cron job to clean up old entries:
 * DELETE FROM rate_limits WHERE last_attempt_time < DATE_SUB(NOW(), INTERVAL 24 HOUR);
 */

/*
 * Testing:
 *
 * After running migration, verify table exists:
 * SHOW TABLES LIKE 'rate_limits';
 * DESCRIBE rate_limits;
 */

/*
 * Integration:
 *
 * Update sql/README.md to document this migration and add to the list of tables
 * in docs/DATABASE.md.
 */
