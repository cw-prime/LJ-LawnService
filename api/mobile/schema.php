<?php
/**
 * Mobile API Schema Helper
 *
 * Ensures the DB has the tables/columns required by the mobile field app.
 * This is intentionally additive (CREATE/ALTER only) to avoid breaking the site.
 */

if (!defined('LJ_LAWN_SERVICE')) {
    exit('Direct access is not allowed.');
}

function ensureMobileSchema(PDO $pdo): void {
    try {
        $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
    } catch (Exception $e) {
        return;
    }

    if ($driver === 'sqlite') {
        ensureMobileSchemaSqlite($pdo);
        return;
    }

    if ($driver === 'mysql') {
        ensureMobileSchemaMysql($pdo);
        return;
    }
}

function ensureMobileSchemaSqlite(PDO $pdo): void {
    // Properties: GPS coordinates
    $propertyColumns = [
        'latitude' => 'REAL NULL',
        'longitude' => 'REAL NULL',
    ];
    ensureSqliteColumns($pdo, 'properties', $propertyColumns);

    // Appointments: job tracking fields
    $appointmentColumns = [
        'check_in_time' => 'TEXT NULL',
        'check_out_time' => 'TEXT NULL',
        'check_in_latitude' => 'REAL NULL',
        'check_in_longitude' => 'REAL NULL',
        'check_out_latitude' => 'REAL NULL',
        'check_out_longitude' => 'REAL NULL',
        'owner_notes' => 'TEXT NULL',
        'actual_duration_minutes' => 'INTEGER NULL',
        'payment_received_date' => 'TEXT NULL',
        'stripe_payment_id' => 'TEXT NULL',
        'arrival_notification_sent' => 'TEXT NULL',
    ];
    ensureSqliteColumns($pdo, 'appointments', $appointmentColumns);

    // Tables used by the mobile API
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS invoices (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            appointment_id INTEGER NOT NULL UNIQUE,
            invoice_number TEXT NOT NULL UNIQUE,
            service_date TEXT NOT NULL,
            client_id INTEGER NOT NULL,
            service_id INTEGER NOT NULL,
            description TEXT NULL,
            subtotal REAL NOT NULL,
            discount REAL DEFAULT 0,
            tax REAL DEFAULT 0,
            total_amount REAL NOT NULL,
            payment_terms TEXT DEFAULT 'net-30',
            due_date TEXT NOT NULL,
            payment_status TEXT DEFAULT 'unpaid',
            payment_method TEXT NULL,
            amount_paid REAL DEFAULT 0,
            payment_date TEXT NULL,
            stripe_payment_id TEXT NULL,
            notes TEXT NULL,
            created_by INTEGER NOT NULL,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP,
            updated_at TEXT DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS job_photos (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            appointment_id INTEGER NOT NULL,
            photo_filename TEXT NOT NULL,
            photo_url TEXT NOT NULL,
            photo_latitude REAL NULL,
            photo_longitude REAL NULL,
            caption TEXT NULL,
            photo_type TEXT DEFAULT 'documentation',
            file_size_bytes INTEGER NULL,
            mime_type TEXT NULL,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS communication_logs (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            appointment_id INTEGER NOT NULL,
            communication_type TEXT NOT NULL,
            recipient_phone TEXT NULL,
            recipient_email TEXT NULL,
            message_type TEXT NOT NULL,
            message_subject TEXT NULL,
            message_body TEXT NULL,
            payment_link TEXT NULL,
            delivery_status TEXT DEFAULT 'queued',
            sent_at TEXT NULL,
            error_message TEXT NULL,
            stripe_session_id TEXT NULL,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP,
            updated_at TEXT DEFAULT CURRENT_TIMESTAMP
        )
    ");
}

function ensureSqliteColumns(PDO $pdo, string $table, array $columns): void {
    $existing = [];
    foreach ($pdo->query("PRAGMA table_info($table)") as $row) {
        if (isset($row['name'])) {
            $existing[$row['name']] = true;
        }
    }

    foreach ($columns as $name => $definition) {
        if (isset($existing[$name])) continue;
        $pdo->exec("ALTER TABLE $table ADD COLUMN $name $definition");
    }
}

function ensureMobileSchemaMysql(PDO $pdo): void {
    // Tables used by the mobile API
    ensureMysqlTable($pdo, 'invoices', "
        CREATE TABLE invoices (
            id INT AUTO_INCREMENT PRIMARY KEY,
            appointment_id INT NOT NULL UNIQUE,
            invoice_number VARCHAR(50) NOT NULL UNIQUE,
            service_date DATE NOT NULL,
            client_id INT NOT NULL,
            service_id INT NOT NULL,
            description TEXT NULL,
            subtotal DECIMAL(10,2) NOT NULL,
            discount DECIMAL(10,2) DEFAULT 0,
            tax DECIMAL(10,2) DEFAULT 0,
            total_amount DECIMAL(10,2) NOT NULL,
            payment_terms ENUM('immediate', 'net-30', 'net-60') DEFAULT 'net-30',
            due_date DATE NOT NULL,
            payment_status ENUM('unpaid', 'partial', 'paid') DEFAULT 'unpaid',
            payment_method ENUM('pending', 'cash', 'stripe', 'check', 'other') NULL,
            amount_paid DECIMAL(10,2) DEFAULT 0,
            payment_date DATETIME NULL,
            stripe_payment_id VARCHAR(255) NULL,
            notes TEXT NULL,
            created_by INT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_invoices_client (client_id),
            INDEX idx_invoices_status (payment_status),
            INDEX idx_invoices_due (due_date),
            INDEX idx_invoices_created (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    ensureMysqlTable($pdo, 'job_photos', "
        CREATE TABLE job_photos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            appointment_id INT NOT NULL,
            photo_filename VARCHAR(255) NOT NULL,
            photo_url VARCHAR(500) NOT NULL,
            photo_latitude DECIMAL(9,6) NULL,
            photo_longitude DECIMAL(9,6) NULL,
            caption TEXT NULL,
            photo_type ENUM('before', 'after', 'progress', 'documentation') DEFAULT 'documentation',
            file_size_bytes INT NULL,
            mime_type VARCHAR(50) NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_job_photos_appointment (appointment_id),
            INDEX idx_job_photos_created (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    ensureMysqlTable($pdo, 'communication_logs', "
        CREATE TABLE communication_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            appointment_id INT NOT NULL,
            communication_type ENUM('sms', 'email') NOT NULL,
            recipient_phone VARCHAR(20) NULL,
            recipient_email VARCHAR(255) NULL,
            message_type ENUM('arrival_notification', 'invoice', 'payment_reminder') NOT NULL,
            message_subject VARCHAR(255) NULL,
            message_body TEXT NULL,
            payment_link VARCHAR(500) NULL,
            delivery_status ENUM('queued', 'sent', 'failed', 'bounced') DEFAULT 'queued',
            sent_at DATETIME NULL,
            error_message TEXT NULL,
            stripe_session_id VARCHAR(255) NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_communication_appointment (appointment_id),
            INDEX idx_communication_status (delivery_status),
            INDEX idx_communication_sent (sent_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    // Columns required by the mobile API
    ensureMysqlColumn($pdo, 'properties', 'latitude', "ALTER TABLE properties ADD COLUMN latitude DECIMAL(9,6) NULL COMMENT 'Property GPS latitude'");
    ensureMysqlColumn($pdo, 'properties', 'longitude', "ALTER TABLE properties ADD COLUMN longitude DECIMAL(9,6) NULL COMMENT 'Property GPS longitude'");

    $appointmentAdds = [
        'check_in_time' => "ALTER TABLE appointments ADD COLUMN check_in_time DATETIME NULL COMMENT 'When owner arrived at property'",
        'check_out_time' => "ALTER TABLE appointments ADD COLUMN check_out_time DATETIME NULL COMMENT 'When owner left property'",
        'check_in_latitude' => "ALTER TABLE appointments ADD COLUMN check_in_latitude DECIMAL(9,6) NULL COMMENT 'GPS latitude at check-in'",
        'check_in_longitude' => "ALTER TABLE appointments ADD COLUMN check_in_longitude DECIMAL(9,6) NULL COMMENT 'GPS longitude at check-in'",
        'check_out_latitude' => "ALTER TABLE appointments ADD COLUMN check_out_latitude DECIMAL(9,6) NULL COMMENT 'GPS latitude at check-out'",
        'check_out_longitude' => "ALTER TABLE appointments ADD COLUMN check_out_longitude DECIMAL(9,6) NULL COMMENT 'GPS longitude at check-out'",
        'owner_notes' => "ALTER TABLE appointments ADD COLUMN owner_notes TEXT NULL COMMENT 'Notes added by owner during job'",
        'actual_duration_minutes' => "ALTER TABLE appointments ADD COLUMN actual_duration_minutes INT NULL COMMENT 'Actual time spent on job'",
        'payment_received_date' => "ALTER TABLE appointments ADD COLUMN payment_received_date DATE NULL COMMENT 'When payment was received'",
        'stripe_payment_id' => "ALTER TABLE appointments ADD COLUMN stripe_payment_id VARCHAR(255) NULL COMMENT 'Stripe transaction ID'",
        'arrival_notification_sent' => "ALTER TABLE appointments ADD COLUMN arrival_notification_sent DATETIME NULL COMMENT 'When arrival notification was sent to client'",
    ];
    foreach ($appointmentAdds as $col => $ddl) {
        ensureMysqlColumn($pdo, 'appointments', $col, $ddl);
    }
}

function ensureMysqlTable(PDO $pdo, string $table, string $createSql): void {
    $stmt = $pdo->prepare("
        SELECT 1
        FROM INFORMATION_SCHEMA.TABLES
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = ?
        LIMIT 1
    ");
    $stmt->execute([$table]);
    $exists = (bool)$stmt->fetchColumn();
    if ($exists) return;

    $pdo->exec($createSql);
}

function ensureMysqlColumn(PDO $pdo, string $table, string $column, string $ddl): void {
    $stmt = $pdo->prepare("
        SELECT 1
        FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = ?
          AND COLUMN_NAME = ?
        LIMIT 1
    ");
    $stmt->execute([$table, $column]);
    $exists = (bool)$stmt->fetchColumn();
    if ($exists) return;

    $pdo->exec($ddl);
}

