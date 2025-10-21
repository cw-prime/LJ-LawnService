<?php
/**
 * Email sending utilities with PHPMailer integration and security measures
 * 
 * Dependencies: 
 * - Requires config.php for SMTP settings
 * - Requires security.php for validation/sanitization
 * - Requires db.php for fetching email data
 * - Requires PHPMailer library (installed via Composer or manual)
 * 
 * Usage: Include in pages that need to send emails
 * require_once '../includes/email.php';
 */

// Locate PHPMailer library
$mailer_available = false;
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
    $mailer_available = class_exists('PHPMailer\\PHPMailer\\PHPMailer');
} else {
    $phpmailer_base = __DIR__ . '/phpmailer/src';
    if (file_exists($phpmailer_base . '/PHPMailer.php')) {
        require_once $phpmailer_base . '/PHPMailer.php';
        require_once $phpmailer_base . '/SMTP.php';
        require_once $phpmailer_base . '/Exception.php';
        $mailer_available = true;
    }
}

// Load required dependencies
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/db.php';

/**
 * Send email via PHPMailer with SMTP authentication
 * 
 * @param string $to Recipient email address
 * @param string $subject Email subject (will be sanitized)
 * @param string $body HTML email body
 * @param string $alt_body Plain text alternative
 * @param array $attachments Array of file paths to attach
 * @param string $reply_to Reply-to email address (optional)
 * @return bool True on success, false on failure
 */
function send_email($to, $subject, $body, $alt_body = '', $attachments = [], $reply_to = null) {
    global $mailer_available;

    if (!$mailer_available) {
        error_log('Email sending skipped: PHPMailer not available.');
        return false;
    }

    // Validate recipient email
    if (!validate_email($to)) {
        error_log("Email sending failed: Invalid recipient email: {$to}");
        return false;
    }
    
    // Sanitize subject to prevent header injection
    $subject = sanitize_email_subject($subject);
    
    // Create new PHPMailer instance
    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER;
        $mail->Password = SMTP_PASS;
        
        // Set encryption based on port or config
        if (defined('SMTP_ENCRYPTION')) {
            // Use explicit encryption setting if defined
            $encryption = SMTP_ENCRYPTION;
            if ($encryption === 'STARTTLS') {
                $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            } elseif ($encryption === 'SMTPS' || $encryption === 'SSL') {
                $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
            } else {
                $mail->SMTPSecure = '';
            }
        } else {
            // Auto-detect based on port
            if (SMTP_PORT == 465) {
                $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS; // SMTPS/SSL
            } elseif (SMTP_PORT == 587) {
                $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS; // STARTTLS
            } else {
                $mail->SMTPSecure = ''; // No encryption for other ports
            }
        }
        
        $mail->Port = SMTP_PORT;
        $mail->SMTPAutoTLS = true;
        
        // Enable debugging in development
        if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
            $mail->SMTPDebug = \PHPMailer\PHPMailer\SMTP::DEBUG_SERVER;
            $mail->Debugoutput = 'error_log';
        }
        
        // Recipients
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($to);
        
        // Set reply-to if provided
        if ($reply_to && validate_email($reply_to)) {
            $mail->addReplyTo($reply_to);
        }
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = sanitize_email_body($body);
        $mail->AltBody = $alt_body ?: strip_tags($body);
        
        // Add attachments if provided
        foreach ($attachments as $file) {
            if (file_exists($file)) {
                $mail->addAttachment($file);
            }
        }
        
        // Send email
        $success = $mail->send();
        
        return $success;
        
    } catch (Exception $e) {
        // Log error but don't expose to user
        error_log("Email sending failed: " . $e->getMessage());
        error_log("PHPMailer Error: " . $mail->ErrorInfo);
        
        // Log failed attempt
        log_auth_event('email_failed', [
            'recipient' => $to,
            'subject' => $subject,
            'error' => $e->getMessage()
        ]);
        
        return false;
    }
}

/**
 * Sanitize email subject to prevent header injection
 * 
 * @param string $subject Original subject
 * @return string Sanitized subject
 */
function sanitize_email_subject($subject) {
    // Remove newline characters that can inject headers
    $subject = str_replace(["\r\n", "\r", "\n"], '', $subject);
    
    // Remove other control characters
    $subject = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $subject);
    
    // Limit length
    if (strlen($subject) > 255) {
        $subject = substr($subject, 0, 255);
    }
    
    return trim($subject);
}

/**
 * Sanitize HTML email body to prevent XSS
 * 
 * @param string $body HTML content
 * @return string Sanitized HTML
 */
function sanitize_email_body($body) {
    // Allow safe HTML tags only
    $allowed_tags = '<p><br><strong><em><a><ul><li><ol><h1><h2><h3><h4><h5><h6><table><tr><td><th><thead><tbody><tfoot>';
    
    // Strip dangerous tags and attributes
    $body = strip_tags($body, $allowed_tags);
    
    // Remove potential script injections
    $body = preg_replace('/on\w+="[^"]*"/i', '', $body);
    
    return $body;
}

/**
 * Validate array of email addresses
 * 
 * @param array $addresses Array of email addresses
 * @return array Array of valid email addresses
 */
function validate_email_addresses($addresses) {
    $valid_emails = [];
    
    foreach ($addresses as $email) {
        if (validate_email($email)) {
            $valid_emails[] = sanitize_email($email);
        }
    }
    
    return $valid_emails;
}

/**
 * Check for email header injection attempts
 * 
 * @param string $input Input to check
 * @return bool True if safe, false if injection detected
 */
function prevent_email_injection($input) {
    // Check for injection patterns
    $injection_patterns = [
        '/\r\n/',
        '/\r/',
        '/\n/',
        '/bcc:/i',
        '/cc:/i',
        '/to:/i',
        '/content-type:/i',
        '/mime-version:/i'
    ];
    
    foreach ($injection_patterns as $pattern) {
        if (preg_match($pattern, $input)) {
            return false;
        }
    }
    
    return true;
}

/**
 * Load email template and replace variables
 * 
 * @param string $template_name Template filename without extension
 * @param array $variables Array of variables to replace
 * @return string Rendered template content
 */
function get_email_template($template_name, $variables = []) {
    $template_path = __DIR__ . '/email-templates/' . $template_name . '.php';
    
    if (!file_exists($template_path)) {
        error_log("Email template not found: {$template_path}");
        return '';
    }
    
    // Start output buffering
    ob_start();
    
    // Extract variables for template use
    extract($variables);
    
    // Include template
    include $template_path;
    
    // Get template content and clean buffer
    $content = ob_get_clean();
    
    // Replace {{variables}} with actual values
    foreach ($variables as $key => $value) {
        $content = str_replace('{{' . $key . '}}', $value, $content);
    }
    
    return $content;
}

/**
 * Wrap email content in base layout
 * 
 * @param string $content Main email content
 * @param string $title Email title for header
 * @return string Complete HTML email
 */
function build_email_layout($content, $title = '') {
    $variables = [
        'email_title' => $title,
        'email_content' => $content,
        'business_name' => 'Lawrence Jackson Lawn Service',
        'business_phone' => '314-258-3229',
        'business_email' => defined('BUSINESS_EMAIL') ? BUSINESS_EMAIL : 'info@ljlawn.com',
        'current_year' => date('Y')
    ];
    
    return get_email_template('base-layout', $variables);
}

/**
 * Send appointment confirmation email to client
 * 
 * @param int $appointment_id Appointment ID
 * @return bool True on success, false on failure
 */
function send_appointment_confirmation($appointment_id) {
    try {
        // Get appointment details with user, service, and property info
        $sql = "
            SELECT a.*, u.first_name, u.last_name, u.email, s.name as service_name,
                   p.address, p.city, p.state, p.zip_code, s.base_price
            FROM appointments a
            JOIN users u ON a.user_id = u.id
            JOIN services s ON a.service_id = s.id
            JOIN properties p ON a.property_id = p.id
            WHERE a.id = ?
        ";
        
        $appointment = execute_query($sql, [$appointment_id])->fetch();
        
        if (!$appointment) {
            error_log("Failed to send appointment confirmation: Appointment not found (ID: {$appointment_id})");
            return false;
        }
        
        // Format appointment data
        $confirmation_number = 'LJ-' . date('Y') . '-' . str_pad($appointment_id, 5, '0', STR_PAD_LEFT);
        $appointment_date = date('l, F j, Y', strtotime($appointment['appointment_date']));
        $appointment_time = date('g:i A', strtotime($appointment['appointment_time']));
        $property_address = $appointment['address'] . ', ' . $appointment['city'] . ', ' . $appointment['state'] . ' ' . $appointment['zip_code'];
        
        // Use estimated_cost if available, otherwise fall back to base_price
        $cost_amount = isset($appointment['estimated_cost']) && $appointment['estimated_cost'] > 0
                     ? $appointment['estimated_cost']
                     : $appointment['base_price'];
        $estimated_cost = '$' . number_format($cost_amount, 2);
        
        // Prepare template variables
        $variables = [
            'client_first_name' => sanitize_string($appointment['first_name']),
            'confirmation_number' => $confirmation_number,
            'service_name' => sanitize_string($appointment['service_name']),
            'appointment_date' => $appointment_date,
            'appointment_time' => $appointment_time,
            'property_address' => sanitize_string($property_address),
            'estimated_cost' => $estimated_cost,
            'business_phone' => '314-258-3229',
            'business_email' => defined('BUSINESS_EMAIL') ? BUSINESS_EMAIL : 'info@ljlawn.com'
        ];
        
        // Get email template
        $template_content = get_email_template('appointment-confirmation', $variables);
        $email_content = build_email_layout($template_content, 'Appointment Confirmation');
        
        // Create plain text version
        $plain_text = "Hi {$appointment['first_name']},\n\n";
        $plain_text .= "Thank you for booking with Lawrence Jackson Lawn Service. We've received your appointment request and will confirm within 24 hours.\n\n";
        $plain_text .= "Confirmation Number: {$confirmation_number}\n";
        $plain_text .= "Service: {$appointment['service_name']}\n";
        $plain_text .= "Date: {$appointment_date}\n";
        $plain_text .= "Time: {$appointment_time}\n";
        $plain_text .= "Location: {$property_address}\n";
        $plain_text .= "Estimated Cost: {$estimated_cost}\n\n";
        $plain_text .= "Questions? Call us at 314-258-3229\n\n";
        $plain_text .= "Lawrence Jackson Lawn Service";
        
        // Send email
        $subject = "Appointment Confirmation: {$confirmation_number}";
        $success = send_email(
            $appointment['email'],
            $subject,
            $email_content,
            $plain_text
        );
        
        // Log to audit_log
        log_auth_event('email_sent', [
            'type' => 'appointment_confirmation',
            'appointment_id' => $appointment_id,
            'recipient' => $appointment['email']
        ]);
        
        return $success;
        
    } catch (Exception $e) {
        error_log("Failed to send appointment confirmation: " . $e->getMessage());
        return false;
    }
}

/**
 * Send contact form notification to admin and auto-reply to customer
 * 
 * @param array $form_data Contact form data
 * @return bool True on success, false on failure
 */
function send_contact_form_notification($form_data) {
    try {
        // Check rate limiting first
        $ip_address = get_client_ip();
        if (!check_rate_limit('contact_form_' . $ip_address, 5, 3600)) {
            error_log("Contact form rate limit exceeded for IP: {$ip_address}");
            return false;
        }
        
        // Validate required fields
        $required_fields = ['name', 'email', 'phone', 'message'];
        foreach ($required_fields as $field) {
            if (empty($form_data[$field])) {
                error_log("Contact form missing required field: {$field}");
                return false;
            }
        }
        
        // Validate email
        if (!validate_email($form_data['email'])) {
            error_log("Contact form invalid email: {$form_data['email']}");
            return false;
        }
        
        // Sanitize all data
        $name = sanitize_string($form_data['name']);
        $email = sanitize_email($form_data['email']);
        $phone = sanitize_string($form_data['phone']);
        $service = isset($form_data['service']) ? sanitize_string($form_data['service']) : 'General Inquiry';
        $property_size = isset($form_data['property_size']) ? sanitize_string($form_data['property_size']) : 'Not specified';
        $message = sanitize_string($form_data['message']);
        $service_address = isset($form_data['address']) ? sanitize_string($form_data['address']) : 'Not provided';
        
        // Extract first name for personalization
        $name_parts = explode(' ', $name, 2);
        $first_name = $name_parts[0];
        
        // Prepare admin notification variables
        $admin_variables = [
            'customer_name' => $name,
            'customer_email' => $email,
            'customer_phone' => $phone,
            'service_address' => $service_address,
            'service_interested' => $service,
            'property_size' => $property_size,
            'message' => $message,
            'submission_date' => date('F j, Y, g:i A'),
            'customer_ip' => $ip_address
        ];
        
        // Get admin notification template
        $admin_template = get_email_template('contact-form-notification', $admin_variables);
        $admin_email_content = build_email_layout($admin_template, 'New Contact Form Submission');
        
        // Send notification to admin
        $admin_subject = "New Quote Request from {$name}";
        $admin_sent = send_email(
            ADMIN_EMAIL,
            $admin_subject,
            $admin_email_content,
            '',
            $form_data['photos'] ?? [],
            $email // Set Reply-To to customer email
        );
        
        // Prepare auto-reply variables
        $auto_reply_variables = [
            'customer_first_name' => sanitize_string($first_name),
            'service_interested' => sanitize_string($service),
            'business_phone' => '314-258-3229',
            'business_email' => defined('BUSINESS_EMAIL') ? BUSINESS_EMAIL : 'info@ljlawn.com'
        ];
        
        // Get auto-reply template
        $auto_reply_template = get_email_template('contact-form-auto-reply', $auto_reply_variables);
        $auto_reply_content = build_email_layout($auto_reply_template, 'Thank You for Contacting Us');
        
        // Create plain text version
        $plain_text = "Hi {$first_name},\n\n";
        $plain_text .= "Thank you for your interest in Lawrence Jackson Lawn Service. We've received your request for {$service} and will get back to you within 24 hours.\n\n";
        $plain_text .= "In the meantime, if you have questions, feel free to call us at 314-258-3229.\n\n";
        $plain_text .= "We're available Monday-Saturday, 7am-7pm\n\n";
        $plain_text .= "Lawrence Jackson Lawn Service";
        
        // Send auto-reply to customer
        $auto_reply_subject = "Thank You for Contacting Lawrence Jackson Lawn Service";
        $auto_reply_sent = send_email(
            $email,
            $auto_reply_subject,
            $auto_reply_content,
            $plain_text,
            [] // No attachments for auto-reply
        );
        
        // Clean up temporary uploaded photos after admin notification is sent
        if ($admin_sent && isset($form_data['photos']) && !empty($form_data['photos'])) {
            foreach ($form_data['photos'] as $photo_path) {
                if (file_exists($photo_path)) {
                    if (!unlink($photo_path)) {
                        error_log("Failed to delete temporary photo: {$photo_path}");
                    }
                }
            }
        }
        
        // Log to audit_log
        log_auth_event('contact_form_submitted', [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'service' => $service,
            'admin_email_sent' => $admin_sent,
            'auto_reply_sent' => $auto_reply_sent
        ]);
        
        // Return true only if admin notification was sent successfully
        return $admin_sent;
        
    } catch (Exception $e) {
        error_log("Failed to send contact form notification: " . $e->getMessage());
        return false;
    }
}

/**
 * Send password reset email with secure token
 * 
 * @param int $user_id User ID
 * @param string $token Reset token
 * @return bool True on success, false on failure
 */
function send_password_reset_email($user_id, $token) {
    try {
        // Get user data
        $sql = "SELECT id, first_name, email FROM users WHERE id = ?";
        $user = execute_query($sql, [$user_id])->fetch();
        
        if (!$user) {
            error_log("Failed to send password reset: User not found (ID: {$user_id})");
            return false;
        }
        
        // Build reset URL
        $reset_url = BASE_URL . '/auth/reset-password.php?token=' . $token;
        
        // Prepare template variables
        $variables = [
            'user_first_name' => sanitize_string($user['first_name']),
            'reset_url' => $reset_url,
            'expiration_time' => '1 hour',
            'user_email' => $user['email'],
            'business_phone' => '314-258-3229'
        ];
        
        // Get email template
        $template_content = get_email_template('password-reset', $variables);
        $email_content = build_email_layout($template_content, 'Password Reset Request');
        
        // Create plain text version
        $plain_text = "Hi {$user['first_name']},\n\n";
        $plain_text .= "We received a request to reset your password for your Lawrence Jackson Lawn Service account ({$user['email']}).\n\n";
        $plain_text .= "Click the link below to reset your password:\n";
        $plain_text .= $reset_url . "\n\n";
        $plain_text .= "This link will expire in 1 hour.\n\n";
        $plain_text .= "If you didn't request this password reset, please ignore this email or contact us if you have concerns.\n\n";
        $plain_text .= "Lawrence Jackson Lawn Service";
        
        // Send email
        $subject = "Password Reset Request - Lawrence Jackson Lawn Service";
        $success = send_email(
            $user['email'],
            $subject,
            $email_content,
            $plain_text
        );
        
        // Log to audit_log
        log_auth_event('email_sent', [
            'type' => 'password_reset',
            'user_id' => $user_id,
            'recipient' => $user['email']
        ]);
        
        return $success;
        
    } catch (Exception $e) {
        error_log("Failed to send password reset email: " . $e->getMessage());
        return false;
    }
}

/**
 * Send appointment reminder email (24 hours before appointment)
 * 
 * @param int $appointment_id Appointment ID
 * @return bool True on success, false on failure
 */
function send_appointment_reminder($appointment_id) {
    try {
        // Get appointment details
        $sql = "
            SELECT a.*, u.first_name, u.last_name, u.email, s.name as service_name,
                   p.address, p.city, p.state, p.zip_code
            FROM appointments a
            JOIN users u ON a.user_id = u.id
            JOIN services s ON a.service_id = s.id
            JOIN properties p ON a.property_id = p.id
            WHERE a.id = ? AND a.status = 'confirmed'
        ";
        
        $appointment = execute_query($sql, [$appointment_id])->fetch();
        
        if (!$appointment) {
            error_log("Failed to send appointment reminder: Appointment not found or not confirmed (ID: {$appointment_id})");
            return false;
        }
        
        // Format appointment data
        $appointment_date = date('l, F j, Y', strtotime($appointment['appointment_date']));
        $appointment_time = date('g:i A', strtotime($appointment['appointment_time']));
        $property_address = $appointment['address'] . ', ' . $appointment['city'] . ', ' . $appointment['state'] . ' ' . $appointment['zip_code'];
        
        // Prepare template variables
        $variables = [
            'client_first_name' => sanitize_string($appointment['first_name']),
            'service_name' => sanitize_string($appointment['service_name']),
            'appointment_date' => $appointment_date,
            'appointment_time' => $appointment_time,
            'property_address' => sanitize_string($property_address),
            'technician_name' => 'Lawrence Jackson', // Could be dynamic in future
            'business_phone' => '314-258-3229'
        ];
        
        // Get email template
        $template_content = get_email_template('appointment-reminder', $variables);
        $email_content = build_email_layout($template_content, 'Appointment Reminder');
        
        // Create plain text version
        $plain_text = "Hi {$appointment['first_name']},\n\n";
        $plain_text .= "This is a friendly reminder that your lawn care service is scheduled for tomorrow.\n\n";
        $plain_text .= "Service: {$appointment['service_name']}\n";
        $plain_text .= "Date: {$appointment_date}\n";
        $plain_text .= "Time: {$appointment_time}\n";
        $plain_text .= "Location: {$property_address}\n\n";
        $plain_text .= "We'll text you when we're on our way (approximately 30 minutes before arrival).\n\n";
        $plain_text .= "If you need to reschedule, please call us at 314-258-3229 as soon as possible.\n\n";
        $plain_text .= "Lawrence Jackson Lawn Service";
        
        // Send email
        $subject = "Appointment Reminder - Lawrence Jackson Lawn Service";
        $success = send_email(
            $appointment['email'],
            $subject,
            $email_content,
            $plain_text
        );
        
        // Log to audit_log
        log_auth_event('email_sent', [
            'type' => 'appointment_reminder',
            'appointment_id' => $appointment_id,
            'recipient' => $appointment['email']
        ]);
        
        return $success;
        
    } catch (Exception $e) {
        error_log("Failed to send appointment reminder: " . $e->getMessage());
        return false;
    }
}
