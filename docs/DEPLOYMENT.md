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
   - Ensure `.htaccess` exists in staging root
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

6. **Import Database Schema:**
   - cPanel → phpMyAdmin
   - Select production database
   - Import `sql/schema.sql`
   - Do NOT import seed data

7. **Install SSL Certificate:**
   - cPanel → SSL/TLS Status
   - Find production domain
   - Click "Run AutoSSL"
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

2. **Set Up Weekly Cron Job:**
   - cPanel → Cron Jobs
   - Add new cron job:
     - Minute: 0
     - Hour: 3 (3 AM)
     - Day: *
     - Month: *
     - Weekday: 0 (Sunday)
     - Command: `/home/username/scripts/backup-full-site.sh`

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
