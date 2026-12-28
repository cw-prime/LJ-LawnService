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

// Include email utilities (commented out until PHPMailer is installed)
// require_once __DIR__ . '/../includes/email.php';

// Include meta tags helper
require_once __DIR__ . '/../includes/partials/meta-tags.php';

// Content helpers
require_once __DIR__ . '/../includes/content.php';
require_once __DIR__ . '/../includes/partials/content-renderer.php';

// Set page-specific variables
$page_title = 'Contact Us | Lawrence Jackson Lawn Service';
$meta_description = 'Get in touch with Lawrence Jackson Lawn Service for professional lawn care in St. Louis. Call us at 314-258-3229 or fill out our contact form for a free quote.';
$og_title = 'Contact Us | Lawrence Jackson Lawn Service';
$og_description = 'Get in touch with Lawrence Jackson Lawn Service for professional lawn care in St. Louis. Call us at 314-258-3229 or fill out our contact form for a free quote.';
$og_image = BASE_URL . '/assets/images/placeholder-hero.jpg';
$canonical_url = BASE_URL . '/contact.php';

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
    if (!verify_csrf_token($_POST['csrf_token'])) {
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
                    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
                    $max_size = 5 * 1024 * 1024; // 5MB per file
                    $max_files = 3;

                    if ($file_count > $max_files) {
                        $errors[] = 'Maximum ' . $max_files . ' files allowed';
                    }

                    for ($i = 0; $i < $file_count && $i < $max_files; $i++) {
                        if ($_FILES['photos']['error'][$i] === UPLOAD_ERR_OK) {
                            $tmp_name = $_FILES['photos']['tmp_name'][$i];
                            $name = basename($_FILES['photos']['name'][$i]);
                            $size = $_FILES['photos']['size'][$i];
                            $type = $_FILES['photos']['type'][$i];

                            // Validate file type
                            $finfo = finfo_open(FILEINFO_MIME_TYPE);
                            $detected_type = finfo_file($finfo, $tmp_name);
                            finfo_close($finfo);

                            if (!in_array($detected_type, $allowed_types)) {
                                $errors[] = 'Only JPG, PNG, and WebP images are allowed';
                                continue;
                            }

                            // Validate file size
                            if ($size > $max_size) {
                                $errors[] = 'File "' . $name . '" is too large (max 5MB)';
                                continue;
                            }

                            // Create uploads directory if it doesn't exist
                            $uploads_dir = __DIR__ . '/../uploads/contact/';
                            if (!is_dir($uploads_dir)) {
                                mkdir($uploads_dir, 0755, true);
                            }

                            // Generate unique filename
                            $extension = pathinfo($name, PATHINFO_EXTENSION);
                            $unique_name = time() . '_' . uniqid() . '.' . $extension;
                            $upload_file = $uploads_dir . $unique_name;

                            // Move uploaded file
                            if (move_uploaded_file($tmp_name, $upload_file)) {
                                $form_photos[] = $upload_file;
                            } else {
                                $errors[] = 'Failed to upload file "' . $name . '"';
                            }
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
                        'message' => $form_message,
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
                        $form_message_display = '<div class="form-message error show"><span class="error-icon">⚠</span><span>We\'re experiencing technical difficulties. Please call us at 314-258-3229.</span></div>';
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
$has_custom_content = !empty($contact_sections);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php render_meta_tags($page_title, $meta_description, $og_title, $og_description, $og_image, $canonical_url); ?>
    <link rel="stylesheet" href="<?php echo get_asset_path('/assets/css/main', 'css'); ?>">

    <!-- Leaflet CSS for interactive map -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body>
    <?php include __DIR__ . '/../includes/partials/header.php'; ?>

    <main id="main-content" role="main">
        <?php if ($has_custom_content): ?>
            <?php render_page_sections($contact_sections, 'contact'); ?>
        <?php else: ?>
        <!-- Page Hero -->
        <section class="contact-hero">
            <div class="container">
                <div class="contact-hero-content">
                    <!-- Breadcrumb -->
                    <nav class="breadcrumb" aria-label="Breadcrumb">
                        <a href="<?php echo BASE_URL; ?>/" class="breadcrumb-link">Home</a>
                        <span class="breadcrumb-separator">›</span>
                        <span class="breadcrumb-current">Contact</span>
                    </nav>

                    <h1>Get In Touch</h1>
                    <p class="page-hero-subtitle">We're here to answer your questions and provide a free quote</p>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- Contact Methods Section -->
        <section class="contact-methods">
            <div class="container">
                <div class="method-cards">
                    <!-- Phone Method -->
                    <div class="method-card">
                        <div class="method-icon">📞</div>
                        <h3>Call Us</h3>
                        <a href="tel:+1<?php echo str_replace(['-', ' ', '(', ')'], '', BUSINESS_PHONE); ?>" class="method-phone">
                            <?php echo BUSINESS_PHONE; ?>
                        </a>
                        <div class="method-hours">
                            Monday-Saturday: 7am-7pm
                        </div>
                        <p class="method-description">
                            We typically respond within 1 hour during business hours
                        </p>
                    </div>

                    <!-- Email Method -->
                    <div class="method-card">
                        <div class="method-icon">✉️</div>
                        <h3>Email Us</h3>
                        <a href="mailto:info@ljlawn.com" class="method-email">
                            info@ljlawn.com
                        </a>
                        <div class="method-hours">
                            We respond within 24 hours
                        </div>
                        <p class="method-description">
                            Send us details about your lawn care needs
                        </p>
                    </div>

                    <!-- Online Form Method -->
                    <div class="method-card">
                        <div class="method-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="40" height="40" role="img" focusable="false">
                                <path fill="currentColor" d="M20 2H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h4l3 3 3-3h6a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2Zm0 15H13.17L11 19.17 8.83 17H4V4h16v13ZM6 7h12v2H6V7Zm0 4h9v2H6v-2Z"/>
                            </svg>
                        </div>
                        <h3>Send a Message</h3>
                        <div class="method-hours">
                            Fastest way to get a detailed quote
                        </div>
                        <p class="method-description">
                            Fill out the form below for a free quote
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Form Section -->
        <section id="form" class="contact-form-section">
            <div class="container">
                <h2 class="section-title">Request Your Free Quote</h2>

                <?php echo $form_message_display; ?>

                <form class="contact-form" method="post" enctype="multipart/form-data" action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>#form" data-validate>
                    <!-- CSRF Token -->
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

                    <!-- Honeypot Field (Bot Detection) -->
                    <input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off" aria-label="Leave this field blank">

                    <!-- Form Timestamp (Time-based Validation) -->
                    <input type="hidden" name="form_timestamp" value="<?php echo time(); ?>">

                    <!-- Name and Phone -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name" class="form-label">
                                Full Name <span class="required">*</span>
                            </label>
                            <input type="text" id="name" name="name" class="form-input" required
                                   value="<?php echo $form_name; ?>"
                                   placeholder="John Smith">
                        </div>

                        <div class="form-group">
                            <label for="phone" class="form-label">
                                Phone Number <span class="required">*</span>
                            </label>
                            <input type="tel" id="phone" name="phone" class="form-input" required
                                   value="<?php echo $form_phone; ?>"
                                   placeholder="(314) 555-1234" data-phone>
                        </div>
                    </div>

                    <!-- Email and Address -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email" class="form-label">
                                Email Address <span class="required">*</span>
                            </label>
                            <input type="email" id="email" name="email" class="form-input" required
                                   value="<?php echo $form_email; ?>"
                                   placeholder="john@example.com" data-email>
                        </div>

                        <div class="form-group">
                            <label for="address" class="form-label">
                                Service Address <span class="required">*</span>
                            </label>
                            <input type="text" id="address" name="address" class="form-input" required
                                   value="<?php echo $form_address; ?>"
                                   placeholder="123 Main St, St. Louis, MO 63105">
                        </div>
                    </div>

                    <!-- Service and Property Size -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="service" class="form-label">
                                Service Interested In <span class="required">*</span>
                            </label>
                            <select id="service" name="service" class="form-select" required>
                                <option value="">Select a service</option>
                                <option value="mowing" <?php echo $form_service === 'mowing' ? 'selected' : ''; ?>>Lawn Mowing</option>
                                <option value="fertilization" <?php echo $form_service === 'fertilization' ? 'selected' : ''; ?>>Fertilization</option>
                                <option value="aeration" <?php echo $form_service === 'aeration' ? 'selected' : ''; ?>>Aeration</option>
                                <option value="weed-control" <?php echo $form_service === 'weed-control' ? 'selected' : ''; ?>>Weed Control</option>
                                <option value="package" <?php echo $form_service === 'package' ? 'selected' : ''; ?>>Service Package</option>
                                <option value="other" <?php echo $form_service === 'other' ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Property Size <span class="required">*</span>
                            </label>
                            <div class="radio-group">
                                <label class="radio-label">
                                    <input type="radio" name="property_size" value="small"
                                           <?php echo $form_property_size === 'small' ? 'checked' : ''; ?> required>
                                    Small (< 5,000 sq ft)
                                </label>
                                <label class="radio-label">
                                    <input type="radio" name="property_size" value="medium"
                                           <?php echo $form_property_size === 'medium' ? 'checked' : ''; ?> required>
                                    Medium (5,000-10,000 sq ft)
                                </label>
                                <label class="radio-label">
                                    <input type="radio" name="property_size" value="large"
                                           <?php echo $form_property_size === 'large' ? 'checked' : ''; ?> required>
                                    Large (> 10,000 sq ft)
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Message -->
                    <div class="form-group">
                        <label for="message" class="form-label">
                            Message / Special Requests
                        </label>
                        <textarea id="message" name="message" class="form-textarea" rows="4"
                                  placeholder="Tell us about your lawn care needs..."><?php echo $form_message; ?></textarea>
                    </div>

                    <!-- File Upload -->
                    <div class="form-group">
                        <label for="photos" class="form-label">
                            Upload Photos (Optional)
                        </label>
                        <div class="file-upload-area" id="file-upload-area">
                            <input type="file" id="photos" name="photos[]" class="file-upload-input"
                                   accept="image/jpeg,image/jpg,image/png,image/webp" multiple
                                   data-max-files="3" data-max-size="5" data-allowed-types="image/jpeg,image/png,image/webp">
                            <div class="file-upload-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="48" height="48" role="img" focusable="false">
                                    <path fill="currentColor" d="M9 3a1 1 0 0 0-.8.4L6.5 6H4a2 2 0 0 0-2 2v10a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3V8a2 2 0 0 0-2-2h-2.5l-1.7-2.6A1 1 0 0 0 13 3H9Zm10 5v10a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V8h2.06a1 1 0 0 0 .8-.4L9.5 5h3l1.64 2.6a1 1 0 0 0 .8.4H19Zm-7 1a4 4 0 1 0 0 8 4 4 0 0 0 0-8Zm0 2a2 2 0 1 1 0 4 2 2 0 0 1 0-4Z"/>
                                </svg>
                            </div>
                            <div class="file-upload-text">
                                Click to upload or drag and drop
                            </div>
                            <div class="file-upload-hint">
                                Upload up to 3 photos of your lawn (JPG, PNG, WebP, max 5MB each)
                            </div>
                            <div class="file-upload-error" id="file-upload-error"></div>
                        </div>
                        <div class="file-preview" id="file-preview">
                            <!-- File previews will be added here dynamically -->
                        </div>
                    </div>

                    <!-- Privacy Note -->
                    <div class="privacy-note">
                        <span class="privacy-icon">🔒</span>
                        <span>We respect your privacy. Your information will never be shared.</span>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary btn-large">
                        Get My Free Quote
                    </button>
                </form>
            </div>
        </section>

        <!-- Business Hours Section -->
        <section class="business-hours">
            <div class="container">
                <h2 class="section-title">Business Hours</h2>

                <div class="hours-list">
                    <div class="hours-item">
                        <span class="hours-day">Monday - Friday</span>
                        <span class="hours-time">7:00 AM - 7:00 PM</span>
                    </div>
                    <div class="hours-item">
                        <span class="hours-day">Saturday</span>
                        <span class="hours-time">8:00 AM - 5:00 PM</span>
                    </div>
                    <div class="hours-item">
                        <span class="hours-day">Sunday</span>
                        <span class="hours-time">Closed</span>
                    </div>
                </div>

                <div class="emergency-note">
                    Emergency services available - call for details
                </div>
            </div>
        </section>

        <!-- Service Area Map Section -->
        <section class="service-area">
            <div class="container">
                <h2 class="section-title">Service Area</h2>

                <div class="map-container">
                    <div id="service-area-map" style="height: 450px; border-radius: 1rem; overflow: hidden;"></div>
                </div>

                <div class="neighborhood-grid">
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Clayton</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Webster Groves</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Kirkwood</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>University City</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Brentwood</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Maplewood</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Richmond Heights</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Ladue</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Creve Coeur</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Town and Country</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Ballwin</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Chesterfield</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Wildwood</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Florissant</span>
                    </div>
                    <div class="neighborhood-item">
                        <span class="checkmark">✓</span>
                        <span>Hazelwood</span>
                    </div>
                </div>

                <div class="out-of-area-note">
                    Don't see your area? Call us - we may still be able to help!
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="contact-faq">
            <div class="container">
                <h2 class="section-title">Common Questions</h2>

                <div class="faq-list">
                    <div class="faq-item">
                        <div class="faq-question">
                            <span class="faq-text">How quickly can you provide a quote?</span>
                            <span class="faq-toggle-icon">▼</span>
                        </div>
                        <div class="faq-answer">
                            <p>We typically provide quotes within 24 hours of receiving your request. For urgent needs, call us directly at <?php echo BUSINESS_PHONE; ?>.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <span class="faq-text">Do you offer free estimates?</span>
                            <span class="faq-toggle-icon">▼</span>
                        </div>
                        <div class="faq-answer">
                            <p>Yes! All our quotes are free and come with no obligation. We'll assess your lawn and provide a detailed estimate for the services you need.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <span class="faq-text">What areas do you serve?</span>
                            <span class="faq-toggle-icon">▼</span>
                        </div>
                        <div class="faq-answer">
                            <p>We serve most of St. Louis County and surrounding areas. See our service area map above for a complete list of neighborhoods. If you don't see your area listed, give us a call!</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <span class="faq-text">What payment methods do you accept?</span>
                            <span class="faq-toggle-icon">▼</span>
                        </div>
                        <div class="faq-answer">
                            <p>We accept cash, check, credit card, and Venmo. For monthly service packages, we also offer automatic billing options.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <span class="faq-text">Do I need to be home during service?</span>
                            <span class="faq-toggle-icon">▼</span>
                        </div>
                        <div class="faq-answer">
                            <p>No, you don't need to be home during service. Many of our clients are at work when we service their lawns. We'll send you a text when we're on our way and another when we're finished.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <span class="faq-text">What if I'm not satisfied with the service?</span>
                            <span class="faq-toggle-icon">▼</span>
                        </div>
                        <div class="faq-answer">
                            <p>We stand behind our work with a 100% satisfaction guarantee. If you're not happy with any aspect of our service, let us know within 24 hours and we'll make it right.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Bottom CTA Section -->
        <section class="contact-bottom-cta">
            <div class="container">
                <h2>Ready to Transform Your Lawn?</h2>
                <p class="contact-bottom-cta-subtitle">Multiple ways to reach us</p>

                <div class="contact-cta-options">
                    <div class="cta-option">
                        <span class="cta-option-icon">📞</span>
                        <div>
                            <strong>Call or Text</strong><br>
                            <a href="tel:+1<?php echo str_replace(['-', ' ', '(', ')'], '', BUSINESS_PHONE); ?>"><?php echo BUSINESS_PHONE; ?></a>
                        </div>
                    </div>
                    <div class="cta-option">
                        <span class="cta-option-icon">✉️</span>
                        <div>
                            <strong>Email</strong><br>
                            <a href="mailto:info@ljlawn.com">info@ljlawn.com</a>
                        </div>
                    </div>
                    <div class="cta-option">
                        <span class="cta-option-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="32" height="32" role="img" focusable="false">
                                <path fill="currentColor" d="M7 2h7l4 4v16a2 2 0 0 1-2 2H7a3 3 0 0 1-3-3V5a3 3 0 0 1 3-3Zm0 2a1 1 0 0 0-1 1v16a1 1 0 0 0 1 1h9a0 0 0 0 0 0 0V7h-3a2 2 0 0 1-2-2V4H7Zm6 0v1a0 0 0 0 0 0 0h1.59L13 4Zm-6 7h8v2H7v-2Zm0 4h8v2H7v-2Zm0-8h4v2H7V7Z"/>
                            </svg>
                        </span>
                        <div>
                            <strong>Contact Form</strong><br>
                            <a href="#form">Fill out form above</a>
                        </div>
                    </div>
                </div>

                <div class="trust-badges">
                    <div class="trust-badge">
                        <span class="trust-badge-icon">✓</span>
                        Licensed & Insured
                    </div>
                    <div class="trust-badge">
                        <span class="trust-badge-icon">✓</span>
                        Satisfaction Guaranteed
                    </div>
                    <div class="trust-badge">
                        <span class="trust-badge-icon">✓</span>
                        Free Quotes
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/../includes/partials/footer.php'; ?>

    <script src="<?php echo get_asset_path('/assets/js/main', 'js'); ?>" defer></script>

    <!-- Leaflet JS for interactive map -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Initialize St. Louis service area map
        document.addEventListener('DOMContentLoaded', function() {
            // St. Louis coordinates
            const stLouisCenter = [38.6270, -90.1994];

            // Initialize map
            const map = L.map('service-area-map').setView(stLouisCenter, 11);

            // Add OpenStreetMap tiles
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);

            // Add center marker for LJ Lawn Service
            L.marker(stLouisCenter).addTo(map)
                .bindPopup('<b>Lawrence Jackson Lawn Service</b><br>Serving St. Louis Metro')
                .openPopup();

            // Service area circle (approximately 15 mile radius)
            L.circle(stLouisCenter, {
                color: '#2D5016',
                fillColor: '#E8F5E9',
                fillOpacity: 0.3,
                radius: 24000 // meters (about 15 miles)
            }).addTo(map);

            // Add markers for key neighborhoods
            const neighborhoods = [
                {name: 'Clayton', coords: [38.6423, -90.3235]},
                {name: 'Webster Groves', coords: [38.5917, -90.3568]},
                {name: 'Kirkwood', coords: [38.5831, -90.4068]},
                {name: 'University City', coords: [38.6561, -90.3343]},
                {name: 'Creve Coeur', coords: [38.6609, -90.4226]},
                {name: 'Chesterfield', coords: [38.6631, -90.5771]},
                {name: 'Ballwin', coords: [38.5950, -90.5468]},
                {name: 'Florissant', coords: [38.7892, -90.3227]}
            ];

            neighborhoods.forEach(neighborhood => {
                L.circleMarker(neighborhood.coords, {
                    radius: 6,
                    fillColor: '#2D5016',
                    color: '#fff',
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 0.8
                }).addTo(map).bindPopup(neighborhood.name);
            });
        });
    </script>
</body>
</html>
