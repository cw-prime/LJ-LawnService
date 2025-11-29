<?php
/**
 * Security Utility Functions
 *
 * Purpose: Core security functions for CSRF protection, input validation, sanitization, and rate limiting
 * Dependencies: Requires 'config.php' for constants, 'db.php' for rate limiting storage
 * Usage: Include at top of pages that need security functions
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
require_once __DIR__ . '/db.php';

/**
 * CSRF Token Functions
 */

/**
 * Generate CSRF token
 *
 * Generates 64-character hex token using bin2hex(random_bytes(32))
 * Stores token in $_SESSION['csrf_token']
 * Returns the generated token
 * Called once per session (check if token already exists before generating)
 *
 * @return string The generated CSRF token
 */
function generate_csrf_token() {
    // Ensure session is active before accessing $_SESSION
    if (session_status() === PHP_SESSION_NONE) {
        // Check if init_session function exists (session.php loaded)
        if (function_exists('init_session')) {
            init_session();
        } else {
            // Fallback: start session with minimal secure settings
            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_strict_mode', 1);
            ini_set('session.use_only_cookies', 1);
            
            // Set secure cookie in production/HTTPS
            $secure_cookie = (defined('ENVIRONMENT') && ENVIRONMENT === 'production') ||
                             (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on');
            ini_set('session.cookie_secure', $secure_cookie ? 1 : 0);
            
            // Set SameSite to Strict for better CSRF protection
            ini_set('session.cookie_samesite', 'Strict');
            
            session_start();
        }
    }
    
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Get CSRF token
 *
 * Returns existing CSRF token from session
 * Generates new token if none exists
 *
 * @return string The CSRF token
 */
function get_csrf_token() {
    // Ensure session is active before accessing $_SESSION
    if (session_status() === PHP_SESSION_NONE) {
        // Check if init_session function exists (session.php loaded)
        if (function_exists('init_session')) {
            init_session();
        } else {
            // Fallback: start session with minimal secure settings
            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_strict_mode', 1);
            ini_set('session.use_only_cookies', 1);
            
            // Set secure cookie in production/HTTPS
            $secure_cookie = (defined('ENVIRONMENT') && ENVIRONMENT === 'production') ||
                             (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on');
            ini_set('session.cookie_secure', $secure_cookie ? 1 : 0);
            
            // Set SameSite to Strict for better CSRF protection
            ini_set('session.cookie_samesite', 'Strict');
            
            session_start();
        }
    }
    
    if (empty($_SESSION['csrf_token'])) {
        generate_csrf_token();
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 *
 * Compares submitted token with session token using hash_equals() for timing-attack safety
 * Returns boolean (true if valid, false if invalid)
 * Logs failed CSRF attempts to error_log
 *
 * @param string $token The submitted CSRF token
 * @return bool True if token is valid, false otherwise
 */
function verify_csrf_token($token) {
    // Ensure session is active before accessing $_SESSION
    if (session_status() === PHP_SESSION_NONE) {
        // Check if init_session function exists (session.php loaded)
        if (function_exists('init_session')) {
            init_session();
        } else {
            // Fallback: start session with minimal secure settings
            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_strict_mode', 1);
            ini_set('session.use_only_cookies', 1);
            
            // Set secure cookie in production/HTTPS
            $secure_cookie = (defined('ENVIRONMENT') && ENVIRONMENT === 'production') ||
                             (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on');
            ini_set('session.cookie_secure', $secure_cookie ? 1 : 0);
            
            // Set SameSite to Strict for better CSRF protection
            ini_set('session.cookie_samesite', 'Strict');
            
            session_start();
        }
    }
    
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        error_log('CSRF token missing - Session: ' . (empty($_SESSION['csrf_token']) ? 'empty' : 'present') .
                  ', Submitted: ' . (empty($token) ? 'empty' : 'present'));
        return false;
    }

    $result = hash_equals($_SESSION['csrf_token'], $token);

    if (!$result) {
        error_log('CSRF token mismatch from IP: ' . get_client_ip());
    }

    return $result;
}

/**
 * Require CSRF token
 *
 * Convenience function that verifies token and dies with error if invalid
 * Checks POST, GET, or custom parameter
 *
 * @param string $method Where to look for token ('post', 'get', or 'request')
 * @param string $field_name Name of the field containing the token
 * @return void Dies if token is invalid
 */
function require_csrf_token($method = 'post', $field_name = 'csrf_token') {
    $token = null;

    switch (strtolower($method)) {
        case 'post':
            $token = $_POST[$field_name] ?? null;
            break;
        case 'get':
            $token = $_GET[$field_name] ?? null;
            break;
        case 'request':
        default:
            $token = $_REQUEST[$field_name] ?? null;
            break;
    }

    if (!verify_csrf_token($token)) {
        header('HTTP/1.0 403 Forbidden');
        die('Invalid CSRF token. Please refresh the page and try again.');
    }
}

/**
 * Input Validation Functions
 */

/**
 * Validate email address
 *
 * Uses filter_var($email, FILTER_VALIDATE_EMAIL)
 * Returns boolean
 *
 * @param string $email The email address to validate
 * @return bool True if email is valid, false otherwise
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate US phone number
 *
 * Validates US phone format (accepts various formats: (314) 258-3229, 314-258-3229, 3142583229)
 * Uses regex pattern for validation
 * Returns boolean
 *
 * @param string $phone The phone number to validate
 * @return bool True if phone is valid, false otherwise
 */
function validate_phone($phone) {
    // Remove all non-digit characters first
    $digits = preg_replace('/[^0-9]/', '', $phone);

    // Check if it's 10 or 11 digits (11 digits includes country code 1)
    return (strlen($digits) === 10 || (strlen($digits) === 11 && $digits[0] === '1'));
}

/**
 * Validate date string
 *
 * Validates date string matches format and is valid date
 * Uses DateTime::createFromFormat() for validation
 * Returns boolean
 *
 * @param string $date The date string to validate
 * @param string $format The expected date format (default: 'Y-m-d')
 * @return bool True if date is valid, false otherwise
 */
function validate_date($date, $format = 'Y-m-d') {
    $dateTime = DateTime::createFromFormat($format, $date);
    return $dateTime && $dateTime->format($format) === $date;
}

/**
 * Validate time string
 *
 * Validates time string matches format
 * Returns boolean
 *
 * @param string $time The time string to validate
 * @param string $format The expected time format (default: 'H:i:s')
 * @return bool True if time is valid, false otherwise
 */
function validate_time($time, $format = 'H:i:s') {
    $dateTime = DateTime::createFromFormat($format, $time);
    return $dateTime && $dateTime->format($format) === $time;
}

/**
 * Validate enum value
 *
 * Checks if value is in array of allowed values
 * Uses in_array() with strict comparison
 * Returns boolean
 *
 * @param string $value The value to validate
 * @param array $allowed_values Array of allowed values
 * @return bool True if value is in allowed list, false otherwise
 */
function validate_enum($value, $allowed_values) {
    if (is_string($value)) {
        $value = trim($value);
    }

    if (in_array($value, $allowed_values, true)) {
        return $value;
    }

    return false;
}

/**
 * Validate string length
 *
 * Validates string length is within range
 * Returns boolean
 *
 * @param string $string The string to validate
 * @param int $min Minimum length
 * @param int|null $max Maximum length (null for no max)
 * @return bool True if length is within range, false otherwise
 */
function validate_length($string, $min, $max = null) {
    $length = strlen($string);

    if ($length < $min) {
        return false;
    }

    if ($max !== null && $length > $max) {
        return false;
    }

    return true;
}

/**
 * Validate required field
 *
 * Checks if value is not empty (handles strings, arrays, null)
 * Returns boolean
 *
 * @param mixed $value The value to validate
 * @return bool True if value is not empty, false otherwise
 */
function validate_required($value) {
    if (is_null($value)) {
        return false;
    }

    if (is_string($value)) {
        return trim($value) !== '';
    }

    if (is_array($value)) {
        return !empty($value);
    }

    return true;
}

/**
 * Input Sanitization Functions
 */

/**
 * Sanitize string for HTML output
 *
 * Uses htmlspecialchars($string, ENT_QUOTES, 'UTF-8') to escape HTML entities
 * Returns sanitized string safe for HTML output
 *
 * @param string $string The string to sanitize
 * @return string The sanitized string
 */
function sanitize_string($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Sanitize email address
 *
 * Uses filter_var($email, FILTER_SANITIZE_EMAIL)
 * Removes illegal characters from email
 * Returns sanitized email
 *
 * @param string $email The email to sanitize
 * @return string The sanitized email
 */
function sanitize_email($email) {
    return filter_var($email, FILTER_SANITIZE_EMAIL);
}

/**
 * Sanitize phone number
 *
 * Strips all non-digit characters
 * Returns digits only (e.g., "3142583229")
 *
 * @param string $phone The phone number to sanitize
 * @return string The sanitized phone number (digits only)
 */
function sanitize_phone($phone) {
    return preg_replace('/[^0-9]/', '', $phone);
}

/**
 * Sanitize integer value
 *
 * Converts to integer, returns 0 if invalid
 * Uses filter_var($value, FILTER_SANITIZE_NUMBER_INT) then (int) cast
 *
 * @param mixed $value The value to sanitize
 * @return int The sanitized integer
 */
function sanitize_int($value) {
    $filtered = filter_var($value, FILTER_SANITIZE_NUMBER_INT);
    return (int) $filtered;
}

/**
 * Sanitize float value
 *
 * Converts to float, returns 0.0 if invalid
 * Uses filter_var($value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION)
 *
 * @param mixed $value The value to sanitize
 * @return float The sanitized float
 */
function sanitize_float($value) {
    $filtered = filter_var($value, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    return (float) $filtered;
}

/**
 * Sanitize URL
 *
 * Uses filter_var($url, FILTER_SANITIZE_URL)
 * Returns sanitized URL
 *
 * @param string $url The URL to sanitize
 * @return string The sanitized URL
 */
function sanitize_url($url) {
    return filter_var($url, FILTER_SANITIZE_URL);
}

/**
 * Rate Limiting Functions
 */

/**
 * Check rate limit
 *
 * Checks if identifier (IP address, email, user ID) has exceeded rate limit
 * Parameters: identifier string, max attempts (e.g., 5), time window in seconds (e.g., 900 for 15 minutes)
 * Stores attempts in database table rate_limits (identifier, attempt_count, first_attempt_time, last_attempt_time)
 * Returns boolean (true if under limit, false if exceeded)
 * Cleans up old entries (older than time window)
 *
 * @param string $identifier Unique identifier for rate limiting (IP, email, etc.)
 * @param int $max_attempts Maximum allowed attempts
 * @param int $time_window Time window in seconds
 * @return bool True if under limit, false if exceeded
 */
function check_rate_limit($identifier, $max_attempts, $time_window) {
    try {
        // Clean up old entries first - compute cutoff timestamp in PHP for MySQL compatibility
        $cutoff = (new DateTime())->modify("-{$time_window} seconds")->format('Y-m-d H:i:s');
        $cleanup_sql = "DELETE FROM rate_limits WHERE last_attempt_time < ?";
        execute_query($cleanup_sql, [$cutoff]);

        // Get current rate limit info
        $sql = "SELECT attempt_count, first_attempt_time, last_attempt_time FROM rate_limits WHERE identifier = ?";
        $rate_info = fetch_one($sql, [$identifier]);

        if (!$rate_info) {
            // No previous attempts, under limit
            return true;
        }

        // Check if time window has expired
        $last_attempt = new DateTime($rate_info['last_attempt_time']);
        $now = new DateTime();
        $seconds_since_last = $now->getTimestamp() - $last_attempt->getTimestamp();

        if ($seconds_since_last > $time_window) {
            // Time window expired, under limit
            return true;
        }

        // Check if under max attempts
        return $rate_info['attempt_count'] < $max_attempts;

    } catch (Exception $e) {
        // Log error but allow request to proceed (fail open)
        error_log('Rate limit check failed: ' . $e->getMessage());
        return true;
    }
}

/**
 * Record rate limit attempt
 *
 * Records an attempt for rate limiting
 * Increments attempt count or creates new record
 * Called after failed login, form submission, etc.
 *
 * @param string $identifier Unique identifier for rate limiting
 * @return void
 */
function record_rate_limit_attempt($identifier) {
    try {
        // Check if record exists
        $sql = "SELECT id, attempt_count FROM rate_limits WHERE identifier = ?";
        $existing = fetch_one($sql, [$identifier]);

        if ($existing) {
            // Update existing record
            $update_sql = "UPDATE rate_limits SET attempt_count = attempt_count + 1, last_attempt_time = NOW() WHERE id = ?";
            execute_update($update_sql, [$existing['id']]);
        } else {
            // Create new record
            $insert_sql = "INSERT INTO rate_limits (identifier, attempt_count, first_attempt_time, last_attempt_time) VALUES (?, 1, NOW(), NOW())";
            execute_insert($insert_sql, [$identifier]);
        }

    } catch (Exception $e) {
        // Log error but don't fail the request
        error_log('Rate limit record failed: ' . $e->getMessage());
    }
}

/**
 * Reset rate limit
 *
 * Resets rate limit counter for identifier
 * Called after successful login or action
 *
 * @param string $identifier Unique identifier for rate limiting
 * @return void
 */
function reset_rate_limit($identifier) {
    try {
        $sql = "DELETE FROM rate_limits WHERE identifier = ?";
        execute_update($sql, [$identifier]);
    } catch (Exception $e) {
        // Log error but don't fail the request
        error_log('Rate limit reset failed: ' . $e->getMessage());
    }
}

/**
 * Get rate limit info
 *
 * Returns array with attempt count and time until reset
 * Useful for displaying "Try again in X minutes" messages
 * Returns: ['attempts' => 3, 'time_remaining' => 600]
 *
 * @param string $identifier Unique identifier for rate limiting
 * @param int $time_window Time window in seconds
 * @return array Rate limit information
 */
function get_rate_limit_info($identifier, $time_window = 900) {
    try {
        $sql = "SELECT attempt_count, last_attempt_time FROM rate_limits WHERE identifier = ?";
        $rate_info = fetch_one($sql, [$identifier]);

        if (!$rate_info) {
            return ['attempts' => 0, 'time_remaining' => 0];
        }

        $last_attempt = new DateTime($rate_info['last_attempt_time']);
        $now = new DateTime();
        $seconds_since_last = $now->getTimestamp() - $last_attempt->getTimestamp();
        $time_remaining = max(0, $time_window - $seconds_since_last);

        return [
            'attempts' => $rate_info['attempt_count'],
            'time_remaining' => $time_remaining
        ];

    } catch (Exception $e) {
        error_log('Get rate limit info failed: ' . $e->getMessage());
        return ['attempts' => 0, 'time_remaining' => 0];
    }
}

/**
 * Helper Functions
 */

/**
 * Get client IP address
 *
 * Returns client IP address, checking for proxies
 * Checks HTTP_X_FORWARDED_FOR, HTTP_CLIENT_IP, REMOTE_ADDR in order
 * Validates IP format
 * Returns string IP address
 *
 * @return string Client IP address
 */
function get_client_ip() {
    $ip_keys = ['HTTP_X_FORWARDED_FOR', 'HTTP_CLIENT_IP', 'REMOTE_ADDR'];

    foreach ($ip_keys as $key) {
        if (array_key_exists($key, $_SERVER) === true) {
            foreach (explode(',', $_SERVER[$key]) as $ip) {
                $ip = trim($ip);

                // Validate IP format
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                    return $ip;
                }
            }
        }
    }

    return isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'unknown';
}

/**
 * Generate random token
 *
 * Generates cryptographically secure random token
 * Uses random_bytes() and bin2hex()
 * Returns hex string of specified length (in bytes, so 32 bytes = 64 hex characters)
 *
 * @param int $length Number of bytes (not characters)
 * @return string Random hex token
 */
function generate_random_token($length = 32) {
    return bin2hex(random_bytes($length));
}

/**
 * Hash token for secure storage
 *
 * Hashes token for secure storage (e.g., password reset tokens)
 * Uses hash('sha256', $token)
 * Returns hashed string
 *
 * @param string $token The token to hash
 * @return string Hashed token
 */
function hash_token($token) {
    return hash('sha256', $token);
}

/*
 * Database Schema for Rate Limiting:
 *
 * CREATE TABLE IF NOT EXISTS rate_limits (
 *     id INT AUTO_INCREMENT PRIMARY KEY,
 *     identifier VARCHAR(255) NOT NULL,
 *     attempt_count INT DEFAULT 1,
 *     first_attempt_time DATETIME NOT NULL,
 *     last_attempt_time DATETIME NOT NULL,
 *     INDEX (identifier),
 *     INDEX (last_attempt_time)
 * ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
 */

/*
 * Usage Examples:
 *
 * // CSRF Protection in Form:
 * <form method="post">
 *     <input type="hidden" name="csrf_token" value="<?= get_csrf_token() ?>">
 *     <!-- other form fields -->
 *     <button type="submit">Submit</button>
 * </form>
 *
 * // CSRF Verification:
 * if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 *     require_csrf_token();
 *     // Process form
 * }
 *
 * // Input Validation:
 * $errors = [];
 * if (!validate_required($_POST['name'])) {
 *     $errors[] = 'Name is required';
 * }
 * if (!validate_email($_POST['email'])) {
 *     $errors[] = 'Invalid email format';
 * }
 * if (!validate_phone($_POST['phone'])) {
 *     $errors[] = 'Invalid phone number';
 * }
 *
 * // Rate Limiting for Login:
 * $email = $_POST['email'];
 * if (!check_rate_limit('login_' . $email, 5, 900)) {
 *     die('Too many login attempts. Try again in 15 minutes.');
 * }
 *
 * // Record Failed Attempt:
 * record_rate_limit_attempt('login_' . $email);
 *
 * // Reset on Success:
 * reset_rate_limit('login_' . $email);
 *
 * // Sanitization for Output:
 * echo sanitize_string($user_input);
 *
 * // Sanitization for Storage:
 * $clean_email = sanitize_email($_POST['email']);
 * $clean_phone = sanitize_phone($_POST['phone']);
 */

?>
