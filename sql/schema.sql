-- Lawrence Jackson Lawn Service Database Schema
-- Database: lj_lawnservice
-- Character Set: utf8mb4, Collation: utf8mb4_unicode_ci
-- MySQL Version: 5.7+ or MariaDB 10.3+
-- Purpose: Complete database initialization for lawn service application
-- Created: 2025-10-19
-- Version: 1.0
--
-- Import Instructions:
-- CLI (recommended): create the DB first, then import into that DB:
--   mysql -u username -p -e "CREATE DATABASE your_db_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
--   mysql -u username -p your_db_name < schema.sql
--
-- cPanel/phpMyAdmin:
--   1) Create the database/user in cPanel
--   2) Open phpMyAdmin, select your database
--   3) Import this file (do NOT rely on CREATE DATABASE / USE)

-- Optional helpers (only for environments where you want schema.sql to create/select the DB):
-- CREATE DATABASE IF NOT EXISTS `lj_lawnservice` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE `lj_lawnservice`;

-- Drop tables in reverse dependency order for clean reinstall
DROP TABLE IF EXISTS job_applications;
DROP TABLE IF EXISTS page_sections;
DROP TABLE IF EXISTS settings;
DROP TABLE IF EXISTS audit_log;
DROP TABLE IF EXISTS rate_limits;
DROP TABLE IF EXISTS password_resets;
DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS properties;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS users;

-- Create tables in dependency order

-- 1. users table - Client and admin user accounts
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    role ENUM('client', 'admin') DEFAULT 'client',
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    email_verified BOOLEAN DEFAULT FALSE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login DATETIME NULL,
    INDEX idx_role (role),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Client and admin user accounts';

-- 2. services table - Available lawn care services
CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT NULL,
    base_price DECIMAL(10,2) NOT NULL,
    duration_minutes INT NULL,
    active BOOLEAN DEFAULT TRUE,
    display_order INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_active (active),
    INDEX idx_display_order (display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Available lawn care services';

-- 3. properties table - Client property information
CREATE TABLE properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    address VARCHAR(255) NOT NULL,
    city VARCHAR(100) DEFAULT 'St. Louis',
    state VARCHAR(2) DEFAULT 'MO',
    zip_code VARCHAR(10) NOT NULL,
    property_size ENUM('small', 'medium', 'large') NULL,
    lawn_condition ENUM('excellent', 'good', 'fair', 'poor') NULL,
    special_instructions TEXT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_user_id (user_id),
    INDEX idx_zip_code (zip_code),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Client property information';

-- 4. appointments table - Scheduled lawn care appointments
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    property_id INT NOT NULL,
    service_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    status ENUM('pending', 'confirmed', 'in_progress', 'completed', 'cancelled') DEFAULT 'pending',
    estimated_cost DECIMAL(10,2) NULL,
    actual_cost DECIMAL(10,2) NULL,
    notes TEXT NULL,
    admin_notes TEXT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    completed_at DATETIME NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_appointment_date (appointment_date),
    INDEX idx_status (status),
    INDEX idx_date_status (appointment_date, status),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Scheduled lawn care appointments';

-- 5. password_resets table - Temporary password reset tokens
CREATE TABLE password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token VARCHAR(64) UNIQUE NOT NULL,
    expires_at DATETIME NOT NULL,
    used BOOLEAN DEFAULT FALSE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user_id (user_id),
    INDEX idx_expires_at (expires_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Temporary password reset tokens (1-hour expiration, single-use)';

-- 6. rate_limits table - Rate limiting for authentication and form submissions
CREATE TABLE rate_limits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    identifier VARCHAR(255) NOT NULL COMMENT 'Email address or IP address',
    attempt_count INT DEFAULT 1,
    first_attempt_time DATETIME NOT NULL,
    last_attempt_time DATETIME NOT NULL,
    INDEX idx_identifier (identifier),
    INDEX idx_last_attempt_time (last_attempt_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Rate limiting for authentication and form submissions';

-- 7. audit_log table - Security and action audit trail
CREATE TABLE audit_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    event_type VARCHAR(100) NOT NULL,
    entity_type VARCHAR(50) NULL,
    entity_id INT NULL,
    ip_address VARCHAR(45) NULL COMMENT 'Supports IPv6',
    user_agent VARCHAR(255) NULL,
    details TEXT NULL COMMENT 'For JSON data',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user_id (user_id),
    INDEX idx_event_type (event_type),
    INDEX idx_created_at (created_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Security and action audit trail';

-- 8. settings table - Simple key/value application settings
CREATE TABLE settings (
    `key` VARCHAR(191) NOT NULL PRIMARY KEY,
    `value` TEXT NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Application settings key/value store';

-- 9. page_sections table - Block-based page content
CREATE TABLE page_sections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page VARCHAR(100) NOT NULL,
    section_type VARCHAR(100) NOT NULL,
    title VARCHAR(255) NULL,
    payload JSON NULL,
    status ENUM('draft','published') DEFAULT 'draft',
    display_order INT DEFAULT 0,
    updated_by INT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_page_status (page, status),
    INDEX idx_page_order (page, display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Flexible block-based content sections per page';

-- 10. job_applications table - Careers form submissions
CREATE TABLE job_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(180) NOT NULL,
    email VARCHAR(180) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    role VARCHAR(120) NOT NULL,
    availability VARCHAR(120) DEFAULT NULL,
    experience TEXT,
    resume_url TEXT,
    status ENUM('new','contacted','interviewed','hired','archived') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Job applications submitted from the website';

-- Schema version: 1.0
-- Last updated: 2025-10-19
--
-- Next steps: Import seed data with mysql -u username -p database_name < seed-data.sql
-- For schema changes, create migration files in sql/migrations/
--
-- SECURITY NOTES:
-- - Never store plain text passwords (use password_hash() with PASSWORD_BCRYPT)
-- - Always use prepared statements when querying this database
-- - Database user should have SELECT, INSERT, UPDATE, DELETE only (no DROP, CREATE, ALTER)
-- - Refer to docs/SECURITY.md for security guidelines
