<?php
/**
 * Forgot Password Page
 *
 * Purpose: Allow users to request a password reset link via email
 * Features: CSRF protection, rate limiting, secure token generation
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

// Redirect if already logged in (optional - can allow logged-in users to reset)
require_guest();

// Initialize variables
$errors = [];
$success_message = '';
$email = '';
$form_submitted = false;

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_submitted = true;

    // CSRF Validation
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security token invalid. Please refresh the page and try again.';
    } else {
        // Input Validation
        $email = sanitize_email($_POST['email'] ?? '');

        if (!validate_required($email)) {
            $errors[] = 'Email is required.';
        } elseif (!validate_email($email)) {
            $errors[] = 'Please enter a valid email address.';
        }

        // If no validation errors, proceed with password reset request
        if (empty($errors)) {
            // Rate Limiting Check
            $rate_limit_identifier = 'password_reset_' . $email;
            if (!check_rate_limit($rate_limit_identifier, 3, 3600)) { // 3 requests per email per hour
                $errors[] = 'Too many password reset requests. Please try again later.';
            } else {
                // User Lookup
                $user = fetch_one("SELECT id, email, first_name FROM users WHERE email = ? AND status = 'active'", [$email]);

                // Token Generation (if user exists)
                if ($user) {
                    // Generate secure token
                    $token = generate_random_token(32); // 64-character hex string
                    $expires_at = date('Y-m-d H:i:s', strtotime('+1 hour')); // 1 hour from now

                    try {
                        // Insert token into password_resets table
                        execute_insert(
                            "INSERT INTO password_resets (user_id, token, expires_at, used) VALUES (?, ?, ?, FALSE)",
                            [$user['id'], $token, $expires_at]
                        );

                        // Build reset URL
                        $reset_url = BASE_URL . '/auth/reset-password.php?token=' . $token;

                        // Email content (Phase 5: Log to error_log for testing)
                        $email_subject = "Password Reset Request - Lawrence Jackson Lawn Service";
                        $email_body = "Hello {$user['first_name']},\n\n";
                        $email_body .= "You requested a password reset for your Lawrence Jackson Lawn Service account.\n\n";
                        $email_body .= "Click the link below to reset your password:\n";
                        $email_body .= $reset_url . "\n\n";
                        $email_body .= "This link will expire in 1 hour for security reasons.\n\n";
                        $email_body .= "If you did not request this password reset, you can safely ignore this email.\n\n";
                        $email_body .= "Thank you,\n";
                        $email_body .= "Lawrence Jackson Lawn Service\n";
                        $email_body .= BUSINESS_PHONE . "\n";

                        // Log email content for Phase 5 testing
                        error_log("PASSWORD RESET EMAIL (Phase 5 - not sent):\n");
                        error_log("To: {$user['email']}\n");
                        error_log("Subject: {$email_subject}\n");
                        error_log("Body:\n{$email_body}\n");
                        error_log("Reset URL: {$reset_url}\n");

                        // In Phase 9, this will send the actual email using PHPMailer

                    } catch (Exception $e) {
                        error_log('Password reset token creation error: ' . $e->getMessage());
                        // Continue with generic success message even if token creation fails
                    }
                }

                // Record attempt (regardless of whether user exists)
                record_rate_limit_attempt($rate_limit_identifier);

                // Log password reset request event
                log_auth_event('password_reset_requested', ['email' => $email]);

                // Set generic success message (always show this, even if email doesn't exist)
                $success_message = 'If an account exists with that email, you will receive a password reset link shortly.';
            }
        }
    }
}

// Get flash messages
$flash_messages = get_flash_messages();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php
    include __DIR__ . '/../includes/partials/meta-tags.php';
    render_meta_tags('Forgot Password', 'Reset your password');
    ?>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/auth.css">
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
                <h1>Forgot Your Password?</h1>
                <p class="auth-subtitle">Enter your email address and we'll send you a link to reset your password.</p>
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

            <!-- Display Success Message -->
            <?php if (!empty($success_message)): ?>
                <div class="auth-alert auth-alert-success">
                    <p><?php echo sanitize_string($success_message); ?></p>
                    <p class="auth-help-text">Didn't receive the email? Check your spam folder or try again in 1 hour.</p>
                </div>

                <!-- Show email address for confirmation -->
                <?php if (!empty($email)): ?>
                    <div class="auth-info">
                        <p>Email sent to: <strong><?php echo sanitize_string($email); ?></strong></p>
                    </div>
                <?php endif; ?>

                <!-- Back to Login Link -->
                <div class="auth-links">
                    <a href="login.php" class="auth-link">Return to Login</a>
                </div>
            <?php else: ?>
                <!-- Forgot Password Form -->
                <form method="post" action="forgot-password.php" class="auth-form">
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

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary btn-submit">
                        Send Reset Link
                    </button>
                </form>

                <!-- Auth Links -->
                <div class="auth-links">
                    <div class="auth-divider">
                        <span>or</span>
                    </div>
                    <a href="login.php" class="auth-link">Remember your password? Login</a>
                    <a href="register.php" class="auth-link">Need an account? Register</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <?php include __DIR__ . '/../includes/partials/footer.php'; ?>

    <!-- Scripts -->
    <script src="<?php echo BASE_URL; ?>/assets/js/main.js" defer></script>
</body>
</html>
