<?php
/**
 * Client Settings Page
 *
 * Purpose: Account settings page for notification preferences and account management
 * Dependencies: Requires includes/auth.php, includes/security.php, includes/db.php, includes/partials/
 * Security: All operations filtered by user_id for data isolation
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/../includes/partials/meta-tags.php'; ?>
    <?php render_meta_tags('Account Settings', 'Manage your account settings and preferences'); ?>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/client-portal.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/redesign/portal.css?v=arch">
</head>
<body>
    <?php include __DIR__ . '/../includes/partials/header.php'; ?>
    <?php include __DIR__ . '/../includes/partials/flash-messages.php'; ?>

    <main class="settings-page">
        <div class="container">
            <div class="page-header">
                <h1>Account Settings</h1>
                <p>Manage your account preferences and settings</p>
            </div>

            <div class="settings-grid">
                <!-- Profile Management -->
                <div class="settings-card">
                    <div class="card-header">
                        <h3>Profile Management</h3>
                        <p>Update your personal information and password</p>
                    </div>
                    <div class="card-content">
                        <div class="setting-item">
                            <div class="setting-info">
                                <h4>Edit Profile Information</h4>
                                <p>Update your name, email, and phone number</p>
                            </div>
                            <div class="setting-action">
                                <a href="<?php echo BASE_URL; ?>/client/profile.php" class="btn btn-outline">Edit Profile</a>
                            </div>
                        </div>

                        <div class="setting-item">
                            <div class="setting-info">
                                <h4>Change Password</h4>
                                <p>Update your account password for security</p>
                            </div>
                            <div class="setting-action">
                                <a href="<?php echo BASE_URL; ?>/client/profile.php#password-section" class="btn btn-outline">Change Password</a>
                            </div>
                        </div>

                        <div class="setting-item">
                            <div class="setting-info">
                                <h4>Manage Properties</h4>
                                <p>Add, edit, or remove property addresses</p>
                            </div>
                            <div class="setting-action">
                                <a href="<?php echo BASE_URL; ?>/client/properties.php" class="btn btn-outline">Manage Properties</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notification Preferences -->
                <div class="settings-card">
                    <div class="card-header">
                        <h3>Notification Preferences</h3>
                        <p>Control how you receive appointment updates</p>
                    </div>
                    <div class="card-content">
                        <div class="setting-item">
                            <div class="setting-info">
                                <h4>Email Notifications</h4>
                                <p>Receive appointment confirmations and reminders via email</p>
                            </div>
                            <div class="setting-action">
                                <span class="badge badge-warning">Coming Soon</span>
                            </div>
                        </div>

                        <div class="setting-item">
                            <div class="setting-info">
                                <h4>SMS Notifications</h4>
                                <p>Get text message reminders for upcoming appointments</p>
                            </div>
                            <div class="setting-action">
                                <span class="badge badge-warning">Coming Soon</span>
                            </div>
                        </div>

                        <div class="setting-item">
                            <div class="setting-info">
                                <h4>Promotional Emails</h4>
                                <p>Receive special offers and seasonal service recommendations</p>
                            </div>
                            <div class="setting-action">
                                <span class="badge badge-warning">Coming Soon</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Privacy and Security -->
                <div class="settings-card">
                    <div class="card-header">
                        <h3>Privacy and Security</h3>
                        <p>Manage your account security and privacy settings</p>
                    </div>
                    <div class="card-content">
                        <div class="setting-item">
                            <div class="setting-info">
                                <h4>Account Information</h4>
                                <p>View your account details and activity</p>
                            </div>
                            <div class="setting-info">
                                <p><strong>Account Created:</strong> <?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
                                <p><strong>Last Login:</strong>
                                    <?php
                                    echo $user['last_login']
                                        ? date('F j, Y g:i A', strtotime($user['last_login']))
                                        : 'Never';
                                    ?>
                                </p>
                                <p><strong>Account Status:</strong>
                                    <?php $account_status = $user['status'] ?? 'active'; ?>
                                    <span class="badge status-<?php echo htmlspecialchars($account_status); ?>">
                                        <?php echo ucfirst($account_status); ?>
                                    </span>
                                </p>
                            </div>
                        </div>

                        <div class="setting-item">
                            <div class="setting-info">
                                <h4>Login History</h4>
                                <p>View recent login activity and security events</p>
                            </div>
                            <div class="setting-action">
                                <span class="badge badge-warning">Coming Soon</span>
                            </div>
                        </div>

                        <div class="setting-item">
                            <div class="setting-info">
                                <h4>Active Sessions</h4>
                                <p>Manage devices that are currently logged into your account</p>
                            </div>
                            <div class="setting-action">
                                <span class="badge badge-warning">Coming Soon</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Methods -->
                <div class="settings-card">
                    <div class="card-header">
                        <h3>Payment Methods</h3>
                        <p>Manage your payment options for services</p>
                    </div>
                    <div class="card-content">
                        <div class="setting-item">
                            <div class="setting-info">
                                <h4>Payment Methods</h4>
                                <p>Add or remove credit cards and other payment methods</p>
                            </div>
                            <div class="setting-action">
                                <span class="badge badge-warning">Coming Soon</span>
                            </div>
                        </div>

                        <div class="setting-item">
                            <div class="setting-info">
                                <h4>Billing History</h4>
                                <p>View past invoices and payment records</p>
                            </div>
                            <div class="setting-action">
                                <span class="badge badge-warning">Coming Soon</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Account Actions -->
                <div class="settings-card">
                    <div class="card-header">
                        <h3>Account Actions</h3>
                        <p>Manage your account status and data</p>
                    </div>
                    <div class="card-content">
                        <div class="setting-item">
                            <div class="setting-info">
                                <h4>Download My Data</h4>
                                <p>Request a copy of all your account data</p>
                            </div>
                            <div class="setting-action">
                                <span class="badge badge-warning">Coming Soon</span>
                            </div>
                        </div>

                        <div class="setting-item">
                            <div class="setting-info">
                                <h4>Delete Account</h4>
                                <p>Permanently delete your account and all associated data</p>
                            </div>
                            <div class="setting-action">
                                <span class="badge badge-warning">Coming Soon</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Help and Support -->
            <div class="help-section">
                <h2>Help & Support</h2>
                <div class="help-cards">
                    <div class="help-card">
                        <h3>FAQ</h3>
                        <p>Find answers to common questions about your account</p>
                        <a href="<?php echo BASE_URL; ?>/faq.php" class="btn btn-outline">View FAQ</a>
                    </div>

                    <div class="help-card">
                        <h3>Contact Support</h3>
                        <p>Get help from our customer service team</p>
                        <a href="<?php echo BASE_URL; ?>/contact.php" class="btn btn-outline">Contact Us</a>
                    </div>

                    <div class="help-card">
                        <h3>Service Terms</h3>
                        <p>Review our terms of service and privacy policy</p>
                        <a href="<?php echo BASE_URL; ?>/terms.php" class="btn btn-outline">View Terms</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/../includes/partials/footer.php'; ?>
    <script src="<?php echo BASE_URL; ?>/assets/js/main.js" defer></script>
</body>
</html>
