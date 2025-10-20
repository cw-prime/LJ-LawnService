# Deployment Documentation

## Overview

- **Hosting**: cPanel-based shared hosting
- **Server**: Apache with PHP and MySQL
- **Deployment Strategy**: Manual deployment via Git or FTP, staging environment for testing
- **Backup Strategy**: Automated daily database dumps, weekly full site backups
- **SSL**: Let's Encrypt free certificate via cPanel

## Environment Setup

### Staging Environment

**Purpose:**
- Test changes before production deployment
- Client review and approval
- Training environment for Lawrence

**Setup Steps:**

1. **Create Subdomain in cPanel:**
   - Navigate to Domains → Subdomains
   - Create subdomain: `staging.lawrencejacksonlawnservice.com`
   - Document root: `/home/username/public_html/staging/`
   - Click "Create"

2. **Clone Repository to Staging:**
   - Navigate to staging directory
   - Clone repository: `git clone [repository-url] .`
   - Or upload files via FTP/File Manager

3. **Create Staging Database:**
   - cPanel → MySQL Databases
   - Create database: `username_lj_staging`
   - Create database user: `username_lj_staging_user`
   - Set strong password
   - Grant all privileges to user on staging database

4. **Configure Staging Environment:**
   - Copy configuration template: `cp includes/config-template.php includes/config.php`
   - Edit `includes/config.php`:
     - Set `ENVIRONMENT` to 'staging'
     - Set database credentials (staging database)
     - Set `BASE_URL` to staging subdomain URL
     - Enable error display for debugging: `ini_set('display_errors', 1)`
     - Set SMTP credentials for email testing
     - Configure Tawk.to widget ID (optional for staging)

5. **Import Database Schema:**
   - cPanel → phpMyAdmin
   - Select staging database
   - Import `sql/schema.sql`
   - Optionally import seed data: `sql/seed-data.sql`

6. **Install SSL Certificate:**
   - cPanel → SSL/TLS Status
   - Find staging subdomain
   - Click "Run AutoSSL"
   - Test HTTPS access

7. **Configure .htaccess:**
   - Copy example configuration: `cp public/.htaccess.example public/.htaccess`
   - Edit `public/.htaccess` for staging environment
   - Force HTTPS redirect (after SSL is installed)

8. **Test Staging Environment:**
   - Access staging URL
   - Test all pages load correctly
   - Test database connection
   - Test form submissions
   - Test authentication

### Production Environment

**Setup Steps:**

1. **Domain Configuration:**
   - Point domain to hosting server (DNS A record)
   - Wait for DNS propagation (up to 48 hours)

2. **Document Root:**
   - Production files location: `/home/username/public_html/`

3. **Create Production Database:**
   - cPanel → MySQL Databases
   - Create database: `username_lj_production`
   - Create database user: `username_lj_prod_user`
   - Set strong password (different from staging)
   - Grant SELECT, INSERT, UPDATE, DELETE only

4. **Deploy Code:**
   - Option A: Git deployment
     - Clone repository: `git clone [repository-url] .`
     - Checkout main branch: `git checkout main`
   - Option B: FTP deployment
     - Upload all files except `.git/`, `design/`, `docs/`

5. **Configure Production:**
   - Copy configuration template: `cp includes/config-template.php includes/config.php`
   - Edit `includes/config.php`:
     - Set `ENVIRONMENT` to 'production'
     - Set production database credentials
     - Set `BASE_URL` to production domain
     - Disable error display: `ini_set('display_errors', 0)`
     - Enable error logging: `ini_set('log_errors', 1)`
     - Set log file path: `/home/username/logs/php_errors.log`
     - Set SMTP credentials for production email sending
     - Configure Tawk.to widget ID for live chat
     - Set `ADMIN_EMAIL` for contact form notifications

6. **Import Database Schema:**
   - cPanel → phpMyAdmin
   - Select production database
   - Import `sql/schema.sql`
   - Do NOT import seed data

7. **Install SSL Certificate:**
   - cPanel → SSL/TLS Status
   - Find production domain
   - Click "Run AutoSSL"
   - Copy example configuration: `cp public/.htaccess.example public/.htaccess`
   - Edit `public/.htaccess` for production environment
   - Force HTTPS redirect in `.htaccess`

8. **Set File Permissions:**
   - Directories: `chmod 755`
   - PHP files: `chmod 644`
   - Config file: `chmod 600`

9. **Create Admin Account:**
   - Register first admin account manually or via SQL
   - Force password change on first login

## Automated Backup Configuration

### Daily Database Backups

1. **Create Backup Script:**
   - Location: `/home/username/scripts/backup-database.sh`
   - Make executable: `chmod +x /home/username/scripts/backup-database.sh`
   - Test script

**backup-database.sh script contents:**
```bash
#!/bin/bash

# Database Backup Script for LJ Lawn Service
# Store this script outside web root for security

# Configuration
DB_NAME="username_lj_production"
DB_USER="username_lj_prod_user"
DB_PASS="your_database_password"
DB_HOST="localhost"
BACKUP_DIR="/home/username/backups/database"
DATE=$(date +"%Y%m%d_%H%M%S")
BACKUP_FILE="$BACKUP_DIR/lj_lawn_service_$DATE.sql"
RETENTION_DAYS=30

# Create backup directory if it doesn't exist
mkdir -p "$BACKUP_DIR"

# Create database backup
mysqldump --single-transaction --routines --triggers \
    -h "$DB_HOST" -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" > "$BACKUP_FILE"

# Compress backup
gzip "$BACKUP_FILE"

# Remove backups older than retention period
find "$BACKUP_DIR" -name "*.sql.gz" -mtime +$RETENTION_DAYS -delete

# Log backup result
if [ $? -eq 0 ]; then
    echo "$(date): Database backup successful: ${BACKUP_FILE}.gz" >> /home/username/logs/backup.log
else
    echo "$(date): Database backup failed" >> /home/username/logs/backup.log
fi
```

2. **Set Up Cron Job:**
   - cPanel → Cron Jobs
   - Add new cron job:
     - Minute: 0
     - Hour: 2 (2 AM daily)
     - Day: *
     - Month: *
     - Weekday: *
     - Command: `/home/username/scripts/backup-database.sh`

### Weekly Full Site Backups

1. **Create Full Backup Script:**
   - Location: `/home/username/scripts/backup-full-site.sh`
   - Make executable: `chmod +x /home/username/scripts/backup-full-site.sh`

**backup-full-site.sh script contents:**
```bash
#!/bin/bash

# Full Site Backup Script for LJ Lawn Service
# Store this script outside web root for security

# Configuration
SITE_DIR="/home/username/public_html"
BACKUP_DIR="/home/username/backups/full"
DATE=$(date +"%Y%m%d_%H%M%S")
BACKUP_FILE="$BACKUP_DIR/lj_lawn_service_full_$DATE.tar.gz"
RETENTION_WEEKS=8
EXCLUDE_DIRS="--exclude='backups' --exclude='logs' --exclude='design' --exclude='docs' --exclude='.git'"

# Create backup directory if it doesn't exist
mkdir -p "$BACKUP_DIR"

# Create full site backup
tar -czf "$BACKUP_FILE" -C "$(dirname "$SITE_DIR")" "$(basename "$SITE_DIR")" $EXCLUDE_DIRS

# Remove backups older than retention period
find "$BACKUP_DIR" -name "*.tar.gz" -mtime +$((RETENTION_WEEKS * 7)) -delete

# Log backup result
if [ $? -eq 0 ]; then
    echo "$(date): Full site backup successful: $BACKUP_FILE" >> /home/username/logs/backup.log
else
    echo "$(date): Full site backup failed" >> /home/username/logs/backup.log
fi

# Optional: Send backup to offsite storage
# scp "$BACKUP_FILE" user@backup-server:/backups/lj_lawn_service/
```

2. **Set Up Weekly Cron Job:**
   - cPanel → Cron Jobs
   - Add new cron job:
     - Minute: 0
     - Hour: 3 (3 AM)
     - Day: *
     - Month: *
     - Weekday: 0 (Sunday)
     - Command: `/home/username/scripts/backup-full-site.sh`

### Important Security Notes

- Store backup scripts outside the web root directory
- Set appropriate permissions: `chmod 700 /home/username/scripts/`
- Ensure backup directory is not web-accessible
- Use strong, unique database passwords
- Consider encrypting backups for sensitive data
- Test backup restoration regularly
- Monitor backup logs for failures

## Deployment Workflow

### Development → Staging → Production

1. **Development:**
   - Work on `dev` or `feature/*` branch
   - Commit changes with descriptive messages
   - Test locally

2. **Deploy to Staging:**
   - Merge to `staging` branch
   - Pull latest changes: `git pull origin staging`
   - Run database migrations if needed
   - Test thoroughly on staging
   - Get client approval

3. **Deploy to Production:**
   - Merge `staging` to `main` branch
   - Create backup before deployment
   - Pull latest changes: `git pull origin main`
   - Run database migrations if needed
   - Test production site
   - Monitor error logs for issues

### Rollback Procedure
If deployment causes issues:
1. Revert to previous Git commit: `git reset --hard [previous-commit-hash]`
2. Restore database from backup (if schema changed)
3. Clear cache
4. Test site functionality
5. Investigate issue in staging before re-deploying

## .htaccess Configuration

**Production .htaccess:**
```apache
# Force HTTPS
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Security headers
<IfModule mod_headers.c>
    Header set X-Frame-Options "DENY"
    Header set X-Content-Type-Options "nosniff"
    Header set X-XSS-Protection "1; mode=block"
    Header set Referrer-Policy "strict-origin-when-cross-origin"
    # Add HSTS after SSL is confirmed working
    # Header set Strict-Transport-Security "max-age=31536000; includeSubDomains"
</IfModule>

# Prevent directory listing
Options -Indexes

# Protect sensitive files
<FilesMatch "^(config\.php|.*\.log|.*\.sql)$">
    Order allow,deny
    Deny from all
</FilesMatch>

# PHP security settings
<IfModule mod_php7.c>
    php_flag display_errors Off
    php_flag log_errors On
    php_value error_log /home/username/logs/php_errors.log
</IfModule>

# Enable gzip compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript application/json
</IfModule>

# Browser caching
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/gif "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresByType application/pdf "access plus 1 month"
</IfModule>
```

## Monitoring and Maintenance

### Daily Checks
- Verify backups completed
- Review error logs for issues
- Check uptime monitoring alerts

### Weekly Checks
- Review security logs
- Check disk space usage
- Verify SSL certificate is valid

### Monthly Checks
- Update PHP/MySQL if security patches available
- Review and archive old logs
- Test backup restoration
- Review performance metrics

### Quarterly Checks
- Full security audit
- Update dependencies
- Optimize database
- Test disaster recovery procedure

## Email Configuration

### SMTP Configuration

1. **Set Up Email Account:**
   - Create dedicated email account: `noreply@yourdomain.com`
   - Use business email account for sending notifications
   - Ensure email account is configured to allow SMTP relay

2. **Configure SMTP Settings in config.php:**
   ```php
   // SMTP Configuration
   define('SMTP_HOST', 'mail.yourdomain.com');
   define('SMTP_PORT', 587); // Use 587 for TLS, 465 for SSL
   define('SMTP_USER', 'noreply@yourdomain.com');
   define('SMTP_PASS', 'your_email_password');
   define('SMTP_FROM_EMAIL', 'noreply@yourdomain.com');
   define('SMTP_FROM_NAME', 'Lawrence Jackson Lawn Service');
   define('ADMIN_EMAIL', 'lawrence@yourdomain.com');
   ```

3. **Install PHPMailer:**
   - Run: `composer install` (in project root)
   - This installs PHPMailer to vendor/ directory
   - The email system will automatically detect and use PHPMailer

### Email Deliverability Configuration

1. **SPF Record Setup:**
   - Navigate to cPanel → Zone Editor
   - Add SPF TXT record for your domain:
     ```
     v=spf1 include:yourdomain.com ~all
     ```
   - Wait for DNS propagation (up to 24 hours)

2. **DKIM Configuration:**
   - cPanel → Email Deliverability
   - Find your domain
   - Click "Manage" for DKIM
   - Enable DKIM signing
   - Follow instructions to add DNS record if needed

3. **DMARC Policy Setup:**
   - cPanel → Zone Editor
   - Add DMARC TXT record for your domain:
     ```
     _dmarc.yourdomain.com TXT "v=DMARC1; p=quarantine; rua=mailto:dmarc@yourdomain.com"
     ```
   - This tells receiving servers how to handle unauthenticated emails

### Email Testing

1. **Test Email Configuration:**
   - Create test script: `test-email.php` (outside web root)
   - Run script to verify SMTP settings work
   - Delete test script after testing

2. **Test Contact Form:**
   - Submit contact form with valid data
   - Verify admin receives notification email
   - Verify customer receives auto-reply email

3. **Test Appointment Confirmation:**
   - Create test appointment booking
   - Verify confirmation email is sent to customer
   - Check email content and links

### Tawk.to Live Chat Configuration

1. **Sign Up for Tawk.to:**
   - Visit https://www.tawk.to
   - Create account with business email
   - Set up widget

2. **Get Widget ID:**
   - Navigate to Administration → Property Settings
   - Find your widget ID (format: "your_widget_id/default")

3. **Configure in config.php:**
   ```php
   // Tawk.to Live Chat
   define('TAWK_TO_WIDGET_ID', 'your_widget_id/default');
   ```

4. **Test Live Chat:**
   - Verify widget appears on all pages
   - Test chat functionality
   - Check visitor identification for logged-in users

### Email Security Checklist

- [ ] SMTP account uses strong password
- [ ] Email credentials stored securely in config.php (chmod 600)
- [ ] SPF record configured correctly
- [ ] DKIM signing enabled and working
- [ ] DMARC policy set (even if p=none initially)
- [ ] PHPMailer installed via Composer
- [ ] Email templates render correctly in major clients
- [ ] Contact form sends both admin and customer emails
- [ ] Password reset emails work with valid tokens
- [ ] Tawk.to widget configured and functional
- [ ] Email sending logged to audit_log
- [ ] Error logging configured for email failures

### Troubleshooting Email Issues

1. **Emails Not Sending:**
   - Check SMTP credentials in config.php
   - Verify email account allows SMTP relay
   - Check cPanel email delivery logs
   - Review PHP error logs for PHPMailer errors
   - Test SMTP connection with online tool

2. **Emails Going to Spam:**
   - Verify SPF record is correct
   - Check DKIM signature is valid
   - Review email content for spam trigger words
   - Ensure unsubscribe link is present (future feature)
   - Check sender reputation with online tools

3. **Tawk.to Not Working:**
   - Verify widget ID is correct in config.php
   - Check for JavaScript errors in browser console
   - Ensure Tawk.to domain is allowed in CSP headers
   - Test widget in incognito/private browser mode

See `docs/EMAIL_SYSTEM.md` for complete email system documentation.
