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
  - `action` (VARCHAR(100), NOT NULL)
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
