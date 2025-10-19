# Authentication System Documentation

## Overview

The Lawrence Jackson Lawn Service website includes a comprehensive authentication system implemented in Phase 5. This system provides secure user registration, login, logout, and password reset functionality with multiple security measures.

## Authentication Method

- **Type**: Email and password-based authentication
- **Session Management**: Server-side sessions with secure configuration
- **Password Hashing**: bcrypt with cost factor 12
- **Role-Based Access Control**: Client and admin roles
- **Security Features**: CSRF protection, rate limiting, audit logging

## Security Features

### 1. Password Security
- **Hashing Algorithm**: bcrypt (PASSWORD_BCRYPT)
- **Cost Factor**: 12 (targets ~250ms hash time)
- **Password Requirements**: Minimum 8 characters
- **Password Strength Indicator**: Real-time visual feedback
- **Password Reset**: Secure tokens with 1-hour expiration

### 2. Session Security
- **Session Timeout**: 30 minutes for clients, 15 minutes for admin
- **Session Cookies**: httpOnly, secure (HTTPS), SameSite=Strict
- **Session ID Regeneration**: On login and privilege changes
- **Session Fingerprinting**: Optional feature for hijacking detection
- **Secure Session Configuration**: Strict mode, use-only-cookies

### 3. CSRF Protection
- **Token Generation**: 64-character hex token using random_bytes(32)
- **Token Storage**: Session-based (server-side)
- **Token Validation**: On all form submissions
- **Token Lifecycle**: Single-use per session

### 4. Rate Limiting
- **Login Attempts**: 5 attempts per email per 15 minutes
- **Registration Attempts**: 5 attempts per IP per hour
- **Password Reset Requests**: 3 requests per email per hour
- **Rate Limit Storage**: Database table with cleanup

### 5. Audit Logging
- **Events Logged**: login, logout, login_failed, registration, password_reset_requested, password_changed
- **Data Stored**: user_id, IP address, user agent, timestamp, details (JSON)
- **Retention**: 90 days minimum (compliance requirement)

## Authentication Flows

### Registration Flow

1. User visits `/auth/register.php`
2. User fills out registration form (first name, last name, email, phone, password, confirm password)
3. User submits form
4. Server validates input (required fields, email format, phone format, password length)
5. Server checks email uniqueness in database
6. Server checks registration rate limit (5 per IP per hour)
7. Server hashes password with `hash_password()` (bcrypt cost 12)
8. Server inserts new user into `users` table with role='client', status='active', email_verified=FALSE
9. Server logs registration event to audit_log
10. Server either:
    - Auto-logs in user with `login_user()` and redirects to client dashboard, OR
    - Redirects to login page with success message
11. Optional: Send welcome email (Phase 9)
12. Optional: Send email verification link (future enhancement)

### Login Flow

1. User visits `/auth/login.php`
2. User enters email and password
3. User submits form
4. Server validates CSRF token
5. Server validates input (email format, password required)
6. Server checks login rate limit (5 attempts per email per 15 minutes)
7. Server queries database for user by email and status='active'
8. Server verifies password with `verify_password()`
9. If password correct:
    - Server calls `login_user($user)` which:
      - Calls `set_session_user()` to store user data in session
      - Regenerates session ID with `regenerate_session_id()`
      - Creates session fingerprint
      - Updates last_login timestamp in database
      - Logs login event to audit_log
    - Server resets rate limit with `reset_rate_limit()`
    - Server redirects to dashboard (admin or client based on role)
10. If password incorrect:
    - Server records failed attempt with `record_rate_limit_attempt()`
    - Server logs failed login to audit_log
    - Server displays generic error: "Invalid email or password"
11. If rate limit exceeded:
    - Server displays: "Too many login attempts. Try again in X minutes."
    - Server does not process login attempt

### Logout Flow

1. User clicks "Logout" link/button
2. Browser navigates to `/auth/logout.php`
3. Server calls `logout_user()` which:
    - Logs logout event to audit_log if user was logged in
    - Calls `destroy_session()` to:
      - Unset all session variables
      - Delete session cookie from browser
      - Destroy session on server
    - Redirects to homepage
4. User is logged out and redirected

### Forgot Password Flow

1. User visits `/auth/forgot-password.php`
2. User enters email address
3. User submits form
4. Server validates CSRF token
5. Server validates email format
6. Server checks password reset rate limit (3 requests per email per hour)
7. Server queries database for user by email
8. If user exists:
    - Server generates secure token with `generate_random_token(32)` (64-char hex)
    - Server calculates expiration: 1 hour from now
    - Server inserts token into `password_resets` table with user_id, token, expires_at, used=FALSE
    - Server sends email with reset link (Phase 9 implementation)
    - For Phase 5: Log email content to error_log for testing
9. Server records rate limit attempt
10. Server logs password reset request to audit_log
11. Server displays success message: "If an account exists with that email, you will receive a password reset link shortly."
12. Note: Same message shown whether email exists or not (prevents email enumeration)

### Password Reset Flow

1. User clicks reset link from email: `/auth/reset-password.php?token=abc123...`
2. Server validates token on page load:
    - Queries `password_resets` table joined with `users` table
    - Checks token exists, is not used, and has not expired
3. If token valid:
    - Server stores token and user_id in session for form submission
    - Server displays password reset form
4. If token invalid/expired/used:
    - Server displays error message
    - Server provides link to request new reset link
5. User enters new password and confirmation
6. User submits form
7. Server validates CSRF token
8. Server validates password (required, length 8-100, matches confirmation)
9. Server re-validates token from session (ensure still valid)
10. Server hashes new password with `hash_password()`
11. Server updates user password in database
12. Server marks token as used in `password_resets` table
13. Server logs password change event to audit_log
14. Server clears reset token from session
15. Server sets flash message: "Password reset successful!"
16. Server redirects to login page
17. User can now login with new password

### Email Verification Flow (Optional)

1. User receives verification email after registration
2. User clicks verification link: `/auth/verify-email.php?token=abc123...&user_id=123`
3. Server validates token and user_id
4. Server marks email as verified in database
5. Server logs email verification event
6. Server displays success message
7. User can now login with verified email

## Session Management

### Session Lifecycle

1. **Session Start:**
   - Called with `init_session()` on every page
   - Configures secure settings (httpOnly, secure, SameSite=Strict)
   - Creates session if doesn't exist
   - Initializes session variables (created_at, last_activity, IP, user_agent)

2. **Session Active:**
   - `last_activity` timestamp updated on each page load with `update_session_activity()`
   - Session timeout checked with `check_session_timeout()` on each request
   - If timeout exceeded, session is destroyed and user redirected to login

3. **Session End:**
   - User clicks logout: `destroy_session()` called
   - Session timeout: `destroy_session()` called automatically
   - Browser closed: Session cookie deleted (session.cookie_lifetime = 0)

### Session Data Stored

**After Login:**
- `user_id`: User's database ID
- `email`: User's email address
- `role`: User's role ('client' or 'admin')
- `first_name`: User's first name
- `last_name`: User's last name
- `logged_in`: Boolean flag (true)
- `last_activity`: Timestamp of last request
- `fingerprint`: Hash of user agent + IP for hijacking detection
- `csrf_token`: CSRF token for form protection

### Session Security

- Session ID regenerated on login
- Session fingerprint validated on each request (optional)
- Session timeout enforced (30 min client, 15 min admin)
- Session cookie is httpOnly (no JavaScript access)
- Session cookie is secure (HTTPS only in production)
- Session cookie is SameSite=Strict (CSRF protection)

## Rate Limiting

### Login Rate Limiting

**Limits:**
- 5 failed attempts per email per 15 minutes
- Tracked in `rate_limits` table with identifier `login_{email}`

**Implementation:**
- Before processing login, call `check_rate_limit('login_' . $email, 5, 900)`
- If exceeded, display error and don't process login
- On failed login, call `record_rate_limit_attempt('login_' . $email)`
- On successful login, call `reset_rate_limit('login_' . $email)`

**User Experience:**
- Display remaining time: "Too many attempts. Try again in 12 minutes."
- Use `get_rate_limit_info()` to get exact time remaining
- Suggest password reset if user forgot password

### Registration Rate Limiting

**Limits:**
- 5 registrations per IP per hour
- Tracked with identifier `register_{ip_address}`

**Implementation:**
- Before processing registration, call `check_rate_limit('register_' . get_client_ip(), 5, 3600)`
- Prevents mass account creation from single IP
- On successful registration, call `reset_rate_limit()`

### Password Reset Rate Limiting

**Limits:**
- 3 password reset requests per email per hour
- Tracked with identifier `password_reset_{email}`

**Implementation:**
- Before sending reset email, call `check_rate_limit('password_reset_' . $email, 3, 3600)`
- Prevents email flooding and abuse
- Record attempt regardless of whether email exists (prevents enumeration)

## Audit Logging

### Events Logged

**Authentication Events:**
- `login`: Successful login with user_id, email, role
- `logout`: User logout with user_id
- `login_failed`: Failed login attempt with email (not password)
- `registration`: New user registration with user_id, email
- `password_reset_requested`: Password reset request with email
- `password_changed`: Password change with user_id, method (reset_token or profile_update)
- `access_denied`: Unauthorized access attempt with reason, URL

**Data Stored:**
- `event_type`: Action name
- `user_id`: User who performed action (NULL for unauthenticated events)
- `ip_address`: Client IP address from `get_client_ip()`
- `user_agent`: Browser user agent string
- `details`: JSON-encoded additional context
- `created_at`: Timestamp

### Usage

Call `log_auth_event($action, $details)` from auth.php to log authentication events.

### Review and Monitoring

- Review audit_log table for security monitoring
- Detect suspicious patterns (multiple failed logins, unusual access times)
- Retain logs for 90 days minimum (compliance requirement)

## Password Security

### Password Hashing

**Algorithm:**
- bcrypt via `password_hash($password, PASSWORD_BCRYPT, ['cost' => 12])`
- Cost factor 12 from SECURITY.md (aim for ~250ms)
- Automatically includes salt (no separate salt needed)

**Verification:**
- Use `password_verify($password, $hash)` for constant-time comparison
- Never compare hashes directly (timing attack risk)

**Rehashing:**
- Check if hash needs update with `password_needs_rehash($hash, PASSWORD_BCRYPT, ['cost' => 12])`
- If algorithm or cost changes, rehash on next successful login
- Update database with new hash

### Password Requirements

**Minimum Requirements:**
- 8 characters minimum (enforced server-side)
- Recommend 12+ characters with mixed case, numbers, symbols

**Validation:**
- Length check with `validate_length($password, 8, 100)`
- No maximum length (bcrypt handles long passwords)
- No complexity requirements enforced (length is more important)
- Password strength indicator guides users (JavaScript)

### Password Reset Tokens

**Token Generation:**
- 64-character hex string from `generate_random_token(32)` (32 bytes = 64 hex chars)
- Cryptographically secure using `random_bytes()`
- Unpredictable and unguessable

**Token Storage:**
- Stored in `password_resets` table
- Associated with user_id
- Includes expiration timestamp (1 hour from creation)
- Includes used flag (single-use tokens)

**Token Validation:**
- Check token exists in database
- Check token has not expired (`expires_at > NOW()`)
- Check token has not been used (`used = FALSE`)
- All three conditions must be true

**Token Expiration:**
- 1 hour from creation
- Calculated with `date('Y-m-d H:i:s', strtotime('+1 hour'))`
- Expired tokens are invalid
- Old tokens cleaned up periodically (cron job in future)

**Token Usage:**
- Token is marked as used after successful password reset
- Prevents token reuse (even within expiration window)
- User must request new token for another reset

## Error Handling

### User-Facing Errors

**Generic Errors (Security):**
- Login: "Invalid email or password" (don't reveal which is wrong)
- Forgot password: "If an account exists..." (don't confirm email exists)
- Rate limit: "Too many attempts. Try again in X minutes."

**Specific Errors (Usability):**
- Registration: "Email already registered" (acceptable to reveal)
- Validation: "Email format is invalid", "Password must be at least 8 characters"
- Token: "Invalid or expired reset link"

**Error Display:**
- Use flash messages for page-level errors
- Use inline errors for field-specific validation
- Style with `.alert-error` or `.form-error` classes
- Clear, actionable error messages

### Server-Side Errors

**Database Errors:**
- Log to error_log with context (query, parameters sanitized)
- Display generic message to user: "An error occurred. Please try again."
- Never expose SQL errors or stack traces

**Email Errors (Phase 9):**
- Log email sending failures
- Display generic success message (don't reveal email failure)
- Retry email sending in background (future enhancement)

## Integration with Existing System

### Database Tables Used

**users table:**
- Stores user accounts with email, password_hash, role, status
- Queried for login, registration, password reset
- Updated with last_login timestamp on login
- Updated with new password_hash on reset

**password_resets table:**
- Stores temporary reset tokens
- Queried to validate reset tokens
- Updated to mark tokens as used
- Cleaned up periodically (future cron job)

**audit_log table:**
- Stores all authentication events
- Inserted on login, logout, registration, password reset, access denied
- Queried for security monitoring and reporting

**rate_limits table:**
- Stores rate limiting attempts
- Queried to check if limit exceeded
- Updated to record attempts
- Deleted to reset limits
- Cleaned up automatically (old entries deleted)

### Utility Functions Used

**From includes/auth.php:**
- `is_logged_in()`, `require_login()`, `require_guest()`
- `login_user()`, `logout_user()`
- `verify_password()`, `hash_password()`
- `log_auth_event()`, `log_access_denied()`
- `get_redirect_after_login()`, `set_redirect_after_login()`

**From includes/security.php:**
- `get_csrf_token()`, `verify_csrf_token()`, `require_csrf_token()`
- `validate_email()`, `validate_phone()`, `validate_required()`, `validate_length()`
- `sanitize_email()`, `sanitize_string()`, `sanitize_phone()`
- `check_rate_limit()`, `record_rate_limit_attempt()`, `reset_rate_limit()`
- `generate_random_token()`, `get_client_ip()`

**From includes/session.php:**
- `init_session()`, `check_session_timeout()`, `update_session_activity()`
- `set_session_user()`, `destroy_session()`, `regenerate_session_id()`
- `set_flash_message()`, `get_flash_messages()`

**From includes/db.php:**
- `fetch_one()`, `fetch_all()`, `execute_insert()`, `execute_update()`

### Frontend Integration

**CSS Components:**
- Use `.btn-primary` for submit buttons from `assets/css/components.css`
- Use `.form-group`, `.form-label`, `.form-input` for form styling
- Use `.alert-success`, `.alert-error` for messages
- Use auth-specific styles from `assets/css/auth.css`

**JavaScript Enhancement:**
- Form validation from `assets/js/form-validation.js`
- Password strength indicator from `assets/js/password-strength.js`
- Flash message auto-dismiss from `assets/js/main.js`

**Shared Partials:**
- Header from `includes/partials/header.php` (with login/logout links)
- Footer from `includes/partials/footer.php`
- Meta tags from `includes/partials/meta-tags.php`
- Flash messages from `includes/partials/flash-messages.php`

## Testing Checklist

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

### Session Testing
- [ ] Session timeout after 30 minutes (client)
- [ ] Session timeout after 15 minutes (admin)
- [ ] Session persists across page loads
- [ ] Session is destroyed on logout
- [ ] Session cookie is httpOnly
- [ ] Session cookie is secure (HTTPS)
- [ ] Session cookie is SameSite=Strict

### Security Testing
- [ ] CSRF tokens prevent cross-site requests
- [ ] Rate limiting prevents brute force
- [ ] SQL injection attempts fail (prepared statements)
- [ ] XSS attempts are escaped (sanitize_string)
- [ ] Session hijacking is detected (fingerprint)
- [ ] Audit log captures all events
- [ ] Passwords are never logged or displayed
- [ ] Generic error messages don't leak information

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

### Account Recovery
- Security questions (less secure, not recommended)
- SMS verification for password reset
- Admin-assisted account recovery

## Security Best Practices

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

Refer to `docs/SECURITY.md` for comprehensive security guidelines and `includes/README.md` for function reference.
