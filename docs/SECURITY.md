# Security Documentation

## Security Overview

- **Philosophy**: Defense in depth, assume breach, least privilege
- **Compliance**: OWASP Top 10 mitigation, WCAG 2.2 AA accessibility
- **Threat Model**: Public-facing website with authenticated user portals

## Authentication Security

### Password Management
- **Hashing**: bcrypt via PHP `password_hash()` with PASSWORD_BCRYPT
- **Cost Factor**: 12 (aim for ~250ms hash time)
- **Requirements**: Minimum 8 characters, recommend 12+ with mixed case, numbers, symbols
- **Reset**: Time-limited tokens (1 hour expiration), single-use, cryptographically secure

### Session Management
- **Storage**: PHP sessions with secure configuration
- **Settings**:
  - `session.cookie_httponly = 1`
  - `session.cookie_secure = 1` (HTTPS only)
  - `session.cookie_samesite = 'Strict'`
  - `session.use_strict_mode = 1`
  - `session.use_only_cookies = 1`
- **Timeout**: 30 minutes for clients, 15 minutes for admin
- **Regeneration**: Regenerate session ID on login, privilege escalation, and periodically

### Rate Limiting
- **Login Attempts**: Maximum 5 failed attempts per IP per 15 minutes
- **Password Reset**: Maximum 3 requests per email per hour
- **Contact Form**: Maximum 5 submissions per IP per hour
- **Implementation**: Track attempts in database or session, exponential backoff

### Authorization
- **RBAC**: 'client' and 'admin' roles
- **Verification**: Check authorization on every protected page
- **Isolation**: Clients can only access their own data
- **Admin Access**: Separate admin login, additional authentication checks, audit logging

## Input Validation and Sanitization

### General Principles
- Validate all input (never trust user input)
- Whitelist validation (define what's allowed, reject everything else)
- Sanitize output (escape data before displaying)
- Validate on both client-side (UX) and server-side (security)

### SQL Injection Prevention
- **ALWAYS** use prepared statements with parameterized queries
- Never concatenate user input into SQL queries
- Use PDO or MySQLi with prepared statements
- Example: `$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?"); $stmt->execute([$email]);`

### XSS Prevention
- Escape all output: `htmlspecialchars($data, ENT_QUOTES, 'UTF-8')`
- Content Security Policy (CSP) header
- Avoid `innerHTML` in JavaScript
- Sanitize rich text input if allowing HTML

### CSRF Prevention
- Generate CSRF token on session start: `bin2hex(random_bytes(32))`
- Include token in all forms: `<input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">`
- Validate token on form submission
- Regenerate token after use
- Set SameSite cookie attribute to 'Strict' or 'Lax'

### File Upload Security
- Validate file type: Check MIME type and extension (whitelist)
- Validate file size: Maximum 5MB
- Rename uploaded files: Use unique, non-guessable names
- Store uploads outside web root
- Serve files through PHP script with authorization check

## HTTP Security Headers

Set in `.htaccess` or PHP:
- `X-Frame-Options: DENY` (prevent clickjacking)
- `X-Content-Type-Options: nosniff`
- `X-XSS-Protection: 1; mode=block`
- `Referrer-Policy: strict-origin-when-cross-origin`
- `Content-Security-Policy`: Restrict script sources
- `Strict-Transport-Security: max-age=31536000; includeSubDomains` (after SSL working)

## Credential Management

### Configuration File Security
- Store credentials in `includes/config.php` (outside web root if possible)
- Never commit `config.php` to Git
- Provide `includes/config-template.php` with placeholder values
- File permissions: `chmod 600 includes/config.php`

### Database Credentials
- Create dedicated database user (not root)
- Grant minimum permissions: SELECT, INSERT, UPDATE, DELETE only
- Use strong password: 20+ characters, random
- Rotate credentials periodically

### SSL/TLS Configuration
- Use Let's Encrypt free SSL certificate via cPanel
- Force HTTPS redirect
- HSTS header after SSL confirmed working
- Test SSL configuration with SSL Labs

## Error Handling and Logging

### Production Error Handling
- Disable error display: `ini_set('display_errors', 0)`
- Enable error logging: `ini_set('log_errors', 1)`
- Log file location: Outside web root
- Generic error messages to users

### Security Logging
- Log security events to `audit_log` table
- Include: timestamp, user ID, IP address, user agent, action details
- Review logs regularly for suspicious activity
- Retain logs for at least 90 days

## Security Checklist

Pre-launch security review:
- [ ] All forms use CSRF tokens
- [ ] All database queries use prepared statements
- [ ] All output is escaped
- [ ] Password hashing uses bcrypt
- [ ] Session settings are secure
- [ ] Rate limiting is implemented
- [ ] File upload validation is in place
- [ ] HTTP security headers are set
- [ ] SSL certificate is installed and HTTPS forced
- [ ] Error display is disabled in production
- [ ] Security logging is enabled
- [ ] Database user has minimum permissions
- [ ] `config.php` is not in Git and has restricted permissions
