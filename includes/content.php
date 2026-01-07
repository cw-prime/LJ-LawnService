<?php
/**
 * Flexible Page Content Helpers
 *
 * Provides storage helpers for block-based page content using the page_sections table.
 * Supports both MySQL and SQLite backends.
 */

// Prevent direct access
if (!defined('LJ_LAWN_SERVICE')) {
    exit('Direct access is not allowed.');
}

require_once __DIR__ . '/db.php';

if (!function_exists('ensure_page_sections_table')) {
    /**
     * Ensure the page_sections table exists (idempotent).
     */
    function ensure_page_sections_table() {
        static $checked = false;
        if ($checked) {
            return;
        }
        $checked = true;

        try {
            // Avoid requiring CREATE privileges in production:
            // first try a lightweight read; only create the table if it doesn't exist.
            try {
                fetch_one("SELECT 1 FROM page_sections LIMIT 1", []);
            } catch (Exception $e) {
                if (DB_TYPE === 'mysql') {
                    execute_update(
                        "CREATE TABLE page_sections (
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
                        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
                    );
                } else {
                    execute_update(
                        "CREATE TABLE page_sections (
                            id INTEGER PRIMARY KEY AUTOINCREMENT,
                            page TEXT NOT NULL,
                            section_type TEXT NOT NULL,
                            title TEXT NULL,
                            payload TEXT NULL,
                            status TEXT DEFAULT 'draft',
                            display_order INTEGER DEFAULT 0,
                            updated_by INTEGER NULL,
                            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
                        )"
                    );
                }
            }

            if (DB_TYPE !== 'mysql') {
                execute_update("CREATE INDEX IF NOT EXISTS idx_page_status ON page_sections (page, status)");
                execute_update("CREATE INDEX IF NOT EXISTS idx_page_order ON page_sections (page, display_order)");
            }
        } catch (Exception $e) {
            error_log('Unable to ensure page_sections table exists: ' . $e->getMessage());
        }
    }
}

if (!function_exists('normalize_section_status')) {
    function normalize_section_status($status) {
        return in_array($status, ['draft', 'published'], true) ? $status : 'draft';
    }
}

if (!function_exists('get_page_sections')) {
    /**
     * Fetch sections for a page.
     *
     * @param string $page
     * @param string|null $status 'draft', 'published', or null for all
     * @return array
     */
    function get_page_sections($page, $status = 'published') {
        ensure_page_sections_table();
        $params = [$page];
        $where = "WHERE page = ?";

        if ($status !== null) {
            $where .= " AND status = ?";
            $params[] = normalize_section_status($status);
        }

        $sql = "SELECT id, page, section_type, title, payload, status, display_order, updated_by, created_at, updated_at
                FROM page_sections
                {$where}
                ORDER BY display_order ASC, id ASC";

        return fetch_all($sql, $params);
    }
}

if (!function_exists('get_page_section')) {
    function get_page_section($id) {
        ensure_page_sections_table();
        return fetch_one("SELECT * FROM page_sections WHERE id = ?", [$id]);
    }
}

if (!function_exists('create_page_section')) {
    function create_page_section(array $data) {
        ensure_page_sections_table();

        $page = $data['page'] ?? '';
        $section_type = $data['section_type'] ?? '';
        $title = $data['title'] ?? null;
        $payload = $data['payload'] ?? [];
        $status = normalize_section_status($data['status'] ?? 'draft');
        $display_order = isset($data['display_order']) ? (int) $data['display_order'] : 0;
        $updated_by = $data['updated_by'] ?? null;

        $payload_json = json_encode($payload);

        $sql = "INSERT INTO page_sections (page, section_type, title, payload, status, display_order, updated_by)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        return execute_insert($sql, [$page, $section_type, $title, $payload_json, $status, $display_order, $updated_by]);
    }
}

if (!function_exists('update_page_section')) {
    function update_page_section($id, array $data) {
        ensure_page_sections_table();

        $title = $data['title'] ?? null;
        $payload = $data['payload'] ?? [];
        $status = normalize_section_status($data['status'] ?? 'draft');
        $display_order = isset($data['display_order']) ? (int) $data['display_order'] : 0;
        $updated_by = $data['updated_by'] ?? null;
        $payload_json = json_encode($payload);

        $sql = "UPDATE page_sections
                SET title = ?, payload = ?, status = ?, display_order = ?, updated_by = ?, updated_at = CURRENT_TIMESTAMP
                WHERE id = ?";

        return execute_update($sql, [$title, $payload_json, $status, $display_order, $updated_by, $id]);
    }
}

if (!function_exists('delete_page_section')) {
    function delete_page_section($id) {
        ensure_page_sections_table();
        return execute_update("DELETE FROM page_sections WHERE id = ?", [$id]);
    }
}

if (!function_exists('decode_section_payload')) {
    function decode_section_payload($payload) {
        if (empty($payload)) {
            return [];
        }

        $decoded = json_decode($payload, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return [];
        }

        return $decoded;
    }
}
