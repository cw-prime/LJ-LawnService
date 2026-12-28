<?php
/**
 * Admin Profile Page
 * Allows admin to view profile and change password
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

// Require admin
require_admin();

// Get current user data
$user = get_current_user_data();

// Initialize variables
$errors = [];
$success_message = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security token invalid. Please refresh the page and try again.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'change_password') {
            $current_password = $_POST['current_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            // Validate current password
            $db_user = fetch_one("SELECT password_hash FROM users WHERE id = ?", [$user['id']]);

            if (!$db_user || !verify_password($current_password, $db_user['password_hash'])) {
                $errors[] = 'Current password is incorrect.';
            }

            if (empty($new_password)) {
                $errors[] = 'New password is required.';
            } elseif (strlen($new_password) < 8) {
                $errors[] = 'New password must be at least 8 characters.';
            }

            if ($new_password !== $confirm_password) {
                $errors[] = 'New passwords do not match.';
            }

            if (empty($errors)) {
                $new_hash = hash_password($new_password);
                $result = execute_update(
                    "UPDATE users SET password_hash = ?, updated_at = NOW() WHERE id = ?",
                    [$new_hash, $user['id']]
                );

                if ($result) {
                    $success_message = 'Password updated successfully!';
                    log_auth_event('password_changed', ['user_id' => $user['id']]);
                } else {
                    $errors[] = 'Failed to update password. Please try again.';
                }
            }
        }

        if ($action === 'update_profile') {
            $first_name = sanitize_string($_POST['first_name'] ?? '');
            $last_name = sanitize_string($_POST['last_name'] ?? '');
            $phone = sanitize_phone($_POST['phone'] ?? '');

            if (empty($first_name)) {
                $errors[] = 'First name is required.';
            }
            if (empty($last_name)) {
                $errors[] = 'Last name is required.';
            }

            if (empty($errors)) {
                $result = execute_update(
                    "UPDATE users SET first_name = ?, last_name = ?, phone = ?, updated_at = NOW() WHERE id = ?",
                    [$first_name, $last_name, $phone, $user['id']]
                );

                if ($result !== false) {
                    $success_message = 'Profile updated successfully!';
                    // Refresh user data
                    $user = fetch_one("SELECT id, first_name, last_name, email, phone, role FROM users WHERE id = ?", [$user['id']]);
                    $_SESSION['first_name'] = $user['first_name'];
                    $_SESSION['last_name'] = $user['last_name'];
                } else {
                    $errors[] = 'Failed to update profile. Please try again.';
                }
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - LJ Lawn Service Admin</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/admin-panel.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/redesign/portal.css?v=arch">
</head>
<body>
    <?php include __DIR__ . '/../includes/partials/admin-header.php'; ?>

    <div class="admin-page">
        <div class="page-header">
            <h1>My Profile</h1>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo sanitize_string($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($success_message): ?>
            <div class="alert alert-success">
                <p><?php echo sanitize_string($success_message); ?></p>
            </div>
        <?php endif; ?>

        <!-- Profile Information -->
        <div class="settings-section">
            <h3>Profile Information</h3>
            <form method="post" class="settings-form">
                <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                <input type="hidden" name="action" value="update_profile">

                <div class="settings-form-grid">
                    <div class="form-group">
                        <label for="first_name">First Name *</label>
                        <input type="text" id="first_name" name="first_name"
                               value="<?php echo sanitize_string($user['first_name'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="last_name">Last Name *</label>
                        <input type="text" id="last_name" name="last_name"
                               value="<?php echo sanitize_string($user['last_name'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email"
                               value="<?php echo sanitize_string($user['email'] ?? ''); ?>" disabled>
                        <small>Email cannot be changed.</small>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone"
                               value="<?php echo sanitize_string($user['phone'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <input type="text" value="<?php echo ucfirst($user['role'] ?? 'admin'); ?>" disabled>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                </div>
            </form>
        </div>

        <!-- Change Password -->
        <div class="settings-section" style="margin-top: 2rem;">
            <h3>Change Password</h3>
            <form method="post" class="settings-form">
                <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                <input type="hidden" name="action" value="change_password">

                <div class="settings-form-grid">
                    <div class="form-group">
                        <label for="current_password">Current Password *</label>
                        <input type="password" id="current_password" name="current_password" required>
                    </div>
                    <div class="form-group">
                        <label for="new_password">New Password *</label>
                        <input type="password" id="new_password" name="new_password" required minlength="8">
                        <small>Minimum 8 characters.</small>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password *</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Change Password</button>
                </div>
            </form>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/partials/admin-footer.php'; ?>
</body>
</html>
