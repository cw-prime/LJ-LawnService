# Email Templates

This directory contains all HTML email templates for transactional emails and notifications.

## Template Files

- `base-layout.php` - Base HTML email layout with header, footer, and styling
- `appointment-confirmation.php` - Appointment booking confirmation sent to clients
- `contact-form-notification.php` - Contact form submission sent to admin
- `contact-form-auto-reply.php` - Auto-reply sent to contact form submitters
- `password-reset.php` - Password reset email with secure token link
- `appointment-reminder.php` - 24-hour appointment reminder (future/cron)

## Template System

### Variable Replacement

Templates use `{{variable_name}}` syntax for dynamic content:
- Variables are replaced with actual data by `get_email_template()` function
- All variables are sanitized before replacement
- Common variables: {{client_first_name}}, {{business_phone}}, {{appointment_date}}

### Template Loading

**Usage:**
```php
require_once '../includes/email.php';

// Load template with variables
$variables = [
    'client_first_name' => 'John',
    'service_name' => 'Lawn Mowing',
    'appointment_date' => 'Monday, November 15, 2025'
];

$html = get_email_template('appointment-confirmation', $variables);
```

### Base Layout

All email templates are wrapped in `base-layout.php` which provides:
- Consistent header with business branding
- Footer with contact information and social links
- Inline CSS styling for email client compatibility
- Mobile-responsive design
- Professional appearance

## Email Design Guidelines

### HTML Email Best Practices

**Layout:**
- Use table-based layout (not div/flexbox)
- Max width 600px for desktop email clients
- Single column layout for mobile compatibility
- Inline CSS only (no external stylesheets or <style> tags)

**Styling:**
- Inline CSS on all elements
- Web-safe fonts: Arial, Helvetica, Georgia, Times New Roman
- Colors from design system: primary green (#2D5016), light gray backgrounds
- Buttons: Background color, padding, border-radius, text-decoration none
- Spacing: Consistent padding and margins using pixels

**Images:**
- Use absolute URLs (https://yourdomain.com/assets/images/logo.png)
- Provide alt text for all images
- Optimize file sizes (< 100KB per image)
- Host images on your server (not external)
- Consider that images may be blocked by default

**Links:**
- Use absolute URLs for all links
- Clear, descriptive link text (not "click here")
- Test links work correctly
- Include plain text URL as fallback

**Accessibility:**
- Sufficient color contrast (4.5:1 minimum)
- Readable font sizes (minimum 14px)
- Semantic HTML where supported
- Alt text for images
- Clear heading hierarchy

### Mobile Responsive

**Media Queries:**
- Use @media queries for mobile optimization
- Supported in most modern email clients (Gmail, Apple Mail)
- Not supported in Outlook desktop (use fluid tables instead)

**Mobile Optimizations:**
- Stack columns vertically on mobile
- Increase font sizes (16px minimum)
- Full-width buttons on mobile
- Increase touch target sizes (44px minimum)
- Reduce padding on mobile

### Email Client Compatibility

**Test In:**
- Gmail (web, iOS, Android)
- Outlook (desktop, web, mobile)
- Apple Mail (macOS, iOS)
- Yahoo Mail
- Thunderbird

**Avoid:**
- CSS properties not supported in email (flexbox, grid, transforms, animations)
- External stylesheets or <style> tags in <head>
- JavaScript (not supported in email clients)
- Background images (limited support)
- Web fonts (limited support, use web-safe fonts)

## Template Variables

### Common Variables

Used across multiple templates:
- `{{business_name}}`: Lawrence Jackson Lawn Service
- `{{business_phone}}`: 314-258-3229
- `{{business_email}}`: info@ljlawn.com
- `{{business_address}}`: St. Louis, MO address
- `{{base_url}}`: Website URL
- `{{current_year}}`: Current year for copyright

### Appointment Variables
- `{{client_first_name}}`: Client's first name
- `{{confirmation_number}}`: Formatted appointment ID
- `{{service_name}}`: Service type
- `{{appointment_date}}`: Formatted date
- `{{appointment_time}}`: Formatted time
- `{{property_address}}`: Service location
- `{{estimated_cost}}`: Cost estimate

### Contact Form Variables
- `{{customer_name}}`: Name from form
- `{{customer_email}}`: Email from form
- `{{customer_phone}}`: Phone from form
- `{{service_interested}}`: Selected service
- `{{message}}`: Customer message

### Password Reset Variables
- `{{user_first_name}}`: User's first name
- `{{reset_url}}`: Password reset URL with token
- `{{expiration_time}}`: Token expiration (1 hour)

## Creating New Templates

### Template Structure

1. Create new PHP file in this directory
2. Use base-layout.php structure as reference
3. Define template variables at top in comments
4. Use {{variable_name}} syntax for replacements
5. Include both HTML and plain text versions
6. Test in multiple email clients
7. Document in this README

### Template Checklist

- [ ] Uses table-based layout
- [ ] All CSS is inline
- [ ] Uses web-safe fonts
- [ ] Includes alt text for images
- [ ] Provides plain text alternative
- [ ] Variables clearly documented
- [ ] Tested in major email clients
- [ ] Mobile-responsive design
- [ ] Accessible (contrast, font size)
- [ ] Links use absolute URLs

## Troubleshooting

### Template Not Rendering
- Check template file exists in email-templates/ directory
- Verify variable names match (case-sensitive)
- Check for PHP syntax errors
- Test template rendering separately
- Verify file permissions (readable)

### Styling Not Applied
- Ensure CSS is inline (not in <style> tags)
- Use table-based layout (not div/flexbox)
- Test in specific email client causing issues
- Check for unsupported CSS properties
- Simplify styling if needed

### Images Not Displaying
- Use absolute URLs (not relative)
- Verify images are publicly accessible
- Check image file sizes (optimize if large)
- Provide alt text for blocked images
- Test image URLs in browser

Refer to `docs/EMAIL_SYSTEM.md` for email system documentation and `includes/email.php` for template loading functions.