# Database SQL Scripts

This directory contains all database schema, seed data, and migration scripts.

## Files

- `schema.sql` - Complete database initialization script (all tables, indexes, foreign keys)
- `seed-data.sql` - Sample data for development and testing (services, admin account, test clients)
- `migrations/` - Directory for future schema changes (numbered migration files)

## Initial Database Setup

### 1. Create Database and User

Log into MySQL as root or admin user:

```bash
mysql -u root -p
```

Create database:

```sql
CREATE DATABASE lj_lawnservice CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Create application user with limited permissions:

```sql
CREATE USER 'lj_app_user'@'localhost' IDENTIFIED BY 'strong_password_here';
GRANT SELECT, INSERT, UPDATE, DELETE ON lj_lawnservice.* TO 'lj_app_user'@'localhost';
FLUSH PRIVILEGES;
```

**Security Note:** Do NOT grant DROP, CREATE, or ALTER permissions to the application user. Schema changes should be done manually by a database administrator.

### 2. Import Schema

**IMPORTANT:** Schema creation requires DDL privileges (CREATE, ALTER, INDEX, DROP). Use a privileged admin/root account for this step, not the limited app user.

**Option A: Using root/admin account (Recommended)**
```bash
mysql -u root -p lj_lawnservice < sql/schema.sql
```

**Option B: Temporarily grant DDL privileges to app user**
```sql
-- Log in as root/admin and temporarily grant DDL privileges
GRANT CREATE, ALTER, INDEX, DROP ON lj_lawnservice.* TO 'lj_app_user'@'localhost';
FLUSH PRIVILEGES;

-- Now import schema as app user
mysql -u lj_app_user -p lj_lawnservice < sql/schema.sql

-- Revoke DDL privileges after import
REVOKE CREATE, ALTER, INDEX, DROP ON lj_lawnservice.* FROM 'lj_app_user'@'localhost';
FLUSH PRIVILEGES;
```

Verify tables were created:

```bash
mysql -u lj_app_user -p lj_lawnservice -e "SHOW TABLES;"
```

Expected output: users, services, properties, appointments, password_resets, audit_log

### 3. Import Seed Data (Development/Staging Only)

**WARNING:** Do NOT run seed data on production database. It contains test accounts with weak passwords.

```bash
mysql -u lj_app_user -p lj_lawnservice < sql/seed-data.sql
```

Verify data was imported:

```bash
mysql -u lj_app_user -p lj_lawnservice -e "SELECT COUNT(*) FROM services;"
mysql -u lj_app_user -p lj_lawnservice -e "SELECT email, role FROM users;"
```

### 4. Update Configuration

**IMPORTANT:** Store database credentials outside the web root for security.

1. Copy the configuration template to a secure location outside web root:
   ```bash
   sudo mkdir -p /var/www/config
   sudo cp includes/config-template.php /var/www/config/lj_lawn_config.php
   sudo chmod 600 /var/www/config/lj_lawn_config.php
   sudo chown www-data:www-data /var/www/config/lj_lawn_config.php
   ```

2. Edit `/var/www/config/lj_lawn_config.php` with database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'lj_lawnservice');
   define('DB_USER', 'lj_app_user');
   define('DB_PASS', 'your_strong_password');
   define('DB_CHARSET', 'utf8mb4');
   ```

3. Ensure `/var/www/config/lj_lawn_config.php` is in your `.gitignore` file to prevent accidental commits.

The application will automatically load the configuration from the secure location.

## Production Setup

For production:

1. Create database and user via cPanel MySQL Databases interface
2. Import schema.sql via cPanel phpMyAdmin or command line
3. **Do NOT import seed-data.sql**
4. Manually create admin account with strong password:
   ```sql
   INSERT INTO users (email, password_hash, first_name, last_name, phone, role, status, email_verified)
   VALUES ('lawrence@actualemail.com', '[bcrypt_hash]', 'Lawrence', 'Jackson', '314-258-3229', 'admin', 'active', 1);
   ```
5. Generate password hash using PHP:
   ```php
   echo password_hash('your_strong_password', PASSWORD_BCRYPT);
   ```
6. Manually insert real services with actual pricing

## Schema Changes (Migrations)

When modifying the database schema:

1. **Never modify schema.sql directly** (it's for initial setup only)
2. Create a new migration file in `migrations/` directory
3. Name format: `NNN_descriptive_name.sql` (e.g., `001_add_notifications_table.sql`)
4. Include comments: purpose, date, author
5. Test on development database first
6. Apply to staging for testing
7. Backup production database before applying
8. Apply to production during maintenance window
9. Document in migration file and update DATABASE.md

## Backup and Restore

### Backup Database

```bash
mysqldump -u lj_app_user -p lj_lawnservice > backup_$(date +%Y%m%d_%H%M%S).sql
```

Compress backup:

```bash
gzip backup_*.sql
```

### Restore Database

```bash
mysql -u lj_app_user -p lj_lawnservice < backup_20251019_120000.sql
```

## Database Maintenance

### Optimize Tables (Monthly)

```sql
OPTIMIZE TABLE users, appointments, services, properties, password_resets, audit_log;
```

### Clean Up Old Data

```sql
-- Delete expired password reset tokens (older than 24 hours)
DELETE FROM password_resets WHERE expires_at < DATE_SUB(NOW(), INTERVAL 24 HOUR);

-- Archive old audit logs (older than 1 year)
-- Consider moving to archive table instead of deleting
DELETE FROM audit_log WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 YEAR);
```

## Troubleshooting

### Connection Errors

- Verify database credentials in `includes/config.php`
- Check database user permissions: `SHOW GRANTS FOR 'lj_app_user'@'localhost';`
- Verify database exists: `SHOW DATABASES LIKE 'lj_lawnservice';`

### Foreign Key Errors

- Ensure tables are created in correct order (users before properties, properties before appointments)
- Check that referenced IDs exist before inserting
- Verify InnoDB engine is used (required for foreign keys)

### Character Set Issues

- Verify database uses utf8mb4: `SHOW CREATE DATABASE lj_lawnservice;`
- Verify tables use utf8mb4: `SHOW CREATE TABLE users;`
- If incorrect, recreate database with correct character set

## Security Best Practices

- Never commit `includes/config.php` with real credentials
- Use strong, unique passwords for database users
- Limit database user permissions (no DROP, CREATE, ALTER for app user)
- Always use prepared statements in PHP code (never concatenate SQL)
- Regularly backup database (automated daily backups recommended)
- Keep MySQL/MariaDB updated with security patches
- Monitor audit_log table for suspicious activity

## Reference Documentation

- Full schema documentation: `docs/DATABASE.md`
- Security guidelines: `docs/SECURITY.md`
- Deployment procedures: `docs/DEPLOYMENT.md`
- cPanel setup: `docs/CPANEL_SETUP.md`

## Support

For database issues:
1. Check error logs: `/home/username/logs/php_errors.log`
2. Review MySQL error log (location varies by hosting)
3. Consult DATABASE.md for schema details
4. Contact hosting support for server-level issues
