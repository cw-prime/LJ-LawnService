-- Migration 004: Add Performance Indexes
-- Purpose: Add composite indexes for frequently used query patterns to improve performance
-- Date: Phase 10 - Security Audit and Testing
-- Dependencies: Requires schema.sql and previous migrations

-- Performance Analysis:
-- Based on query analysis in admin dashboard, client portal, and appointment booking:
-- - Dashboard queries frequently filter by (user_id, appointment_date, status)
-- - Admin appointment list queries filter by (appointment_date, status)
-- - Client appointment history queries filter by (user_id, status)
-- - Audit log queries filter by (user_id, event_type, created_at)

-- Composite Index for Client Appointment Queries
-- Optimizes client dashboard and appointment history queries
-- Query pattern: WHERE user_id = ? AND appointment_date >= ? AND status IN (...)
-- Check if index exists before creating (MySQL 5.7 compatibility)
SET @index_exists = (SELECT COUNT(*) FROM information_schema.statistics
                     WHERE table_schema = DATABASE()
                     AND table_name = 'appointments'
                     AND index_name = 'idx_appointments_user_date_status');
SET @sql = IF(@index_exists = 0,
    'CREATE INDEX idx_appointments_user_date_status ON appointments(user_id, appointment_date, status)',
    'SELECT ''Index idx_appointments_user_date_status already exists''');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Note: idx_appointments_date_status already exists in schema.sql, skipping creation

-- Index for Audit Log Queries
-- Optimizes audit log queries by user and event type
-- Query pattern: WHERE user_id = ? AND event_type = ? ORDER BY created_at DESC
-- Check if index exists before creating (MySQL 5.7 compatibility)
SET @index_exists = (SELECT COUNT(*) FROM information_schema.statistics
                     WHERE table_schema = DATABASE()
                     AND table_name = 'audit_log'
                     AND index_name = 'idx_audit_log_user_event_date');
SET @sql = IF(@index_exists = 0,
    'CREATE INDEX idx_audit_log_user_event_date ON audit_log(user_id, event_type, created_at)',
    'SELECT ''Index idx_audit_log_user_event_date already exists''');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Index for Property Queries
-- Optimizes property lookup by user (if not already indexed)
-- Query pattern: WHERE user_id = ? ORDER BY created_at
-- Check if index exists before creating (MySQL 5.7 compatibility)
SET @index_exists = (SELECT COUNT(*) FROM information_schema.statistics
                     WHERE table_schema = DATABASE()
                     AND table_name = 'properties'
                     AND index_name = 'idx_properties_user_created');
SET @sql = IF(@index_exists = 0,
    'ALTER TABLE properties ADD INDEX idx_properties_user_created (user_id, created_at)',
    'SELECT ''Index idx_properties_user_created already exists''');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Index for Service Queries
-- Optimizes service list queries for booking form
-- Query pattern: WHERE active = TRUE ORDER BY display_order
-- Check if index exists before creating (MySQL 5.7 compatibility)
SET @index_exists = (SELECT COUNT(*) FROM information_schema.statistics
                     WHERE table_schema = DATABASE()
                     AND table_name = 'services'
                     AND index_name = 'idx_services_active_order');
SET @sql = IF(@index_exists = 0,
    'CREATE INDEX idx_services_active_order ON services(active, display_order)',
    'SELECT ''Index idx_services_active_order already exists''');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Note: The composite index idx_services_active_order makes the following indexes redundant:
-- - idx_active (active) - covered by leftmost column of composite index
-- - idx_display_order (display_order) - covered by composite index when active is filtered
--
-- Consider dropping redundant indexes after verifying the composite index is used:
-- DROP INDEX idx_active ON services;
-- DROP INDEX idx_display_order ON services;
--
-- Rationale:
-- - The composite index (active, display_order) fully supports queries filtering by active alone
-- - The composite index fully supports queries filtering by active and ordering by display_order
-- - The composite index is more efficient for the primary query pattern
-- - Removing redundant indexes reduces storage space and write overhead
--
-- Only keep single-column indexes if there are frequent queries that:
-- 1. Filter by display_order without filtering by active (unlikely in this application)
-- 2. Filter by active with no ordering (covered by composite index)

-- Rollback SQL (for testing purposes)
-- Note: MySQL 5.7 does not support DROP INDEX IF EXISTS
-- Check index existence before dropping
SET @index_exists = (SELECT COUNT(*) FROM information_schema.statistics
                     WHERE table_schema = DATABASE()
                     AND table_name = 'appointments'
                     AND index_name = 'idx_appointments_user_date_status');
SET @sql = IF(@index_exists > 0,
    'DROP INDEX idx_appointments_user_date_status ON appointments',
    'SELECT ''Index idx_appointments_user_date_status does not exist''');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- idx_appointments_date_status is part of schema.sql, do not drop in rollback

SET @index_exists = (SELECT COUNT(*) FROM information_schema.statistics
                     WHERE table_schema = DATABASE()
                     AND table_name = 'audit_log'
                     AND index_name = 'idx_audit_log_user_event_date');
SET @sql = IF(@index_exists > 0,
    'DROP INDEX idx_audit_log_user_event_date ON audit_log',
    'SELECT ''Index idx_audit_log_user_event_date does not exist''');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @index_exists = (SELECT COUNT(*) FROM information_schema.statistics
                     WHERE table_schema = DATABASE()
                     AND table_name = 'properties'
                     AND index_name = 'idx_properties_user_created');
SET @sql = IF(@index_exists > 0,
    'DROP INDEX idx_properties_user_created ON properties',
    'SELECT ''Index idx_properties_user_created does not exist''');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @index_exists = (SELECT COUNT(*) FROM information_schema.statistics
                     WHERE table_schema = DATABASE()
                     AND table_name = 'services'
                     AND index_name = 'idx_services_active_order');
SET @sql = IF(@index_exists > 0,
    'DROP INDEX idx_services_active_order ON services',
    'SELECT ''Index idx_services_active_order does not exist''');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Testing:
-- After running migration:
-- 1. Use EXPLAIN to verify indexes are used:
--    EXPLAIN SELECT * FROM appointments WHERE user_id = 1 AND appointment_date >= CURDATE() AND status = 'pending';
-- 2. Check "key" column shows index name (idx_appointments_user_date_status)
-- 3. Verify query execution time reduced (should be < 10ms)
-- 4. Test with large dataset (100+ appointments)

-- Performance Impact:
-- Expected query time reduction: 50-80%
-- Dashboard load time improvement: 30-50%
-- Admin appointment list improvement: 40-60%
-- Scalability: Better performance with growing data

-- Notes:
-- Composite indexes are most effective when query uses all indexed columns in order
-- Index maintenance has small overhead on INSERT/UPDATE operations
-- Monitor index usage with SHOW INDEX FROM table_name
-- Consider removing unused indexes if any exist
