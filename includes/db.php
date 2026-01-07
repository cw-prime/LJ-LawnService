<?php
/**
 * SQLite Database Wrapper
 *
 * A drop-in replacement for includes/db.php that uses SQLite instead of MySQL
 * for local development when MySQL is not available.
 */

// Prevent direct access
if (!defined('LJ_LAWN_SERVICE')) {
    exit('Direct access is not allowed.');
}

// SQLite database connection
class SQLiteDatabase {
    private $pdo;
    private $dbPath;

    public function __construct($dbPath) {
        $this->dbPath = $dbPath;
        $this->connect();
        $this->initializeDatabase();
    }

    private function connect() {
        try {
            $this->pdo = new PDO('sqlite:' . $this->dbPath);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            // Enable foreign key support
            $this->pdo->exec('PRAGMA foreign_keys = ON');
        } catch (PDOException $e) {
            error_log('Database connection failed (SQLite): ' . $e->getMessage());
            if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
                die('Database connection failed: ' . $e->getMessage());
            }
            die('Database error occurred. Please try again later.');
        }
    }

    private function initializeDatabase() {
        // Check if database is already initialized
        $result = $this->pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='users'");
        if ($result->fetch()) {
            return; // Database already exists
        }

        // Create tables
        $this->createTables();
        $this->insertSeedData();
    }

    private function createTables() {
        // Users table
        $this->pdo->exec("
            CREATE TABLE users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                email VARCHAR(255) UNIQUE NOT NULL,
                password_hash VARCHAR(255) NOT NULL,
                first_name VARCHAR(100) NOT NULL,
                last_name VARCHAR(100) NOT NULL,
                phone VARCHAR(20) NOT NULL,
                role TEXT DEFAULT 'client' CHECK (role IN ('client', 'admin')),
                status TEXT DEFAULT 'active' CHECK (status IN ('active', 'inactive', 'suspended')),
                email_verified INTEGER DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                last_login DATETIME NULL
            )
        ");

        // Services table
        $this->pdo->exec("
            CREATE TABLE services (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name VARCHAR(100) NOT NULL,
                description TEXT NULL,
                base_price DECIMAL(10,2) NOT NULL,
                duration_minutes INTEGER NULL,
                active INTEGER DEFAULT 1,
                display_order INTEGER DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        // Properties table
        $this->pdo->exec("
            CREATE TABLE properties (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                address VARCHAR(255) NOT NULL,
                city VARCHAR(100) DEFAULT 'St. Louis',
                state VARCHAR(2) DEFAULT 'MO',
                zip_code VARCHAR(10) NOT NULL,
                property_size TEXT NULL CHECK (property_size IN ('small', 'medium', 'large')),
                lawn_condition TEXT NULL CHECK (lawn_condition IN ('excellent', 'good', 'fair', 'poor')),
                special_instructions TEXT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )
        ");

        // Appointments table
        $this->pdo->exec("
            CREATE TABLE appointments (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                property_id INTEGER NOT NULL,
                service_id INTEGER NOT NULL,
                appointment_date DATE NOT NULL,
                appointment_time TIME NOT NULL,
                status TEXT DEFAULT 'pending' CHECK (status IN ('pending', 'confirmed', 'in_progress', 'completed', 'cancelled')),
                estimated_cost DECIMAL(10,2) NULL,
                actual_cost DECIMAL(10,2) NULL,
                notes TEXT NULL,
                admin_notes TEXT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                completed_at DATETIME NULL,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
                FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE RESTRICT
            )
        ");

        // Password resets table
        $this->pdo->exec("
            CREATE TABLE password_resets (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                token VARCHAR(64) UNIQUE NOT NULL,
                expires_at DATETIME NOT NULL,
                used INTEGER DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )
        ");

        // Rate limits table
        $this->pdo->exec("
            CREATE TABLE rate_limits (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                identifier VARCHAR(255) NOT NULL,
                attempt_count INTEGER DEFAULT 1,
                first_attempt_time DATETIME NOT NULL,
                last_attempt_time DATETIME NOT NULL
            )
        ");

        // Audit log table
        $this->pdo->exec("
            CREATE TABLE audit_log (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NULL,
                event_type VARCHAR(100) NOT NULL,
                entity_type VARCHAR(50) NULL,
                entity_id INTEGER NULL,
                ip_address VARCHAR(45) NULL,
                user_agent VARCHAR(255) NULL,
                details TEXT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
            )
        ");

        // Settings table
        $this->pdo->exec("
            CREATE TABLE settings (
                key TEXT PRIMARY KEY,
                value TEXT NULL,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        // Create indexes
        $this->pdo->exec("CREATE INDEX idx_users_role ON users(role)");
        $this->pdo->exec("CREATE INDEX idx_users_status ON users(status)");
        $this->pdo->exec("CREATE INDEX idx_services_active ON services(active)");
        $this->pdo->exec("CREATE INDEX idx_properties_user_id ON properties(user_id)");
        $this->pdo->exec("CREATE INDEX idx_appointments_user_id ON appointments(user_id)");
        $this->pdo->exec("CREATE INDEX idx_appointments_date ON appointments(appointment_date)");
        $this->pdo->exec("CREATE INDEX idx_appointments_status ON appointments(status)");
    }

    private function insertSeedData() {
        // Insert services
        $this->pdo->exec("
            INSERT INTO services (name, description, base_price, duration_minutes, active, display_order) VALUES
            ('Lawn Mowing & Maintenance', 'Professional lawn mowing, edging, trimming, and blowing', 35.00, 45, 1, 1),
            ('Fertilization Treatment', 'Seasonal fertilization program with custom nutrient blend for St. Louis soil', 50.00, 30, 1, 2),
            ('Core Aeration', 'Core aeration to improve soil health and reduce compaction', 75.00, 60, 1, 3),
            ('Weed Control', 'Pre-emergent and post-emergent weed control treatments', 40.00, 30, 1, 4),
            ('Complete Lawn Care Package', 'All services bundled at discounted rate', 180.00, 120, 1, 5)
        ");

        // Insert admin account (password: Admin123!)
        $this->pdo->exec("
            INSERT INTO users (email, password_hash, first_name, last_name, phone, role, status, email_verified) VALUES
            ('lawrence@example.com', '\$2y\$10\$oxO43A9baQK4sETbwKzLmeDUI3dMnFhH5OA/pTY1cx.uPPak8myxm', 'Lawrence', 'Jackson', '314-258-3229', 'admin', 'active', 1)
        ");

        // Insert test client accounts (password: Client123!)
        $this->pdo->exec("
            INSERT INTO users (email, password_hash, first_name, last_name, phone, role, status, email_verified) VALUES
            ('john.doe@example.com', '\$2y\$10\$QapKOZDxqHSRxqQUdN//cO/KYHuXS0KwlNOKdxoxWCOo/QhS9qrWC', 'John', 'Doe', '314-555-0101', 'client', 'active', 1),
            ('jane.smith@example.com', '\$2y\$10\$QapKOZDxqHSRxqQUdN//cO/KYHuXS0KwlNOKdxoxWCOo/QhS9qrWC', 'Jane', 'Smith', '314-555-0102', 'client', 'active', 1),
            ('robert.johnson@example.com', '\$2y\$10\$QapKOZDxqHSRxqQUdN//cO/KYHuXS0KwlNOKdxoxWCOo/QhS9qrWC', 'Robert', 'Johnson', '314-555-0103', 'client', 'active', 1)
        ");

        // Insert default settings
        $this->pdo->exec("
            INSERT INTO settings (`key`, `value`) VALUES
            ('business_name', 'Lawrence Jackson Lawn Service'),
            ('business_phone', '314-258-3229'),
            ('business_email', 'lawrence@example.com'),
            ('business_address', '123 Main St, St. Louis, MO 63101'),
            ('notifications_email_enabled', '1'),
            ('notifications_sms_enabled', '0')
        ");
    }

    public function fetchOne($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    public function fetchAll($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function executeInsert($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $this->pdo->lastInsertId();
    }

    public function executeUpdate($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    public function getConnection() {
        return $this->pdo;
    }
}

// Initialize database connection
if (DB_TYPE === 'sqlite') {
    $db = new SQLiteDatabase(DB_PATH);

    /**
     * Retrieve PDO connection for SQLite
     *
     * @return PDO
     */
    function get_db() {
        global $db;
        return $db->getConnection();
    }

    /**
     * Execute a query and return PDOStatement
     *
     * @param string $sql
     * @param array $params
     * @return PDOStatement
     */
    function execute_query($sql, $params = []) {
        $pdo = get_db();
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Fetch single row helper
     */
    function fetch_one($sql, $params = []) {
        global $db;
        return $db->fetchOne($sql, $params);
    }

    /**
     * Fetch all rows helper
     */
    function fetch_all($sql, $params = []) {
        global $db;
        return $db->fetchAll($sql, $params);
    }

    /**
     * Execute INSERT and return last insert id
     */
    function execute_insert($sql, $params = []) {
        global $db;
        return $db->executeInsert($sql, $params);
    }

    /**
     * Execute UPDATE/DELETE and return affected rows
     */
    function execute_update($sql, $params = []) {
        global $db;
        return $db->executeUpdate($sql, $params);
    }
} else {
    // Fall back to MySQL if specified
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        require_once __DIR__ . '/db-mysql.php';

        if (!function_exists('execute_query')) {
            /**
             * Execute query helper for MySQL wrapper
             *
             * @param string $sql
             * @param array $params
             * @return PDOStatement
             */
            function execute_query($sql, $params = []) {
                $pdo = get_db();
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                return $stmt;
            }
        }
    } catch (PDOException $e) {
        error_log('Database connection failed (MySQL): ' . $e->getMessage());
        if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
            die('Database connection failed: ' . $e->getMessage());
        }
        die('Database error occurred. Please try again later.');
    }
}
