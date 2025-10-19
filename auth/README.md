# Authentication

This directory contains all user authentication and account management pages.

## Pages

- `login.php` - User login form (email and password)
- `register.php` - New user registration form
- `logout.php` - Destroy session and redirect to homepage
- `forgot-password.php` - Request password reset (enter email)
- `reset-password.php` - Reset password with token (from email link)
- `verify-email.php` - Verify email address with token (optional feature)

## Security Features

### Password Management
- Passwords hashed with bcrypt using `password_hash()` with `PASSWORD_BCRYPT`
- Minimum 8 characters (recommend 12+ with mixed case, numbers, symbols)
- Password reset tokens: 64-character hex, 1-hour expiration, single-use
- Token generation: `bin2hex(random_bytes(32))`

### Session Security
- `session.cookie_httponly = 1` (prevent JavaScript access)
- `session.cookie_secure = 1` (HTTPS only in production)
- `session.cookie_samesite = 'Strict'` (CSRF protection)
- Session regeneration on login and privilege changes
- Session timeout: 30 minutes for clients, 15 minutes for admin

### Rate Limiting
- Login: Maximum 5 failed attempts per IP per 15 minutes
- Password reset: Maximum 3 requests per email per hour
- Registration: Maximum 5 registrations per IP per hour

### CSRF Protection
- All forms must include CSRF token
- Token generated on session start: `bin2hex(random_bytes(32))`
- Token validated on form submission

## Database Tables Used

- `users` - User accounts (email, password_hash, role, status)
- `password_resets` - Temporary password reset tokens
- `audit_log` - Log all authentication events (login, logout, failed attempts)

## Implementation Phase

These pages will be implemented in **Phase 5: Authentication System - User Registration & Login**.

## Security Reference

See `docs/SECURITY.md` for comprehensive security guidelines and implementation details.
