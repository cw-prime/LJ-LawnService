<?php
/**
 * Admin Settings - Lawrence Jackson Lawn Service
 * 
 * This page provides business settings and configuration for managing
 * business information, availability, and system settings.
 * 
 * Only accessible by admin users.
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

// Initialize secure session
init_session();

// Require admin role
require_admin();

// Get current admin user data
$admin_user = get_current_user_data();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['action'] === 'add_admin') {
        // CSRF validation
        verify_csrf_token($_POST['csrf_token']);
        
        // Input validation
        $email = validate_email($_POST['email']);
        $first_name = validate_required($_POST['first_name'], 'First name is required');
        $last_name = validate_required($_POST['last_name'], 'Last name is required');
        $phone = validate_phone($_POST['phone']);
        $password = $_POST['password'];
        
        if ($email && $first_name && $last_name && $phone) {
            // Check password strength
            if (strlen($password) < 8) {
                set_flash_message('Password must be at least 8 characters long.', 'error');
            } else {
                // Check email uniqueness
                $existing_user = fetch_one(
                    "SELECT id FROM users WHERE email = ?",
                    [$email]
                );
                
                if ($existing_user) {
                    set_flash_message('Email already exists.', 'error');
                } else {
                    // Create admin user
                    $password_hash = password_hash($password, PASSWORD_DEFAULT);
                    
                    $new_admin_id = execute_insert(
                        "INSERT INTO users (email, password_hash, first_name, last_name, phone, role, status, email_verified) VALUES (?, ?, ?, ?, ?, 'admin', 'active', TRUE)",
                        [$email, $password_hash, $first_name, $last_name, $phone]
                    );
                    
                    // Log action
                    log_auth_event('admin_user_created', [
                        'new_admin_id' => $new_admin_id,
                        'created_by' => get_current_user_id()
                    ]);
                    
                    set_flash_message('Admin user created successfully.', 'success');
                    header('Location: ' . $_SERVER['PHP_SELF'] . '#users');
                    exit;
                }
            }
        }
    }
    
    if ($_POST['action'] === 'update_admin') {
        // CSRF validation
        verify_csrf_token($_POST['csrf_token']);
        
        $admin_id = sanitize_int($_POST['admin_id']);
        $status = validate_enum($_POST['status'], ['active', 'inactive']);
        
        if (!$status) {
            set_flash_message('Invalid status value.', 'error');
            header('Location: ' . $_SERVER['PHP_SELF'] . '#users');
            exit;
        }
        
        // Prevent deactivating last admin
        if ($status === 'inactive') {
            $active_admins = fetch_one(
                "SELECT COUNT(*) as count FROM users WHERE role = 'admin' AND status = 'active'",
                []
            )['count'] ?? 0;
            
            if ($active_admins <= 1) {
                set_flash_message('Cannot deactivate the last active admin user.', 'error');
                header('Location: ' . $_SERVER['PHP_SELF'] . '#users');
                exit;
            }
        }
        
        // Update admin status
        execute_update(
            "UPDATE users SET status = ? WHERE id = ? AND role = 'admin'",
            [$status, $admin_id]
        );
        
        // Log admin action
        log_auth_event('admin_user_updated', [
            'admin_id' => $admin_id,
            'new_status' => $status,
            'updated_by' => get_current_user_id()
        ]);
        
        set_flash_message('Admin user updated successfully.', 'success');
        header('Location: ' . $_SERVER['PHP_SELF'] . '#users');
        exit;
    }
}

// Fetch admin users
$admin_users = fetch_all(
    "SELECT id, first_name, last_name, email, phone, last_login, status, created_at 
     FROM users 
     WHERE role = 'admin' 
     ORDER BY created_at ASC",
    []
);

// Helper functions
function format_date($date) {
    if (empty($date)) return 'Never';
    return date('M j, Y g:i A', strtotime($date));
}

function get_status_badge_class($status) {
    switch ($status) {
        case 'active': return 'status-active';
        case 'inactive': return 'status-inactive';
        case 'suspended': return 'status-suspended';
        default: return 'status-unknown';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - LJ Lawn Service</title>
    <link rel="stylesheet" href="/assets/css/main.css">
    <link rel="stylesheet" href="/assets/css/admin-panel.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/partials/admin-header.php'; ?>
    
    <div class="admin-page">
            <div class="page-header">
                <h1>Settings</h1>
            </div>
            
            <?php include __DIR__ . '/../includes/partials/flash-messages.php'; ?>
            
            <!-- Tabs Navigation -->
            <div class="tabs-navigation">
                <button class="tab-btn active" onclick="showTab('business')">Business Info</button>
                <button class="tab-btn" onclick="showTab('service-area')">Service Area</button>
                <button class="tab-btn" onclick="showTab('availability')">Availability</button>
                <button class="tab-btn" onclick="showTab('notifications')">Notifications</button>
                <button class="tab-btn" onclick="showTab('users')">Admin Users</button>
            </div>
            
            <!-- Tab Content -->
            <div class="tabs-content">
                <!-- Business Info Tab -->
                <div id="business-tab" class="tab-content active">
                    <div class="settings-section">
                        <h3>Business Information</h3>
                        <div class="info-grid">
                            <div class="info-item">
                                <label>Business Name:</label>
                                <span><?php echo htmlspecialchars(BUSINESS_NAME); ?></span>
                            </div>
                            <div class="info-item">
                                <label>Phone:</label>
                                <span><?php echo htmlspecialchars(BUSINESS_PHONE); ?></span>
                            </div>
                            <div class="info-item">
                                <label>Email:</label>
                                <span><?php echo htmlspecialchars(ADMIN_EMAIL); ?></span>
                            </div>
                            <div class="info-item">
                                <label>Address:</label>
                                <span><?php echo htmlspecialchars(BUSINESS_ADDRESS); ?></span>
                            </div>
                        </div>
                        <div class="settings-note">
                            <p><strong>Note:</strong> To update business information, edit the <code>includes/config.php</code> file.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Service Area Tab -->
                <div id="service-area-tab" class="tab-content">
                    <div class="settings-section">
                        <h3>Service Area</h3>
                        <div class="service-area-info">
                            <h4>Current Service Area</h4>
                            <p>Lawrence Jackson Lawn Service proudly serves the St. Louis metropolitan area, including:</p>
                            <ul>
                                <li>St. Louis City</li>
                                <li>St. Louis County</li>
                                <li>St. Charles County</li>
                                <li>Jefferson County</li>
                            </ul>
                            <p>Service radius: 30 miles from downtown St. Louis</p>
                        </div>
                        <div class="settings-note">
                            <p><strong>Future Enhancement:</strong> Interactive map with radius selector for service area configuration.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Availability Tab -->
                <div id="availability-tab" class="tab-content">
                    <div class="settings-section">
                        <h3>Business Hours</h3>
                        <div class="business-hours">
                            <div class="hours-grid">
                                <div class="hours-day">
                                    <span class="day-name">Monday</span>
                                    <span class="hours-time">7:00 AM - 7:00 PM</span>
                                </div>
                                <div class="hours-day">
                                    <span class="day-name">Tuesday</span>
                                    <span class="hours-time">7:00 AM - 7:00 PM</span>
                                </div>
                                <div class="hours-day">
                                    <span class="day-name">Wednesday</span>
                                    <span class="hours-time">7:00 AM - 7:00 PM</span>
                                </div>
                                <div class="hours-day">
                                    <span class="day-name">Thursday</span>
                                    <span class="hours-time">7:00 AM - 7:00 PM</span>
                                </div>
                                <div class="hours-day">
                                    <span class="day-name">Friday</span>
                                    <span class="hours-time">7:00 AM - 7:00 PM</span>
                                </div>
                                <div class="hours-day">
                                    <span class="day-name">Saturday</span>
                                    <span class="hours-time">7:00 AM - 7:00 PM</span>
                                </div>
                                <div class="hours-day closed">
                                    <span class="day-name">Sunday</span>
                                    <span class="hours-time">Closed</span>
                                </div>
                            </div>
                        </div>
                        <div class="settings-note">
                            <p><strong>Future Enhancement:</strong> Editable schedule with database storage and holiday/blackout dates.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Notifications Tab -->
                <div id="notifications-tab" class="tab-content">
                    <div class="settings-section">
                        <h3>Notification Settings</h3>
                        <div class="notification-settings">
                            <div class="setting-item">
                                <h4>Email Notifications</h4>
                                <p>Automated email notifications for appointments, confirmations, and reminders.</p>
                                <div class="coming-soon">
                                    <span class="badge">Coming Soon in Phase 9</span>
                                </div>
                            </div>
                            <div class="setting-item">
                                <h4>SMS Notifications</h4>
                                <p>Text message reminders for upcoming appointments.</p>
                                <div class="coming-soon">
                                    <span class="badge">Coming Soon</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Admin Users Tab -->
                <div id="users-tab" class="tab-content">
                    <div class="settings-section">
                        <div class="section-header">
                            <h3>Admin Users</h3>
                            <button onclick="openAddAdminModal()" class="btn btn-primary">Add New Admin</button>
                        </div>
                        
                        <div class="admin-table">
                            <div class="table-header">
                                <div>Name</div>
                                <div>Email</div>
                                <div>Phone</div>
                                <div>Last Login</div>
                                <div>Status</div>
                                <div>Actions</div>
                            </div>
                            
                            <?php foreach ($admin_users as $admin): ?>
                                <div class="table-row">
                                    <div><?php echo htmlspecialchars($admin['first_name'] . ' ' . $admin['last_name']); ?></div>
                                    <div><?php echo htmlspecialchars($admin['email']); ?></div>
                                    <div><?php echo htmlspecialchars($admin['phone']); ?></div>
                                    <div><?php echo format_date($admin['last_login']); ?></div>
                                    <div>
                                        <span class="status-badge <?php echo get_status_badge_class($admin['status']); ?>">
                                            <?php echo ucfirst($admin['status']); ?>
                                        </span>
                                    </div>
                                    <div>
                                        <?php if ($admin['id'] !== $admin_user['id']): ?>
                                            <button onclick="openUpdateAdminModal(<?php echo htmlspecialchars(json_encode($admin)); ?>)" class="btn btn-sm btn-secondary">Edit Status</button>
                                        <?php else: ?>
                                            <span class="current-user">Current User</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include __DIR__ . '/../includes/partials/admin-footer.php'; ?>
    
    <!-- Add Admin Modal -->
    <div id="addAdminModal" class="admin-modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add New Admin User</h3>
                <button onclick="closeAddAdminModal()" class="btn-close">&times;</button>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="action" value="add_admin">
                <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="first_name">First Name *</label>
                        <input type="text" name="first_name" id="first_name" required>
                    </div>
                    <div class="form-group">
                        <label for="last_name">Last Name *</label>
                        <input type="text" name="last_name" id="last_name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" name="email" id="email" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone *</label>
                        <input type="tel" name="phone" id="phone" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input type="password" name="password" id="password" required minlength="8">
                        <small>Minimum 8 characters</small>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="submit" class="btn btn-primary">Create Admin</button>
                    <button type="button" onclick="closeAddAdminModal()" class="btn btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Update Admin Modal -->
    <div id="updateAdminModal" class="admin-modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Update Admin User</h3>
                <button onclick="closeUpdateAdminModal()" class="btn-close">&times;</button>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="action" value="update_admin">
                <input type="hidden" name="admin_id" id="update_admin_id">
                <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Admin User</label>
                        <p id="update_admin_name"></p>
                    </div>
                    <div class="form-group">
                        <label for="update_status">Status</label>
                        <select name="status" id="update_status">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="warning">
                        <p><strong>Warning:</strong> Deactivating an admin will prevent them from accessing the admin panel.</p>
                        <p>You cannot deactivate the last active admin user.</p>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="submit" class="btn btn-primary">Update Status</button>
                    <button type="button" onclick="closeUpdateAdminModal()" class="btn btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    
    <script src="/assets/js/admin.js"></script>
</body>
</html>
