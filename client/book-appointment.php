<?php
/**
 * Appointment Booking Page
 *
 * Purpose: Multi-step appointment booking wizard for clients
 * Dependencies: Requires 'auth.php', 'security.php', 'db.php' for authentication and database operations
 * Usage: Accessible only to logged-in clients for booking lawn care appointments
 *
 * @author Lawrence Jackson Lawn Service - Phase 7: Appointment Booking System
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
require_once __DIR__ . '/../includes/email.php';

// Initialize session
init_session();

// Require login to access booking page
require_login();

// Get current user data
$user = get_current_user_data();
$user_id = get_current_user_id();

// Initialize variables
$errors = [];
$success = false;
$form_data = [];
$current_step = isset($_POST['current_step']) ? (int)$_POST['current_step'] : 1;

// Fetch active services for booking
$services = fetch_all("SELECT id, name, description, base_price FROM services WHERE active = TRUE ORDER BY display_order ASC", []);

function render_service_icon(string $service_name): string {
    $name = strtolower($service_name);

    $icons = [
        'mow' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M5 15a3 3 0 0 1 3-3h4.59l-1.3-3.25a1 1 0 0 1 .93-1.37h1.78l1.2 3h1.8a1 1 0 0 1 0 2h-.97l1.15 3H20v2h-1a3 3 0 0 1-6 0H9a3 3 0 0 1-6 0 3 3 0 0 1 2-2.83V15zm2.17 1a3 3 0 0 1 5.66 0H7.17zM6 18a1 1 0 1 0-1-1 1 1 0 0 0 1 1zm10 0a1 1 0 1 0-1-1 1 1 0 0 0 1 1z"/></svg>',
        'fertil' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M18 3H6a1 1 0 0 0-1 1v16l7-3 7 3V4a1 1 0 0 0-1-1zm-8.5 8.5a.75.75 0 1 1 .75-.75.75.75 0 0 1-.75.75zm3 2a.75.75 0 1 1 .75-.75.75.75 0 0 1-.75.75zm1-5a.75.75 0 1 1 .75-.75.75.75 0 0 1-.75.75zm-2.5-1a.75.75 0 1 1 .75-.75.75.75 0 0 1-.75.75z"/></svg>',
        'aerat' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M4 8c0-2.21 2.02-4 4.5-4H18a1 1 0 0 1 0 2H8.5C7.12 6 6 6.9 6 8s1.12 2 2.5 2H17a3 3 0 0 1 0 6h-1.5a1 1 0 0 1 0-2H17c.83 0 1.5-.45 1.5-1s-.67-1-1.5-1H8.5C6.02 12 4 10.21 4 8zm2 8a1 1 0 0 1 1-1h3.5a1 1 0 0 1 0 2H7a1 1 0 0 1-1-1z"/></svg>',
        'weed' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M11 21v-4.17l-1.88 1.88-1.41-1.41L11 13v-2.17l-1.88 1.88-1.41-1.41L11 8V4h2v4l3.29-3.29 1.41 1.41L13 10.83V13l3.29-3.29 1.41 1.41L13 15.83V21z"/></svg>',
        'package' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M3 7.2 12 12l9-4.8-9-4.8-9 4.8zm0 2.3v7.3l9 4.8v-7.3l-9-4.8zm18 0-9 4.8v7.3l9-4.8v-7.3z"/></svg>',
        'landsc' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M15.5 4a2.5 2.5 0 0 0-2.06 1.1L11 9.5 7.06 5.1a2.5 2.5 0 0 0-3.88 3.1l4.42 5.9L4 17.5 6.5 20l3.6-3.6 5.9 4.42a2.5 2.5 0 0 0 3.1-3.88L15.5 13l4.4-2.44a2.5 2.5 0 0 0-2.4-4.38L13 8.5 14.9 5.9A2.5 2.5 0 0 0 15.5 4z"/></svg>',
        'soil' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a5 5 0 0 0-5 5v2H5a1 1 0 0 0-1 1v2.59l-1.7 1.7a1 1 0 0 0 0 1.42l2 2a1 1 0 0 0 1.42 0L8 15.41V21a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V9a7 7 0 0 0-7-7zm0 2a5 5 0 0 1 5 5v1H9V7a3 3 0 0 1 3-3z"/></svg>',
        'default' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a5 5 0 0 1 5 5c0 3.75-5 9-5 9s-5-5.25-5-9a5 5 0 0 1 5-5zm0 6.5a1.5 1.5 0 1 0-1.5-1.5A1.5 1.5 0 0 0 12 8.5zM7 19h10v2H7z"/></svg>',
    ];

    foreach (['mow', 'fertil', 'aerat', 'weed', 'package', 'landsc', 'soil'] as $key) {
        if (strpos($name, $key) !== false) {
            return $icons[$key];
        }
    }

    return $icons['default'];
}

// Fetch user's existing properties
$properties = fetch_all("SELECT id, address, city, state, zip_code, property_size FROM properties WHERE user_id = ? ORDER BY created_at ASC", [$user_id]);

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle step navigation for non-JS fallback
    if (isset($_POST['next_step'])) {
        $current_step = min($current_step + 1, 4);
        $form_data = $_POST;
    } elseif (isset($_POST['prev_step'])) {
        $current_step = max($current_step - 1, 1);
        $form_data = $_POST;
    } else {
    // CSRF validation
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors['general'] = 'Security validation failed. Please try again.';
        log_auth_event('csrf_failure', ['form' => 'booking', 'user_id' => $user_id]);
    } else {
        // Step 1: Service Selection
        $service_id = sanitize_int($_POST['service_id'] ?? 0);
        if (empty($service_id) || !validate_required($service_id)) {
            $errors['service_id'] = 'Please select a service';
        } else {
            // Verify service exists and is active
            $service = fetch_one("SELECT id, name, base_price FROM services WHERE id = ? AND active = TRUE", [$service_id]);
            if (!$service) {
                $errors['service_id'] = 'Invalid service selection';
            }
        }

        // Step 2: Property Details
        $property_id = sanitize_int($_POST['property_id'] ?? 0);
        $is_new_property = ($_POST['property_choice'] ?? '') === 'new';

        if ($is_new_property) {
            // Validate new property fields
            $address = sanitize_string($_POST['address'] ?? '');
            $city = sanitize_string($_POST['city'] ?? 'St. Louis');
            $state = sanitize_string($_POST['state'] ?? 'MO');
            $zip_code = sanitize_string($_POST['zip_code'] ?? '');
            $property_size = sanitize_string($_POST['property_size'] ?? '');
            $lawn_condition = sanitize_string($_POST['lawn_condition'] ?? '');
            // Handle "Not Sure" option by treating it as empty for validation
            if ($lawn_condition === 'not-sure') {
                $lawn_condition = '';
            }
            $special_instructions = sanitize_string($_POST['special_instructions'] ?? '');
            
            // Handle photo uploads
            $photo_paths = [];
            if (isset($_FILES['photos']) && !empty($_FILES['photos']['name'][0])) {
                $upload_dir = '../uploads/property-photos/';
                
                // Create upload directory if it doesn't exist
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                // Process each uploaded file
                foreach ($_FILES['photos']['name'] as $key => $name) {
                    if ($_FILES['photos']['error'][$key] === UPLOAD_ERR_OK) {
                        $tmp_name = $_FILES['photos']['tmp_name'][$key];
                        $file_size = $_FILES['photos']['size'][$key];
                        $file_type = $_FILES['photos']['type'][$key];
                        
                        // Validate file type (only images)
                        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                        if (!in_array($file_type, $allowed_types)) {
                            $errors['photos'] = 'Only JPG, PNG, GIF, and WebP images are allowed';
                            break;
                        }
                        
                        // Validate file size (max 5MB)
                        if ($file_size > 5 * 1024 * 1024) {
                            $errors['photos'] = 'Photos must be smaller than 5MB each';
                            break;
                        }
                        
                        // Generate unique filename
                        $file_extension = pathinfo($name, PATHINFO_EXTENSION);
                        $unique_filename = uniqid('prop_', true) . '.' . $file_extension;
                        $upload_path = $upload_dir . $unique_filename;
                        
                        // Move uploaded file
                        if (move_uploaded_file($tmp_name, $upload_path)) {
                            $photo_paths[] = $upload_path;
                        } else {
                            $errors['photos'] = 'Failed to upload photo. Please try again.';
                            break;
                        }
                    }
                }
                
                // Limit to 3 photos
                if (count($photo_paths) > 3) {
                    $errors['photos'] = 'You can upload up to 3 photos only';
                }
            }

            if (!validate_required($address) || !validate_length($address, 5, 255)) {
                $errors['address'] = 'Please enter a valid address (5-255 characters)';
            }

            if (!validate_required($city) || !validate_length($city, 2, 100)) {
                $errors['city'] = 'Please enter a valid city name (2-100 characters)';
            }

            if (!validate_required($state) || !validate_length($state, 2, 2)) {
                $errors['state'] = 'Please enter a valid 2-letter state code';
            }

            if (!validate_required($zip_code) || !preg_match('/^\d{5}(-\d{4})?$/', $zip_code)) {
                $errors['zip_code'] = 'Please enter a valid ZIP code (e.g., 63101 or 63101-1234)';
            }

            if (!empty($property_size) && !validate_enum($property_size, ['small', 'medium', 'large'])) {
                $errors['property_size'] = 'Please select a valid property size';
            }

            if (!empty($lawn_condition) && !validate_enum($lawn_condition, ['excellent', 'good', 'fair', 'poor'])) {
                $errors['lawn_condition'] = 'Please select a valid lawn condition';
            }
        } else {
            // Validate existing property selection
            $property_id = sanitize_int($_POST['property_id'] ?? 0);
            if (empty($property_id)) {
                $errors['property_id'] = 'Please select a property';
            } else {
                // Verify property belongs to user
                $property = fetch_one("SELECT id FROM properties WHERE id = ? AND user_id = ?", [$property_id, $user_id]);
                if (!$property) {
                    $errors['property_id'] = 'Invalid property selection';
                }
            }
        }

        // Step 3: Schedule
        $appointment_date = sanitize_string($_POST['appointment_date'] ?? '');
        $appointment_time = sanitize_string($_POST['appointment_time'] ?? '');
        $notes = sanitize_string($_POST['notes'] ?? '');

        if (!validate_required($appointment_date) || !validate_date($appointment_date, 'Y-m-d')) {
            $errors['appointment_date'] = 'Please select a valid date';
        } elseif (strtotime($appointment_date) < strtotime('tomorrow')) {
            $errors['appointment_date'] = 'Appointment date must be at least tomorrow';
        }

        if (!validate_required($appointment_time) || !validate_time($appointment_time, 'H:i')) {
            $errors['appointment_time'] = 'Please select a valid time';
        } else {
            // Convert time to H:i:s format for database
            $appointment_time .= ':00';
        }

        // Step 4: Terms confirmation
        if (empty($_POST['terms_accepted'])) {
            $errors['terms'] = 'You must accept the terms and conditions to book an appointment';
        }

        // If no errors, proceed with booking
        if (empty($errors)) {
            try {
                // Check availability
                $availability_check = fetch_one(
                    "SELECT COUNT(*) as conflict_count FROM appointments
                     WHERE appointment_date = ? AND appointment_time = ?
                     AND status IN ('pending', 'confirmed', 'in_progress')",
                    [$appointment_date, $appointment_time]
                );

                if ($availability_check['conflict_count'] > 0) {
                    $errors['availability'] = 'This time slot is no longer available. Please select a different time.';
                } else {
                    // Create property if new
                    if ($is_new_property) {
                        $property_id = execute_insert(
                            "INSERT INTO properties (user_id, address, city, state, zip_code, property_size, lawn_condition, special_instructions, photo_paths)
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
                            [$user_id, $address, $city, $state, $zip_code, $property_size, $lawn_condition, $special_instructions, json_encode($photo_paths)]
                        );
                    }

                    // Calculate estimated cost
                    $base_price = $service['base_price'];
                    $size_multiplier = 1.0; // Default multiplier

                    if ($is_new_property) {
                        // Use property size from new property form
                        if (!empty($property_size)) {
                            switch ($property_size) {
                                case 'small':
                                    $size_multiplier = 1.0;
                                    break;
                                case 'medium':
                                    $size_multiplier = 1.2;
                                    break;
                                case 'large':
                                    $size_multiplier = 1.5;
                                    break;
                            }
                        }
                    } else {
                        // Fetch property size from existing property
                        $existing_property = fetch_one("SELECT property_size FROM properties WHERE id = ? AND user_id = ?", [$property_id, $user_id]);
                        if ($existing_property && !empty($existing_property['property_size'])) {
                            switch ($existing_property['property_size']) {
                                case 'small':
                                    $size_multiplier = 1.0;
                                    break;
                                case 'medium':
                                    $size_multiplier = 1.2;
                                    break;
                                case 'large':
                                    $size_multiplier = 1.5;
                                    break;
                            }
                        }
                    }

                    $estimated_cost = $base_price * $size_multiplier;

                    // Create appointment
                    $appointment_id = execute_insert(
                        "INSERT INTO appointments (user_id, property_id, service_id, appointment_date, appointment_time, status, estimated_cost, notes)
                         VALUES (?, ?, ?, ?, ?, 'pending', ?, ?)",
                        [$user_id, $property_id, $service_id, $appointment_date, $appointment_time, $estimated_cost, $notes]
                    );

                    // Log booking event
                    log_auth_event('appointment_booked', [
                        'appointment_id' => $appointment_id,
                        'service_id' => $service_id,
                        'appointment_date' => $appointment_date
                    ]);

                    // Send confirmation email
                    $email_sent = send_appointment_confirmation($appointment_id);
                    
                    if ($email_sent) {
                        // Set success message with email confirmation
                        set_flash_message('Appointment request submitted! Check your email for confirmation details.', 'success');
                    } else {
                        // Email failed but booking succeeded
                        error_log("Failed to send appointment confirmation email for appointment ID: {$appointment_id}");
                        set_flash_message('Appointment request submitted! We\'ll call you within 24 hours to confirm.', 'success');
                    }
                    
                    header('Location: dashboard.php');
                    exit;

                }
            } catch (Exception $e) {
                error_log('Booking failed: ' . $e->getMessage());
                $errors['general'] = 'An error occurred while processing your booking. Please try again.';
            }
        }

        // Store form data to repopulate form on error
        $form_data = $_POST;
        }
    }
}

// Include header
$page_title = 'Book Appointment';
$page_description = 'Schedule your lawn care service with Lawrence Jackson Lawn Service';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/../includes/partials/meta-tags.php'; ?>
    <?php render_meta_tags($page_title, $page_description); ?>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/client-portal.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/booking-form.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/redesign/portal.css?v=arch">
</head>
<body>
<?php include __DIR__ . '/../includes/partials/header.php'; ?>
<?php include __DIR__ . '/../includes/partials/flash-messages.php'; ?>

<div class="container">
    <div class="booking-container">
        <div class="booking-header">
            <div class="progress-indicator">
                <div class="progress-line"></div>
                <div class="step <?php echo $current_step === 1 ? 'active' : ($current_step > 1 ? 'completed' : ''); ?>" data-step="1">
                    <span class="step-number">1</span>
                    <span class="step-label">Service</span>
                </div>
                <div class="step <?php echo $current_step === 2 ? 'active' : ($current_step > 2 ? 'completed' : ''); ?>" data-step="2">
                    <span class="step-number">2</span>
                    <span class="step-label">Property</span>
                </div>
                <div class="step <?php echo $current_step === 3 ? 'active' : ($current_step > 3 ? 'completed' : ''); ?>" data-step="3">
                    <span class="step-number">3</span>
                    <span class="step-label">Schedule</span>
                </div>
                <div class="step <?php echo $current_step === 4 ? 'active' : ''; ?>" data-step="4">
                    <span class="step-number">4</span>
                    <span class="step-label">Confirm</span>
                </div>
            </div>
            <h1>Book Your Lawn Service</h1>
            <p>Get your free quote in under 2 minutes</p>
        </div>

        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($errors['general']); ?>
            </div>
        <?php endif; ?>

        <form class="booking-form" id="bookingForm" method="post" action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
            <input type="hidden" name="current_step" value="<?php echo $current_step; ?>">

            <!-- Step 1: Service Selection -->
            <div class="form-step <?php echo $current_step === 1 ? 'active' : ''; ?>" id="step1">
                <h2>What service do you need?</h2>
                <?php if (!empty($errors['service_id'])): ?>
                    <div class="form-error"><?php echo htmlspecialchars($errors['service_id']); ?></div>
                <?php endif; ?>

                <div class="service-options">
                    <?php foreach ($services as $service): ?>
                        <label class="service-option" data-service-id="<?php echo $service['id']; ?>" for="service_<?php echo $service['id']; ?>">
                            <div class="service-icon"><?php echo render_service_icon($service['name']); ?></div>
                            <h3><?php echo htmlspecialchars($service['name']); ?></h3>
                            <p><?php echo htmlspecialchars($service['description']); ?></p>
                            <p class="price">Starting at $<?php echo number_format($service['base_price'], 2); ?></p>
                            <input type="radio" name="service_id" value="<?php echo $service['id']; ?>" id="service_<?php echo $service['id']; ?>">
                        </label>
                    <?php endforeach; ?>
                </div>

                <p class="help-text">Not sure? <a href="#" class="recommendation-link">Let us recommend</a></p>

                <div class="form-actions">
                    <?php if ($current_step > 1): ?>
                        <button type="submit" name="prev_step" class="btn-prev">Back</button>
                    <?php endif; ?>
                    <button type="submit" name="next_step" class="btn-next">Continue</button>
                    <noscript>
                        <p class="help-text">JavaScript is disabled. Use the buttons to navigate between steps.</p>
                    </noscript>
                </div>
            </div>

            <!-- Step 2: Property Details -->
            <div class="form-step <?php echo $current_step === 2 ? 'active' : ''; ?>" id="step2">
                <h2>Tell us about your property</h2>

                <?php if (!empty($errors['property_id'])): ?>
                    <div class="form-error"><?php echo htmlspecialchars($errors['property_id']); ?></div>
                <?php endif; ?>

                <?php if (!empty($properties)): ?>
                    <div class="property-selection">
                        <h3>Select an existing property</h3>
                        <div class="property-selector">
                            <?php foreach ($properties as $property): ?>
                                <label class="property-card-option" data-property-id="<?php echo $property['id']; ?>" for="property_<?php echo $property['id']; ?>">
                                    <div class="property-address">
                                        <?php echo htmlspecialchars($property['address']); ?>,
                                        <?php echo htmlspecialchars($property['city']); ?>,
                                        <?php echo htmlspecialchars($property['state']); ?>
                                        <?php echo htmlspecialchars($property['zip_code']); ?>
                                    </div>
                                    <?php if (!empty($property['property_size'])): ?>
                                        <div class="property-size">Size: <?php echo ucfirst(htmlspecialchars($property['property_size'])); ?></div>
                                    <?php endif; ?>
                                    <input type="radio" name="property_id" value="<?php echo $property['id']; ?>" id="property_<?php echo $property['id']; ?>">
                                </label>
                            <?php endforeach; ?>

                            <label class="property-card-option add-new-property" data-property-id="new" for="property_choice_new">
                                <div class="property-address">+ Add new property</div>
                                <input type="radio" name="property_choice" value="new" id="property_choice_new">
                            </label>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="property-form" id="new-property-form" style="display: none;">
                    <?php if (empty($properties)): ?>
                        <h3>Property Information</h3>
                    <?php else: ?>
                        <h3>New Property Details</h3>
                    <?php endif; ?>

                    <?php if (!empty($errors['address'])): ?>
                        <div class="form-error"><?php echo htmlspecialchars($errors['address']); ?></div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="address">Property Address *</label>
                        <input type="text" id="address" name="address" required
                               value="<?php echo htmlspecialchars($form_data['address'] ?? ''); ?>"
                               placeholder="123 Main St, St. Louis, MO">
                    </div>

                    <div class="form-row">
                        <?php if (!empty($errors['city'])): ?>
                            <div class="form-error"><?php echo htmlspecialchars($errors['city']); ?></div>
                        <?php endif; ?>
                        <div class="form-group">
                            <label for="city">City *</label>
                            <input type="text" id="city" name="city" required
                                   value="<?php echo htmlspecialchars($form_data['city'] ?? 'St. Louis'); ?>"
                                   placeholder="St. Louis">
                        </div>

                        <?php if (!empty($errors['state'])): ?>
                            <div class="form-error"><?php echo htmlspecialchars($errors['state']); ?></div>
                        <?php endif; ?>
                        <div class="form-group">
                            <label for="state">State *</label>
                            <input type="text" id="state" name="state" required
                                   value="<?php echo htmlspecialchars($form_data['state'] ?? 'MO'); ?>"
                                   placeholder="MO" maxlength="2">
                        </div>
                    </div>

                    <?php if (!empty($errors['zip_code'])): ?>
                        <div class="form-error"><?php echo htmlspecialchars($errors['zip_code']); ?></div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="zip_code">ZIP Code *</label>
                        <input type="text" id="zip_code" name="zip_code" required
                               value="<?php echo htmlspecialchars($form_data['zip_code'] ?? ''); ?>"
                               placeholder="63101">
                    </div>

                    <?php if (!empty($errors['property_size'])): ?>
                        <div class="form-error"><?php echo htmlspecialchars($errors['property_size']); ?></div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label>Property Size</label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="property_size" value="small"
                                       <?php echo ($form_data['property_size'] ?? '') === 'small' ? 'checked' : ''; ?>>
                                <span class="radio-label">Small (<5,000 sq ft)</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="property_size" value="medium"
                                       <?php echo ($form_data['property_size'] ?? '') === 'medium' ? 'checked' : ''; ?>>
                                <span class="radio-label">Medium (5,000-10,000 sq ft)</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="property_size" value="large"
                                       <?php echo ($form_data['property_size'] ?? '') === 'large' ? 'checked' : ''; ?>>
                                <span class="radio-label">Large (>10,000 sq ft)</span>
                            </label>
                        </div>
                    </div>

                    <?php if (!empty($errors['lawn_condition'])): ?>
                        <div class="form-error"><?php echo htmlspecialchars($errors['lawn_condition']); ?></div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="lawn_condition">Current Lawn Condition</label>
                        <select id="lawn_condition" name="lawn_condition">
                            <option value="">Select condition</option>
                            <option value="excellent" <?php echo ($form_data['lawn_condition'] ?? '') === 'excellent' ? 'selected' : ''; ?>>Excellent</option>
                            <option value="good" <?php echo ($form_data['lawn_condition'] ?? '') === 'good' ? 'selected' : ''; ?>>Good</option>
                            <option value="fair" <?php echo ($form_data['lawn_condition'] ?? '') === 'fair' ? 'selected' : ''; ?>>Fair</option>
                            <option value="poor" <?php echo ($form_data['lawn_condition'] ?? '') === 'poor' ? 'selected' : ''; ?>>Poor</option>
                            <option value="not-sure" <?php echo ($form_data['lawn_condition'] ?? '') === 'not-sure' ? 'selected' : ''; ?>>Not Sure</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="special_instructions">Special Instructions</label>
                        <textarea id="special_instructions" name="special_instructions" rows="3"
                                  placeholder="Any specific concerns or requests?"><?php echo htmlspecialchars($form_data['special_instructions'] ?? ''); ?></textarea>
                    </div>

                    <?php if (!empty($errors['photos'])): ?>
                        <div class="form-error"><?php echo htmlspecialchars($errors['photos']); ?></div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="photos">Upload Photos (optional)</label>
                        <input type="file" id="photos" name="photos[]" accept="image/*" multiple>
                        <p class="help-text">Upload up to 3 photos of your lawn (max 5MB each)</p>
                        <div class="photo-preview" id="photo-preview"></div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="prev_step" class="btn-prev">Back</button>
                    <button type="submit" name="next_step" class="btn-next">Continue</button>
                </div>
            </div>

            <!-- Step 3: Schedule -->
            <div class="form-step <?php echo $current_step === 3 ? 'active' : ''; ?>" id="step3">
                <h2>When would you like service?</h2>

                <?php if (!empty($errors['appointment_date'])): ?>
                    <div class="form-error"><?php echo htmlspecialchars($errors['appointment_date']); ?></div>
                <?php endif; ?>

                <?php if (!empty($errors['appointment_time'])): ?>
                    <div class="form-error"><?php echo htmlspecialchars($errors['appointment_time']); ?></div>
                <?php endif; ?>

                <?php if (!empty($errors['availability'])): ?>
                    <div class="form-error"><?php echo htmlspecialchars($errors['availability']); ?></div>
                <?php endif; ?>

                <div class="schedule-section">
                    <div class="calendar-section">
                        <h3>Select Date</h3>
                        <div class="calendar-widget">
                            <input type="date" id="appointment_date" name="appointment_date"
                                   min="<?php echo date('Y-m-d', strtotime('tomorrow')); ?>"
                                   value="<?php echo htmlspecialchars($form_data['appointment_date'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="time-section">
                        <h3>Select Time</h3>
                        <div class="time-options">
                            <label class="time-option" data-time="08:00" for="time_08:00">
                                <h4>Morning</h4>
                                <p>8:00 AM - 12:00 PM</p>
                                <span class="availability">Available</span>
                                <input type="radio" name="appointment_time" value="08:00" id="time_08:00">
                            </label>
                            <label class="time-option" data-time="12:00" for="time_12:00">
                                <h4>Afternoon</h4>
                                <p>12:00 PM - 4:00 PM</p>
                                <span class="availability">Available</span>
                                <input type="radio" name="appointment_time" value="12:00" id="time_12:00">
                            </label>
                            <label class="time-option" data-time="16:00" for="time_16:00">
                                <h4>Evening</h4>
                                <p>4:00 PM - 7:00 PM</p>
                                <span class="availability">Available</span>
                                <input type="radio" name="appointment_time" value="16:00" id="time_16:00">
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="notes">Additional Notes</label>
                    <textarea id="notes" name="notes" rows="3"
                              placeholder="Any special requests or gate codes?"><?php echo htmlspecialchars($form_data['notes'] ?? ''); ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" name="prev_step" class="btn-prev">Back</button>
                    <button type="submit" name="next_step" class="btn-next">Continue</button>
                </div>
            </div>

            <!-- Step 4: Contact & Confirmation -->
            <div class="form-step <?php echo $current_step === 4 ? 'active' : ''; ?>" id="step4">
                <h2>Almost done! Confirm your details</h2>

                <div class="confirmation-layout">
                    <div class="contact-info">
                        <h3>Contact Information</h3>
                        <div class="info-row">
                            <span class="info-label">Full Name:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Phone Number:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user['phone']); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Email Address:</span>
                            <span class="info-value"><?php echo htmlspecialchars($user['email']); ?></span>
                        </div>
                        <p class="update-profile-text">Need to update your information? <a href="profile.php">Edit your profile</a></p>
                    </div>

                    <div class="booking-summary">
                        <h3>Booking Summary</h3>
                        <div class="summary-item">
                            <span class="label">Service:</span>
                            <span class="value" id="summary-service">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="label">Property:</span>
                            <span class="value" id="summary-address">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="label">Date & Time:</span>
                            <span class="value" id="summary-datetime">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="label">Estimated Cost:</span>
                            <span class="value" id="summary-cost">-</span>
                        </div>
                        <p class="disclaimer">Final price will be confirmed after property assessment</p>
                    </div>
                </div>

                <div class="terms-section">
                    <?php if (!empty($errors['terms'])): ?>
                        <div class="form-error"><?php echo htmlspecialchars($errors['terms']); ?></div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" id="terms" name="terms_accepted" required>
                            <span>I agree to the <a href="#" target="_blank">terms and conditions</a></span>
                        </label>
                    </div>
                    <p class="terms-text">By booking, you agree to our cancellation policy</p>
                </div>

                <div class="form-actions">
                    <button type="submit" name="prev_step" class="btn-prev">Back</button>
                    <button type="submit" class="btn-submit">Confirm Booking</button>
                </div>
            </div>
        </form>
    </div>
</div><!-- /.container -->

<?php include __DIR__ . '/../includes/partials/footer.php'; ?>

<!-- Success Modal -->
<div class="success-modal" id="success-modal">
    <div class="modal-content">
        <div class="success-icon">✓</div>
        <h2>Booking Confirmed!</h2>
        <p>We've received your request and will contact you within 24 hours to confirm details and provide an exact quote.</p>
        <div class="booking-details">
            <h3>Your Booking Details</h3>
            <p><strong>Confirmation #:</strong> <span id="confirmation-number">-</span></p>
            <p><strong>Service:</strong> <span id="modal-service">-</span></p>
            <p><strong>Date & Time:</strong> <span id="modal-datetime">-</span></p>
            <p><strong>Property:</strong> <span id="modal-address">-</span></p>
        </div>
        <div class="next-steps">
            <h3>What happens next?</h3>
            <ol>
                <li>We'll review your request</li>
                <li>We'll call to confirm details</li>
                <li>We'll arrive on scheduled date</li>
            </ol>
        </div>
        <div class="modal-actions">
            <button class="btn-secondary" onclick="window.location.href='dashboard.php'">View My Dashboard</button>
            <button class="btn-primary" onclick="window.location.href='book-appointment.php'">Book Another Service</button>
        </div>
    </div>
</div>

<script src="<?php echo BASE_URL; ?>/assets/js/booking-wizard.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (window.BookingWizard && typeof window.BookingWizard.init === 'function') {
        window.BookingWizard.init();
    }
});
</script>
</body>
</html>
