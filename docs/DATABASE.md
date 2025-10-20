# Database Documentation

## Overview

- **Database Name**: `lj_lawnservice`
- **Engine**: MySQL 5.7+ or MariaDB 10.3+
- **Character Set**: utf8mb4
- **Collation**: utf8mb4_unicode_ci
- **Design**: Normalized to 3NF, security-focused, indexed for performance

## Database User Setup

- **Application User**: `lj_app_user` (not root)
- **Permissions**: SELECT, INSERT, UPDATE, DELETE on application database only
- **Connection**: Via `includes/config.php` using prepared statements only

## Schema Overview

- `users`: Client and admin user accounts
- `appointments`: Scheduled lawn care appointments
- `services`: Available lawn care services
- `properties`: Client property information
- `password_resets`: Temporary tokens for password reset flow
- `audit_log`: Security and action audit trail

## Table Schemas

### users table
- **Purpose**: Store client and admin user accounts
- **Columns**:
  - `id` (INT, PRIMARY KEY, AUTO_INCREMENT)
  - `email` (VARCHAR(255), UNIQUE, NOT NULL)
  - `password_hash` (VARCHAR(255), NOT NULL)
  - `first_name` (VARCHAR(100), NOT NULL)
  - `last_name` (VARCHAR(100), NOT NULL)
  - `phone` (VARCHAR(20), NOT NULL)
  - `role` (ENUM('client', 'admin'), DEFAULT 'client')
  - `status` (ENUM('active', 'inactive', 'suspended'), DEFAULT 'active')
  - `email_verified` (BOOLEAN, DEFAULT FALSE)
  - `created_at` (DATETIME, DEFAULT CURRENT_TIMESTAMP)
  - `updated_at` (DATETIME, ON UPDATE CURRENT_TIMESTAMP)
  - `last_login` (DATETIME, NULL)

### appointments table
- **Purpose**: Store scheduled lawn care appointments
- **Columns**:
  - `id` (INT, PRIMARY KEY, AUTO_INCREMENT)
  - `user_id` (INT, NOT NULL, FOREIGN KEY → users.id)
  - `property_id` (INT, NOT NULL, FOREIGN KEY → properties.id)
  - `service_id` (INT, NOT NULL, FOREIGN KEY → services.id)
  - `appointment_date` (DATE, NOT NULL)
  - `appointment_time` (TIME, NOT NULL)
  - `status` (ENUM('pending', 'confirmed', 'in_progress', 'completed', 'cancelled'), DEFAULT 'pending')
  - `estimated_cost` (DECIMAL(10,2), NULL)
  - `actual_cost` (DECIMAL(10,2), NULL)
  - `notes` (TEXT, NULL)
  - `admin_notes` (TEXT, NULL)
  - `created_at` (DATETIME, DEFAULT CURRENT_TIMESTAMP)
  - `updated_at` (DATETIME, ON UPDATE CURRENT_TIMESTAMP)
  - `completed_at` (DATETIME, NULL)

### services table
- **Purpose**: Define available lawn care services
- **Columns**:
  - `id` (INT, PRIMARY KEY, AUTO_INCREMENT)
  - `name` (VARCHAR(100), NOT NULL)
  - `description` (TEXT, NULL)
  - `base_price` (DECIMAL(10,2), NOT NULL)
  - `duration_minutes` (INT, NULL)
  - `active` (BOOLEAN, DEFAULT TRUE)
  - `display_order` (INT, DEFAULT 0)
  - `created_at` (DATETIME, DEFAULT CURRENT_TIMESTAMP)
  - `updated_at` (DATETIME, ON UPDATE CURRENT_TIMESTAMP)

### properties table
- **Purpose**: Store client property information
- **Columns**:
  - `id` (INT, PRIMARY KEY, AUTO_INCREMENT)
  - `user_id` (INT, NOT NULL, FOREIGN KEY → users.id)
  - `address` (VARCHAR(255), NOT NULL)
  - `city` (VARCHAR(100), DEFAULT 'St. Louis')
  - `state` (VARCHAR(2), DEFAULT 'MO')
  - `zip_code` (VARCHAR(10), NOT NULL)
  - `property_size` (ENUM('small', 'medium', 'large'), NULL)
  - `lawn_condition` (ENUM('excellent', 'good', 'fair', 'poor'), NULL)
  - `special_instructions` (TEXT, NULL)
  - `created_at` (DATETIME, DEFAULT CURRENT_TIMESTAMP)
  - `updated_at` (DATETIME, ON UPDATE CURRENT_TIMESTAMP)

### password_resets table
- **Purpose**: Temporary tokens for password reset flow
- **Columns**:
  - `id` (INT, PRIMARY KEY, AUTO_INCREMENT)
  - `user_id` (INT, NOT NULL, FOREIGN KEY → users.id)
  - `token` (VARCHAR(64), UNIQUE, NOT NULL)
  - `expires_at` (DATETIME, NOT NULL)
  - `used` (BOOLEAN, DEFAULT FALSE)
  - `created_at` (DATETIME, DEFAULT CURRENT_TIMESTAMP)

### audit_log table
- **Purpose**: Security and action audit trail
- **Columns**:
  - `id` (INT, PRIMARY KEY, AUTO_INCREMENT)
  - `user_id` (INT, NULL, FOREIGN KEY → users.id)
  - `event_type` (VARCHAR(100), NOT NULL)
  - `entity_type` (VARCHAR(50), NULL)
  - `entity_id` (INT, NULL)
  - `ip_address` (VARCHAR(45), NULL)
  - `user_agent` (VARCHAR(255), NULL)
  - `details` (TEXT, NULL)
  - `created_at` (DATETIME, DEFAULT CURRENT_TIMESTAMP)

## Relationships

- One user has many appointments (1:N)
- One user has many properties (1:N)
- One property has many appointments (1:N)
- One service has many appointments (1:N)
- One user has many password reset tokens (1:N)
- One user has many audit log entries (1:N)

## Common Queries

### Get upcoming appointments for a client
```sql
SELECT a.*, s.name as service_name, p.address
FROM appointments a
JOIN services s ON a.service_id = s.id
JOIN properties p ON a.property_id = p.id
WHERE a.user_id = ? AND a.appointment_date >= CURDATE() AND a.status != 'cancelled'
ORDER BY a.appointment_date ASC, a.appointment_time ASC;
```

### Get all appointments for a specific date (admin view)
```sql
SELECT a.*, u.first_name, u.last_name, u.phone, s.name as service_name, p.address
FROM appointments a
JOIN users u ON a.user_id = u.id
JOIN services s ON a.service_id = s.id
JOIN properties p ON a.property_id = p.id
WHERE a.appointment_date = ?
ORDER BY a.appointment_time ASC;
```

### Check appointment availability
```sql
SELECT COUNT(*) as conflict_count
FROM appointments
WHERE appointment_date = ?
  AND appointment_time = ?
  AND status IN ('confirmed', 'pending')
  AND id != ?;
```

## Authentication Queries

### User Registration

**Check Email Uniqueness:**
```sql
SELECT id FROM users WHERE email = ?;
```
If returns a row, email is already registered.

**Create New User:**
```sql
INSERT INTO users (email, password_hash, first_name, last_name, phone, role, status, email_verified)
VALUES (?, ?, ?, ?, ?, 'client', 'active', FALSE);
```
Use `execute_insert()` to get the new user ID.

### User Login

**Fetch User by Email:**
```sql
SELECT id, email, password_hash, first_name, last_name, phone, role, status
FROM users
WHERE email = ? AND status = 'active';
```
Returns user data if email exists and account is active.

**Update Last Login:**
```sql
UPDATE users SET last_login = NOW() WHERE id = ?;
```
Called after successful login.

### Password Reset

**Create Reset Token:**
```sql
INSERT INTO password_resets (user_id, token, expires_at, used)
VALUES (?, ?, ?, FALSE);
```
Token expires 1 hour from creation.

**Validate Reset Token:**
```sql
SELECT pr.id, pr.user_id, pr.token, u.email, u.first_name
FROM password_resets pr
JOIN users u ON pr.user_id = u.id
WHERE pr.token = ? AND pr.used = FALSE AND pr.expires_at > NOW();
```
Returns token data if valid, unused, and not expired.

**Update Password:**
```sql
UPDATE users SET password_hash = ?, updated_at = NOW() WHERE id = ?;
```
Called after password reset validation.

**Mark Token as Used:**
```sql
UPDATE password_resets SET used = TRUE WHERE token = ?;
```
Prevents token reuse.

**Clean Up Expired Tokens:**
```sql
DELETE FROM password_resets WHERE expires_at < NOW() OR used = TRUE;
```
Should be run periodically via cron job.

### Rate Limiting

**Check Rate Limit:**
```sql
SELECT attempt_count, first_attempt_time, last_attempt_time
FROM rate_limits
WHERE identifier = ?;
```
Used by `check_rate_limit()` function.

**Record Attempt:**
```sql
-- If record exists:
UPDATE rate_limits
SET attempt_count = attempt_count + 1, last_attempt_time = NOW()
WHERE identifier = ?;

-- If record doesn't exist:
INSERT INTO rate_limits (identifier, attempt_count, first_attempt_time, last_attempt_time)
VALUES (?, 1, NOW(), NOW());
```

**Reset Rate Limit:**
```sql
DELETE FROM rate_limits WHERE identifier = ?;
```

**Clean Up Old Entries:**
```sql
DELETE FROM rate_limits WHERE last_attempt_time < DATE_SUB(NOW(), INTERVAL 24 HOUR);
```

### Audit Logging

**Log Authentication Event:**
```sql
INSERT INTO audit_log (event_type, user_id, ip_address, user_agent, details, created_at)
VALUES (?, ?, ?, ?, ?, NOW());
```
Details stored as JSON string.

**Query Recent Login Attempts:**
```sql
SELECT * FROM audit_log
WHERE event_type IN ('login', 'login_failed')
AND created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)
ORDER BY created_at DESC;
```

**Query Failed Logins for User:**
```sql
SELECT * FROM audit_log
WHERE event_type = 'login_failed'
AND JSON_EXTRACT(details, '$.email') = ?
ORDER BY created_at DESC
LIMIT 10;
```

These queries are used by the authentication system implemented in Phase 5.

## Client Portal Queries

### Dashboard Queries

**Fetch Upcoming Appointments:**
```sql
SELECT a.*, s.name as service_name, s.base_price, p.address, p.city, p.state
FROM appointments a
JOIN services s ON a.service_id = s.id
JOIN properties p ON a.property_id = p.id
WHERE a.user_id = ?
  AND a.appointment_date >= CURDATE()
  AND a.status IN ('pending', 'confirmed')
ORDER BY a.appointment_date ASC, a.appointment_time ASC
LIMIT 5
```
Returns next 5 upcoming appointments with service and property details.

**Fetch Recent Service History:**
```sql
SELECT a.*, s.name as service_name, p.address
FROM appointments a
JOIN services s ON a.service_id = s.id
JOIN properties p ON a.property_id = p.id
WHERE a.user_id = ? AND a.status = 'completed'
ORDER BY a.completed_at DESC
LIMIT 5
```
Returns last 5 completed appointments.

**Count Total Services:**
```sql
SELECT COUNT(*) as total
FROM appointments
WHERE user_id = ? AND status = 'completed'
```
Returns total number of completed services for stats display.

**Fetch Primary Property:**
```sql
SELECT * FROM properties
WHERE user_id = ?
ORDER BY created_at ASC
LIMIT 1
```
Returns the first property added (primary property).

### Appointment History Queries

**Fetch All Appointments with Filtering:**
```sql
-- All appointments:
SELECT a.*, s.name as service_name, s.base_price, p.address
FROM appointments a
JOIN services s ON a.service_id = s.id
JOIN properties p ON a.property_id = p.id
WHERE a.user_id = ?
ORDER BY a.appointment_date DESC, a.appointment_time DESC

-- Upcoming only:
WHERE a.user_id = ?
  AND a.appointment_date >= CURDATE()
  AND a.status IN ('pending', 'confirmed')

-- Completed only:
WHERE a.user_id = ? AND a.status = 'completed'

-- Cancelled only:
WHERE a.user_id = ? AND a.status = 'cancelled'
```

**Count Appointments by Status:**
```sql
SELECT
  COUNT(*) as total,
  SUM(CASE WHEN appointment_date >= CURDATE() AND status IN ('pending', 'confirmed') THEN 1 ELSE 0 END) as upcoming,
  SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
  SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled
FROM appointments
WHERE user_id = ?
```
Returns counts for all filter tabs in single query.

### Property Management Queries

**Fetch All User Properties:**
```sql
SELECT * FROM properties
WHERE user_id = ?
ORDER BY created_at ASC
```

**Fetch Single Property (for editing):**
```sql
SELECT * FROM properties
WHERE id = ? AND user_id = ?
```
Note: Include user_id in WHERE clause to verify ownership.

**Add New Property:**
```sql
INSERT INTO properties (user_id, address, city, state, zip_code, property_size, lawn_condition, special_instructions)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)
```

**Update Property:**
```sql
UPDATE properties
SET address = ?, city = ?, state = ?, zip_code = ?, property_size = ?, lawn_condition = ?, special_instructions = ?
WHERE id = ? AND user_id = ?
```
Note: Include user_id in WHERE clause for security.

**Delete Property:**
```sql
-- First check for appointments:
SELECT COUNT(*) as count FROM appointments WHERE property_id = ?

-- If count is 0, safe to delete:
DELETE FROM properties WHERE id = ? AND user_id = ?
```

### Profile Management Queries

**Update User Profile:**
```sql
UPDATE users
SET first_name = ?, last_name = ?, email = ?, phone = ?, updated_at = NOW()
WHERE id = ?
```

**Update Password:**
```sql
UPDATE users
SET password_hash = ?, updated_at = NOW()
WHERE id = ?
```

**Check Email Uniqueness (excluding current user):**
```sql
SELECT id FROM users
WHERE email = ? AND id != ?
```
If returns a row, email is already in use by another user.

### Data Access Control Patterns

**Critical Security Rule:**
ALL client portal queries MUST include `user_id = ?` in the WHERE clause with `get_current_user_id()` as the parameter.

**Examples:**
```sql
-- CORRECT:
SELECT * FROM appointments WHERE user_id = ?;
-- Parameter: [get_current_user_id()]

-- WRONG (security vulnerability):
SELECT * FROM appointments WHERE id = ?;
-- Parameter: [$_GET['id']] - allows accessing any appointment

-- CORRECT (for updates):
UPDATE properties SET address = ? WHERE id = ? AND user_id = ?;
-- Parameters: [$address, $property_id, get_current_user_id()]

-- WRONG:
UPDATE properties SET address = ? WHERE id = ?;
-- Missing user_id check - could update other users' properties
```

**Admin Exception:**
Admins can access all data, but they use the admin panel (different pages) with different queries that don't filter by user_id. The `can_access_user_data()` function handles this logic.

These queries ensure proper data isolation and security in the client portal.

## Migration Strategy

- Initial schema: `sql/schema.sql`
- Schema changes: Create numbered migration files (`sql/migrations/001_add_column.sql`)
- Always backup database before running migrations
- Test migrations on staging before production

## Backup and Recovery

- Daily automated backups via cPanel cron
- Backup location: Outside web root
- Retention: Daily for 7 days, weekly for 4 weeks, monthly for 6 months
- Test restoration quarterly

## Performance Considerations

- All foreign key columns are indexed
- Composite indexes on frequently queried column combinations
- Use EXPLAIN to analyze slow queries

## Security Best Practices

- Always use prepared statements
- Validate and sanitize all input
- Use least privilege database user
- Never expose database errors to users
- Regularly update MySQL/MariaDB
