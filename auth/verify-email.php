<?php
/**
 * Email Verification Page
 *
 * Purpose: Verify user's email address after registration (basic implementation for Phase 5)
 * Features: Token validation, email verification status update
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

// Initialize variables
$errors = [];
$success_message = '';
$verification_status = 'pending';

// Get token from URL
$token = sanitize_string($_GET['token'] ?? '');
$user_id = sanitize_int($_GET['user_id'] ?? 0);

if (empty($token) || empty($user_id)) {
    $verification_status = 'error';
    $errors[] = 'Invalid verification link. Please check your email and try again.';
} else {
    // Email verification is not yet implemented with proper token validation
    // This endpoint is disabled until email_verification_token column is added
    // and proper token validation is implemented

    $verification_status = 'error';
    $errors[] = 'Email verification is not yet available. Please contact support for assistance with your account.';

    // Log the attempted verification for security monitoring
    log_auth_event('email_verification_attempt', [
        'user_id' => $user_id,
        'token_provided' => !empty($token),
        'ip_address' => get_client_ip()
    ]);
}

// Get flash messages
$flash_messages = get_flash_messages();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php
    include __DIR__ . '/../includes/partials/meta-tags.php';
    render_meta_tags('Email Verification', 'Verify your email address');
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
                <h1>Email Verification</h1>
                <p class="auth-subtitle">
                    <?php
                    switch ($verification_status) {
                        case 'success':
                            echo 'Your email has been verified!';
                            break;
                        case 'already_verified':
                            echo 'Email Already Verified';
                            break;
                        case 'error':
                            echo 'Verification Failed';
                            break;
                        default:
                            echo 'Verifying your email...';
                    }
                    ?>
                </p>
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
                </div>
            <?php endif; ?>

            <!-- Content based on verification status -->
            <?php if ($verification_status === 'success' || $verification_status === 'already_verified'): ?>
                <!-- Success State -->
                <div class="auth-info">
                    <p>Thank you for verifying your email address, <?php echo isset($user) ? sanitize_string($user['first_name']) : 'User'; ?>!</p>
                    <p>Your account is now fully active and you can access all features.</p>
                </div>

                <!-- Login Button -->
                <div class="auth-links">
                    <a href="login.php" class="btn btn-primary">Login to Your Account</a>
                </div>

            <?php elseif ($verification_status === 'error'): ?>
                <!-- Error State -->
                <div class="auth-info">
                    <p>We couldn't verify your email address. This could be because:</p>
                    <ul>
                        <li>The verification link has expired</li>
                        <li>The link was already used</li>
                        <li>The link is invalid or corrupted</li>
                    </ul>
                    <p>Please contact support if you continue to experience issues.</p>
                </div>

                <!-- Support Links -->
                <div class="auth-links">
                    <a href="login.php" class="auth-link">Return to Login</a>
                    <a href="<?php echo BASE_URL; ?>/contact" class="auth-link">Contact Support</a>
                </div>

            <?php else: ?>
                <!-- Loading/Pending State -->
                <div class="auth-info">
                    <p>Please wait while we verify your email address...</p>
                </div>

                <!-- Auto-redirect after 3 seconds if successful -->
                <script>
                    setTimeout(function() {
                        window.location.href = 'login.php';
                    }, 3000);
                </script>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <?php include __DIR__ . '/../includes/partials/footer.php'; ?>

    <!-- Scripts -->
    <script src="<?php echo BASE_URL; ?>/assets/js/main.js" defer></script>
</body>
</html>
