-- Migration: Add latitude/longitude columns to properties
ALTER TABLE properties
    ADD COLUMN latitude DECIMAL(9,6) NULL AFTER special_instructions,
    ADD COLUMN longitude DECIMAL(9,6) NULL AFTER latitude;

-- Optional seed updates (safe to run multiple times)
UPDATE properties SET latitude = 38.6266, longitude = -90.1994 WHERE address = '123 Main Street' AND city = 'St. Louis';
UPDATE properties SET latitude = 38.6494, longitude = -90.3276 WHERE address = '456 Oak Avenue' AND city = 'Clayton';
UPDATE properties SET latitude = 38.6696, longitude = -90.3073 WHERE address = '789 Pine Lane' AND city = 'University City';
