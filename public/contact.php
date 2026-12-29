<?php
/**
 * Contact Page - Lawrence Jackson Lawn Service
 * Form-prominent layout with contact methods
 * Based on design/code-exports/04-contact/contact-variant-1.html
 */

// Define security constant
define('LJ_LAWN_SERVICE', true);

// Include security headers
require_once __DIR__ . '/../includes/headers.php';

// Include configuration
require_once __DIR__ . '/../includes/config.php';

// Include security utilities
require_once __DIR__ . '/../includes/security.php';

// The notification helper checks whether PHPMailer is installed and logs delivery results.
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/email.php';

// Content helpers
require_once __DIR__ . '/../includes/content.php';

// Set page-specific variables
$page_title = 'Contact Us | Lawrence Jackson Lawn Service';
$meta_description = 'Get in touch with Lawrence Jackson Lawn Service for professional lawn care in St. Louis. Call us at 314-557-6660 or fill out our contact form for a free quote.';

// Initialize form variables
$form_name = '';
$form_phone = '';
$form_email = '';
$form_address = '';
$valid_services = ['mowing', 'fertilization', 'aeration', 'weed-control', 'package', 'other'];
$requested_service = $_GET['service'] ?? '';
$form_service = in_array($requested_service, $valid_services, true) ? $requested_service : '';
$form_property_size = '';
$form_message = '';
$form_photos = [];

// Initialize form message
$form_message_display = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $form_message_display = '<div class="form-message error show"><span class="error-icon">⚠</span><span>Security token expired. Please try again.</span></div>';
    } else {
        // Check rate limiting
        $ip_address = get_client_ip();
        if (!check_rate_limit('contact_form_' . $ip_address, 5, 3600)) {
            $form_message_display = '<div class="form-message error show"><span class="error-icon">⚠</span><span>Too many submissions. Please try again in 1 hour.</span></div>';
        } else if (
            // Check honeypot field (bot detection)
            !empty($_POST['website']) ||
            // Check form timestamp (submitted too quickly)
            (isset($_POST['form_timestamp']) && (time() - $_POST['form_timestamp'] < 3))
        ) {
            // Silently reject bots - show success but don't send email
            $form_message_display = '<div class="form-message success show"><span class="success-icon">✓</span><span>Thank you! We\'ll contact you within 24 hours.</span></div>';

            // Reset form fields
            $form_name = '';
            $form_phone = '';
            $form_email = '';
            $form_address = '';
            $form_service = '';
            $form_property_size = '';
            $form_message = '';
            $form_photos = [];
        } else {
            // Validate form inputs
            $errors = [];

            $form_name = trim($_POST['name'] ?? '');
            if (!validate_required($form_name) || !validate_length($form_name, 2, 100)) {
                $errors[] = 'Please enter a valid name (2-100 characters)';
            }

            $form_phone = trim($_POST['phone'] ?? '');
            if (!validate_required($form_phone) || !validate_phone($form_phone)) {
                $errors[] = 'Please enter a valid phone number';
            }

            $form_email = trim($_POST['email'] ?? '');
            if (!validate_required($form_email) || !validate_email($form_email)) {
                $errors[] = 'Please enter a valid email address';
            }

            $form_address = trim($_POST['address'] ?? '');
            if (!validate_required($form_address)) {
                $errors[] = 'Please enter a service address';
            }

            $form_service = trim($_POST['service'] ?? '');
            if (!in_array($form_service, $valid_services)) {
                $errors[] = 'Please select a valid service';
            }

            $form_property_size = trim($_POST['property_size'] ?? '');
            $valid_sizes = ['small', 'medium', 'large'];
            if (!in_array($form_property_size, $valid_sizes)) {
                $errors[] = 'Please select a property size';
            }

            $form_message = trim($_POST['message'] ?? '');

            // Sanitize inputs
            $form_name = sanitize_string($form_name);
            $form_phone = sanitize_string($form_phone);
            $form_email = sanitize_email($form_email);
            $form_address = sanitize_string($form_address);
            $form_service = sanitize_string($form_service);
            $form_property_size = sanitize_string($form_property_size);
            $form_message = sanitize_string($form_message);

            // If there are validation errors, display them
            if (!empty($errors)) {
                $error_list = '<ul class="error-list">';
                foreach ($errors as $error) {
                    $error_list .= '<li>' . htmlspecialchars($error) . '</li>';
                }
                $error_list .= '</ul>';
                $form_message_display = '<div class="form-message error show"><span class="error-icon">⚠</span><span>Please fix the following errors:</span>' . $error_list . '</div>';
            } else {

                // Handle file uploads with validation
                $form_photos = [];
                if (isset($_FILES['photos']) && $_FILES['photos']['error'][0] !== UPLOAD_ERR_NO_FILE) {
                    $file_count = count($_FILES['photos']['name']);
                    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                    if ($file_count > 3) {
                        $errors[] = 'Please select no more than three lawn photos.';
                    } else {
                        $finfo = new finfo(FILEINFO_MIME_TYPE);
                        foreach ($_FILES['photos']['error'] as $index => $upload_error) {
                            $path = $_FILES['photos']['tmp_name'][$index];
                            if ($upload_error !== UPLOAD_ERR_OK || !is_uploaded_file($path)) {
                                $errors[] = 'A photo could not be uploaded. Choose a JPG, PNG or WebP up to 5 MB.';
                                continue;
                            }

                            if ($_FILES['photos']['size'][$index] > 5 * 1024 * 1024) {
                                $errors[] = 'Each photo must be 5 MB or smaller.';
                                continue;
                            }
                            $extension = $extensions[$finfo->file($path)] ?? null;
                            if (!$extension) {
                                $errors[] = 'Only JPG, PNG and WebP images are allowed.';
                                continue;
                            }
                            // Send from the request's temporary files. PHP removes them on all exit paths.
                            $form_photos['lawn-' . (count($form_photos) + 1) . '.' . $extension] = $path;
                        }
                    }
                }

                // If there are validation errors after file upload, display them
                if (!empty($errors)) {
                    $error_list = '<ul class="error-list">';
                    foreach ($errors as $error) {
                        $error_list .= '<li>' . htmlspecialchars($error) . '</li>';
                    }
                    $error_list .= '</ul>';
                    $form_message_display = '<div class="form-message error show"><span class="error-icon">⚠</span><span>Please fix the following errors:</span>' . $error_list . '</div>';
                } else {
                    // Prepare form data for email
                    $form_data = [
                        'name' => $form_name,
                        'email' => $form_email,
                        'phone' => $form_phone,
                        'address' => $form_address,
                        'service' => $form_service,
                        'property_size' => $form_property_size,
                        'message' => $form_message !== '' ? $form_message : 'No additional notes.',
                        'photos' => $form_photos
                    ];

                    // Send email notification
                    if (send_contact_form_notification($form_data)) {
                        $form_message_display = '<div class="form-message success show"><span class="success-icon">✓</span><span>Thank you! We\'ll contact you within 24 hours.</span></div>';

                        // Record rate limit attempt
                        record_rate_limit_attempt('contact_form_' . $ip_address);

                        // Reset form fields after successful submission
                        $form_name = '';
                        $form_phone = '';
                        $form_email = '';
                        $form_address = '';
                        $form_service = '';
                        $form_property_size = '';
                        $form_message = '';
                        $form_photos = [];
                    } else {
                        $form_message_display = '<div class="form-message error show"><span class="error-icon">⚠</span><span>We\'re experiencing technical difficulties. Please call us at ' . htmlspecialchars(defined('BUSINESS_PHONE') ? BUSINESS_PHONE : '314-557-6660') . '.</span></div>';
                        error_log("Contact form email send failed for: " . $form_email);
                    }
                }
            }
        }
    }
}

// Generate new CSRF token
$csrf_token = get_csrf_token();

$contact_sections = get_page_sections('contact', 'published');

// The subdirectory preview sets its own page identifier before loading this controller.
if (!defined('LJ_REDESIGN')) {
    define('LJ_PRIMARY_ROUTE', true);
    define('LJ_REDESIGN', 'contact');
}
require __DIR__ . '/../includes/redesign/page.php';
