<?php
/**
 * MySQL Database Wrapper
 *
 * Standard MySQL database functions for the application.
 */

// Prevent direct access
if (!defined('LJ_LAWN_SERVICE')) {
    exit('Direct access is not allowed.');
}

// Global PDO instance (only initialize if not already set by db.php)
if (!isset($pdo)) {
    $pdo = null;
}

/**
 * Initialize database connection
 */
function init_db() {
    global $pdo;
    if ($pdo === null) {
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
        } catch (PDOException $e) {
            error_log('Database connection failed (MySQL): ' . $e->getMessage());
            if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
                die('Database connection failed: ' . $e->getMessage());
            }
            die('Database error occurred. Please try again later.');
        }
    }
    return $pdo;
}

/**
 * Fetch a single row from database
 */
function fetch_one($sql, $params = []) {
    $pdo = init_db();
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetch();
}

/**
 * Fetch multiple rows from database
 */
function fetch_all($sql, $params = []) {
    $pdo = init_db();
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Execute INSERT query and return last insert ID
 */
function execute_insert($sql, $params = []) {
    $pdo = init_db();
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $pdo->lastInsertId();
}

/**
 * Execute UPDATE/DELETE query and return affected rows
 */
function execute_update($sql, $params = []) {
    $pdo = init_db();
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->rowCount();
}

/**
 * Get database connection
 */
function get_db() {
    return init_db();
}

// Initialize connection
init_db();
