-- Lawrence Jackson Lawn Service Seed Data
-- Purpose: Seed data for development and testing
-- WARNING: DO NOT run this on production database (contains test data and weak passwords)
-- Instructions: Run after schema.sql - mysql -u username -p database_name < seed-data.sql
-- Created: 2025-10-19
-- Version: 1.0

USE lj_lawnservice;

-- Insert core lawn care services
INSERT INTO services (name, description, base_price, duration_minutes, active, display_order) VALUES
('Lawn Mowing & Maintenance', 'Professional lawn mowing, edging, trimming, and blowing', 35.00, 45, TRUE, 1),
('Fertilization Treatment', 'Seasonal fertilization program with custom nutrient blend for St. Louis soil', 50.00, 30, TRUE, 2),
('Core Aeration', 'Core aeration to improve soil health and reduce compaction', 75.00, 60, TRUE, 3),
('Weed Control', 'Pre-emergent and post-emergent weed control treatments', 40.00, 30, TRUE, 4),
('Complete Lawn Care Package', 'All services bundled at discounted rate', 180.00, 120, TRUE, 5);

-- Insert admin account for Lawrence Jackson
-- Password: Admin123! (CHANGE IMMEDIATELY in production)
-- Hash generated with: password_hash('Admin123!', PASSWORD_BCRYPT) on 2025-10-19
INSERT INTO users (email, password_hash, first_name, last_name, phone, role, status, email_verified) VALUES
('lawrence@example.com', '$2y$10$oxO43A9baQK4sETbwKzLmeDUI3dMnFhH5OA/pTY1cx.uPPak8myxm', 'Lawrence', 'Jackson', '314-258-3229', 'admin', 'active', TRUE);

-- Insert test client accounts
-- Password: Client123! (CHANGE IMMEDIATELY in production)
-- Hash generated with: password_hash('Client123!', PASSWORD_BCRYPT) on 2025-10-19
INSERT INTO users (email, password_hash, first_name, last_name, phone, role, status, email_verified) VALUES
('john.doe@example.com', '$2y$10$QapKOZDxqHSRxqQUdN//cO/KYHuXS0KwlNOKdxoxWCOo/QhS9qrWC', 'John', 'Doe', '314-555-0101', 'client', 'active', TRUE),
('jane.smith@example.com', '$2y$10$QapKOZDxqHSRxqQUdN//cO/KYHuXS0KwlNOKdxoxWCOo/QhS9qrWC', 'Jane', 'Smith', '314-555-0102', 'client', 'active', TRUE),
('robert.johnson@example.com', '$2y$10$QapKOZDxqHSRxqQUdN//cO/KYHuXS0KwlNOKdxoxWCOo/QhS9qrWC', 'Robert', 'Johnson', '314-555-0103', 'client', 'active', TRUE);

-- Get user IDs by email for foreign key references
SET @lawrence_id := (SELECT id FROM users WHERE email = 'lawrence@example.com');
SET @john_id := (SELECT id FROM users WHERE email = 'john.doe@example.com');
SET @jane_id := (SELECT id FROM users WHERE email = 'jane.smith@example.com');
SET @robert_id := (SELECT id FROM users WHERE email = 'robert.johnson@example.com');

-- Get service IDs by name for foreign key references
SET @mowing_id := (SELECT id FROM services WHERE name = 'Lawn Mowing & Maintenance');
SET @fertilization_id := (SELECT id FROM services WHERE name = 'Fertilization Treatment');
SET @aeration_id := (SELECT id FROM services WHERE name = 'Core Aeration');
SET @weed_control_id := (SELECT id FROM services WHERE name = 'Weed Control');

-- Insert test properties for clients (only if they don't already exist)
INSERT IGNORE INTO properties (user_id, address, city, state, zip_code, property_size, lawn_condition, special_instructions, latitude, longitude) VALUES
(@john_id, '123 Main Street', 'St. Louis', 'MO', '63101', 'medium', 'good', 'Gate code is 1234', 38.6266, -90.1994),
(@jane_id, '456 Oak Avenue', 'Clayton', 'MO', '63105', 'large', 'fair', 'Dog in backyard, please call before arriving', 38.6494, -90.3276),
(@robert_id, '789 Pine Lane', 'University City', 'MO', '63130', 'small', 'excellent', 'Please park in driveway', 38.6696, -90.3073);

-- Get property IDs for foreign key references
SET @john_property_id := (SELECT id FROM properties WHERE user_id = @john_id AND address = '123 Main Street');
SET @jane_property_id := (SELECT id FROM properties WHERE user_id = @jane_id AND address = '456 Oak Avenue');
SET @robert_property_id := (SELECT id FROM properties WHERE user_id = @robert_id AND address = '789 Pine Lane');

-- Insert sample appointments with various statuses (only if they don't already exist)
-- Upcoming confirmed appointment (tomorrow, 10:00 AM, Lawn Mowing, John Doe)
INSERT IGNORE INTO appointments (user_id, property_id, service_id, appointment_date, appointment_time, status, estimated_cost, notes) VALUES
(@john_id, @john_property_id, @mowing_id, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:00:00', 'confirmed', 35.00, 'Regular weekly mowing');

-- Pending appointment (next week, 2:00 PM, Fertilization, Jane Smith)
INSERT IGNORE INTO appointments (user_id, property_id, service_id, appointment_date, appointment_time, status, estimated_cost, notes) VALUES
(@jane_id, @jane_property_id, @fertilization_id, DATE_ADD(CURDATE(), INTERVAL 7 DAY), '14:00:00', 'pending', 50.00, 'Spring fertilization treatment');

-- Completed appointment (last week, 9:00 AM, Aeration, John Doe)
INSERT IGNORE INTO appointments (user_id, property_id, service_id, appointment_date, appointment_time, status, estimated_cost, actual_cost, notes, admin_notes, completed_at) VALUES
(@john_id, @john_property_id, @aeration_id, DATE_SUB(CURDATE(), INTERVAL 7 DAY), '09:00:00', 'completed', 75.00, 75.00, 'Annual core aeration', 'Soil was compacted, good results achieved', DATE_SUB(CURDATE(), INTERVAL 7 DAY));

-- In-progress appointment (today, 11:00 AM, Weed Control, Robert Johnson)
INSERT IGNORE INTO appointments (user_id, property_id, service_id, appointment_date, appointment_time, status, estimated_cost, notes) VALUES
(@robert_id, @robert_property_id, @weed_control_id, CURDATE(), '11:00:00', 'in_progress', 40.00, 'First weed control treatment of the season');

-- Cancelled appointment (last month, Jane Smith)
INSERT IGNORE INTO appointments (user_id, property_id, service_id, appointment_date, appointment_time, status, estimated_cost, notes, admin_notes) VALUES
(@jane_id, @jane_property_id, @mowing_id, DATE_SUB(CURDATE(), INTERVAL 30 DAY), '13:00:00', 'cancelled', 35.00, 'Client cancelled due to weather', 'Rescheduled for next week');

-- Get appointment IDs for audit log entries
SET @appt1_id := (SELECT id FROM appointments WHERE user_id = @john_id AND service_id = @mowing_id AND status = 'confirmed');
SET @appt2_id := (SELECT id FROM appointments WHERE user_id = @jane_id AND service_id = @fertilization_id AND status = 'pending');

-- Insert some audit log entries for testing (only if they don't already exist)
INSERT IGNORE INTO audit_log (user_id, event_type, entity_type, entity_id, ip_address, user_agent, details) VALUES
(@lawrence_id, 'login', 'user', @lawrence_id, '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', '{"success": true}'),
(@john_id, 'register', 'user', @john_id, '192.168.1.101', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36', '{"source": "website"}'),
(@john_id, 'create_appointment', 'appointment', @appt1_id, '192.168.1.101', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36', '{"service_id": 1, "date": "2025-10-20"}'),
(@jane_id, 'create_appointment', 'appointment', @appt2_id, '192.168.1.102', 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_7_1 like Mac OS X) AppleWebKit/605.1.15', '{"service_id": 2, "date": "2025-10-26"}');

-- IMPORTANT NOTES:
-- - All passwords are 'Admin123!' or 'Client123!' - CHANGE IMMEDIATELY in production
-- - These are test accounts for development only
-- - Delete or disable test accounts before production launch
-- - Admin account should use strong, unique password in production
-- - Test client emails should be changed to real emails or removed

-- Seed data version: 1.0
-- Last updated: 2025-10-19
-- Ready for development and testing
