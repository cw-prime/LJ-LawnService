# Email System Documentation

## Overview

The Lawrence Jackson Lawn Service email system provides secure transactional email capabilities for appointment confirmations, password resets, contact form notifications, and appointment reminders. The system uses PHPMailer library with SMTP authentication and includes comprehensive security measures to prevent spam and injection attacks.

## Architecture

### Components

1. **Email Utility** (`includes/email.php`)
   - Core email sending functions
   - Security functions (sanitization, validation)
   - Template loading and rendering
   - SMTP configuration and error handling

2. **Email Templates** (`includes/email-templates/`)
   - HTML email templates with inline CSS
   - Base layout for consistent branding
   - Variable replacement system
   - Mobile-responsive design

3. **Dependencies**
   - PHPMailer 6.8+ (installed via Composer)
   - SMTP server configuration
   - Security utilities for input validation

### Security Features

- **Header Injection Prevention**: Sanitizes email subjects and headers
- **Content Sanitization**: Strips dangerous HTML from email bodies
- **Rate Limiting**: Prevents email flooding and abuse
- **Honeypot Fields**: Catches spam bots in contact forms
- **Time-based Validation**: Detects automated submissions
- **Email Address Validation**: Validates all recipient addresses
- **Audit Logging**: Tracks all email sending attempts

## Email Types

### 1. Appointment Confirmation

**Trigger**: Client books appointment via book-appointment.php  
**Recipient**: Client's email address  
**Template**: appointment-confirmation.php  
**Function**: `send_appointment_confirmation($appointment_id)`

**Content**:
- Confirmation number (LJ-2025-00042 format)
- Service details (name, date, time, location)
- Estimated cost
- Next steps and what to expect
- Contact information

### 2. Contact Form Notification

**Trigger**: Visitor submits contact form on contact.php  
**Recipients**: 
- Admin notification to ADMIN_EMAIL
- Auto-reply to customer  
**Templates**: contact-form-notification.php, contact-form-auto-reply.php  
**Function**: `send_contact_form_notification($form_data)`

**Security Measures**:
- Rate limiting: 5 submissions per IP per hour
- Honeypot field to catch bots
- Time-based validation (minimum 3 seconds)
- Input validation and sanitization

### 3. Password Reset

**Trigger**: User requests password reset via forgot-password.php  
**Recipient**: User's email address  
**Template**: password-reset.php  
**Function**: `send_password_reset_email($user_id, $token)`

**Security Features**:
- Secure token with expiration (1 hour)
- Generic success message (prevents email enumeration)
- Single-use token
- SSL-protected reset URL

### 4. Appointment Reminder (Future)

**Trigger**: Cron job 24 hours before appointment  
**Recipient**: Client's email address  
**Template**: appointment-reminder.php  
**Function**: `send_appointment_reminder($appointment_id)`

**Implementation Note**: Requires cron job setup for automated sending

## Configuration

### SMTP Settings

Located in `includes/config.php`:
- `SMTP_HOST`: Mail server hostname
- `SMTP_PORT`: 587 (TLS) or 465 (SSL)
- `SMTP_USER`: Full email address for authentication
- `SMTP_PASS`: Email account password
- `SMTP_FROM_EMAIL`: Default from address
- `SMTP_FROM_NAME`: Default from name
- `ADMIN_EMAIL`: Admin notification email

### Tawk.to Integration

Located in `includes/config.php`:
- `TAWK_TO_WIDGET_ID`: Widget ID for live chat
- Integrated in footer.php across all pages
- CSP-compliant (already allowed in headers.php)

## Template System

### Variable Replacement

Templates use `{{variable_name}}` syntax:
```php
$variables = [
    'client_first_name' => 'John',
    'service_name' => 'Lawn Mowing',
    'appointment_date' => 'Monday, November 15, 2025'
];

$html = get_email_template('appointment-confirmation', $variables);
```

### Base Layout

All templates wrapped in `base-layout.php`:
- Consistent header with business branding
- Footer with contact information
- Inline CSS for email client compatibility
- Mobile-responsive design

### Template Variables

**Common Variables**:
- `{{business_name}}`: Lawrence Jackson Lawn Service
- `{{business_phone}}`: 314-258-3229
- `{{business_email}}`: Contact email
- `{{base_url}}`: Website URL
- `{{current_year}}`: Current year

**Appointment Variables**:
- `{{client_first_name}}`: Client's first name
- `{{confirmation_number}}`: Formatted appointment ID
- `{{service_name}}`: Service type
- `{{appointment_date}}`: Formatted date
- `{{appointment_time}}`: Formatted time
- `{{property_address}}`: Service location
- `{{estimated_cost}}`: Cost estimate

## Security Implementation

### Header Injection Prevention

```php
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
```

### Content Sanitization

```php
function sanitize_email_body($body) {
    // Allow safe HTML tags only
    $allowed_tags = '<p><br><strong><em><a><ul><li><ol><h1><h2><h3><h4><h5><h6><table><tr><td><th><thead><tbody><tfoot>';
    
    // Strip dangerous tags and attributes
    $body = strip_tags($body, $allowed_tags);
    
    // Remove potential script injections
    $body = preg_replace('/on\w+="[^"]*"/i', '', $body);
    
    return $body;
}
```

### Rate Limiting

```php
// Contact form: 5 submissions per IP per hour
if (!check_rate_limit('contact_form_' . get_client_ip(), 5, 3600)) {
    error_log("Contact form rate limit exceeded for IP: {$ip_address}");
    return false;
}

// Password reset: 3 requests per email per hour
if (!check_rate_limit('password_reset_' . $email, 3, 3600)) {
    error_log("Password reset rate limit exceeded for email: {$email}");
    return false;
}
```

### Honeypot Implementation

```html
<!-- Hidden field that bots fill but humans don't see -->
<input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">
```

```php
// Check if honeypot field is filled (indicates bot)
if (!empty($_POST['website'])) {
    // Silently reject (don't show error message)
    return true;
}
```

## Usage Examples

### Send Appointment Confirmation

```php
require_once '../includes/email.php';

// After creating appointment
$appointment_id = execute_insert($sql, $params);

// Send confirmation email
if (send_appointment_confirmation($appointment_id)) {
    // Email sent successfully
    set_flash_message('Appointment booked! Check your email for confirmation.', 'success');
} else {
    // Email failed but booking succeeded
    set_flash_message('Appointment booked! We\'ll call you to confirm.', 'success');
}
```

### Send Contact Form Notification

```php
require_once '../includes/email.php';

// After validating contact form
$form_data = [
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'message' => $message,
    'service' => $service,
    'property_size' => $property_size,
    'address' => $address,
    'photos' => $uploaded_files
];

if (send_contact_form_notification($form_data)) {
    echo 'Thank you! We\'ll contact you within 24 hours.';
} else {
    echo 'Error sending message. Please call us at 314-258-3229.';
}
```

### Send Password Reset

```php
require_once '../includes/email.php';

// After creating reset token
if (send_password_reset_email($user['id'], $token)) {
    echo 'Password reset link sent to your email.';
} else {
    // Log error but show generic message
    error_log("Failed to send password reset email to {$email}");
    echo 'If an account exists, you will receive a reset link.';
}
```

## Installation

### 1. Install PHPMailer

**Via Composer (Recommended)**:
```bash
cd /path/to/project
composer install
```

**Manual Installation**:
1. Download PHPMailer from GitHub releases
2. Extract to `includes/phpmailer/` directory
3. Include files manually in email.php

### 2. Configure SMTP

Update `includes/config.php`:
```php
// SMTP Configuration
define('SMTP_HOST', 'mail.yourdomain.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'noreply@yourdomain.com');
define('SMTP_PASS', 'your_email_password');
define('SMTP_FROM_EMAIL', 'noreply@yourdomain.com');
define('SMTP_FROM_NAME', 'Lawrence Jackson Lawn Service');
define('ADMIN_EMAIL', 'lawrence@yourdomain.com');
```

### 3. Configure Tawk.to (Optional)

1. Sign up at https://www.tawk.to
2. Create widget and get widget ID
3. Add to config.php:
```php
define('TAWK_TO_WIDGET_ID', 'your_widget_id/default');
```

## Testing

### Email Configuration Testing

Create test script to verify SMTP settings:
```php
<?php
require_once 'includes/email.php';

$test_result = send_email(
    'test@example.com',
    'Test Email',
    '<h1>Test Email</h1><p>This is a test email from the lawn service system.</p>',
    'Test Email\nThis is a test email from the lawn service system.'
);

if ($test_result) {
    echo 'Email sent successfully!';
} else {
    echo 'Email sending failed. Check error log.';
}
?>
```

### Template Testing

Test each template with sample data:
```php
<?php
require_once 'includes/email.php';

$test_variables = [
    'client_first_name' => 'John',
    'confirmation_number' => 'LJ-2025-00042',
    'service_name' => 'Lawn Mowing',
    'appointment_date' => 'Monday, November 15, 2025',
    'appointment_time' => '10:00 AM',
    'property_address' => '123 Main St, St. Louis, MO 63101',
    'estimated_cost' => '$75.00',
    'business_phone' => '314-258-3229',
    'business_email' => 'info@ljlawn.com'
];

$template_content = get_email_template('appointment-confirmation', $test_variables);
$email_content = build_email_layout($template_content, 'Test Appointment Confirmation');

echo $email_content;
?>
```

### Security Testing

Test security measures:
1. Try to inject headers in contact form subject
2. Submit contact form rapidly to test rate limiting
3. Fill honeypot field to test bot detection
4. Submit form in under 3 seconds to test time validation

## Troubleshooting

### Email Not Sending

1. Check SMTP credentials in config.php
2. Verify email account exists and is active
3. Check if SMTP port is blocked by firewall
4. Review error_log for PHPMailer errors
5. Test SMTP connection with telnet or online tool

### Emails Going to Spam

1. Configure SPF record in DNS
2. Enable DKIM signing in cPanel
3. Set up DMARC policy
4. Avoid spam trigger words
5. Include unsubscribe link
6. Monitor sender reputation

### Template Not Rendering

1. Check template file exists in email-templates/ directory
2. Verify variable names match (case-sensitive)
3. Check for PHP syntax errors
4. Test template rendering separately
5. Verify file permissions

### Attachment Issues

1. Verify file exists at specified path
2. Check file permissions (readable)
3. Validate file size (not exceeding limits)
4. Check MIME type is correct
5. Verify PHPMailer addAttachment() syntax

## Deliverability Configuration

### SPF Record

Add to DNS:
```
v=spf1 include:yourdomain.com ~all
```

### DKIM Configuration

1. Navigate to cPanel → Email → Email Deliverability
2. Enable DKIM for your domain
3. Add DKIM record to DNS
4. Verify DKIM is working

### DMARC Policy

Add to DNS:
```
_dmarc.yourdomain.com IN TXT "v=DMARC1; p=quarantine; rua=mailto:dmarc@yourdomain.com"
```

## Monitoring and Maintenance

### Email Logging

All email sending is logged to:
- `audit_log` table in database
- PHP error_log for errors

### Regular Maintenance

1. Monitor email sending success rates
2. Check for bouncebacks and delivery failures
3. Review spam complaints
4. Update email templates as needed
5. Monitor rate limiting effectiveness

## Future Enhancements

1. **Email Queue System**: For high-volume sending
2. **Email Analytics**: Track open rates and click-throughs
3. **Automated Follow-up**: Series of emails for leads
4. **Email Preferences**: Allow users to manage notification settings
5. **Template Editor**: Web-based template management
6. **A/B Testing**: Test different email subject lines and content

## References

- [PHPMailer Documentation](https://github.com/PHPMailer/PHPMailer)
- [Email Marketing Best Practices](https://mailchimp.com/resources/email-marketing-best-practices/)
- [Email Security Guidelines](https://www.owasp.org/index.php/Top_10-2021_A03-Injection)