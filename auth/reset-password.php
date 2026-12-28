<?php
/**
 * Reset Password Page
 *
 * Purpose: Allow users to set a new password using a secure token
 * Features: Token validation, password hashing, single-use tokens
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
$token_valid = false;
$reset_data = null;
$form_data = [
    'password' => '',
    'password_confirm' => ''
];

// Token Validation (on page load)
$token = sanitize_string($_GET['token'] ?? '');

if (empty($token)) {
    $errors[] = 'Reset token is missing. Please request a new password reset link.';
} else {
    // Validate token
    $reset_data = fetch_one(
        "SELECT pr.id, pr.user_id, pr.token, pr.expires_at, u.email, u.first_name
         FROM password_resets pr
         JOIN users u ON pr.user_id = u.id
         WHERE pr.token = ? AND pr.used = FALSE AND pr.expires_at > NOW()",
        [$token]
    );

    if (!$reset_data) {
        $errors[] = 'Invalid or expired reset link. Please request a new one.';
    } else {
        $token_valid = true;
        // Store token and user_id in session for form submission
        $_SESSION['reset_token'] = $token;
        $_SESSION['reset_user_id'] = $reset_data['user_id'];
    }
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $token_valid) {
    // CSRF Validation
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security token invalid. Please refresh the page and try again.';
    } else {
        // Session Token Check
        if (empty($_SESSION['reset_token']) || empty($_SESSION['reset_user_id'])) {
            $errors[] = 'Session expired. Please request a new password reset link.';
        } else {
            // Store form data
            $form_data = [
                'password' => $_POST['password'] ?? '',
                'password_confirm' => $_POST['password_confirm'] ?? ''
            ];

            // Input Validation
            if (!validate_required($form_data['password'])) {
                $errors[] = 'Password is required.';
            } elseif (!validate_length($form_data['password'], 8, 100)) {
                $errors[] = 'Password must be at least 8 characters long.';
            }

            if (!validate_required($form_data['password_confirm'])) {
                $errors[] = 'Please confirm your password.';
            } elseif ($form_data['password'] !== $form_data['password_confirm']) {
                $errors[] = 'Passwords do not match.';
            }

            // If no validation errors, proceed with password reset
            if (empty($errors)) {
                // Re-validate token from session
                $session_token = $_SESSION['reset_token'];
                $user_id = $_SESSION['reset_user_id'];

                $token_check = fetch_one(
                    "SELECT id FROM password_resets
                     WHERE token = ? AND user_id = ? AND used = FALSE AND expires_at > NOW()",
                    [$session_token, $user_id]
                );

                if (!$token_check) {
                    $errors[] = 'Reset token expired or already used. Please request a new one.';
                } else {
                    try {
                        // Hash new password
                        $password_hash = hash_password($form_data['password']);

                        // Update user password
                        execute_update(
                            "UPDATE users SET password_hash = ?, updated_at = NOW() WHERE id = ?",
                            [$password_hash, $user_id]
                        );

                        // Mark token as used
                        execute_update(
                            "UPDATE password_resets SET used = TRUE WHERE token = ?",
                            [$session_token]
                        );

                        // Log password change event
                        log_auth_event('password_changed', [
                            'user_id' => $user_id,
                            'method' => 'reset_token'
                        ]);

                        // Clear session data
                        unset($_SESSION['reset_token']);
                        unset($_SESSION['reset_user_id']);

                        // Set success message and redirect to login
                        set_flash_message('Password reset successful! You can now login with your new password.', 'success');
                        header('Location: login.php');
                        exit;

                    } catch (Exception $e) {
                        error_log('Password reset error: ' . $e->getMessage());
                        $errors[] = 'An error occurred while resetting your password. Please try again.';
                    }
                }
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
    render_meta_tags('Reset Password', 'Set your new password');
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
                <h1>Reset Password</h1>
                <p class="auth-subtitle">Enter your new password below</p>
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

            <?php if ($token_valid): ?>
                <!-- Show user email for confirmation -->
                <?php if ($reset_data): ?>
                    <div class="auth-info">
                        <p>Resetting password for: <strong><?php echo sanitize_string($reset_data['email']); ?></strong></p>
                    </div>
                <?php endif; ?>

                <!-- Reset Password Form -->
                <form method="post" action="reset-password.php?token=<?php echo urlencode($token); ?>" class="auth-form">
                    <!-- CSRF Token -->
                    <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">

                    <!-- Password Field -->
                    <div class="form-group">
                        <label for="password" class="form-label">New Password *</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-input"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            autofocus
                        >
                        <div class="password-requirements">
                            <p>Password requirements:</p>
                            <ul>
                                <li id="req-length" class="requirement-unmet">At least 8 characters</li>
                                <li id="req-uppercase" class="requirement-unmet">Contains uppercase letter (recommended)</li>
                                <li id="req-lowercase" class="requirement-unmet">Contains lowercase letter (recommended)</li>
                                <li id="req-number" class="requirement-unmet">Contains number (recommended)</li>
                                <li id="req-special" class="requirement-unmet">Contains special character (recommended)</li>
                            </ul>
                        </div>
                        <div class="password-strength">
                            <div class="strength-bar">
                                <div class="strength-fill" id="strength-fill"></div>
                            </div>
                            <div class="strength-text" id="strength-text">Enter a password</div>
                        </div>
                    </div>

                    <!-- Confirm Password Field -->
                    <div class="form-group">
                        <label for="password_confirm" class="form-label">Confirm New Password *</label>
                        <input
                            type="password"
                            id="password_confirm"
                            name="password_confirm"
                            class="form-input"
                            required
                            minlength="8"
                            autocomplete="new-password"
                        >
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary btn-submit">
                        Reset Password
                    </button>
                </form>

                <!-- Auth Links -->
                <div class="auth-links">
                    <a href="login.php" class="auth-link">Cancel</a>
                </div>
            <?php else: ?>
                <!-- Token Invalid State -->
                <div class="auth-alert auth-alert-info">
                    <p>If you need to reset your password, please request a new reset link.</p>
                </div>

                <!-- Request New Reset Link -->
                <div class="auth-links">
                    <a href="forgot-password.php" class="btn btn-primary">Request New Reset Link</a>
                    <a href="login.php" class="auth-link">Return to Login</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <?php include __DIR__ . '/../includes/partials/footer.php'; ?>

    <!-- Scripts -->
    <script src="<?php echo BASE_URL; ?>/assets/js/main.js" defer></script>
    <script src="<?php echo BASE_URL; ?>/assets/js/password-strength.js" defer></script>
</body>
</html>
