-- Mobile App Database Schema Migration
-- Created: 2025-11-28
-- Purpose: Add tables and columns needed for mobile field app

-- =============================================================================
-- PHASE 1: Extend existing tables
-- =============================================================================

-- Add GPS coordinates to properties table (for proximity check-in)
ALTER TABLE properties
ADD COLUMN IF NOT EXISTS latitude DECIMAL(9,6) NULL COMMENT 'Property GPS latitude',
ADD COLUMN IF NOT EXISTS longitude DECIMAL(9,6) NULL COMMENT 'Property GPS longitude';

-- Add job tracking fields to appointments table
ALTER TABLE appointments
ADD COLUMN IF NOT EXISTS check_in_time DATETIME NULL COMMENT 'When owner arrived at property',
ADD COLUMN IF NOT EXISTS check_out_time DATETIME NULL COMMENT 'When owner left property',
ADD COLUMN IF NOT EXISTS check_in_latitude DECIMAL(9,6) NULL COMMENT 'GPS latitude at check-in',
ADD COLUMN IF NOT EXISTS check_in_longitude DECIMAL(9,6) NULL COMMENT 'GPS longitude at check-in',
ADD COLUMN IF NOT EXISTS check_out_latitude DECIMAL(9,6) NULL COMMENT 'GPS latitude at check-out',
ADD COLUMN IF NOT EXISTS check_out_longitude DECIMAL(9,6) NULL COMMENT 'GPS longitude at check-out',
ADD COLUMN IF NOT EXISTS owner_notes TEXT NULL COMMENT 'Notes added by owner during job',
ADD COLUMN IF NOT EXISTS actual_duration_minutes INT NULL COMMENT 'Actual time spent on job',
ADD COLUMN IF NOT EXISTS payment_received_date DATE NULL COMMENT 'When payment was received',
ADD COLUMN IF NOT EXISTS stripe_payment_id VARCHAR(255) NULL COMMENT 'Stripe transaction ID',
ADD COLUMN IF NOT EXISTS arrival_notification_sent DATETIME NULL COMMENT 'When arrival notification was sent to client';

-- =============================================================================
-- PHASE 2: Create new tables
-- =============================================================================

-- Job Photos Table
CREATE TABLE IF NOT EXISTS job_photos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NOT NULL,
    photo_filename VARCHAR(255) NOT NULL COMMENT 'Original filename',
    photo_url VARCHAR(500) NOT NULL COMMENT 'Full URL to photo',
    photo_latitude DECIMAL(9,6) NULL COMMENT 'GPS location where photo was taken',
    photo_longitude DECIMAL(9,6) NULL COMMENT 'GPS location where photo was taken',
    caption TEXT NULL COMMENT 'Photo description/caption',
    photo_type ENUM('before', 'after', 'progress', 'documentation') DEFAULT 'documentation' COMMENT 'Photo category',
    file_size_bytes INT NULL COMMENT 'File size in bytes',
    mime_type VARCHAR(50) NULL COMMENT 'Image MIME type',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
    INDEX idx_job_photos_appointment (appointment_id),
    INDEX idx_job_photos_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Photos taken during job completion';

-- Communication Logs Table (SMS/Email tracking)
CREATE TABLE IF NOT EXISTS communication_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NOT NULL,
    communication_type ENUM('sms', 'email') NOT NULL COMMENT 'Delivery method',
    recipient_phone VARCHAR(20) NULL COMMENT 'Phone number for SMS',
    recipient_email VARCHAR(255) NULL COMMENT 'Email address',
    message_type ENUM('arrival_notification', 'invoice', 'payment_reminder') NOT NULL COMMENT 'Type of message',
    message_subject VARCHAR(255) NULL COMMENT 'Email subject line',
    message_body TEXT NULL COMMENT 'Message content',
    payment_link VARCHAR(500) NULL COMMENT 'Stripe payment link URL',
    delivery_status ENUM('queued', 'sent', 'failed', 'bounced') DEFAULT 'queued' COMMENT 'Delivery status',
    sent_at DATETIME NULL COMMENT 'When message was sent',
    error_message TEXT NULL COMMENT 'Error details if failed',
    stripe_session_id VARCHAR(255) NULL COMMENT 'Stripe checkout session ID',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
    INDEX idx_communication_appointment (appointment_id),
    INDEX idx_communication_status (delivery_status),
    INDEX idx_communication_sent (sent_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='SMS and Email delivery tracking';

-- Invoices Table (Professional invoicing separate from appointments)
CREATE TABLE IF NOT EXISTS invoices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NOT NULL UNIQUE COMMENT 'One invoice per appointment',
    invoice_number VARCHAR(50) NOT NULL UNIQUE COMMENT 'Human-readable invoice number',
    service_date DATE NOT NULL COMMENT 'Date service was performed',
    client_id INT NOT NULL COMMENT 'Client this invoice is for',
    service_id INT NOT NULL COMMENT 'Service that was performed',
    description TEXT NULL COMMENT 'Detailed description of work',
    subtotal DECIMAL(10,2) NOT NULL COMMENT 'Amount before discounts/tax',
    discount DECIMAL(10,2) DEFAULT 0 COMMENT 'Discount amount',
    tax DECIMAL(10,2) DEFAULT 0 COMMENT 'Tax amount',
    total_amount DECIMAL(10,2) NOT NULL COMMENT 'Final amount due',
    payment_terms ENUM('immediate', 'net-30', 'net-60') DEFAULT 'net-30' COMMENT 'Payment terms',
    due_date DATE NOT NULL COMMENT 'When payment is due',
    payment_status ENUM('unpaid', 'partial', 'paid') DEFAULT 'unpaid' COMMENT 'Payment status',
    payment_method ENUM('pending', 'cash', 'stripe', 'check', 'other') NULL COMMENT 'How payment was made',
    amount_paid DECIMAL(10,2) DEFAULT 0 COMMENT 'Amount paid so far',
    payment_date DATE NULL COMMENT 'When payment was received',
    stripe_payment_id VARCHAR(255) NULL COMMENT 'Stripe transaction ID',
    notes TEXT NULL COMMENT 'Internal notes about invoice',
    created_by INT NOT NULL COMMENT 'User who created invoice',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE RESTRICT,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE RESTRICT,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE RESTRICT,
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_invoices_client (client_id),
    INDEX idx_invoices_status (payment_status),
    INDEX idx_invoices_due (due_date),
    INDEX idx_invoices_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Professional invoices for net-30 payment tracking';

-- =============================================================================
-- PHASE 3: Add sample data for testing
-- =============================================================================

-- Update existing properties with sample GPS coordinates (St. Louis area)
-- These are approximate coordinates for testing purposes
UPDATE properties SET
    latitude = 38.6270,
    longitude = -90.1994
WHERE latitude IS NULL AND user_id IN (SELECT id FROM users WHERE role = 'client') LIMIT 1;

UPDATE properties SET
    latitude = 38.5810,
    longitude = -90.3730
WHERE latitude IS NULL AND user_id IN (SELECT id FROM users WHERE role = 'client') LIMIT 1;

UPDATE properties SET
    latitude = 38.7170,
    longitude = -90.4040
WHERE latitude IS NULL AND user_id IN (SELECT id FROM users WHERE role = 'client') LIMIT 1;

-- =============================================================================
-- VERIFICATION QUERIES (for testing)
-- =============================================================================

-- Verify properties table has coordinates
-- SELECT id, address, latitude, longitude FROM properties WHERE latitude IS NOT NULL;

-- Verify appointments table has new columns
-- SHOW COLUMNS FROM appointments LIKE '%check%';

-- Verify new tables exist
-- SHOW TABLES LIKE 'job_photos';
-- SHOW TABLES LIKE 'communication_logs';
-- SHOW TABLES LIKE 'invoices';

-- =============================================================================
-- ROLLBACK SCRIPT (if needed)
-- =============================================================================

/*
-- To rollback this migration:

ALTER TABLE properties
DROP COLUMN IF EXISTS latitude,
DROP COLUMN IF EXISTS longitude;

ALTER TABLE appointments
DROP COLUMN IF EXISTS check_in_time,
DROP COLUMN IF EXISTS check_out_time,
DROP COLUMN IF EXISTS check_in_latitude,
DROP COLUMN IF EXISTS check_in_longitude,
DROP COLUMN IF EXISTS check_out_latitude,
DROP COLUMN IF EXISTS check_out_longitude,
DROP COLUMN IF EXISTS owner_notes,
DROP COLUMN IF EXISTS actual_duration_minutes,
DROP COLUMN IF EXISTS payment_received_date,
DROP COLUMN IF EXISTS stripe_payment_id,
DROP COLUMN IF EXISTS arrival_notification_sent;

DROP TABLE IF EXISTS invoices;
DROP TABLE IF EXISTS communication_logs;
DROP TABLE IF EXISTS job_photos;
*/
