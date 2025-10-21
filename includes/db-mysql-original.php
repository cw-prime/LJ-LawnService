<?php
/**
 * Database Connection and Utility Functions
 *
 * Purpose: Establish secure PDO connection and provide database utility functions
 * Security: Uses PDO with prepared statements only
 * Usage: Include at top of PHP files: require_once '../includes/db.php';
 *
 * @author Lawrence Jackson Lawn Service
 * @version 1.0
 */

// Load configuration from outside web root
require_once '/var/www/config/lj_lawn_config.php';

/**
 * Get database connection
 *
 * Establishes and returns a PDO connection with security settings.
 * Uses singleton pattern to reuse connection within same request.
 *
 * @return PDO|null Database connection or null on failure
 */
function get_db_connection() {
    static $pdo = null;

    // Return existing connection if already established
    if ($pdo !== null) {
        return $pdo;
    }

    try {
        // Create DSN
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

        // Create PDO instance with security settings
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET
        ]);

        return $pdo;
    } catch (PDOException $e) {
        // Log error but don't expose details to user
        error_log("Database connection failed: " . $e->getMessage());

        // In development, show detailed error
        if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
            die("Database connection failed: " . $e->getMessage());
        } else {
            // In production, show generic message
            die("Database error occurred. Please try again later.");
        }
    }
}

/**
 * Execute a prepared statement with parameters
 *
 * @param string $sql SQL query with placeholders
 * @param array $params Parameters to bind
 * @return PDOStatement Result set
 * @throws PDOException On database error
 */
function execute_query($sql, $params = []) {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

/**
 * Execute query and return single row
 *
 * @param string $sql SQL query with placeholders
 * @param array $params Parameters to bind
 * @return array|null Associative array or null if no results
 */
function fetch_one($sql, $params = []) {
    $stmt = execute_query($sql, $params);
    return $stmt->fetch() ?: null;
}

/**
 * Execute query and return all rows
 *
 * @param string $sql SQL query with placeholders
 * @param array $params Parameters to bind
 * @return array Array of associative arrays
 */
function fetch_all($sql, $params = []) {
    $stmt = execute_query($sql, $params);
    return $stmt->fetchAll();
}

/**
 * Execute INSERT statement
 *
 * @param string $sql INSERT SQL with placeholders
 * @param array $params Parameters to bind
 * @return int Last inserted ID
 */
function execute_insert($sql, $params = []) {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $pdo->lastInsertId();
}

/**
 * Execute UPDATE or DELETE statement
 *
 * @param string $sql UPDATE/DELETE SQL with placeholders
 * @param array $params Parameters to bind
 * @return int Number of affected rows
 */
function execute_update($sql, $params = []) {
    $stmt = execute_query($sql, $params);
    return $stmt->rowCount();
}

/**
 * Begin database transaction
 *
 * @return bool Success status
 */
function begin_transaction() {
    $pdo = get_db_connection();
    return $pdo->beginTransaction();
}

/**
 * Commit database transaction
 *
 * @return bool Success status
 */
function commit_transaction() {
    $pdo = get_db_connection();
    return $pdo->commit();
}

/**
 * Rollback database transaction
 *
 * @return bool Success status
 */
function rollback_transaction() {
    $pdo = get_db_connection();
    return $pdo->rollBack();
}

/**
 * Get last insert ID
 *
 * @return string Last insert ID
 */
function get_last_insert_id() {
    $pdo = get_db_connection();
    return $pdo->lastInsertId();
}

/**
 * Check if table exists
 *
 * @param string $table Table name
 * @return bool True if table exists
 */
function table_exists($table) {
    $sql = "SHOW TABLES LIKE ?";
    $result = fetch_one($sql, [$table]);
    return !empty($result);
}

/**
 * Get table row count
 *
 * @param string $table Table name
 * @param string $where Optional WHERE clause
 * @param array $params Optional parameters for WHERE clause
 * @return int Row count
 */
function count_rows($table, $where = '', $params = []) {
    $sql = "SELECT COUNT(*) as count FROM `{$table}`";
    if (!empty($where)) {
        $sql .= " WHERE {$where}";
    }
    $result = fetch_one($sql, $params);
    return (int)($result['count'] ?? 0);
}

/*
SECURITY NOTES:
- Always use prepared statements (never concatenate SQL)
- Never trust user input (validate before querying)
- Use parameterized queries for all dynamic values
- Log all database errors for monitoring
- Refer to docs/SECURITY.md for security guidelines

USAGE EXAMPLE:
// Include database connection
require_once '../includes/db.php';

// Fetch user by email
$user = fetch_one("SELECT * FROM users WHERE email = ?", [$email]);

if ($user) {
    // User found
    echo "Welcome, " . htmlspecialchars($user['first_name']);
} else {
    // User not found
    echo "User not found";
}

// Insert new appointment
$appointment_id = execute_insert(
    "INSERT INTO appointments (user_id, service_id, appointment_date, appointment_time) VALUES (?, ?, ?, ?)",
    [$user_id, $service_id, $date, $time]
);

// Update appointment status
$affected = execute_update(
    "UPDATE appointments SET status = ? WHERE id = ?",
    ['confirmed', $appointment_id]
);

// Transaction example
begin_transaction();
try {
    execute_update("UPDATE appointments SET status = ? WHERE id = ?", ['completed', $appointment_id]);
    execute_insert("INSERT INTO audit_log (user_id, action, details) VALUES (?, ?, ?)",
                   [$user_id, 'complete_appointment', json_encode(['appointment_id' => $appointment_id])]);
    commit_transaction();
} catch (Exception $e) {
    rollback_transaction();
    error_log("Transaction failed: " . $e->getMessage());
}
*/
