<?php
/**
 * Session Management Utilities
 *
 * Purpose: Session management utilities for secure session handling, timeout checks, and lifecycle management
 * Dependencies: Requires 'config.php' for SESSION_TIMEOUT and ADMIN_SESSION_TIMEOUT constants
 * Usage: Include at top of pages that need session management, call init_session() first
 *
 * @author Lawrence Jackson Lawn Service - Phase 3: Security Foundation
 * @version 1.0
 */

// Prevent direct access
if (!defined('LJ_LAWN_SERVICE')) {
    header('HTTP/1.0 403 Forbidden');
    exit('Direct access to this file is not allowed.');
}

require_once __DIR__ . '/config.php';

/**
 * Session Initialization Functions
 */

/**
 * Initialize session
 *
 * Starts session with secure settings if not already started
 * Checks if session is already active using session_status()
 * Calls session_start() if needed
 * Sets session cookie parameters from config.php settings
 * Initializes session variables if new session
 * Should be called at the top of every page that uses sessions
 *
 * @return void
 */
function init_session() {
    // Check if session is already active
    if (session_status() === PHP_SESSION_NONE) {
        // Configure session settings before starting
        configure_session_settings();

        // Start the session
        session_start();

        // Initialize session variables for new sessions
        if (empty($_SESSION['initialized'])) {
            $_SESSION['initialized'] = true;
            $_SESSION['created_at'] = time();
            $_SESSION['last_activity'] = time();
            $_SESSION['ip_address'] = get_client_ip();
            $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';
        }
    }
}

/**
 * Configure session settings
 *
 * Sets session configuration before starting session
 * Configures: cookie_httponly, cookie_secure, cookie_samesite, use_strict_mode, use_only_cookies
 * Uses settings from config-template.php
 * Called internally by init_session()
 * No direct usage needed (called automatically)
 *
 * @return void
 */
function configure_session_settings() {
    // Secure session settings
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);
    ini_set('session.use_only_cookies', 1);

    // Set secure cookie in production/HTTPS
    $secure_cookie = (defined('ENVIRONMENT') && ENVIRONMENT === 'production') ||
                     (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on');
    ini_set('session.cookie_secure', $secure_cookie ? 1 : 0);

    // Set SameSite to Strict for better CSRF protection
    ini_set('session.cookie_samesite', 'Strict');

    // Set session lifetime (in seconds)
    $session_lifetime = defined('SESSION_TIMEOUT') ? SESSION_TIMEOUT : 1800; // 30 minutes default
    ini_set('session.gc_maxlifetime', $session_lifetime);

    // Set session name (optional, but good for security)
    ini_set('session.name', 'LJ_LAWN_SESSION');

    // Set session save path (optional, for better security)
    if (defined('SESSION_SAVE_PATH') && !empty(constant('SESSION_SAVE_PATH'))) {
        ini_set('session.save_path', constant('SESSION_SAVE_PATH'));
    }
}

/**
 * Session Timeout Management Functions
 */

/**
 * Check session timeout
 *
 * Checks if session has exceeded timeout period
 * Uses $_SESSION['last_activity'] timestamp
 * Compares against SESSION_TIMEOUT constant (30 minutes for clients)
 * If admin user, uses ADMIN_SESSION_TIMEOUT constant (15 minutes)
 * Returns boolean (true if session is valid, false if timed out)
 * If timed out, destroys session and returns false
 *
 * @return bool True if session is valid, false if timed out
 */
function check_session_timeout() {
    // Check if session exists and has required variables
    if (empty($_SESSION['last_activity'])) {
        return false;
    }

    // Get current time
    $current_time = time();

    // Determine timeout based on user role
    $timeout = defined('SESSION_TIMEOUT') ? SESSION_TIMEOUT : 1800; // 30 minutes default

    // Check if user is admin and use shorter timeout
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        $timeout = defined('ADMIN_SESSION_TIMEOUT') ? ADMIN_SESSION_TIMEOUT : 900; // 15 minutes default
    }

    // Check if session has timed out
    $time_since_activity = $current_time - $_SESSION['last_activity'];

    if ($time_since_activity > $timeout) {
        // Session has timed out, destroy it
        destroy_session();
        return false;
    }

    return true;
}

/**
 * Update session activity
 *
 * Updates $_SESSION['last_activity'] to current timestamp
 * Should be called on every page load after session validation
 *
 * @return void
 */
function update_session_activity() {
    $_SESSION['last_activity'] = time();
}

/**
 * Get session time remaining
 *
 * Returns seconds remaining until session timeout
 * Useful for displaying timeout warnings to user
 * Returns integer (seconds) or 0 if session invalid
 *
 * @return int Seconds remaining until timeout
 */
function get_session_time_remaining() {
    if (empty($_SESSION['last_activity'])) {
        return 0;
    }

    // Determine timeout based on user role
    $timeout = defined('SESSION_TIMEOUT') ? SESSION_TIMEOUT : 1800; // 30 minutes default

    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        $timeout = defined('ADMIN_SESSION_TIMEOUT') ? ADMIN_SESSION_TIMEOUT : 900; // 15 minutes default
    }

    $time_since_activity = time() - $_SESSION['last_activity'];
    $time_remaining = max(0, $timeout - $time_since_activity);

    return $time_remaining;
}

/**
 * Session Security Functions
 */

/**
 * Regenerate session ID
 *
 * Regenerates session ID to prevent session fixation attacks
 * Uses session_regenerate_id(true) to delete old session
 * Should be called on login, privilege escalation, and periodically
 *
 * @return void
 */
function regenerate_session_id() {
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
}

/**
 * Destroy session
 *
 * Completely destroys session and clears all session data
 * Unsets all session variables
 * Destroys session with session_destroy()
 * Deletes session cookie
 *
 * @return void
 */
function destroy_session() {
    // Unset all session variables
    $_SESSION = [];

    // Delete session cookie
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    // Destroy session
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}

/**
 * Validate session fingerprint
 *
 * Validates session hasn't been hijacked by checking user agent and IP
 * Stores fingerprint (hash of user agent + IP) in $_SESSION['fingerprint'] on login
 * Compares current fingerprint with stored fingerprint
 * Returns boolean (true if valid, false if mismatch)
 * Optional feature (can be disabled if causes issues with dynamic IPs)
 *
 * @return bool True if fingerprint is valid, false if mismatch
 */
function validate_session_fingerprint() {
    // Check if fingerprint exists in session
    if (empty($_SESSION['fingerprint'])) {
        return false;
    }

    // Get current user agent and IP
    $current_user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $current_ip = get_client_ip();

    // Create current fingerprint
    $current_fingerprint = hash('sha256', $current_user_agent . $current_ip);

    // Compare with stored fingerprint
    return hash_equals($_SESSION['fingerprint'], $current_fingerprint);
}

/**
 * Create session fingerprint
 *
 * Creates and stores session fingerprint
 * Uses hash of user agent and IP address
 * Called on login
 *
 * @return void
 */
function create_session_fingerprint() {
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $ip_address = get_client_ip();

    $_SESSION['fingerprint'] = hash('sha256', $user_agent . $ip_address);
}

/**
 * Session Data Management Functions
 */

/**
 * Set session user data
 *
 * Stores user data in session after successful login
 * Sets: $_SESSION['user_id'], $_SESSION['email'], $_SESSION['role'], $_SESSION['first_name']
 * Also sets $_SESSION['logged_in'] = true
 * Regenerates session ID for security
 * Creates session fingerprint
 * Updates last_activity timestamp
 *
 * @param array $user_data Associative array with user data
 * @return void
 */
function set_session_user($user_data) {
    // Set basic user data
    $_SESSION['user_id'] = $user_data['id'] ?? null;
    $_SESSION['email'] = $user_data['email'] ?? '';
    $_SESSION['role'] = $user_data['role'] ?? 'client';
    $_SESSION['first_name'] = $user_data['first_name'] ?? '';
    $_SESSION['last_name'] = $user_data['last_name'] ?? '';

    // Set login status
    $_SESSION['logged_in'] = true;

    // Update activity timestamp
    $_SESSION['last_activity'] = time();

    // Regenerate session ID for security
    regenerate_session_id();

    // Create session fingerprint
    create_session_fingerprint();
}

/**
 * Get session user ID
 *
 * Returns current user ID from session
 * Returns null if not logged in
 *
 * @return int|null User ID or null if not logged in
 */
function get_session_user_id() {
    return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
}

/**
 * Get session user role
 *
 * Returns current user role ('client' or 'admin')
 * Returns null if not logged in
 *
 * @return string|null User role or null if not logged in
 */
function get_session_user_role() {
    return isset($_SESSION['role']) ? $_SESSION['role'] : null;
}

/**
 * Get session user data
 *
 * Returns array of all user data from session
 * Returns null if not logged in
 *
 * @return array|null User data or null if not logged in
 */
function get_session_user_data() {
    if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
        return null;
    }

    return [
        'id' => $_SESSION['user_id'] ?? null,
        'email' => $_SESSION['email'] ?? '',
        'role' => $_SESSION['role'] ?? 'client',
        'first_name' => $_SESSION['first_name'] ?? '',
        'last_name' => $_SESSION['last_name'] ?? '',
        'logged_in' => true
    ];
}

/**
 * Clear session user data
 *
 * Clears user data from session (for logout)
 * Unsets user-related session variables
 * Keeps session active but removes authentication
 *
 * @return void
 */
function clear_session_user() {
    unset($_SESSION['user_id']);
    unset($_SESSION['email']);
    unset($_SESSION['role']);
    unset($_SESSION['first_name']);
    unset($_SESSION['last_name']);
    unset($_SESSION['logged_in']);
    unset($_SESSION['fingerprint']);

    // Update activity timestamp
    $_SESSION['last_activity'] = time();
}

/**
 * Flash Messages Functions
 */

/**
 * Set flash message
 *
 * Stores one-time message in session to display on next page load
 * Types: 'success', 'error', 'warning', 'info'
 * Stored in $_SESSION['flash_messages'] array
 *
 * @param string $message The message to display
 * @param string $type Message type (success, error, warning, info)
 * @return void
 */
function set_flash_message($message, $type = 'info') {
    if (!isset($_SESSION['flash_messages'])) {
        $_SESSION['flash_messages'] = [];
    }

    $_SESSION['flash_messages'][] = [
        'message' => $message,
        'type' => $type,
        'timestamp' => time()
    ];
}

/**
 * Get flash messages
 *
 * Retrieves and clears flash messages from session
 * Returns array of messages: [['message' => '...', 'type' => 'success'], ...]
 * Messages are removed after retrieval (one-time display)
 *
 * @return array Array of flash messages
 */
function get_flash_messages() {
    $messages = $_SESSION['flash_messages'] ?? [];
    unset($_SESSION['flash_messages']);
    return $messages;
}

/**
 * Check if flash messages exist
 *
 * Checks if flash messages exist
 * Returns boolean
 *
 * @return bool True if messages exist, false otherwise
 */
function has_flash_messages() {
    return !empty($_SESSION['flash_messages']);
}

/**
 * Session Debugging Functions (Development Only)
 */

/**
 * Debug session data
 *
 * Dumps session data for debugging (only in development environment)
 * Checks ENVIRONMENT constant
 * Displays session variables in readable format
 *
 * @return void
 */
function debug_session() {
    if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
        echo '<pre>';
        echo "Session Status: " . session_status() . "\n";
        echo "Session ID: " . session_id() . "\n";
        echo "Session Data:\n";
        print_r($_SESSION);
        echo '</pre>';
    }
}

/*
 * Security Notes:
 * - Always call init_session() before accessing session variables
 * - Check session timeout on every page load
 * - Regenerate session ID on login and privilege changes
 * - Use session fingerprinting to detect hijacking (optional)
 * - Store minimal data in session (user_id, role, email only)
 * - Never store sensitive data (passwords, credit cards) in session
 * - Session timeout: 30 minutes for clients, 15 minutes for admin
 * - Session cookies: httpOnly, secure (HTTPS), SameSite=Strict
 */

/*
 * Usage Examples:
 *
 * // Session initialization at top of page:
 * require_once '../includes/session.php';
 * init_session();
 *
 * // Check session timeout and redirect if needed:
 * if (!check_session_timeout()) {
 *     header('Location: /auth/login.php?timeout=1');
 *     exit;
 * }
 *
 * // Update activity after successful check:
 * update_session_activity();
 *
 * // Login flow with session creation:
 * if (verify_password($password, $user['password_hash'])) {
 *     set_session_user($user);
 *     header('Location: /client/dashboard.php');
 *     exit;
 * }
 *
 * // Logout flow with session destruction:
 * destroy_session();
 * header('Location: /public/index.php');
 * exit;
 *
 * // Flash message usage:
 * set_flash_message('Profile updated successfully!', 'success');
 *
 * // Display flash messages:
 * $messages = get_flash_messages();
 * foreach ($messages as $msg) {
 *     echo '<div class="alert alert-' . $msg['type'] . '">' . $msg['message'] . '</div>';
 * }
 *
 * // Check if user is logged in:
 * $user_id = get_session_user_id();
 * if ($user_id) {
 *     echo "Welcome, User ID: $user_id";
 * }
 *
 * // Get user role:
 * $role = get_session_user_role();
 * if ($role === 'admin') {
 *     echo "Admin user detected";
 * }
 */

// Include security.php to get access to get_client_ip() function
require_once __DIR__ . '/security.php';

?>
