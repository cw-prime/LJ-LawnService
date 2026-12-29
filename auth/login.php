<?php
/**
 * User Login Page
 *
 * Purpose: Authenticate users with email and password
 * Features: CSRF protection, rate limiting, secure session management
 * Dependencies: includes/auth.php, includes/security.php, includes/session.php, includes/db.php
 *
 * @author Lawrence Jackson Lawn Service - Phase 5: Authentication System
 * @version 1.0
 */

// Define security constant
define('LJ_LAWN_SERVICE', true);

// Include required files
require_once __DIR__ . '/../includes/headers.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

// Initialize session
init_session();

// Redirect if already logged in
require_guest();

// Initialize variables
$errors = [];
$success_message = '';
$email = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Validation
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security token invalid. Please refresh the page and try again.';
    } else {
        // Input Validation
        $email = sanitize_email($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!validate_required($email)) {
            $errors[] = 'Email is required.';
        } elseif (!validate_email($email)) {
            $errors[] = 'Please enter a valid email address.';
        }

        if (!validate_required($password)) {
            $errors[] = 'Password is required.';
        }

        // If no validation errors, proceed with authentication
        if (empty($errors)) {
            // Rate Limiting Check
            $rate_limit_identifier = 'login_' . $email;
            if (!check_rate_limit($rate_limit_identifier, 5, 900)) { // 5 attempts per 15 minutes
                $rate_info = get_rate_limit_info($rate_limit_identifier, 900);
                $minutes_remaining = ceil($rate_info['time_remaining'] / 60);
                $errors[] = "Too many login attempts. Try again in {$minutes_remaining} minutes.";
            } else {
                // User Lookup
                $user = fetch_one("SELECT * FROM users WHERE email = ? AND status = 'active'", [$email]);

                if ($user) {
                    // Password Verification
                    if (verify_password($password, $user['password_hash'])) {
                        // Login successful
                        if (login_user($user)) {
                            // Reset rate limit on successful login
                            reset_rate_limit($rate_limit_identifier);

                            // Redirect to appropriate dashboard
                            $redirect_url = get_redirect_after_login();
                            header('Location: ' . $redirect_url);
                            exit;
                        } else {
                            $errors[] = 'Login failed. Please try again.';
                        }
                    } else {
                        // Password incorrect
                        record_rate_limit_attempt($rate_limit_identifier);
                        log_auth_event('login_failed', ['email' => $email]);
                        $errors[] = 'Invalid email or password.';
                    }
                } else {
                    // User not found
                    record_rate_limit_attempt($rate_limit_identifier);
                    log_auth_event('login_failed', ['email' => $email]);
                    $errors[] = 'Invalid email or password.';
                }
            }
        }
    }
}

// Get flash messages
$flash_messages = get_flash_messages();

// The subdirectory preview sets its own page identifier before loading this controller.
if (!defined('LJ_REDESIGN')) {
    define('LJ_PRIMARY_ROUTE', true);
    define('LJ_REDESIGN', 'login');
}
require __DIR__ . '/../includes/redesign/page.php';
