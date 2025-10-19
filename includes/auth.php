<?php
/**
 * Authentication Helper Functions
 *
 * Purpose: Authentication helper functions for login state checks, role verification, and access control
 * Dependencies: Requires 'session.php' for session management, 'db.php' for user queries
 * Usage: Include in pages that require authentication or role-based access control
 *
 * @author Lawrence Jackson Lawn Service - Phase 3: Security Foundation
 * @version 1.0
 */

// Prevent direct access
if (!defined('LJ_LAWN_SERVICE')) {
    header('HTTP/1.0 403 Forbidden');
    exit('Direct access to this file is not allowed.');
}

require_once __DIR__ . '/session.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/security.php';

/**
 * Authentication State Check Functions
 */

/**
 * Check if user is logged in
 *
 * Checks if user is currently logged in
 * Verifies $_SESSION['logged_in'] is true and $_SESSION['user_id'] exists
 * Checks session timeout using check_session_timeout()
 * Returns boolean
 *
 * @return bool True if user is logged in, false otherwise
 */
function is_logged_in() {
    // Check if session is initialized
    if (session_status() === PHP_SESSION_NONE) {
        return false;
    }

    // Check if logged in flag is set
    if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
        return false;
    }

    // Check if user ID exists
    if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
        return false;
    }

    // Check session timeout
    if (!check_session_timeout()) {
        return false;
    }

    return true;
}

/**
 * Require user to be logged in
 *
 * Requires user to be logged in, redirects to login page if not
 * Stores current URL in session for redirect after login
 * Calls is_logged_in() internally
 * Dies after redirect (no code executes after this function)
 *
 * @param string $redirect_url URL to redirect to if not logged in
 * @return void Dies with redirect if not logged in
 */
function require_login($redirect_url = '/auth/login.php') {
    // Ensure session is started before accessing $_SESSION
    init_session();

    if (!is_logged_in()) {
        // Store current URL for redirect after login
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];

        // Redirect to login page
        header('Location: ' . $redirect_url);
        exit;
    }
}

/**
 * Require user to be guest (not logged in)
 *
 * Requires user to NOT be logged in (for login/register pages)
 * Redirects to dashboard if already logged in
 *
 * @param string $redirect_url URL to redirect to if already logged in
 * @return void Dies with redirect if already logged in
 */
function require_guest($redirect_url = '/public/index.php') {
    // Ensure session is started before accessing session functions
    init_session();

    if (is_logged_in()) {
        // Redirect to appropriate dashboard based on role
        $role = get_session_user_role();
        if ($role === 'admin') {
            $redirect_url = '/admin/dashboard.php';
        } elseif ($role === 'client') {
            $redirect_url = '/client/dashboard.php';
        }

        header('Location: ' . $redirect_url);
        exit;
    }
}

/**
 * Role-Based Access Control Functions
 */

/**
 * Check if current user is admin
 *
 * Checks if current user has admin role
 * Verifies user is logged in AND role is 'admin'
 * Returns boolean
 *
 * @return bool True if user is admin, false otherwise
 */
function is_admin() {
    return is_logged_in() && get_session_user_role() === 'admin';
}

/**
 * Check if current user is client
 *
 * Checks if current user has client role
 * Verifies user is logged in AND role is 'client'
 * Returns boolean
 *
 * @return bool True if user is client, false otherwise
 */
function is_client() {
    return is_logged_in() && get_session_user_role() === 'client';
}

/**
 * Require user to have specific role
 *
 * First checks if logged in, then checks role
 * Redirects with 403 error if wrong role
 * Parameters: role string ('admin' or 'client'), redirect URL
 *
 * @param string $role Required role ('admin' or 'client')
 * @param string $redirect_url URL to redirect to if role doesn't match
 * @return void Dies with redirect if role doesn't match
 */
function require_role($role, $redirect_url = '/public/index.php') {
    // First check if logged in
    if (!is_logged_in()) {
        require_login();
        return;
    }

    // Check if user has required role
    if (get_session_user_role() !== $role) {
        // Log access denied
        log_access_denied("Wrong role: required '$role', user has '" . get_session_user_role() . "'");

        // Redirect with error message
        $_SESSION['error_message'] = 'Access denied. You do not have permission to access this page.';
        header('Location: ' . $redirect_url);
        exit;
    }
}

/**
 * Require admin role
 *
 * Convenience function for require_role('admin')
 * Redirects to homepage with error message if not admin
 *
 * @return void Dies with redirect if not admin
 */
function require_admin() {
    require_role('admin');
}

/**
 * Check if user has specific permission
 *
 * Checks if user has specific permission (future enhancement)
 * Currently checks role-based permissions
 * Can be extended for granular permissions
 * Returns boolean
 *
 * @param string $permission Permission to check
 * @return bool True if user has permission, false otherwise
 */
function has_permission($permission) {
    if (!is_logged_in()) {
        return false;
    }

    $role = get_session_user_role();

    // Basic role-based permissions
    switch ($permission) {
        case 'manage_appointments':
            return $role === 'admin' || $role === 'client';
        case 'manage_users':
            return $role === 'admin';
        case 'manage_services':
            return $role === 'admin';
        case 'view_reports':
            return $role === 'admin';
        case 'manage_profile':
            return true; // All logged-in users can manage their profile
        default:
            return false;
    }
}

/**
 * User Data Access Functions
 */

/**
 * Get current user ID
 *
 * Returns current logged-in user's ID
 * Returns null if not logged in
 * Wrapper for get_session_user_id()
 *
 * @return int|null User ID or null if not logged in
 */
function get_current_user_id() {
    return get_session_user_id();
}

/**
 * Get current user role
 *
 * Returns current user's role ('client' or 'admin')
 * Returns null if not logged in
 * Wrapper for get_session_user_role()
 *
 * @return string|null User role or null if not logged in
 */
function get_current_user_role() {
    return get_session_user_role();
}

/**
 * Get current user data
 *
 * Fetches complete user data from database for current user
 * Returns associative array with user data
 * Returns null if not logged in
 * Caches result in static variable to avoid multiple DB queries
 *
 * @return array|null User data or null if not logged in
 */
// Shared cache variable at file scope
$cached_user_data = null;

function get_current_user_data() {
    global $cached_user_data;

    if (!is_logged_in()) {
        return null;
    }

    // Return cached result if available
    if ($cached_user_data !== null) {
        return $cached_user_data;
    }

    // Fetch user from database
    $user_id = get_current_user_id();
    $sql = "SELECT id, first_name, last_name, email, role, phone, created_at, updated_at, last_login
            FROM users WHERE id = ? AND status = 'active'";

    $user = fetch_one($sql, [$user_id]);

    if ($user) {
        // Remove sensitive data that shouldn't be exposed
        unset($user['password_hash']);
        $cached_user_data = $user;
    }

    return $cached_user_data;
}

/**
 * Refresh current user data
 *
 * Refreshes user data from database (clears cache)
 * Useful after profile updates
 *
 * @return void
 */
function refresh_current_user_data() {
    global $cached_user_data;
    $cached_user_data = null;
}

/**
 * Authorization Check Functions
 */

/**
 * Check if current user can access data for specified user ID
 *
 * Admins can access all user data
 * Clients can only access their own data
 * Returns boolean
 *
 * @param int $user_id User ID to check access for
 * @return bool True if can access, false otherwise
 */
function can_access_user_data($user_id) {
    if (!is_logged_in()) {
        return false;
    }

    // Admins can access all user data
    if (is_admin()) {
        return true;
    }

    // Clients can only access their own data
    return get_current_user_id() == $user_id;
}

/**
 * Check if current user can modify data for specified user ID
 *
 * Same logic as can_access_user_data() but semantically different
 * Returns boolean
 *
 * @param int $user_id User ID to check modification access for
 * @return bool True if can modify, false otherwise
 */
function can_modify_user_data($user_id) {
    return can_access_user_data($user_id);
}

/**
 * Require current user to own the resource
 *
 * Requires current user to own the resource (or be admin)
 * Dies with error message if not authorized
 *
 * @param int $user_id User ID of the resource owner
 * @param string $error_message Error message to display
 * @return void Dies with error if not authorized
 */
function require_ownership($user_id, $error_message = 'Access denied') {
    if (!can_access_user_data($user_id)) {
        log_access_denied("Ownership check failed for user ID: $user_id");
        header('HTTP/1.0 403 Forbidden');
        die($error_message);
    }
}

/**
 * Login/Logout Helper Functions
 */

/**
 * Log in user
 *
 * Logs in user by setting session data
 * Calls set_session_user() from session.php
 * Updates last_login timestamp in database
 * Logs login event to audit_log table
 * Returns boolean (success/failure)
 *
 * @param array $user_data User data from database
 * @return bool True on success, false on failure
 */
function login_user($user_data) {
    try {
        // Set session data
        set_session_user($user_data);

        // Update last login timestamp
        $sql = "UPDATE users SET last_login = NOW() WHERE id = ?";
        execute_update($sql, [$user_data['id']]);

        // Log login event
        log_auth_event('login', [
            'user_id' => $user_data['id'],
            'email' => $user_data['email'],
            'role' => $user_data['role']
        ]);

        return true;

    } catch (Exception $e) {
        error_log('Login failed: ' . $e->getMessage());
        return false;
    }
}

/**
 * Log out user
 *
 * Logs out user by destroying session
 * Logs logout event to audit_log table
 * Calls destroy_session() from session.php
 * Redirects to specified URL
 *
 * @param string $redirect_url URL to redirect to after logout
 * @return void Dies with redirect
 */
function logout_user($redirect_url = '/public/index.php') {
    // Log logout event if user was logged in
    if (is_logged_in()) {
        log_auth_event('logout', [
            'user_id' => get_current_user_id(),
            'email' => $_SESSION['email'] ?? '',
            'role' => $_SESSION['role'] ?? ''
        ]);
    }

    // Destroy session
    destroy_session();

    // Redirect
    header('Location: ' . $redirect_url);
    exit;
}

/**
 * Get redirect URL after login
 *
 * Returns URL to redirect to after successful login
 * Checks $_SESSION['redirect_after_login'] (set by require_login())
 * Falls back to role-based default (admin → admin dashboard, client → client dashboard)
 * Returns string URL
 *
 * @return string URL to redirect to
 */
function get_redirect_after_login() {
    // Check for stored redirect URL
    if (!empty($_SESSION['redirect_after_login'])) {
        $redirect = $_SESSION['redirect_after_login'];
        unset($_SESSION['redirect_after_login']);
        return $redirect;
    }

    // Fall back to role-based default
    $role = get_current_user_role();
    if ($role === 'admin') {
        return '/admin/dashboard.php';
    } elseif ($role === 'client') {
        return '/client/dashboard.php';
    }

    // Default fallback
    return '/public/index.php';
}

/**
 * Set redirect URL after login
 *
 * Sets URL to redirect to after login
 * Stores in $_SESSION['redirect_after_login']
 *
 * @param string $url URL to redirect to after login
 * @return void
 */
function set_redirect_after_login($url) {
    $_SESSION['redirect_after_login'] = $url;
}

/**
 * Password Management Functions
 */

/**
 * Verify password against hash
 *
 * Verifies password against bcrypt hash
 * Uses password_verify($password, $hash)
 * Returns boolean
 *
 * @param string $password Plain text password
 * @param string $hash Bcrypt hash
 * @return bool True if password matches, false otherwise
 */
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Hash password using bcrypt
 *
 * Hashes password using bcrypt
 * Uses password_hash($password, PASSWORD_BCRYPT, ['cost' => 12])
 * Cost factor 12 from SECURITY.md (aim for ~250ms)
 * Returns hashed string
 *
 * @param string $password Plain text password
 * @return string Bcrypt hash
 */
function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Check if password hash needs rehashing
 *
 * Checks if password hash needs to be updated (algorithm or cost changed)
 * Uses password_needs_rehash($hash, PASSWORD_BCRYPT, ['cost' => 12])
 * Returns boolean
 *
 * @param string $hash Existing password hash
 * @return bool True if needs rehash, false otherwise
 */
function needs_password_rehash($hash) {
    return password_needs_rehash($hash, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Audit Logging Functions
 */

/**
 * Log authentication event
 *
 * Logs authentication event to audit_log table
 * Actions: 'login', 'logout', 'login_failed', 'password_changed', 'role_changed'
 * Includes: user_id, IP address, user agent, timestamp, details (JSON)
 * Uses execute_insert() from db.php
 *
 * @param string $action Action type
 * @param array $details Additional details (optional)
 * @return void
 */
function log_auth_event($action, $details = []) {
    try {
        $sql = "INSERT INTO audit_log (event_type, user_id, ip_address, user_agent, details, created_at)
                VALUES (?, ?, ?, ?, ?, NOW())";

        $params = [
            $action,
            $details['user_id'] ?? null,
            get_client_ip(),
            $_SERVER['HTTP_USER_AGENT'] ?? '',
            json_encode($details)
        ];

        execute_insert($sql, $params);

    } catch (Exception $e) {
        error_log('Failed to log auth event: ' . $e->getMessage());
    }
}

/**
 * Log access denied event
 *
 * Logs access denied events (wrong role, not logged in, etc.)
 * Includes reason and attempted URL
 *
 * @param string $reason Reason for access denied
 * @return void
 */
function log_access_denied($reason) {
    try {
        $sql = "INSERT INTO audit_log (event_type, user_id, ip_address, user_agent, details, created_at)
                VALUES (?, ?, ?, ?, ?, NOW())";

        $params = [
            'access_denied',
            get_current_user_id(),
            get_client_ip(),
            $_SERVER['HTTP_USER_AGENT'] ?? '',
            json_encode([
                'reason' => $reason,
                'requested_url' => $_SERVER['REQUEST_URI'] ?? '',
                'request_method' => $_SERVER['REQUEST_METHOD'] ?? ''
            ])
        ];

        execute_insert($sql, $params);

    } catch (Exception $e) {
        error_log('Failed to log access denied: ' . $e->getMessage());
    }
}

/*
 * Security Notes:
 * - Always check authentication before authorization (logged in before checking role)
 * - Use require_login() and require_admin() at top of protected pages
 * - Never trust client-side authentication (always verify server-side)
 * - Log all authentication events for security monitoring
 * - Use can_access_user_data() before displaying user-specific data
 * - Admins can access all data, clients only their own
 * - Session timeout is enforced by is_logged_in() check
 * - Password hashing uses bcrypt with cost factor 12
 */

/*
 * Usage Examples:
 *
 * // Protected page requiring login:
 * require_once '../includes/auth.php';
 * require_login();
 *
 * // Admin-only page:
 * require_admin();
 *
 * // Client portal page with ownership verification:
 * $appointment = fetch_one("SELECT * FROM appointments WHERE id = ?", [$appointment_id]);
 * require_ownership($appointment['user_id']);
 *
 * // Login flow:
 * if (verify_password($password, $user['password_hash'])) {
 *     login_user($user);
 *     header('Location: ' . get_redirect_after_login());
 *     exit;
 * } else {
 *     log_auth_event('login_failed', ['email' => $email]);
 *     $error = 'Invalid email or password';
 * }
 *
 * // Logout flow:
 * logout_user();
 *
 * // Check permissions:
 * if (has_permission('manage_appointments')) {
 *     // Show appointment management interface
 * }
 *
 * // Authorization check before displaying user data:
 * if (can_access_user_data($profile_user_id)) {
 *     $user = fetch_one("SELECT * FROM users WHERE id = ?", [$profile_user_id]);
 *     // Display user data
 * } else {
 *     die('Access denied');
 * }
 *
 * // Password update:
 * if (needs_password_rehash($user['password_hash'])) {
 *     $new_hash = hash_password($new_password);
 *     execute_update("UPDATE users SET password_hash = ? WHERE id = ?", [$new_hash, $user['id']]);
 * }
 */

?>
