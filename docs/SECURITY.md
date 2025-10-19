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

## Backup Security

### Encryption
- Encrypt backups containing sensitive data
- Use GPG or AES-256 encryption for database backups
- Store encryption keys separately from backups
- Rotate encryption keys annually

### Retention Policy
- Database backups: Retain for 30 days
- Full site backups: Retain for 8 weeks
- Archive monthly snapshots for 1 year
- Securely delete old backups

### Offsite Storage
- Store recent backups in multiple locations
- Use cloud storage with proper access controls
- Test restore from offsite backups quarterly
- Document backup restoration procedures

### Backup Access Control
- Restrict backup access to authorized personnel only
- Use separate credentials for backup systems
- Audit backup access and restoration attempts
- Implement multi-factor authentication for backup systems

### Backup Verification
- Verify backup integrity after creation
- Test backup restoration procedures regularly
- Validate backup contents include all critical data
- Monitor backup job completion and failures

## Dependency Management

### Composer Security
- Regularly check for security updates: `composer audit`
- Update dependencies monthly: `composer update`
- Review dependency licenses and reputations
- Lock production dependencies to specific versions

### Vulnerability Scanning
- Scan dependencies for known vulnerabilities
- Use security advisories from Packagist
- Monitor CVE databases for PHP-related issues
- Subscribe to security mailing lists

### Third-Party Assets
- Vet all third-party libraries and assets
- Use CDN versions when possible for security updates
- Check integrity of downloaded assets
- Remove unused dependencies

### Update Process
1. Test updates in staging environment first
2. Create backup before updating production
3. Update one dependency at a time
4. Test functionality after each update
5. Roll back if issues detected

### Dependency Checklist
- [ ] Run `composer audit` weekly
- [ ] Update dependencies monthly
- [ ] Review changelogs for security fixes
- [ ] Test updates in staging
- [ ] Document update procedures
- [ ] Monitor for new vulnerabilities

## Admin Panel Security

### Role-Based Access Control (RBAC) Hardening
- Implement granular permissions for admin functions
- Use principle of least privilege
- Create separate admin roles for different functions
- Document all admin permissions and access levels

### Session Security for Admin
- Shorter session timeout: 15 minutes
- Require re-authentication for sensitive operations
- Implement session fixation protection
- Log all admin session activities

### Multi-Factor Authentication
- Require 2FA for all admin accounts
- Use TOTP or hardware security keys
- Provide backup codes for account recovery
- Implement rate limiting for 2FA attempts

### Admin Account Management
- Enforce strong password policies for admins
- Regular password rotation (every 90 days)
- Disable inactive admin accounts
- Audit admin access rights quarterly

### Admin Interface Security
- IP whitelisting for admin access (optional)
- VPN requirement for remote admin access
- Browser fingerprinting for anomaly detection
- Alert on suspicious admin activities

### Admin Security Checklist
- [ ] 2FA enabled for all admin accounts
- [ ] Admin session timeout set to 15 minutes
- [ ] IP restrictions configured if needed
- [ ] Admin permissions reviewed quarterly
- [ ] Admin access logging enabled
- [ ] Password rotation policy enforced
- [ ] Backup admin accounts created and secured

## Incident Response

### Incident Classification
- **Critical**: Data breach, system compromise, ransomware
- **High**: Suspicious activity, multiple failed logins, unusual data access
- **Medium**: Single security event, configuration issue
- **Low**: Policy violation, minor security finding

### Response Team Contacts
- **Primary Contact**: [Name] - [Phone] - [Email]
- **IT Security**: [Name] - [Phone] - [Email]
- **Management**: [Name] - [Phone] - [Email]
- **Legal Counsel**: [Name] - [Phone] - [Email]
- **Hosting Provider**: [Provider] - [Support Contact]

### Incident Response Steps

1. **Detection**
   - Monitor security alerts and logs
   - Review unusual system behavior
   - Investigate user reports of issues
   - Analyze automated security alerts

2. **Containment**
   - Isolate affected systems if needed
   - Reset compromised credentials
   - Block malicious IP addresses
   - Preserve evidence for analysis

3. **Eradication**
   - Remove malware or unauthorized access
   - Patch vulnerabilities that were exploited
   - Update security configurations
   - Verify all systems are clean

4. **Recovery**
   - Restore from clean backups if needed
   - Validate system functionality
   - Monitor for recurring issues
   - Document lessons learned

5. **Reporting**
   - Document incident timeline
   - Report to management and stakeholders
   - Notify affected parties if required
   - File required regulatory reports

### Communication Plan
- Internal notification within 1 hour of detection
- External notification within 24-72 hours based on severity
- Regular updates until incident resolution
- Post-incident summary with improvement plan

### Incident Response Checklist
- [ ] Response team contact list updated
- [ ] Incident severity levels defined
- [ ] Response procedures documented
- [ ] Containment tools available
- [ ] Backup restoration tested
- [ ] Communication templates prepared
- [ ] Post-incident review process established

## Security Testing

### Manual Security Testing
 quarterly:
- Review authentication and authorization logic
- Test input validation and sanitization
- Verify session management security
- Check error handling for information disclosure
- Test file upload security
- Review admin panel security controls

### Automated Security Testing
- Static code analysis using PHP security scanners
- Dependency vulnerability scanning
- Web application firewall testing
- SSL/TLS configuration validation
- HTTP security header validation
- Automated penetration testing

### Security Testing Tools
- **OWASP ZAP**: Web application security scanner
- **Composer Audit**: PHP dependency vulnerability scanner
- **SSL Labs**: SSL/TLS configuration testing
- **SecurityHeaders.com**: HTTP security headers validation
- **PHPStan**: Static code analysis for PHP

### Testing Schedule
- **Daily**: Automated dependency scanning
- **Weekly**: Automated vulnerability scanning
- **Monthly**: Manual security review
- **Quarterly**: Full penetration testing
- **Annually**: Third-party security audit

### Security Testing Checklist
- [ ] Automated scans configured and running
- [ ] Manual testing schedule established
- [ ] Security testing tools available
- [ ] Test results documented and reviewed
- [ ] Vulnerabilities tracked to resolution
- [ ] Security testing included in deployment pipeline
- [ ] Third-party security audit scheduled

## Additional Security Measures

### Monitoring and Alerting
- Real-time security event monitoring
- automated alerts for suspicious activities
- Regular review of security logs
- Integration with SIEM system if available

### Physical Security
- Server access controls in hosting environment
- Secure backup storage locations
- Document security procedures
- Regular security training for staff

### Compliance Considerations
- GDPR compliance for EU customers
- CCPA compliance for California residents
- Payment card security if processing payments
- Industry-specific compliance requirements

### Security Training
- Regular security awareness training
- Phishing simulation exercises
- Secure coding practices for developers
- Incident response training for IT staff
