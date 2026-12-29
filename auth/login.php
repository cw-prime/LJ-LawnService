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
if (defined('LJ_REDESIGN')) {
    require __DIR__ . '/../includes/redesign/page.php';
    return;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php
    include __DIR__ . '/../includes/partials/meta-tags.php';
    render_meta_tags('Login', 'Login to your Lawrence Jackson Lawn Service account');
    ?>
    <link rel="stylesheet" href="<?php echo get_asset_path('/assets/css/main', 'css'); ?>">
    <link rel="stylesheet" href="<?php echo get_asset_path('/assets/css/auth', 'css'); ?>">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/redesign/portal.css?v=arch">
</head>
<body>
    <!-- Header -->
    <?php include __DIR__ . '/../includes/partials/header.php'; ?>

    <!-- Flash Messages -->
    <?php include __DIR__ . '/../includes/partials/flash-messages.php'; ?>

    <!-- Main Content -->
    <main id="main-content" class="auth-page">
        <div class="auth-container">
            <div class="auth-header">
                <h1>Client Login</h1>
                <p class="auth-subtitle">Sign in to access your account</p>
            </div>

            <!-- Display Errors -->
            <?php if (!empty($errors)): ?>
                <div class="auth-alert auth-alert-error">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo sanitize_string($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Display Flash Messages -->
            <?php if (!empty($flash_messages)): ?>
                <?php foreach ($flash_messages as $message): ?>
                    <div class="auth-alert auth-alert-<?php echo $message['type']; ?>">
                        <p><?php echo sanitize_string($message['message']); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="post" action="" class="auth-form">
                <!-- CSRF Token -->
                <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">

                <!-- Email Field -->
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-input"
                        required
                        autocomplete="email"
                        value="<?php echo sanitize_string($email); ?>"
                        autofocus
                    >
                </div>

                <!-- Password Field -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-input"
                        required
                        autocomplete="current-password"
                    >
                </div>

                <!-- Remember Me (Optional) -->
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember_me" class="checkbox-input">
                        <span class="checkbox-text">Remember me for 30 days</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary btn-submit">
                    Login
                </button>
            </form>

            <!-- Auth Links -->
            <div class="auth-links">
                <a href="<?php echo BASE_URL; ?>/auth/forgot-password" class="auth-link">Forgot your password?</a>
                <div class="auth-divider">
                    <span>or</span>
                </div>
                <a href="<?php echo BASE_URL; ?>/auth/register" class="auth-link">Don't have an account? Register</a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <?php include __DIR__ . '/../includes/partials/footer.php'; ?>

    <!-- Scripts -->
    <script src="<?php echo BASE_URL; ?>/assets/js/main.js" defer></script>
</body>
</html>
