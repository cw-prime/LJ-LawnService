-- Migration: create settings table for key/value configuration

CREATE TABLE IF NOT EXISTS settings (
    `key` VARCHAR(191) NOT NULL PRIMARY KEY,
    `value` TEXT NULL,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO settings (`key`, `value`)
VALUES
    ('business_name', 'Lawrence Jackson Lawn Service'),
    ('business_phone', '314-258-3229'),
    ('business_email', 'lawrence@example.com'),
    ('business_address', '123 Main St, St. Louis, MO 63101'),
    ('notifications_email_enabled', '1'),
    ('notifications_sms_enabled', '0'),
    ('service_area_headline', 'Current Service Area'),
    ('service_area_intro', 'Lawrence Jackson Lawn Service proudly serves the St. Louis metropolitan area, including:'),
    ('service_area_locations', '["St. Louis City","St. Louis County","St. Charles County","Jefferson County"]'),
    ('service_area_radius', '30 miles from downtown St. Louis'),
    ('service_area_note', 'Interactive map with radius selector for service area configuration.'),
    ('business_hours', '[{"day":"Monday","open":"07:00","close":"19:00","closed":false},{"day":"Tuesday","open":"07:00","close":"19:00","closed":false},{"day":"Wednesday","open":"07:00","close":"19:00","closed":false},{"day":"Thursday","open":"07:00","close":"19:00","closed":false},{"day":"Friday","open":"07:00","close":"19:00","closed":false},{"day":"Saturday","open":"07:00","close":"19:00","closed":false},{"day":"Sunday","open":"00:00","close":"00:00","closed":true}]')
ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
