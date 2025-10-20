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
# Support for reverse proxies/CDNs (e.g., Cloudflare)
RewriteCond %{HTTP:X-Forwarded-Proto} !https [OR]
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Security headers
<IfModule mod_headers.c>
    Header set X-Frame-Options "DENY"
    Header set X-Content-Type-Options "nosniff"
    Header set X-XSS-Protection "1; mode=block"
    Header set Referrer-Policy "strict-origin-when-cross-origin"
    # Start with shorter max-age for testing: max-age=86400 (1 day)
    # After confirming no issues, increase to max-age=31536000 (1 year)
    Header always set Strict-Transport-Security "max-age=86400"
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

### HTTPS Configuration with Reverse Proxy/CDN Support

When deploying behind a reverse proxy or CDN (e.g., Cloudflare, Nginx, Apache reverse proxy), the standard HTTPS redirect may cause redirect loops. The updated configuration includes support for the `X-Forwarded-Proto` header to properly detect HTTPS termination at the proxy.

**Key Changes:**
1. Added `RewriteCond %{HTTP:X-Forwarded-Proto} !https [OR]` to check for forwarded protocol
2. Initial HSTS max-age set to 86400 (1 day) for testing
3. After confirming HTTPS stability, increase to 31536000 (1 year)

**Testing Steps:**
1. Verify SSL certificate is installed and working
2. Test HTTP to HTTPS redirects work correctly
3. Check for redirect loops when behind proxy/CDN
4. Verify HSTS header is present in browser DevTools
5. Run SSL Labs test for A+ rating

**Proxy-Specific Considerations:**
- Cloudflare: Automatically sets X-Forwarded-Proto header
- Nginx: Add `proxy_set_header X-Forwarded-Proto $scheme;` to proxy config
- Apache: Add `RequestHeader set X-Forwarded-Proto "https"` to SSL config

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

## Phase 11: Launch Preparation

### SSL Certificate and HTTPS Configuration

**SSL Installation (Production):**

1. Log into cPanel for production hosting account
2. Navigate to Security → SSL/TLS Status
3. Locate production domain in list
4. Click "Run AutoSSL" to install Let's Encrypt certificate
5. Wait for installation (1-2 minutes)
6. Verify status shows "AutoSSL certificate installed"
7. Test HTTPS access: `https://yourdomain.com`
8. Verify SSL certificate details: Issuer (Let's Encrypt), Valid until (90 days from now)
9. Certificate auto-renews every 60 days automatically

**HTTPS Redirect Activation:**

1. Verify SSL certificate is installed and working
2. Edit `public/.htaccess` file
3. Uncomment HTTPS redirect rules after RewriteEngine On:
   ```apache
   # Force HTTPS
   RewriteCond %{HTTPS} off
   RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
   ```
4. Save file
5. Test redirect: Visit `http://yourdomain.com` and verify redirects to HTTPS
6. Test all pages redirect correctly
7. Check for mixed content warnings in browser console
8. Fix any insecure asset URLs (should use HTTPS or relative paths)

**HSTS Header Activation:**

1. Wait 24-48 hours after HTTPS redirect to ensure stability
2. Edit `public/.htaccess` file
3. Uncomment HSTS header in mod_headers section:
   ```apache
   Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"
   ```
4. Start with shorter max-age for testing: `max-age=86400` (1 day)
5. After confirming no issues, increase to `max-age=31536000` (1 year)
6. Save file
7. Verify HSTS header in browser DevTools → Network → Response Headers
8. Test with SSL Labs: https://www.ssllabs.com/ssltest/ (target: A+ rating)

**Update Configuration:**

1. Edit `includes/config.php`
2. Update BASE_URL to use HTTPS: `define('BASE_URL', 'https://yourdomain.com');`
3. Verify ENVIRONMENT set to 'production'
4. Save file with chmod 600 permissions

### Google Analytics 4 Setup

**Create GA4 Property:**

1. Visit https://analytics.google.com
2. Sign in with Google account (use business email)
3. Admin → Create Property
4. Property name: "Lawrence Jackson Lawn Service"
5. Timezone: America/Chicago, Currency: USD
6. Business information: Industry "Home & Garden", Size "Small"
7. Create Data Stream → Web
8. Website URL: `https://yourdomain.com`
9. Stream name: "LJ Lawn Service Website"
10. Copy Measurement ID (format: G-XXXXXXXXXX)

**Integrate Tracking Code:**

1. Update `includes/config.php`:
   ```php
   define('GOOGLE_ANALYTICS_ID', 'G-XXXXXXXXXX');
   ```
2. Tracking code automatically loaded by `includes/partials/meta-tags.php` (modified in Phase 11)
3. Verify tracking code only loads in production environment
4. Test in staging first, then deploy to production

**Verify Tracking:**

1. Visit production website
2. Open Google Analytics → Reports → Realtime
3. Verify your visit appears within 30 seconds
4. Test on multiple pages
5. Check pageview events are tracked
6. Monitor for 24 hours to ensure consistent tracking

**Configure Events and Conversions:**

1. In GA4, navigate to Configure → Events
2. Mark 'appointment_booked' as conversion
3. Mark 'contact_form_submit' as conversion
4. Set up custom events for phone clicks, email clicks (optional)
5. Configure audience segments for remarketing (future)

### Google Search Console Setup

**Add Property:**

1. Visit https://search.google.com/search-console
2. Sign in with same Google account as Analytics
3. Add Property → URL prefix
4. Enter: `https://yourdomain.com`
5. Click Continue

**Verify Ownership:**

- **Method 1 - HTML File Upload:**
  1. Download verification file from Search Console
  2. Upload to `public/` directory via cPanel File Manager
  3. Verify accessible: `https://yourdomain.com/google-verification-file.html`
  4. Click "Verify" in Search Console

- **Method 2 - HTML Meta Tag:**
  1. Copy meta tag from Search Console
  2. Add to `includes/partials/meta-tags.php` in head section
  3. Deploy changes
  4. Click "Verify" in Search Console

- **Method 3 - Google Analytics:**
  1. If GA4 already configured, Search Console can verify via Analytics
  2. Select "Google Analytics" verification method
  3. Click "Verify"

**Submit Sitemap:**

1. Verify `public/sitemap.xml` exists and is accessible
2. In Search Console, navigate to Sitemaps
3. Enter sitemap URL: `sitemap.xml` (or full URL)
4. Click "Submit"
5. Wait for Google to process (24-48 hours)
6. Monitor sitemap status and coverage

**Configure Settings:**

1. Set target country: United States
2. Enable email notifications for critical issues
3. Link to Google Analytics property (if not auto-linked)
4. Review initial reports (Coverage, Performance, Core Web Vitals)

### Performance Optimization Implementation

**Image Optimization:**

1. Run image optimization script: `./scripts/optimize-images.sh`
2. Verify all images compressed (check file sizes)
3. Verify WebP versions created for all images
4. Update image references in templates to use picture element with WebP source
5. Test images display correctly in all browsers
6. Measure total image weight reduction

**CSS Minification:**

1. Run asset minification script: `./scripts/minify-assets.sh`
2. Verify minified CSS files created in `assets/css/min/` directory
3. Update production templates to reference main.min.css
4. Test CSS renders correctly
5. Measure CSS file size reduction

**JavaScript Minification:**

1. Minified JS files created by minify-assets.sh script
2. Verify minified files in `assets/js/min/` directory
3. Update production templates to reference minified JS files
4. Test JavaScript functionality works correctly
5. Measure JS file size reduction

**Verify Gzip Compression:**

1. Check .htaccess mod_deflate configuration (lines 46-74)
2. Test with browser DevTools: Verify Content-Encoding: gzip header
3. Test with online tool: giftofspeed.com/gzip-test
4. Verify 60-80% compression ratio for text files

**Verify Browser Caching:**

1. Check .htaccess mod_expires configuration (lines 77-109)
2. Test with browser DevTools: Verify Cache-Control and Expires headers
3. Verify cache durations: Images 1 year, CSS/JS 1 month, HTML 1 week
4. Test cache effectiveness: Reload page, verify resources from cache

**Database Performance:**

1. Apply performance indexes migration: `mysql -u user -p database < sql/migrations/004_add_performance_indexes.sql`
2. Verify indexes created: `SHOW INDEX FROM appointments;`
3. Test query performance with EXPLAIN
4. Monitor query execution times in production

**Enable OPcache:**

1. cPanel → Software → Select PHP Version
2. Enable opcache extension
3. Configure opcache settings in MultiPHP INI Editor:
   - opcache.enable=1
   - opcache.memory_consumption=128
   - opcache.max_accelerated_files=10000
4. Verify OPcache active: Create phpinfo() test page, check OPcache section
5. Delete test page after verification

### Uptime Monitoring Configuration

**UptimeRobot Setup:**

1. Sign up at https://uptimerobot.com (free plan)
2. Verify email address
3. Add New Monitor:
   - Monitor Type: HTTP(s)
   - Friendly Name: "LJ Lawn Service - Homepage"
   - URL: `https://yourdomain.com`
   - Monitoring Interval: 5 minutes
   - Monitor Timeout: 30 seconds
   - Keyword Monitoring: "Lawrence Jackson Lawn Service" (optional)
4. Add additional monitors:
   - Contact page: `https://yourdomain.com/contact`
   - Services page: `https://yourdomain.com/services`
5. Configure Alert Contacts:
   - Add email: Lawrence's email for downtime alerts
   - Add SMS: 314-258-3229 (optional, may require paid plan)
   - Alert threshold: Alert after 2 failed checks (10 minutes down)
6. Test alerts: Pause monitor, verify alert received
7. Resume monitor

**Alternative Monitoring Tools:**

- Pingdom (paid, more features)
- StatusCake (free tier available)
- Uptime.com (paid)
- cPanel built-in monitoring (if available)

**Monitoring Dashboard:**

- Access UptimeRobot dashboard for uptime statistics
- Monitor response times
- Review downtime incidents
- Set up status page (optional, public uptime display)

### Final Performance Testing

**PageSpeed Insights Testing:**

1. Visit https://pagespeed.web.dev
2. Enter production URL: `https://yourdomain.com`
3. Click "Analyze"
4. Wait for test completion
5. Review Mobile and Desktop scores
6. Target: 90+ for both mobile and desktop
7. Check Core Web Vitals:
   - LCP ≤ 2.5 seconds (green)
   - INP < 200 milliseconds (green)
   - CLS < 0.1 (green)
8. Review "Opportunities" for additional optimizations
9. Test additional pages: /services, /contact, /about
10. Document scores in TESTING_REPORT.md

**GTmetrix Testing:**

1. Visit https://gtmetrix.com
2. Enter production URL
3. Select test location: Dallas or Chicago (closest to St. Louis)
4. Click "Test your site"
5. Wait for test completion
6. Review results:
   - GTmetrix Grade: Target A (90%+)
   - Performance Score: Target 90%+
   - Fully Loaded Time: Target < 3 seconds
   - Total Page Size: Target < 2MB
7. Review Waterfall chart for bottlenecks
8. Implement recommended optimizations
9. Re-test until targets achieved
10. Document final scores

**Lighthouse Audit:**

1. Open production website in Chrome
2. Open DevTools (F12) → Lighthouse tab
3. Select categories: Performance, Accessibility, Best Practices, SEO
4. Select device: Mobile and Desktop
5. Click "Generate report"
6. Review scores (target: 90+ for all categories)
7. Address any issues identified
8. Re-run audit after fixes
9. Document final scores

**Optimization Iteration:**

If scores below 90:
1. Identify top 3 issues from PageSpeed/GTmetrix/Lighthouse
2. Implement fixes (compress images, minify CSS/JS, optimize queries)
3. Re-test
4. Repeat until 90+ scores achieved
5. Document all optimizations applied

**Performance Benchmarks:**

- Homepage load time: < 2 seconds on desktop, < 3 seconds on mobile
- Services page load time: < 2.5 seconds
- Contact form page: < 2 seconds
- Booking form: < 3 seconds (more complex page)
- Admin dashboard: < 2.5 seconds (authenticated, data-heavy)

### Pre-Launch Final Checklist

**SSL and HTTPS:**
- [ ] SSL certificate installed and valid
- [ ] HTTPS redirect active in .htaccess
- [ ] All pages redirect HTTP to HTTPS
- [ ] No mixed content warnings
- [ ] HSTS header enabled (after 48-hour verification)
- [ ] SSL Labs test: A+ rating
- [ ] BASE_URL in config.php uses https://

**Analytics and Monitoring:**
- [ ] Google Analytics 4 property created
- [ ] GA4 tracking code integrated
- [ ] Measurement ID in config.php
- [ ] Real-time tracking verified
- [ ] Conversion events configured
- [ ] Google Search Console property added
- [ ] Domain ownership verified
- [ ] Sitemap submitted
- [ ] UptimeRobot monitors configured
- [ ] Alert contacts added
- [ ] Uptime monitoring active

**Performance Optimizations:**
- [ ] Images compressed and optimized
- [ ] WebP format implemented
- [ ] CSS minified (main.min.css created)
- [ ] JavaScript minified (*.min.js created)
- [ ] Production templates reference minified files
- [ ] Gzip compression verified active
- [ ] Browser caching verified active
- [ ] Database performance indexes applied
- [ ] OPcache enabled in cPanel

**Performance Test Results:**
- [ ] PageSpeed Insights: 90+ (mobile and desktop)
- [ ] LCP ≤ 2.5 seconds
- [ ] INP < 200 milliseconds
- [ ] CLS < 0.1
- [ ] GTmetrix Grade: A (90%+)
- [ ] Lighthouse: 90+ all categories

**Error Logging and Monitoring:**
- [ ] PHP error logging configured
- [ ] Error log file created with permissions
- [ ] Backup monitoring configured
- [ ] UptimeRobot alerts tested
- [ ] Log review schedule established

**Final Validation:**
- [ ] All forms submit successfully
- [ ] Email sending works (test all email types)
- [ ] Tawk.to widget functional
- [ ] Authentication flows work
- [ ] Client portal fully functional
- [ ] Admin panel fully functional
- [ ] Appointment booking end-to-end test
- [ ] No console errors
- [ ] No broken links
- [ ] Mobile responsive validated
- [ ] Cross-browser compatible

**Go-Live Approval:**
- [ ] Lawrence Jackson approval obtained
- [ ] All critical issues resolved
- [ ] Backup created before launch
- [ ] Rollback plan documented
- [ ] Support plan in place
- [ ] Launch date and time scheduled

### Launch Day Procedures

**Pre-Launch (2 hours before):**
1. Create final backup of staging environment
2. Create final backup of production database (if updating existing site)
3. Verify all team members available for support
4. Review rollback procedure
5. Prepare monitoring dashboard (UptimeRobot, GA4, Search Console)

**Launch (Go-Live):**
1. Deploy final code to production (if not already deployed)
2. Verify all configurations active (SSL, HTTPS redirect, analytics)
3. Test critical user flows:
   - Homepage loads
   - Contact form submits
   - User registration works
   - Login works
   - Appointment booking works
   - Admin panel accessible
4. Monitor error logs in real-time
5. Check UptimeRobot shows "Up" status
6. Verify GA4 real-time tracking

**Post-Launch (First 2 Hours):**
1. Monitor UptimeRobot for any downtime
2. Review error logs every 15 minutes
3. Check GA4 real-time for traffic and errors
4. Test all critical features
5. Monitor email sending (check audit_log)
6. Be available for immediate issue resolution
7. Document any issues encountered

**Post-Launch (First 24 Hours):**
1. Review error logs every 2 hours
2. Monitor uptime percentage (target: 99.9%+)
3. Check GA4 for user behavior and errors
4. Test features periodically
5. Gather feedback from Lawrence
6. Address any issues immediately

**Post-Launch (First Week):**
1. Daily error log review
2. Daily analytics review
3. Monitor Search Console for indexing
4. Check email deliverability
5. Test all features daily
6. Optimize based on real user data
7. Weekly status report to Lawrence

### Rollback Procedure

If critical issues arise after launch:

1. **Immediate Actions:**
   - Assess severity (critical, high, medium, low)
   - Determine if rollback necessary
   - Notify Lawrence of issue and plan

2. **Rollback Steps:**
   - Revert code to previous Git commit: `git reset --hard [previous-commit]`
   - Restore database from backup (if schema changed)
   - Clear OPcache: `opcache_reset()` or restart PHP-FPM
   - Test site functionality
   - Monitor for stability

3. **Post-Rollback:**
   - Investigate issue in staging environment
   - Fix issue
   - Re-test thoroughly
   - Re-deploy when ready
   - Document incident and lessons learned

### Post-Launch Optimization

**Week 1-2:**
- Monitor Core Web Vitals in Search Console
- Review GA4 user behavior data
- Identify slow pages or high bounce rates
- Optimize based on real user data
- A/B test CTAs or form layouts (future)

**Month 1:**
- Review analytics monthly report
- Check conversion rates (appointments, contact forms)
- Analyze traffic sources
- Optimize underperforming pages
- Plan content updates or feature enhancements

**Ongoing:**
- Monthly analytics review
- Quarterly performance testing
- Quarterly security audit
- Annual comprehensive review

See `docs/LAUNCH_PREPARATION.md` for complete Phase 11 documentation and `docs/OPTIMIZATION_GUIDE.md` for optimization strategies.
