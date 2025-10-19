# cPanel Setup Guide

## Prerequisites

- cPanel account credentials
- Domain name (or subdomain for staging)
- SSH access (optional but recommended)
- FTP client (FileZilla, Cyberduck)
- Strong passwords for database users

## Initial cPanel Configuration

### 1. PHP Version Selection
- Navigate to: cPanel → Software → Select PHP Version
- Select PHP 7.4 or higher (8.0+ recommended)
- Enable required extensions:
  - mysqli or pdo_mysql
  - mbstring
  - openssl
  - curl
  - gd or imagick
- Click "Save"

### 2. PHP Configuration
- Navigate to: cPanel → Software → MultiPHP INI Editor
- Select domain
- Adjust settings:
  - `memory_limit`: 256M
  - `upload_max_filesize`: 10M
  - `post_max_size`: 12M
  - `max_execution_time`: 300
  - `max_input_time`: 300
  - `session.gc_maxlifetime`: 1800
- Click "Save"

### 3. MySQL Database Setup

**Create Production Database:**
- Navigate to: cPanel → Databases → MySQL Databases
- Create database: `lj_production`
- Create user: `lj_prod_user`
- Set strong password
- Grant SELECT, INSERT, UPDATE, DELETE only

**Create Staging Database:**
- Create database: `lj_staging`
- Create user: `lj_staging_user`
- Grant more permissive privileges for staging

### 4. Staging Subdomain Setup

**Create Subdomain:**
- Navigate to: cPanel → Domains → Subdomains
- Subdomain: `staging`
- Domain: Select main domain
- Document Root: `/home/username/public_html/staging/`
- Click "Create"

**Verify Subdomain:**
- Visit `http://staging.yourdomain.com`
- Should show default cPanel page

### 5. SSL Certificate Installation

**For Main Domain:**
- Navigate to: cPanel → Security → SSL/TLS Status
- Find domain → Click "Run AutoSSL"
- Wait for installation
- Verify: `https://yourdomain.com`

**For Staging Subdomain:**
- Same process for `staging.yourdomain.com`
- Verify: `https://staging.yourdomain.com`

### 6. Email Account Setup

**Create Email Account:**
- Navigate to: cPanel → Email → Email Accounts
- Email: `noreply@yourdomain.com`
- Password: Generate strong password
- Mailbox Quota: 250 MB
- Click "Create"

**Configure SMTP Settings:**
- SMTP Host: `mail.yourdomain.com`
- SMTP Port: 587 (TLS)
- SMTP Username: Full email address
- SMTP Password: Email account password

### 7. File Manager Setup

**Create Directory Structure:**
- Using File Manager or SSH:
  - `backups/database/`
  - `backups/full/`
  - `logs/`
  - `scripts/`

**Set Permissions:**
- Directories: 755
- Files: 644
- Sensitive files: 600

### 8. Automated Backup Configuration

**Create Backup Scripts:**
- `/home/username/scripts/backup-database.sh`
- `/home/username/scripts/backup-full-site.sh`
- Make executable: `chmod +x`

**Important:** Sample script contents are provided in `docs/DEPLOYMENT.md`. Copy and customize these scripts with your actual database credentials and paths.

**Set Up Cron Jobs:**
- cPanel → Advanced → Cron Jobs

**Daily Database Backup:**
- Minute: 0, Hour: 2, Day: *, Month: *, Weekday: *
- Command: `/home/username/scripts/backup-database.sh`

**Weekly Full Site Backup:**
- Minute: 0, Hour: 3, Day: *, Month: *, Weekday: 0
- Command: `/home/username/scripts/backup-full-site.sh`

**Security Notes:**
- Store scripts outside web root (in /home/username/scripts/)
- Set permissions: `chmod 700 /home/username/scripts/`
- Ensure backup directories are not web-accessible
- Test scripts manually before scheduling with cron

### 9. Security Configuration

**IP Blocker:**
- Navigate to: cPanel → Security → IP Blocker
- Block known malicious IPs if needed

**Hotlink Protection:**
- Navigate to: cPanel → Security → Hotlink Protection
- Enable to prevent other sites from embedding images

**ModSecurity:**
- Navigate to: cPanel → Security → ModSecurity
- Enable web application firewall

### 10. Performance Optimization

**Enable OPcache:**
- Navigate to: cPanel → Software → Select PHP Version
- Enable `opcache` extension

**Configure OPcache:**
- `opcache.enable=1`
- `opcache.memory_consumption=128`
- `opcache.max_accelerated_files=10000`
- `opcache.revalidate_freq=60`

### 11. Monitoring Setup

**Error Log Monitoring:**
- Navigate to: cPanel → Metrics → Errors
- Review recent errors

**Resource Usage:**
- Navigate to: cPanel → Metrics → CPU and Concurrent Connection Usage
- Monitor usage to avoid exceeding limits

### 12. Git Setup (if SSH available)

**Generate SSH Key:**
- SSH into server
- `ssh-keygen -t rsa -b 4096 -C "your_email@example.com"`
- Add public key to GitHub/GitLab

**Clone Repository:**
- `cd /home/username/public_html/`
- `git clone git@github.com:username/LJ-LawnService.git .`

## Testing Checklist

After setup, verify:
- [ ] PHP version is 7.4+ with required extensions
- [ ] Production database created with restricted user
- [ ] Staging database created
- [ ] Staging subdomain accessible via HTTPS
- [ ] SSL certificates installed
- [ ] Email account created and SMTP tested
- [ ] Backup scripts created and tested
- [ ] Cron jobs scheduled
- [ ] File permissions set correctly
- [ ] Error logging configured
- [ ] OPcache enabled

## Common Issues and Solutions

**Issue: PHP extensions not available**
- Contact hosting provider to enable required extensions

**Issue: Can't create subdomain**
- Check domain DNS is pointing to server

**Issue: SSL certificate fails**
- Ensure domain DNS is correct
- Disable Cloudflare temporarily

**Issue: Cron jobs not running**
- Check script permissions
- Verify script paths are absolute

**Issue: Email not sending**
- Verify SMTP credentials
- Check email deliverability settings

**Issue: Permission denied errors**
- Check file/directory permissions
- Ensure PHP process owner matches file owner

## Next Steps

After cPanel setup is complete:
1. Deploy code to staging
2. Configure `includes/config.php`
3. Import database schema
4. Test staging environment thoroughly
5. Deploy to production following same process
6. Monitor logs and backups for first week
