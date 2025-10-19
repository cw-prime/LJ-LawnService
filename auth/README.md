# Authentication System

This directory contains all files related to the authentication system for the Lawrence Jackson Lawn Service website.

## Files

### PHP Authentication Pages

- **login.php** - User login page with email/password authentication
- **register.php** - New user registration page
- **logout.php** - Session destruction and logout
- **forgot-password.php** - Password reset request page
- **reset-password.php** - Password reset form with token validation
- **verify-email.php** - Email verification page (basic implementation)

### Dependencies

All authentication pages depend on these core files:

- **includes/auth.php** - Authentication functions and utilities
- **includes/session.php** - Session management utilities
- **includes/security.php** - Security functions (CSRF, rate limiting, validation)
- **includes/db.php** - Database connection and query functions
- **includes/config.php** - Configuration constants

### Frontend Assets

- **assets/css/auth.css** - Styles for authentication pages
- **assets/js/password-strength.js** - Password strength indicator
- **includes/partials/flash-messages.php** - Flash message display component

## Security Features

### Password Security
- bcrypt hashing with cost factor 12
- Password strength indicator
- Minimum 8 character requirement
- Secure password reset tokens

### Session Security
- Secure session configuration (httpOnly, secure, SameSite=Strict)
- Session timeout (30 min client, 15 min admin)
- Session ID regeneration on login
- Session fingerprinting (optional)

### CSRF Protection
- 64-character hex tokens
- Server-side token storage
- Token validation on all forms

### Rate Limiting
- Login: 5 attempts per email per 15 minutes
- Registration: 5 attempts per IP per hour
- Password reset: 3 requests per email per hour

### Audit Logging
- All authentication events logged
- IP address and user agent tracking
- JSON details storage

## Usage Examples

### Protecting a Page

```php
<?php
require_once '../includes/auth.php';

// Require user to be logged in
require_login();

// Or require admin role
require_admin();

// Or require specific role
require_role('client');

// Or check ownership
require_ownership($user_id);
?>
```

### Checking Authentication State

```php
<?php
require_once '../includes/auth.php';

// Check if user is logged in
if (is_logged_in()) {
    echo "Welcome, " . get_current_user_data()['first_name'];
}

// Check if user is admin
if (is_admin()) {
    echo "Admin user detected";
}

// Check if user can access data
if (can_access_user_data($user_id)) {
    $user = fetch_one("SELECT * FROM users WHERE id = ?", [$user_id]);
}
?>
```

### Login Flow

```php
<?php
require_once '../includes/auth.php';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Validation
    require_csrf_token();
    
    // Input Validation
    $email = sanitize_email($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Rate Limiting Check
    if (!check_rate_limit('login_' . $email, 5, 900)) {
        $errors[] = "Too many login attempts. Try again later.";
    } else {
        // User Lookup
        $user = fetch_one("SELECT * FROM users WHERE email = ? AND status = 'active'", [$email]);
        
        if ($user && verify_password($password, $user['password_hash'])) {
            // Login successful
            if (login_user($user)) {
                // Reset rate limit
                reset_rate_limit('login_' . $email);
                
                // Redirect to dashboard
                header('Location: ' . get_redirect_after_login());
                exit;
            }
        } else {
            // Login failed
            record_rate_limit_attempt('login_' . $email);
            log_auth_event('login_failed', ['email' => $email]);
            $errors[] = 'Invalid email or password.';
        }
    }
}
?>
```

### Registration Flow

```php
<?php
require_once '../includes/auth.php';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Validation
    require_csrf_token();
    
    // Input Validation
    $email = sanitize_email($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Email Uniqueness Check
    $existing_user = fetch_one("SELECT id FROM users WHERE email = ?", [$email]);
    if ($existing_user) {
        $errors[] = 'Email already registered.';
    } else {
        // Password Hashing
        $password_hash = hash_password($password);
        
        // User Creation
        $user_id = execute_insert(
            "INSERT INTO users (email, password_hash, first_name, last_name, phone, role, status) 
             VALUES (?, ?, ?, ?, ?, 'client', 'active')",
            [$email, $password_hash, $first_name, $last_name, $phone]
        );
        
        if ($user_id) {
            // Auto-login the new user
            $new_user = fetch_one("SELECT * FROM users WHERE id = ?", [$user_id]);
            login_user($new_user);
            
            // Redirect to dashboard
            header('Location: ' . get_redirect_after_login());
            exit;
        }
    }
}
?>
```

### Password Reset Flow

```php
<?php
require_once '../includes/auth.php';

// Forgot password request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Validation
    require_csrf_token();
    
    // Rate Limiting Check
    if (!check_rate_limit('password_reset_' . $email, 3, 3600)) {
        $errors[] = 'Too many password reset requests. Try again later.';
    } else {
        // User Lookup
        $user = fetch_one("SELECT id, email FROM users WHERE email = ? AND status = 'active'", [$email]);
        
        if ($user) {
            // Generate Token
            $token = generate_random_token(32);
            $expires_at = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Store Token
            execute_insert(
                "INSERT INTO password_resets (user_id, token, expires_at, used) 
                 VALUES (?, ?, ?, FALSE)",
                [$user['id'], $token, $expires_at]
            );
            
            // Send email (Phase 9)
            // For Phase 5, log to error_log
            error_log("Password reset link: " . BASE_URL . "/auth/reset-password.php?token=" . $token);
        }
        
        // Record attempt
        record_rate_limit_attempt('password_reset_' . $email);
        
        // Show success message (generic)
        $success_message = 'If an account exists with that email, you will receive a password reset link shortly.';
    }
}

// Password reset form
if (isset($_GET['token'])) {
    // Validate Token
    $token = sanitize_string($_GET['token']);
    $reset_data = fetch_one(
        "SELECT pr.id, pr.user_id, u.email 
         FROM password_resets pr 
         JOIN users u ON pr.user_id = u.id 
         WHERE pr.token = ? AND pr.used = FALSE AND pr.expires_at > NOW()",
        [$token]
    );
    
    if ($reset_data) {
        // Show reset form
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // CSRF Validation
            require_csrf_token();
            
            // Validate New Password
            $password = $_POST['password'] ?? '';
            $password_confirm = $_POST['password_confirm'] ?? '';
            
            if ($password === $password_confirm) {
                // Hash New Password
                $password_hash = hash_password($password);
                
                // Update Password
                execute_update(
                    "UPDATE users SET password_hash = ?, updated_at = NOW() WHERE id = ?",
                    [$password_hash, $reset_data['user_id']]
                );
                
                // Mark Token as Used
                execute_update(
                    "UPDATE password_resets SET used = TRUE WHERE token = ?",
                    [$token]
                );
                
                // Redirect to login
                set_flash_message('Password reset successful! Please login with your new password.', 'success');
                header('Location: login.php');
                exit;
            }
        }
    }
}
?>
```

## Database Tables

### users Table
- Stores user accounts with email, password_hash, role, status
- Referenced by appointments, properties, password_resets, audit_log

### password_resets Table
- Stores temporary password reset tokens
- Linked to users table via user_id
- Includes expiration and used flag

### audit_log Table
- Stores authentication events
- Linked to users table via user_id
- Includes IP address, user agent, and JSON details

### rate_limits Table
- Stores rate limiting attempts
- Identified by email or IP address
- Includes attempt count and timestamps

## Security Considerations

### Do's
- ✅ Always use prepared statements
- ✅ Always validate input server-side
- ✅ Always use CSRF tokens on forms
- ✅ Always hash passwords with bcrypt
- ✅ Always use rate limiting
- ✅ Always log authentication events
- ✅ Always use generic error messages for security
- ✅ Always regenerate session ID on login
- ✅ Always check session timeout
- ✅ Always sanitize output

### Don'ts
- ❌ Never store plain text passwords
- ❌ Never log passwords (even hashed)
- ❌ Never reveal if email exists (enumeration)
- ❌ Never trust client-side validation alone
- ❌ Never concatenate SQL queries
- ❌ Never expose detailed error messages
- ❌ Never skip CSRF validation
- ❌ Never skip rate limiting
- ❌ Never allow unlimited login attempts
- ❌ Never use weak password hashing (MD5, SHA1)

## Testing

### Registration Testing
- [ ] Valid registration creates user in database
- [ ] Password is hashed (not plain text)
- [ ] Email uniqueness is enforced
- [ ] Validation errors display correctly
- [ ] Rate limiting prevents mass registration
- [ ] CSRF token is validated
- [ ] User is logged in or redirected to login
- [ ] Audit log entry is created

### Login Testing
- [ ] Valid credentials log user in
- [ ] Invalid credentials show error
- [ ] Rate limiting prevents brute force (5 attempts)
- [ ] CSRF token is validated
- [ ] Session is created with correct data
- [ ] Session ID is regenerated on login
- [ ] last_login timestamp is updated
- [ ] Audit log entry is created
- [ ] Redirect to correct dashboard (client or admin)
- [ ] Inactive/suspended users cannot login

### Logout Testing
- [ ] Logout destroys session completely
- [ ] Session cookie is deleted
- [ ] User is redirected to homepage
- [ ] Audit log entry is created
- [ ] Cannot access protected pages after logout

### Forgot Password Testing
- [ ] Valid email triggers reset process
- [ ] Invalid email shows same success message (no enumeration)
- [ ] Rate limiting prevents abuse (3 per hour)
- [ ] Token is generated and stored in database
- [ ] Token expires after 1 hour
- [ ] Email is sent (Phase 9) or logged (Phase 5)
- [ ] Audit log entry is created

### Password Reset Testing
- [ ] Valid token displays reset form
- [ ] Invalid/expired/used token shows error
- [ ] New password is validated (length, confirmation)
- [ ] Password is hashed before storage
- [ ] Token is marked as used after reset
- [ ] User can login with new password
- [ ] Old password no longer works
- [ ] Audit log entry is created
- [ ] Token cannot be reused

## Future Enhancements

### Email Verification
- Send verification email on registration
- Require email verification before allowing login
- Resend verification email functionality
- Add `email_verification_token` column to users table

### Two-Factor Authentication (2FA)
- TOTP-based 2FA for admin accounts
- Optional 2FA for client accounts
- Backup codes for account recovery
- QR code generation for authenticator apps

### Social Login
- Google OAuth integration
- Facebook login
- Apple Sign In
- Link social accounts to existing accounts

### Remember Me
- Persistent login with secure token
- Store token in database and cookie
- Longer session lifetime (30 days)
- Revoke tokens on logout or password change

## Documentation

For detailed documentation, see:
- `docs/AUTHENTICATION.md` - Comprehensive authentication system documentation
- `docs/DATABASE.md` - Database schema and queries
- `docs/SECURITY.md` - Security guidelines and best practices
- `includes/README.md` - Function reference for includes files
