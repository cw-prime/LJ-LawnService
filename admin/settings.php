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
require_once __DIR__ . '/../includes/settings.php';

// Initialize secure session
init_session();

// Require admin role
require_admin();

// Get current admin user data
$admin_user = get_current_user_data();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_action = $_POST['action'] ?? '';

    if ($post_action === 'update_business_info') {
        verify_csrf_token($_POST['csrf_token']);

        $business_name = validate_required($_POST['business_name'] ?? '', 'Business name is required');
        $business_phone_raw = $_POST['business_phone'] ?? '';
        $business_phone = validate_phone($business_phone_raw);
        $business_email = validate_email($_POST['business_email'] ?? '');
        $business_address = sanitize_string($_POST['business_address'] ?? '');

        $errors = [];

        if (!$business_name) {
            $errors[] = 'Business name is required.';
        }

        if (!$business_phone) {
            $errors[] = 'Please enter a valid phone number (10 digits).';
        }

        if (!$business_email) {
            $errors[] = 'Please enter a valid email address.';
        }

        if (empty($business_address)) {
            $errors[] = 'Business address is required.';
        }

        if (!empty($errors)) {
            set_flash_message(implode(' ', $errors), 'error');
        } else {
            set_setting('business_name', $business_name);
            set_setting('business_phone', preg_replace('/[^0-9]/', '', $business_phone_raw));
            set_setting('business_email', strtolower($business_email));
            set_setting('business_address', $business_address);

            set_flash_message('Business information updated successfully.', 'success');
        }

        header('Location: ' . $_SERVER['PHP_SELF'] . '#business');
        exit;
    }

    if ($post_action === 'update_service_area') {
        verify_csrf_token($_POST['csrf_token']);

        $headline = trim($_POST['service_area_headline'] ?? '');
        $intro = trim($_POST['service_area_intro'] ?? '');
        $locations_raw = $_POST['service_area_locations'] ?? [];
        $radius = trim($_POST['service_area_radius'] ?? '');
        $note = trim($_POST['service_area_note'] ?? '');
        $new_location = trim($_POST['service_area_new_location'] ?? '');

        $errors = [];

        if ($headline === '') {
            $errors[] = 'Service area headline cannot be empty.';
        }

        if ($intro === '') {
            $errors[] = 'Service area intro cannot be empty.';
        }

        if (!is_array($locations_raw)) {
            $locations_raw = [$locations_raw];
        }

        $locations = array_filter(array_map('trim', $locations_raw));
        if ($new_location !== '') {
            $locations[] = $new_location;
        }
        $locations = array_values(array_unique($locations));
        if (empty($locations)) {
            $errors[] = 'Please provide at least one service area location.';
        }

        if ($radius === '') {
            $errors[] = 'Please provide a service radius description.';
        }

        if (!empty($errors)) {
            $_SESSION['service_area_form'] = [
                'service_area_headline' => $headline,
                'service_area_intro' => $intro,
                'service_area_locations' => implode("\n", $locations_raw),
                'service_area_radius' => $radius,
                'service_area_note' => $note,
                'service_area_new_location' => $new_location
            ];
            set_flash_message(implode(' ', $errors), 'error');
        } else {
            set_setting('service_area_headline', $headline);
            set_setting('service_area_intro', $intro);
            set_setting('service_area_locations', json_encode(array_values($locations)));
            set_setting('service_area_radius', $radius);
            set_setting('service_area_note', $note);

            set_flash_message('Service area details saved.', 'success');
        }

        header('Location: ' . $_SERVER['PHP_SELF'] . '#service-area');
        exit;
    }

    if ($post_action === 'update_availability') {
        verify_csrf_token($_POST['csrf_token']);

        $hours_input = $_POST['hours'] ?? [];
        $processed_hours = [];
        $errors = [];

        foreach ($availability_defaults as $default) {
            $day = $default['day'];
            $row = $hours_input[$day] ?? [];
            $closed = !empty($row['closed']);
            $open_time = trim($row['open'] ?? '');
            $close_time = trim($row['close'] ?? '');

            if ($closed) {
                $processed_hours[] = ['day' => $day, 'open' => '00:00', 'close' => '00:00', 'closed' => true];
                continue;
            }

            if (!validate_time($open_time, 'H:i') || !validate_time($close_time, 'H:i')) {
                $errors[] = "Please enter valid opening and closing times for {$day}.";
                continue;
            }

            if (strtotime($open_time) >= strtotime($close_time)) {
                $errors[] = "{$day}: opening time must be earlier than closing time.";
                continue;
            }

            $processed_hours[] = ['day' => $day, 'open' => $open_time, 'close' => $close_time, 'closed' => false];
        }

        if (!empty($errors)) {
            $_SESSION['availability_form'] = $hours_input;
            set_flash_message(implode(' ', $errors), 'error');
        } else {
            set_setting('business_hours', json_encode($processed_hours));
            set_flash_message('Availability hours updated.', 'success');
        }

        header('Location: ' . $_SERVER['PHP_SELF'] . '#availability');
        exit;
    }

    if ($post_action === 'update_notifications') {
        verify_csrf_token($_POST['csrf_token']);

        $email_enabled = !empty($_POST['notifications_email_enabled']) ? '1' : '0';
        $sms_enabled = !empty($_POST['notifications_sms_enabled']) ? '1' : '0';

        set_setting('notifications_email_enabled', $email_enabled);
        set_setting('notifications_sms_enabled', $sms_enabled);

        set_flash_message('Notification preferences saved.', 'success');
        header('Location: ' . $_SERVER['PHP_SELF'] . '#notifications');
        exit;
    }

    if ($post_action === 'update_integrations') {
        verify_csrf_token($_POST['csrf_token']);

        $ga_id = trim($_POST['google_analytics_id'] ?? '');
        $tawk_id = trim($_POST['tawk_to_widget_id'] ?? '');

        // Validate GA4 Measurement ID format (G-XXXXXXXXXX)
        if (!empty($ga_id) && !preg_match('/^G-[A-Z0-9]+$/', $ga_id)) {
            set_flash_message('Invalid Google Analytics Measurement ID format. It should look like G-XXXXXXXXXX.', 'error');
            header('Location: ' . $_SERVER['PHP_SELF'] . '#integrations');
            exit;
        }

        set_setting('google_analytics_id', $ga_id);
        set_setting('tawk_to_widget_id', $tawk_id);

        set_flash_message('Integration settings saved successfully.', 'success');
        header('Location: ' . $_SERVER['PHP_SELF'] . '#integrations');
        exit;
    }

    if ($post_action === 'add_admin') {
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
    
    if ($post_action === 'update_admin') {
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

$business_settings = get_settings(
    ['business_name', 'business_phone', 'business_email', 'business_address'],
    [
        'business_name' => BUSINESS_NAME,
        'business_phone' => BUSINESS_PHONE,
        'business_email' => ADMIN_EMAIL,
        'business_address' => BUSINESS_ADDRESS
    ]
);

$notification_settings = get_settings(
    ['notifications_email_enabled', 'notifications_sms_enabled'],
    [
        'notifications_email_enabled' => '1',
        'notifications_sms_enabled' => '0'
    ]
);

$integration_settings = get_settings(
    ['google_analytics_id', 'tawk_to_widget_id'],
    [
        'google_analytics_id' => defined('GOOGLE_ANALYTICS_ID') ? GOOGLE_ANALYTICS_ID : '',
        'tawk_to_widget_id' => defined('TAWK_TO_WIDGET_ID') ? TAWK_TO_WIDGET_ID : ''
    ]
);

$service_area_settings = get_settings(
    ['service_area_headline', 'service_area_intro', 'service_area_locations', 'service_area_radius', 'service_area_note'],
    [
        'service_area_headline' => 'Current Service Area',
        'service_area_intro' => 'Lawrence Jackson Lawn Service proudly serves the St. Louis metropolitan area, including:',
        'service_area_locations' => json_encode(['St. Louis City', 'St. Louis County', 'St. Charles County', 'Jefferson County']),
        'service_area_radius' => '30 miles from downtown St. Louis',
        'service_area_note' => 'Interactive map with radius selector for service area configuration.'
    ]
);

$service_area_locations = json_decode($service_area_settings['service_area_locations'], true);
if (!is_array($service_area_locations)) {
    $service_area_locations = [];
}
$service_area_new_location = '';

if (!empty($_SESSION['service_area_form'])) {
    $service_form = $_SESSION['service_area_form'];
    $service_area_settings['service_area_headline'] = $service_form['service_area_headline'] ?? $service_area_settings['service_area_headline'];
    $service_area_settings['service_area_intro'] = $service_form['service_area_intro'] ?? $service_area_settings['service_area_intro'];
    $service_area_settings['service_area_radius'] = $service_form['service_area_radius'] ?? $service_area_settings['service_area_radius'];
    $service_area_settings['service_area_note'] = $service_form['service_area_note'] ?? $service_area_settings['service_area_note'];
    $session_locations = $service_form['service_area_locations'] ?? '';
    $service_area_locations = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $session_locations)));
    $service_area_new_location = $service_form['service_area_new_location'] ?? '';
    if (!empty($service_area_new_location)) {
        $service_area_locations[] = trim($service_area_new_location);
    }
    $service_area_locations = array_values(array_unique($service_area_locations));
    unset($_SESSION['service_area_form']);
}

$service_area_default_locations = ['St. Louis City', 'St. Louis County', 'St. Charles County', 'Jefferson County'];
$service_area_location_options = array_values(array_unique(array_merge($service_area_default_locations, $service_area_locations)));

$availability_defaults = [
    ['day' => 'Monday', 'open' => '07:00', 'close' => '19:00', 'closed' => false],
    ['day' => 'Tuesday', 'open' => '07:00', 'close' => '19:00', 'closed' => false],
    ['day' => 'Wednesday', 'open' => '07:00', 'close' => '19:00', 'closed' => false],
    ['day' => 'Thursday', 'open' => '07:00', 'close' => '19:00', 'closed' => false],
    ['day' => 'Friday', 'open' => '07:00', 'close' => '19:00', 'closed' => false],
    ['day' => 'Saturday', 'open' => '07:00', 'close' => '19:00', 'closed' => false],
    ['day' => 'Sunday', 'open' => '00:00', 'close' => '00:00', 'closed' => true]
];

$availability_settings = get_setting('business_hours', json_encode($availability_defaults));
$business_hours = json_decode($availability_settings, true);
if (!is_array($business_hours)) {
    $business_hours = $availability_defaults;
}

if (!empty($_SESSION['availability_form'])) {
    $hours_from_session = $_SESSION['availability_form'];
    $business_hours = [];
    foreach ($availability_defaults as $default) {
        $day = $default['day'];
        $row = $hours_from_session[$day] ?? [];
        $closed = !empty($row['closed']);
        $open = trim($row['open'] ?? $default['open']);
        $close = trim($row['close'] ?? $default['close']);
        $business_hours[] = [
            'day' => $day,
            'open' => $closed ? $default['open'] : $open,
            'close' => $closed ? $default['close'] : $close,
            'closed' => $closed
        ];
    }
    unset($_SESSION['availability_form']);
}

if (!function_exists('format_admin_phone')) {
    function format_admin_phone($value) {
        $digits = preg_replace('/[^0-9]/', '', (string) $value);

        if (strlen($digits) === 11 && $digits[0] === '1') {
            $digits = substr($digits, 1);
        }

        if (strlen($digits) !== 10) {
            return $value;
        }

        return sprintf('(%s) %s-%s', substr($digits, 0, 3), substr($digits, 3, 3), substr($digits, 6));
    }
}

$business_settings['business_phone_formatted'] = format_admin_phone($business_settings['business_phone']);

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
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/admin-panel.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/redesign/portal.css?v=arch">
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
                <button class="tab-btn active" data-tab="business">Business Info</button>
                <button class="tab-btn" data-tab="service-area">Service Area</button>
                <button class="tab-btn" data-tab="availability">Availability</button>
                <button class="tab-btn" data-tab="notifications">Notifications</button>
                <button class="tab-btn" data-tab="integrations">Integrations</button>
                <button class="tab-btn" data-tab="users">Admin Users</button>
            </div>
            
            <!-- Tab Content -->
            <div class="tabs-content">
                <!-- Business Info Tab -->
                <div id="business-tab" class="tab-content active">
                    <div class="settings-section">
                        <h3>Business Information</h3>
                        <form method="POST" class="settings-form">
                            <input type="hidden" name="action" value="update_business_info">
                            <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                            <div class="settings-form-grid">
                                <div class="form-group">
                                    <label for="business_name">Business Name *</label>
                                    <input type="text" id="business_name" name="business_name" value="<?php echo htmlspecialchars($business_settings['business_name']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="business_phone">Phone *</label>
                                    <input type="tel" id="business_phone" name="business_phone" value="<?php echo htmlspecialchars($business_settings['business_phone_formatted']); ?>" placeholder="(314) 258-3229" required>
                                </div>
                                <div class="form-group">
                                    <label for="business_email">Email *</label>
                                    <input type="email" id="business_email" name="business_email" value="<?php echo htmlspecialchars($business_settings['business_email']); ?>" required>
                                </div>
                                <div class="form-group span-2">
                                    <label for="business_address">Address *</label>
                                    <textarea id="business_address" name="business_address" rows="2" required><?php echo htmlspecialchars($business_settings['business_address']); ?></textarea>
                                </div>
                            </div>
                            <div class="settings-actions">
                                <button type="submit" class="btn btn-primary">Save Business Info</button>
                                <p class="settings-footnote">This information appears on the public website and in client communications.</p>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Service Area Tab -->
                <div id="service-area-tab" class="tab-content">
                    <div class="settings-section">
                        <h3>Service Area</h3>
                        <form method="POST" class="settings-form">
                            <input type="hidden" name="action" value="update_service_area">
                            <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                            <div class="settings-form-grid">
                                <div class="form-group">
                                    <label for="service_area_headline">Headline *</label>
                                    <input type="text" id="service_area_headline" name="service_area_headline" value="<?php echo htmlspecialchars($service_area_settings['service_area_headline']); ?>" required>
                                </div>
                                <div class="form-group span-2">
                                    <label for="service_area_intro">Introductory Text *</label>
                                    <textarea id="service_area_intro" name="service_area_intro" rows="2" required><?php echo htmlspecialchars($service_area_settings['service_area_intro']); ?></textarea>
                                </div>
                                <div class="form-group span-2">
                                    <label for="service_area_locations">Service Locations *</label>
                                    <select id="service_area_locations" name="service_area_locations[]" multiple size="6" class="multi-select" required>
                                        <?php foreach ($service_area_location_options as $option): ?>
                                            <option value="<?php echo htmlspecialchars($option); ?>" <?php echo in_array($option, $service_area_locations, true) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($option); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="field-hint">Hold Ctrl (Windows) or Command (Mac) to select multiple areas.</span>
                                </div>
                                <div class="form-group">
                                    <label for="service_area_new_location">Add New Location</label>
                                    <input type="text" id="service_area_new_location" name="service_area_new_location" value="<?php echo htmlspecialchars($service_area_new_location); ?>" placeholder="e.g., Madison County">
                                    <span class="field-hint">Optional — add neighborhoods or counties not listed above.</span>
                                </div>
                                <div class="form-group">
                                    <label for="service_area_radius">Service Radius *</label>
                                    <input type="text" id="service_area_radius" name="service_area_radius" value="<?php echo htmlspecialchars($service_area_settings['service_area_radius']); ?>" required>
                                </div>
                                <div class="form-group span-2">
                                    <label for="service_area_note">Customer Note</label>
                                    <textarea id="service_area_note" name="service_area_note" rows="2" placeholder="Share booking tips, turnaround expectations, or special perks."><?php echo htmlspecialchars($service_area_settings['service_area_note']); ?></textarea>
                                </div>
                            </div>
                            <div class="settings-actions">
                                <button type="submit" class="btn btn-primary">Save Service Area</button>
                                <p class="settings-footnote">This content appears across the public site and informs clients which neighborhoods you cover.</p>
                            </div>
                        </form>
                        <div class="service-area-preview">
                            <h4><?php echo htmlspecialchars($service_area_settings['service_area_headline']); ?></h4>
                            <p><?php echo nl2br(htmlspecialchars($service_area_settings['service_area_intro'])); ?></p>
                            <?php if (!empty($service_area_locations)): ?>
                                <ul>
                                    <?php foreach ($service_area_locations as $location): ?>
                                        <li><?php echo htmlspecialchars($location); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                            <p class="service-radius"><?php echo htmlspecialchars($service_area_settings['service_area_radius']); ?></p>
                            <?php if (!empty($service_area_settings['service_area_note'])): ?>
                                <p class="service-note"><strong>Enhancement:</strong> <?php echo htmlspecialchars($service_area_settings['service_area_note']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Availability Tab -->
                <div id="availability-tab" class="tab-content">
                    <div class="settings-section">
                        <h3>Business Hours</h3>
                        <form method="POST" class="settings-form availability-form">
                            <input type="hidden" name="action" value="update_availability">
                            <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                            <div class="hours-table-wrapper">
                                <table class="hours-table">
                                    <thead>
                                        <tr>
                                            <th>Day</th>
                                            <th>Opens</th>
                                            <th>Closes</th>
                                            <th class="center">Closed</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($business_hours as $hours): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($hours['day']); ?></td>
                                                <td>
                                                    <input type="time" name="hours[<?php echo htmlspecialchars($hours['day']); ?>][open]" value="<?php echo htmlspecialchars($hours['open']); ?>" <?php echo !empty($hours['closed']) ? 'disabled' : ''; ?>>
                                                </td>
                                                <td>
                                                    <input type="time" name="hours[<?php echo htmlspecialchars($hours['day']); ?>][close]" value="<?php echo htmlspecialchars($hours['close']); ?>" <?php echo !empty($hours['closed']) ? 'disabled' : ''; ?>>
                                                </td>
                                                <td class="center">
                                                    <label class="checkbox-toggle">
                                                        <input type="checkbox" name="hours[<?php echo htmlspecialchars($hours['day']); ?>][closed]" value="1" <?php echo !empty($hours['closed']) ? 'checked' : ''; ?> onchange="toggleHoursRow(this)">
                                                        <span></span>
                                                    </label>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="settings-actions">
                                <button type="submit" class="btn btn-primary">Save Availability</button>
                                <p class="settings-footnote">Adjust the hours your crew is available for on-site work. Closing a day removes it from booking options.</p>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Notifications Tab -->
                <div id="notifications-tab" class="tab-content">
                    <div class="settings-section">
                        <h3>Notification Settings</h3>
                        <form method="POST" class="settings-form">
                            <input type="hidden" name="action" value="update_notifications">
                            <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                            <div class="settings-toggle-list">
                                <label class="toggle-item">
                                    <div class="toggle-info">
                                        <span class="toggle-title">Email Notifications</span>
                                        <span class="toggle-description">Send automated emails for booking confirmations, schedule changes, and reminders.</span>
                                    </div>
                                    <span class="toggle-control">
                                        <input type="checkbox" name="notifications_email_enabled" value="1" <?php echo $notification_settings['notifications_email_enabled'] === '1' ? 'checked' : ''; ?>>
                                        <span class="toggle-slider"></span>
                                    </span>
                                </label>
                                <label class="toggle-item">
                                    <div class="toggle-info">
                                        <span class="toggle-title">SMS Notifications <span class="badge badge-soft">Beta</span></span>
                                        <span class="toggle-description">Enable text messages for appointment reminders and updates. We’ll let you know when carriers approve your number.</span>
                                    </div>
                                    <span class="toggle-control">
                                        <input type="checkbox" name="notifications_sms_enabled" value="1" <?php echo $notification_settings['notifications_sms_enabled'] === '1' ? 'checked' : ''; ?>>
                                        <span class="toggle-slider"></span>
                                    </span>
                                </label>
                            </div>
                            <div class="settings-actions">
                                <button type="submit" class="btn btn-primary">Save Notification Preferences</button>
                                <p class="settings-footnote">Email alerts send immediately. SMS alerts will activate automatically once your messaging profile is verified.</p>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Integrations Tab -->
                <div id="integrations-tab" class="tab-content">
                    <div class="settings-section">
                        <h3>Third-Party Integrations</h3>
                        <form method="POST" class="settings-form">
                            <input type="hidden" name="action" value="update_integrations">
                            <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                            <div class="settings-form-grid">
                                <div class="form-group span-2">
                                    <label for="google_analytics_id">Google Analytics 4 Measurement ID</label>
                                    <input type="text" id="google_analytics_id" name="google_analytics_id" value="<?php echo htmlspecialchars($integration_settings['google_analytics_id']); ?>" placeholder="G-XXXXXXXXXX">
                                    <span class="field-hint">Enter your GA4 Measurement ID to track website traffic. Find it in Google Analytics under Admin > Data Streams > your stream.</span>
                                </div>
                                <div class="form-group span-2">
                                    <label for="tawk_to_widget_id">Tawk.to Widget ID</label>
                                    <input type="text" id="tawk_to_widget_id" name="tawk_to_widget_id" value="<?php echo htmlspecialchars($integration_settings['tawk_to_widget_id']); ?>" placeholder="xxxxxxxxxxxxxxxxxxxxxxxx/xxxxxxxx">
                                    <span class="field-hint">Enter your Tawk.to widget ID to enable live chat. Find it in your Tawk.to dashboard under Administration > Chat Widget.</span>
                                </div>
                            </div>
                            <div class="settings-actions">
                                <button type="submit" class="btn btn-primary">Save Integrations</button>
                                <p class="settings-footnote">These integrations help you track visitors and provide live chat support on your website.</p>
                            </div>
                        </form>
                    </div>

                    <div class="settings-section">
                        <h3>How to Get Your Google Analytics ID</h3>
                        <ol class="setup-steps">
                            <li>Go to <a href="https://analytics.google.com" target="_blank" rel="noopener">Google Analytics</a> and sign in</li>
                            <li>Click <strong>Admin</strong> (gear icon) in the bottom left</li>
                            <li>Under <strong>Property</strong>, click <strong>Data Streams</strong></li>
                            <li>Click on your web stream (or create one if you haven't)</li>
                            <li>Copy the <strong>Measurement ID</strong> (starts with G-)</li>
                            <li>Paste it in the field above and save</li>
                        </ol>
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
    
    <script src="<?php echo BASE_URL; ?>/assets/js/admin.js"></script>
</body>
</html>
