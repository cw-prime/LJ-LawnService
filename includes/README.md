# PHP Utility Files

This directory contains all PHP utility files providing core functionality for security, database access, session management, and authentication.

## Security Notice

⚠️ **This directory is protected from direct web access** via `.htaccess`. Files here should only be included by other PHP scripts using `require_once` or `include_once`.

🔒 **Important:** All include files require the `LJ_LAWN_SERVICE` constant to be defined before inclusion to prevent direct access. Define this constant in your bootstrap file:

```php
<?php
// Define at the very beginning of your bootstrap file (e.g., public/index.php)
define('LJ_LAWN_SERVICE', true);

// Now you can safely include files
require_once '../includes/config.php';
require_once '../includes/session.php';
// ... other includes
?>
```

## Core Files

### config.php (Not in Git)

**Purpose:** Application configuration and credentials

**Status:** Created from `config-template.php`, never committed to Git

**Contains:**
- Database credentials (host, name, user, password)
- Environment settings (development, staging, production)
- Security constants (session timeout, rate limits)
- Email configuration (SMTP settings)
- Business information (phone, address)
- API keys (Google Analytics, Tawk.to)

**Setup:**
```bash
cp config-template.php config.php
chmod 600 config.php
# Edit config.php with actual values
```

**Security:** File permissions should be 600 (owner read/write only)

### config-template.php

**Purpose:** Configuration template with placeholder values

**Status:** Committed to Git, used as blueprint for config.php

**Usage:** Copy to config.php and update with actual values

### db.php

**Purpose:** Database connection and query utilities

**Functions:**
- `get_db_connection()` - Get PDO connection (singleton pattern)
- `execute_query($sql, $params)` - Execute prepared statement
- `fetch_one($sql, $params)` - Fetch single row
- `fetch_all($sql, $params)` - Fetch all rows
- `execute_insert($sql, $params)` - Execute INSERT, return last ID
- `execute_update($sql, $params)` - Execute UPDATE/DELETE, return affected rows
- `begin_transaction()`, `commit_transaction()`, `rollback_transaction()` - Transaction support

**Security:** All functions use prepared statements to prevent SQL injection

**Usage:**
```php
require_once '../includes/db.php';
$user = fetch_one("SELECT * FROM users WHERE email = ?", [$email]);
```

### security.php (Phase 3)

**Purpose:** Core security functions for CSRF, validation, sanitization, rate limiting

**Functions:**

**CSRF Protection:**
- `generate_csrf_token()` - Generate 64-char token
- `get_csrf_token()` - Get or generate token
- `verify_csrf_token($token)` - Verify submitted token
- `require_csrf_token()` - Verify or die

**Input Validation:**
- `validate_email($email)` - Validate email format
- `validate_phone($phone)` - Validate US phone format
- `validate_date($date)` - Validate date format
- `validate_time($time)` - Validate time format
- `validate_enum($value, $allowed)` - Check if value in allowed list
- `validate_length($string, $min, $max)` - Validate string length
- `validate_required($value)` - Check if not empty

**Input Sanitization:**
- `sanitize_string($string)` - Escape HTML entities
- `sanitize_email($email)` - Remove illegal email characters
- `sanitize_phone($phone)` - Strip non-digits
- `sanitize_int($value)` - Convert to integer
- `sanitize_float($value)` - Convert to float
- `sanitize_url($url)` - Sanitize URL

**Rate Limiting:**
- `check_rate_limit($identifier, $max, $window)` - Check if under limit
- `record_rate_limit_attempt($identifier)` - Record attempt
- `reset_rate_limit($identifier)` - Reset counter
- `get_rate_limit_info($identifier)` - Get attempt count and time remaining

**Helpers:**
- `get_client_ip()` - Get client IP (proxy-aware)
- `generate_random_token($length)` - Generate secure token
- `hash_token($token)` - Hash token for storage

**Usage:**
```php
require_once '../includes/security.php';

// CSRF protection (has internal session fallback)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_token();
}

// Validation
if (!validate_email($email)) {
    $errors[] = 'Invalid email';
}

// Sanitization
echo sanitize_string($user_input);

// Rate limiting
if (!check_rate_limit('login_' . $email, 5, 900)) {
    die('Too many login attempts');
}

// Form rendering with CSRF token (works with or without session.php)
echo '<input type="hidden" name="csrf_token" value="' . get_csrf_token() . '">';
```

**CSRF Helper Session Behavior:**
- CSRF helpers (`generate_csrf_token()`, `get_csrf_token()`, `verify_csrf_token()`) will:
  - Use `init_session()` if available (when `session.php` is loaded first)
  - Fall back to `session_start()` with minimal secure settings if `init_session()` is not available
  - Never fail with a fatal error due to missing session initialization
- For best security, include `session.php` before `security.php` to get full secure session settings

### session.php (Phase 3)

**Purpose:** Session management utilities

**Functions:**

**Initialization:**
- `init_session()` - Start session with secure settings
- `configure_session_settings()` - Set session configuration

**Timeout Management:**
- `check_session_timeout()` - Check if session expired
- `update_session_activity()` - Update last activity timestamp
- `get_session_time_remaining()` - Get seconds until timeout

**Security:**
- `regenerate_session_id()` - Regenerate ID (prevent fixation)
- `destroy_session()` - Completely destroy session
- `validate_session_fingerprint()` - Check for hijacking
- `create_session_fingerprint()` - Create fingerprint

**User Data:**
- `set_session_user($user_data)` - Store user in session
- `get_session_user_id()` - Get current user ID
- `get_session_user_role()` - Get current user role
- `get_session_user_data()` - Get all user data
- `clear_session_user()` - Clear user data

**Flash Messages:**
- `set_flash_message($message, $type)` - Set one-time message
- `get_flash_messages()` - Get and clear messages
- `has_flash_messages()` - Check if messages exist

**Usage:**
```php
require_once '../includes/session.php';

// Initialize session (call at top of every page)
init_session();

// Check timeout
if (!check_session_timeout()) {
    header('Location: /auth/login.php');
    exit;
}

// Flash message
set_flash_message('Profile updated!', 'success');

// Get client IP (now available from security.php)
$ip = get_client_ip();
```

### auth.php (Phase 3)

**Purpose:** Authentication and authorization helpers

**Functions:**

**Authentication State:**
- `is_logged_in()` - Check if user logged in
- `require_login($redirect)` - Require login or redirect
- `require_guest()` - Require NOT logged in

**Role-Based Access:**
- `is_admin()` - Check if admin
- `is_client()` - Check if client
- `require_role($role)` - Require specific role
- `require_admin()` - Require admin role
- `has_permission($permission)` - Check permission

**User Data:**
- `get_current_user_id()` - Get current user ID
- `get_current_user_role()` - Get current user role
- `get_current_user_data()` - Get full user data
- `refresh_current_user_data()` - Refresh user data from DB

**Authorization:**
- `can_access_user_data($user_id)` - Check if can access
- `can_modify_user_data($user_id)` - Check if can modify
- `require_ownership($user_id)` - Require ownership or admin

**Login/Logout:**
- `login_user($user_data)` - Log in user
- `logout_user($redirect)` - Log out user
- `get_redirect_after_login()` - Get redirect URL
- `set_redirect_after_login($url)` - Set redirect URL

**Password:**
- `verify_password($password, $hash)` - Verify password
- `hash_password($password)` - Hash password (bcrypt)
- `needs_password_rehash($hash)` - Check if needs rehash

**Audit:**
- `log_auth_event($action, $details)` - Log auth event
- `log_access_denied($reason)` - Log access denied

**Usage:**
```php
require_once '../includes/auth.php';

// Require login
require_login();

// Require admin
require_admin();

// Check ownership
if (!can_access_user_data($appointment['user_id'])) {
    die('Access denied');
}

// Login flow
if (verify_password($password, $user['password_hash'])) {
    login_user($user);
    header('Location: ' . get_redirect_after_login());
}
```

### headers.php (Phase 3)

**Purpose:** HTTP security headers configuration

**Functions:**
- `set_security_headers()` - Set all security headers
- `set_content_type_header($type, $charset)` - Set Content-Type
- `set_cache_headers($cache_control)` - Set cache headers
- `set_cors_headers($origin)` - Set CORS headers

**Headers Set:**
- X-Frame-Options: DENY
- X-Content-Type-Options: nosniff
- X-XSS-Protection: 1; mode=block
- Referrer-Policy: strict-origin-when-cross-origin
- Content-Security-Policy: (restrictive policy)
- Strict-Transport-Security: (production only)
- Permissions-Policy: (disable unused features)

**Auto-Execution:** Headers are automatically set when file is included

**Usage:**
```php
// Include at very top of page (before any output)
require_once '../includes/headers.php';
```

## File Dependencies

**Dependency Chain:**
1. `config.php` - No dependencies (loaded first)
2. `db.php` - Requires config.php
3. `security.php` - Requires config.php, db.php
4. `session.php` - Requires config.php
5. `auth.php` - Requires session.php, db.php
6. `headers.php` - Requires config.php (for environment check)
7. `email.php` - Requires config.php, security.php, db.php, PHPMailer library

**Typical Page Structure:**
```php
<?php
// 1. Define application constant (prevents direct access to includes)
define('LJ_LAWN_SERVICE', true);

// 2. Headers (before any output)
require_once '../includes/headers.php';

// 3. Configuration
require_once '../includes/config.php';

// 4. Database
require_once '../includes/db.php';

// 5. Session (load before security for proper init_session() availability)
require_once '../includes/session.php';

// 6. Security
require_once '../includes/security.php';

// 7. Authentication
require_once '../includes/auth.php';

// 8. Initialize session (or use require_login() which does it automatically)
init_session();

// 9. Require authentication (automatically initializes session)
require_login();

// 10. Email utilities (for pages that send emails)
require_once '../includes/email.php';

// 11. Page logic
// ...
?>
```

**Alternative Page Structure (using CSRF helpers without session.php):**
```php
<?php
// 1. Define application constant (prevents direct access to includes)
define('LJ_LAWN_SERVICE', true);

// 2. Headers (before any output)
require_once '../includes/headers.php';

// 3. Configuration
require_once '../includes/config.php';

// 4. Database
require_once '../includes/db.php';

// 5. Security (CSRF helpers have internal session fallback)
require_once '../includes/security.php';

// 6. Email utilities (for pages that send emails)
require_once '../includes/email.php';

// 7. Page logic
// CSRF helpers will work even without session.php loaded
?>
```

## Security Best Practices

### Always Use Prepared Statements
```php
// GOOD
$user = fetch_one("SELECT * FROM users WHERE email = ?", [$email]);

// BAD - SQL injection vulnerability
$user = fetch_one("SELECT * FROM users WHERE email = '$email'");
```

### Always Validate and Sanitize Input
```php
// Validate
if (!validate_email($email)) {
    $errors[] = 'Invalid email';
}

// Sanitize for output
echo sanitize_string($user_input);
```

### Always Use CSRF Tokens
```php
// In form
<input type="hidden" name="csrf_token" value="<?= get_csrf_token() ?>">

// In processing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_token();
}
```

### Always Check Authentication and Authorization
```php
// Require login
require_login();

// Check ownership
if (!can_access_user_data($resource['user_id'])) {
    die('Access denied');
}
```

### Always Use Rate Limiting
```php
// Check rate limit
if (!check_rate_limit('login_' . $email, 5, 900)) {
    die('Too many attempts. Try again in 15 minutes.');
}

// Record attempt
record_rate_limit_attempt('login_' . $email);

// Reset on success
reset_rate_limit('login_' . $email);
```

## Testing

### Test Database Connection
```php
require_once 'includes/db.php';
$pdo = get_db_connection();
if ($pdo) {
    echo "Database connected successfully";
}
```

### Test CSRF Token
```php
require_once 'includes/security.php';
session_start();
$token = generate_csrf_token();
echo "Token: $token";
echo verify_csrf_token($token) ? "Valid" : "Invalid";
```

### Test Session Management
```php
require_once 'includes/session.php';
init_session();
set_session_user(['id' => 1, 'email' => 'test@example.com', 'role' => 'client']);
echo "User ID: " . get_session_user_id();
```

### Test Authentication
```php
require_once 'includes/auth.php';
if (is_logged_in()) {
    echo "Logged in as: " . get_current_user_role();
} else {
    echo "Not logged in";
}
```

## Troubleshooting

### Headers Already Sent Error
**Problem:** `Warning: Cannot modify header information - headers already sent`

**Solution:** Ensure `headers.php` is included before any output (HTML, whitespace, echo statements)

### Session Not Working
**Problem:** Session variables not persisting

**Solution:** 
- Call `init_session()` at top of every page
- Check session cookie settings in config.php
- Verify session.save_path is writable

### Database Connection Failed
**Problem:** Cannot connect to database

**Solution:**
- Verify credentials in config.php
- Check database exists and user has permissions
- Verify MySQL/MariaDB is running

### CSRF Token Invalid
**Problem:** CSRF token validation fails

**Solution:**
- Ensure session is started before generating token
- Check form includes hidden csrf_token field
- Verify token is submitted with form
- Check session timeout hasn't expired

## Documentation

For detailed security documentation, see:
- `docs/SECURITY.md` - Comprehensive security guidelines
- `docs/DATABASE.md` - Database schema and queries
- `docs/API.md` - API endpoint documentation

## Phase Implementation

These files are implemented in:
- **Phase 2**: db.php, config-template.php
- **Phase 3**: security.php, session.php, auth.php, headers.php (current phase)
- **Phase 5**: Authentication pages using these utilities
- **Phase 6-8**: Client portal and admin panel using these utilities

## Database Tables Required

The security utilities require the following database tables:

### rate_limits Table
Required for rate limiting functionality. Create using:
```sql
-- Run migration: sql/migrations/001_add_rate_limits_table.sql
```

### audit_log Table
Required for authentication event logging. Included in main schema.

## Constants Configuration

The following constants should be defined in config.php:

```php
// Session timeouts (seconds)
define('SESSION_TIMEOUT', 1800);        // 30 minutes for clients
define('ADMIN_SESSION_TIMEOUT', 900);   // 15 minutes for admins

// Environment
define('ENVIRONMENT', 'development');   // development, staging, production

// Optional session path
define('SESSION_SAVE_PATH', '/tmp');    // Custom session save path
```

## Integration Examples

### Complete Protected Page
```php
<?php
// 1. Define application constant
define('LJ_LAWN_SERVICE', true);

// 2. Include at very top (before any output)
require_once '../includes/headers.php';

// 3. Include utilities
require_once '../includes/config.php';
require_once '../includes/session.php';
require_once '../includes/auth.php';

// 4. Require authentication (automatically initializes session)
require_login();

// 5. Check session timeout
if (!check_session_timeout()) {
    logout_user('/auth/login.php?timeout=1');
}

// 6. Update activity
update_session_activity();

// Page content starts here
?>
<!DOCTYPE html>
<html>
<head>
    <title>Protected Page</title>
</head>
<body>
    <h1>Welcome, <?= sanitize_string($_SESSION['first_name']) ?>!</h1>
    <p>Your role: <?= sanitize_string($_SESSION['role']) ?></p>
</body>
</html>
```

### Complete Form Processing
```php
<?php
// 1. Define application constant
define('LJ_LAWN_SERVICE', true);

// 2. Include required files
require_once '../includes/headers.php';
require_once '../includes/config.php';
require_once '../includes/session.php';
require_once '../includes/auth.php';
require_once '../includes/security.php';

// 3. Initialize session (optional - CSRF helpers have internal fallback)
init_session();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token (has internal session fallback)
    require_csrf_token();
    
    // Validate input
    $errors = [];
    if (!validate_required($_POST['name'])) {
        $errors[] = 'Name is required';
    }
    if (!validate_email($_POST['email'])) {
        $errors[] = 'Invalid email format';
    }
    
    if (empty($errors)) {
        // Process form
        $name = sanitize_string($_POST['name']);
        $email = sanitize_email($_POST['email']);
        
        // Save to database
        $sql = "INSERT INTO contacts (name, email) VALUES (?, ?)";
        execute_insert($sql, [$name, $email]);
        
        // Set success message
        set_flash_message('Contact form submitted successfully!', 'success');
        
        // Redirect
        header('Location: /contact/success.php');
        exit;
    } else {
        // Store errors for display
        $_SESSION['form_errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
    }
}

// Redirect back to form if there were errors
if (!empty($errors)) {
    header('Location: /contact/index.php');
    exit;
}
?>
```

## Security Checklist

When implementing new features, ensure:

### Every Page
- [ ] Define `LJ_LAWN_SERVICE` constant before including any files
- [ ] Include `headers.php` at the very top (before any output)
- [ ] Include `session.php` and call `init_session()` (or use functions that do it automatically)
- [ ] Check session timeout with `check_session_timeout()`

### Protected Pages
- [ ] Include `auth.php` and call `require_login()`
- [ ] For admin pages, call `require_admin()`
- [ ] Check data ownership with `can_access_user_data()` before displaying user data

### Forms
- [ ] Include CSRF token: `<input type="hidden" name="csrf_token" value="<?= get_csrf_token() ?>">` (works with or without session.php)
- [ ] Verify CSRF token on submission: `require_csrf_token()` (has internal session fallback)
- [ ] Validate all inputs using `validate_*()` functions
- [ ] Sanitize all outputs using `sanitize_*()` functions
- [ ] For best security, include `session.php` before `security.php` to get full secure session settings

### Database Queries
- [ ] Use prepared statements via `fetch_one()`, `fetch_all()`, `execute_insert()`, `execute_update()`
- [ ] Never concatenate user input into SQL queries
- [ ] Validate data types before querying (e.g., ensure ID is integer)

### Authentication
- [ ] Use `hash_password()` for password hashing (bcrypt)
- [ ] Use `verify_password()` for password verification
- [ ] Implement rate limiting with `check_rate_limit()` for login attempts
- [ ] Log authentication events with `log_auth_event()`
- [ ] Regenerate session ID on login with `regenerate_session_id()`

### Error Handling
- [ ] Never expose database errors to users
- [ ] Log errors to error_log, not to screen
- [ ] Display generic error messages to users
- [ ] In production, disable error display in config.php

### email.php (Phase 9)

**Purpose:** Email sending utilities with PHPMailer integration and security measures

**Dependencies:**
- Requires config.php for SMTP settings
- Requires security.php for validation/sanitization
- Requires db.php for fetching email data
- Requires PHPMailer library (installed via Composer)

**Core Functions:**

**Email Sending:**
- `send_email($to, $subject, $body, $alt_body, $attachments, $reply_to)` - Send email via PHPMailer with SMTP
- `send_appointment_confirmation($appointment_id)` - Send booking confirmation to client
- `send_contact_form_notification($form_data)` - Send contact form to admin and auto-reply to customer
- `send_password_reset_email($user_id, $token)` - Send password reset link
- `send_appointment_reminder($appointment_id)` - Send 24-hour reminder (future/cron)

**Email Security:**
- `sanitize_email_subject($subject)` - Remove newlines, prevent header injection
- `sanitize_email_body($html)` - Strip dangerous HTML tags
- `validate_email_addresses($addresses)` - Validate array of emails
- `prevent_email_injection($input)` - Detect injection attempts

**Email Templates:**
- `get_email_template($template_name, $variables)` - Load and render email template
- `build_email_layout($content, $title)` - Wrap content in base email layout

**Security:** All email functions prevent header injection, validate addresses, sanitize content, and log sending attempts

**Usage:**
```php
require_once '../includes/email.php';

// Send appointment confirmation
if (send_appointment_confirmation($appointment_id)) {
    echo 'Confirmation email sent';
} else {
    error_log('Failed to send confirmation email');
}

// Send contact form notification
$form_data = ['name' => $name, 'email' => $email, 'message' => $message];
send_contact_form_notification($form_data);
```
