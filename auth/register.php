<?php
/**
 * User Registration Page
 *
 * Purpose: Create new user accounts with email/password authentication
 * Features: CSRF protection, rate limiting, email uniqueness check, password hashing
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
$form_data = [
    'first_name' => '',
    'last_name' => '',
    'email' => '',
    'phone' => '',
    'password' => '',
    'password_confirm' => '',
    'terms_accepted' => false
];

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Rate limit identifier for this attempt
    $rate_limit_identifier = 'register_' . get_client_ip();

    // Record this attempt for rate limiting
    record_rate_limit_attempt($rate_limit_identifier);

    // CSRF Validation
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security token invalid. Please refresh the page and try again.';
    } else {
        // Store form data for redisplay on error
        $form_data = [
            'first_name' => sanitize_string($_POST['first_name'] ?? ''),
            'last_name' => sanitize_string($_POST['last_name'] ?? ''),
            'email' => sanitize_email($_POST['email'] ?? ''),
            'phone' => sanitize_phone($_POST['phone'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'password_confirm' => $_POST['password_confirm'] ?? '',
            'terms_accepted' => isset($_POST['terms_accepted'])
        ];

        // Input Validation
        if (!validate_required($form_data['first_name'])) {
            $errors[] = 'First name is required.';
        } elseif (!validate_length($form_data['first_name'], 2, 100)) {
            $errors[] = 'First name must be between 2 and 100 characters.';
        }

        if (!validate_required($form_data['last_name'])) {
            $errors[] = 'Last name is required.';
        } elseif (!validate_length($form_data['last_name'], 2, 100)) {
            $errors[] = 'Last name must be between 2 and 100 characters.';
        }

        if (!validate_required($form_data['email'])) {
            $errors[] = 'Email is required.';
        } elseif (!validate_email($form_data['email'])) {
            $errors[] = 'Please enter a valid email address.';
        }

        if (!validate_required($form_data['phone'])) {
            $errors[] = 'Phone number is required.';
        } elseif (!validate_phone($form_data['phone'])) {
            $errors[] = 'Please enter a valid US phone number.';
        }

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

        if (!$form_data['terms_accepted']) {
            $errors[] = 'You must accept the Terms of Service and Privacy Policy.';
        }

        // If no validation errors, proceed with registration
        if (empty($errors)) {
            // Rate Limiting Check
            if (!check_rate_limit($rate_limit_identifier, 5, 3600)) { // 5 registrations per IP per hour
                $errors[] = 'Too many registration attempts. Please try again later.';
            } else {
                // Email Uniqueness Check
                $existing_user = fetch_one("SELECT id FROM users WHERE email = ?", [$form_data['email']]);
                if ($existing_user) {
                    $errors[] = 'Registration failed. Please check your details.';
                    // Record this failed attempt for rate limiting
                    record_rate_limit_attempt($rate_limit_identifier);
                } else {
                    // Password Hashing
                    $password_hash = hash_password($form_data['password']);

                    try {
                        // User Creation
                        $user_id = execute_insert(
                            "INSERT INTO users (email, password_hash, first_name, last_name, phone, role, status, email_verified)
                             VALUES (?, ?, ?, ?, ?, 'client', 'active', FALSE)",
                            [
                                $form_data['email'],
                                $password_hash,
                                $form_data['first_name'],
                                $form_data['last_name'],
                                $form_data['phone']
                            ]
                        );

                        if ($user_id) {
                            // Log registration event
                            log_auth_event('registration', [
                                'user_id' => $user_id,
                                'email' => $form_data['email'],
                                'first_name' => $form_data['first_name'],
                                'last_name' => $form_data['last_name']
                            ]);

                            // Reset rate limit on successful registration
                            reset_rate_limit($rate_limit_identifier);

                            // Auto-login the new user
                            $new_user = fetch_one("SELECT * FROM users WHERE id = ?", [$user_id]);
                            if ($new_user && login_user($new_user)) {
                                // Set success message and redirect to dashboard
                                set_flash_message('Registration successful! Welcome to Lawrence Jackson Lawn Service.', 'success');
                                header('Location: ' . get_redirect_after_login());
                                exit;
                            } else {
                                // If auto-login fails, redirect to login page
                                set_flash_message('Registration successful! Please login with your new account.', 'success');
                                header('Location: login.php');
                                exit;
                            }
                        } else {
                            $errors[] = 'Registration failed. Please try again.';
                            // Record this failed attempt for rate limiting
                            record_rate_limit_attempt($rate_limit_identifier);
                        }
                    } catch (Exception $e) {
                        error_log('Registration error: ' . $e->getMessage());
                        $errors[] = 'An error occurred during registration. Please try again.';
                        // Record this failed attempt for rate limiting
                        record_rate_limit_attempt($rate_limit_identifier);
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
    render_meta_tags('Register', 'Create your Lawrence Jackson Lawn Service account');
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
                <h1>Create Account</h1>
                <p class="auth-subtitle">Join Lawrence Jackson Lawn Service</p>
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

            <!-- Registration Form -->
            <form method="post" action="" class="auth-form">
                <!-- CSRF Token -->
                <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">

                <!-- First Name Field -->
                <div class="form-group">
                    <label for="first_name" class="form-label">First Name *</label>
                    <input
                        type="text"
                        id="first_name"
                        name="first_name"
                        class="form-input"
                        required
                        maxlength="100"
                        value="<?php echo sanitize_string($form_data['first_name']); ?>"
                        autofocus
                    >
                </div>

                <!-- Last Name Field -->
                <div class="form-group">
                    <label for="last_name" class="form-label">Last Name *</label>
                    <input
                        type="text"
                        id="last_name"
                        name="last_name"
                        class="form-input"
                        required
                        maxlength="100"
                        value="<?php echo sanitize_string($form_data['last_name']); ?>"
                    >
                </div>

                <!-- Email Field -->
                <div class="form-group">
                    <label for="email" class="form-label">Email Address *</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-input"
                        required
                        autocomplete="email"
                        value="<?php echo sanitize_string($form_data['email']); ?>"
                    >
                </div>

                <!-- Phone Field -->
                <div class="form-group">
                    <label for="phone" class="form-label">Phone Number *</label>
                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        class="form-input"
                        required
                        placeholder="(314) 258-3229"
                        pattern="[\(]?[0-9]{3}[\)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4}"
                        value="<?php echo sanitize_string($form_data['phone']); ?>"
                    >
                </div>

                <!-- Password Field -->
                <div class="form-group">
                    <label for="password" class="form-label">Password *</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-input"
                        required
                        minlength="8"
                        autocomplete="new-password"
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
                    <label for="password_confirm" class="form-label">Confirm Password *</label>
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

                <!-- Terms Checkbox -->
                <div class="form-group">
                    <label class="checkbox-label terms-checkbox">
                        <input
                            type="checkbox"
                            name="terms_accepted"
                            class="checkbox-input"
                            <?php echo $form_data['terms_accepted'] ? 'checked' : ''; ?>
                        >
                        <span class="checkbox-text">
                            I agree to the <a href="<?php echo BASE_URL; ?>/terms" class="terms-link" target="_blank">Terms of Service</a>
                            and <a href="<?php echo BASE_URL; ?>/privacy" class="terms-link" target="_blank">Privacy Policy</a>
                        </span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary btn-submit">
                    Create Account
                </button>
            </form>

            <!-- Auth Links -->
            <div class="auth-links">
                <div class="auth-divider">
                    <span>or</span>
                </div>
                <a href="login.php" class="auth-link">Already have an account? Login</a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <?php include __DIR__ . '/../includes/partials/footer.php'; ?>

    <!-- Scripts -->
    <script src="<?php echo BASE_URL; ?>/assets/js/main.js" defer></script>
    <script src="<?php echo BASE_URL; ?>/assets/js/password-strength.js" defer></script>
</body>
</html>
