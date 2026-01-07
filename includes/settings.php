<?php
/**
 * Settings Helper Functions
 *
 * Provides simple get/set helpers for application settings stored
 * in the `settings` table. Works with both SQLite and MySQL backends.
 */

// Ensure db helpers are available when settings.php is included directly
if (!function_exists('execute_update') || !function_exists('fetch_one')) {
    require_once __DIR__ . '/db.php';
}

if (!function_exists('ensure_settings_table')) {
    function ensure_settings_table() {
        static $checked = false;
        if ($checked) {
            return;
        }

        $checked = true;

        try {
            // Avoid requiring CREATE privileges in production:
            // first try a lightweight read; only create the table if it doesn't exist.
            try {
                fetch_one("SELECT 1 FROM settings LIMIT 1", []);
            } catch (Exception $e) {
                if (DB_TYPE === 'mysql') {
                    execute_update(
                        "CREATE TABLE settings (
                            `key` VARCHAR(191) NOT NULL PRIMARY KEY,
                            `value` TEXT NULL,
                            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
                    );
                } else {
                    execute_update(
                        "CREATE TABLE settings (
                            `key` TEXT PRIMARY KEY,
                            `value` TEXT NULL,
                            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP
                        )"
                    );
                }
            }

            $existing = fetch_one("SELECT COUNT(*) AS total FROM settings", []);
            if (empty($existing) || (int)($existing['total'] ?? 0) === 0) {
                $default_hours = json_encode([
                    ['day' => 'Monday', 'open' => '07:00', 'close' => '19:00', 'closed' => false],
                    ['day' => 'Tuesday', 'open' => '07:00', 'close' => '19:00', 'closed' => false],
                    ['day' => 'Wednesday', 'open' => '07:00', 'close' => '19:00', 'closed' => false],
                    ['day' => 'Thursday', 'open' => '07:00', 'close' => '19:00', 'closed' => false],
                    ['day' => 'Friday', 'open' => '07:00', 'close' => '19:00', 'closed' => false],
                    ['day' => 'Saturday', 'open' => '07:00', 'close' => '19:00', 'closed' => false],
                    ['day' => 'Sunday', 'open' => '00:00', 'close' => '00:00', 'closed' => true]
                ]);

            $defaults = [
                    'business_name' => 'Lawrence Jackson Lawn Service',
                    'business_phone' => '314-258-3229',
                    'business_email' => 'lawrence@example.com',
                    'business_address' => '123 Main St, St. Louis, MO 63101',
                    'notifications_email_enabled' => '1',
                    'notifications_sms_enabled' => '0',
                    'service_area_headline' => 'Current Service Area',
                    'service_area_intro' => 'Lawrence Jackson Lawn Service proudly serves the St. Louis metropolitan area, including:',
                    'service_area_locations' => json_encode(['St. Louis City', 'St. Louis County', 'St. Charles County', 'Jefferson County']),
                    'service_area_radius' => '30 miles from downtown St. Louis',
                    'service_area_note' => 'Interactive map with radius selector for service area configuration.',
                    'business_hours' => $default_hours
                ];

                foreach ($defaults as $defaultKey => $defaultValue) {
                    set_setting($defaultKey, $defaultValue);
                }
            }
        } catch (Exception $e) {
            error_log('Unable to ensure settings table exists: ' . $e->getMessage());
        }

    }
}

if (!function_exists('get_setting')) {
    function get_setting($key, $default = null) {
        try {
            ensure_settings_table();
            $row = fetch_one("SELECT `value` FROM settings WHERE `key` = ?", [$key]);
            if ($row === false || $row === null) {
                return $default;
            }
        } catch (Exception $e) {
            error_log('Error reading settings: ' . $e->getMessage());
            return $default;
        }

        return array_key_exists('value', $row) && $row['value'] !== null
            ? $row['value']
            : $default;
    }
}

if (!function_exists('set_setting')) {
    function set_setting($key, $value) {
        ensure_settings_table();
        $key = (string) $key;
        $value = $value === null ? null : (string) $value;

        if (DB_TYPE === 'sqlite') {
            $sql = "INSERT INTO settings (`key`, `value`, updated_at)
                    VALUES (?, ?, CURRENT_TIMESTAMP)
                    ON CONFLICT(`key`) DO UPDATE SET `value` = excluded.value, updated_at = CURRENT_TIMESTAMP";
            execute_update($sql, [$key, $value]);
        } else {
            $sql = "INSERT INTO settings (`key`, `value`, updated_at)
                    VALUES (?, ?, CURRENT_TIMESTAMP)
                    ON DUPLICATE KEY UPDATE `value` = VALUES(`value`), updated_at = CURRENT_TIMESTAMP";
            execute_update($sql, [$key, $value]);
        }
    }
}

if (!function_exists('get_settings')) {
    function get_settings(array $keys, $defaults = []) {
        try {
            ensure_settings_table();
        } catch (Exception $e) {
            error_log('Error ensuring settings table: ' . $e->getMessage());
            return $defaults;
        }
        if (empty($keys)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($keys), '?'));
        try {
            $rows = fetch_all("SELECT `key`, `value` FROM settings WHERE `key` IN ($placeholders)", $keys);
        } catch (Exception $e) {
            error_log('Error reading settings: ' . $e->getMessage());
            return $defaults;
        }
        $results = $defaults;

        foreach ($keys as $key) {
            if (!array_key_exists($key, $results) && array_key_exists($key, $defaults)) {
                $results[$key] = $defaults[$key];
            }
        }

        foreach ($rows as $row) {
            $results[$row['key']] = $row['value'];
        }

        return $results;
    }
}

if (!function_exists('save_settings')) {
    /**
     * Save multiple settings at once
     *
     * @param array $settings Associative array of key => value pairs to save
     * @return bool True on success, false on failure
     */
    function save_settings(array $settings) {
        ensure_settings_table();

        if (empty($settings)) {
            return true;
        }

        try {
            foreach ($settings as $key => $value) {
                set_setting($key, $value);
            }
            return true;
        } catch (Exception $e) {
            error_log('Error saving settings: ' . $e->getMessage());
            return false;
        }
    }
}
