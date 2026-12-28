<?php
/**
 * Client Profile Page
 *
 * Purpose: Profile management page allowing clients to edit their personal information with CSRF protection and comprehensive validation
 * Dependencies: Requires includes/auth.php, includes/security.php, includes/db.php, includes/partials/
 * Security: All operations filtered by user_id, CSRF protected, input validated and sanitized
 *
 * @author Lawrence Jackson Lawn Service - Phase 6: Client Portal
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

// Initialize session and require login
init_session();
require_login();

// Get current user data
$user = get_current_user_data();
$user_id = get_current_user_id();

// Initialize variables
$errors = [];
$success_message = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security token expired. Please refresh the page and try again.';
    } else {
        // Validate and sanitize inputs
        $first_name = sanitize_string($_POST['first_name'] ?? '');
        $last_name = sanitize_string($_POST['last_name'] ?? '');
        $email = sanitize_email($_POST['email'] ?? '');
        $phone = sanitize_phone($_POST['phone'] ?? '');
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        // Validate required fields
        if (!validate_required($first_name)) {
            $errors[] = 'First name is required.';
        }
        if (!validate_required($last_name)) {
            $errors[] = 'Last name is required.';
        }
        if (!validate_required($email)) {
            $errors[] = 'Email is required.';
        }
        if (!validate_required($phone)) {
            $errors[] = 'Phone number is required.';
        }

        // Validate field lengths
        if (!validate_length($first_name, 2, 100)) {
            $errors[] = 'First name must be between 2 and 100 characters.';
        }
        if (!validate_length($last_name, 2, 100)) {
            $errors[] = 'Last name must be between 2 and 100 characters.';
        }

        // Validate email format
        if (!validate_email($email)) {
            $errors[] = 'Please enter a valid email address.';
        }

        // Validate phone format
        if (!validate_phone($phone)) {
            $errors[] = 'Please enter a valid US phone number.';
        }

        // Check email uniqueness if email changed
        if (empty($errors) && $email !== $user['email']) {
            $existing_user = fetch_one(
                "SELECT id FROM users WHERE email = ? AND id != ?",
                [$email, $user_id]
            );
            if ($existing_user) {
                $errors[] = 'Email already in use by another account.';
            }
        }

        // Validate password change if attempted
        $changing_password = false;
        if (!empty($new_password)) {
            $changing_password = true;

            // Current password is required when changing password
            if (!validate_required($current_password)) {
                $errors[] = 'Current password is required to change your password.';
            }

            // Validate new password
            if (!validate_length($new_password, 8, 100)) {
                $errors[] = 'New password must be at least 8 characters long.';
            }

            // Check password confirmation
            if ($new_password !== $confirm_password) {
                $errors[] = 'New password and confirmation do not match.';
            }

            // Verify current password
            if (empty($errors)) {
                $user_with_password = fetch_one(
                    "SELECT password_hash FROM users WHERE id = ?",
                    [$user_id]
                );
                if (!verify_password($current_password, $user_with_password['password_hash'])) {
                    $errors[] = 'Current password is incorrect.';
                }
            }
        }

        // Update user information if no errors
        if (empty($errors)) {
            try {
                // Update basic profile information
                execute_update(
                    "UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ?, updated_at = NOW() WHERE id = ?",
                    [$first_name, $last_name, $email, $phone, $user_id]
                );

                // Update password if changed
                if ($changing_password) {
                    $password_hash = hash_password($new_password);
                    execute_update(
                        "UPDATE users SET password_hash = ?, updated_at = NOW() WHERE id = ?",
                        [$password_hash, $user_id]
                    );

                    // Log password change
                    log_auth_event('password_changed', [
                        'user_id' => $user_id,
                        'method' => 'profile_update'
                    ]);
                }

                // Refresh user data in session
                refresh_current_user_data();

                // Update session variables if email or name changed
                $_SESSION['email'] = $email;
                $_SESSION['first_name'] = $first_name;
                $_SESSION['last_name'] = $last_name;

                // Log profile update
                log_auth_event('profile_updated', [
                    'user_id' => $user_id,
                    'fields_updated' => ['first_name', 'last_name', 'email', 'phone'],
                    'password_changed' => $changing_password
                ]);

                // Set success message
                set_flash_message('Profile updated successfully!', 'success');

                // Redirect to prevent form resubmission
                header('Location: ' . BASE_URL . '/client/profile.php');
                exit;

            } catch (Exception $e) {
                error_log('Profile update failed: ' . $e->getMessage());
                $errors[] = 'An error occurred while updating your profile. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/../includes/partials/meta-tags.php'; ?>
    <?php render_meta_tags('My Profile', 'Manage your account information'); ?>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/client-portal.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/redesign/portal.css?v=arch">
</head>
<body>
    <?php include __DIR__ . '/../includes/partials/header.php'; ?>
    <?php include __DIR__ . '/../includes/partials/flash-messages.php'; ?>

    <main class="profile-page">
        <div class="container">
            <div class="page-header">
                <h1>My Profile</h1>
                <p>Manage your personal information and account settings</p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <h3>Please fix the following errors:</h3>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo sanitize_string($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" class="profile-form">
                <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">

                <div class="form-sections">
                    <!-- Personal Information Section -->
                    <div class="form-section">
                        <h2>Personal Information</h2>
                        <div class="form-group">
                            <label for="first_name">First Name *</label>
                            <input type="text" id="first_name" name="first_name"
                                   value="<?php echo sanitize_string($user['first_name'] ?? ''); ?>"
                                   required maxlength="100">
                        </div>

                        <div class="form-group">
                            <label for="last_name">Last Name *</label>
                            <input type="text" id="last_name" name="last_name"
                                   value="<?php echo sanitize_string($user['last_name'] ?? ''); ?>"
                                   required maxlength="100">
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email"
                                   value="<?php echo sanitize_string($user['email'] ?? ''); ?>"
                                   required maxlength="255">
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone"
                                   value="<?php echo sanitize_string($user['phone'] ?? ''); ?>"
                                   required
                                   pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}"
                                   placeholder="314-555-1234">
                            <small>Format: 314-555-1234</small>
                        </div>

                        <div class="account-info">
                            <h3>Account Information</h3>
                            <div class="info-row">
                                <span class="info-label">Account Created:</span>
                                <span class="info-value"><?php echo date('F j, Y', strtotime($user['created_at'])); ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Last Login:</span>
                                <span class="info-value">
                                    <?php
                                    echo $user['last_login']
                                        ? date('F j, Y g:i A', strtotime($user['last_login']))
                                        : 'Never';
                                    ?>
                                </span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Account Status:</span>
                                <span class="info-value">
                                    <?php
                                    $account_status = $user['status'] ?? 'active';
                                    ?>
                                    <span class="badge status-<?php echo htmlspecialchars($account_status); ?>">
                                        <?php echo ucfirst($account_status); ?>
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Password Change Section -->
                    <div class="form-section">
                        <h2>Change Password</h2>
                        <p class="section-description">Leave blank to keep your current password</p>

                        <div class="form-group">
                            <label for="current_password">Current Password</label>
                            <input type="password" id="current_password" name="current_password">
                            <small>Required only when changing password</small>
                        </div>

                        <div class="form-group">
                            <label for="new_password">New Password</label>
                            <input type="password" id="new_password" name="new_password"
                                   minlength="8" maxlength="100">
                            <div class="password-requirements">
                                <h4>Password Requirements:</h4>
                                <ul>
                                    <li>At least 8 characters long</li>
                                    <li>Contain letters and numbers</li>
                                    <li>Can include special characters</li>
                                </ul>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="confirm_password">Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password">
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="<?php echo BASE_URL; ?>/client/dashboard.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </main>

    <?php include __DIR__ . '/../includes/partials/footer.php'; ?>
    <script src="<?php echo BASE_URL; ?>/assets/js/main.js" defer></script>
    <script src="<?php echo BASE_URL; ?>/assets/js/password-strength.js" defer></script>
</body>
</html>
