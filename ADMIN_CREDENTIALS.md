# LJ Lawn Service - Admin Access Guide

## 🔐 Reset Your Admin Password

### Step 1: Run the Password Reset Script

1. Open your browser and go to:
   ```
   http://localhost/LJ-LawnService/reset-admin-password.php
   ```

2. The script will reset/create an admin account with these default credentials:
   - **Email:** `lawrence@ljlcomawn.`
   - **Password:** `NewAdmin2025!`

3. **IMPORTANT:** After running the script once, DELETE IT immediately:
   ```bash
   rm /var/www/html/LJ-LawnService/reset-admin-password.php
   ```

### Step 2: Login to Admin Dashboard

1. Go to: http://localhost/LJ-LawnService/auth/login.php
2. Use the credentials from Step 1
3. You'll be redirected to the admin dashboard

### Step 3: Change Your Password (Recommended)

Once logged in, change your password to something more secure:
1. Go to Profile/Settings
2. Update your password
3. Use a strong password with uppercase, lowercase, numbers, and symbols

---

## 📋 Default Test Accounts (From seed-data.sql)

### Admin Account
- **Email:** `lawrence@example.com`
- **Password:** `Admin123!`
- **Role:** Administrator
- **Phone:** 314-258-3229

### Test Client Accounts
All test clients use the same password: `Client123!`

1. **John Doe**
   - Email: `john.doe@example.com`
   - Phone: 314-555-0101
   - Property: 123 Main Street, St. Louis, MO 63101

2. **Jane Smith**
   - Email: `jane.smith@example.com`
   - Phone: 314-555-0102
   - Property: 456 Oak Avenue, Clayton, MO 63105

3. **Robert Johnson**
   - Email: `robert.johnson@example.com`
   - Phone: 314-555-0103
   - Property: 789 Pine Lane, University City, MO 63130

---

## 🛠️ Database Access

If you need direct database access:

```bash
# Login to MySQL
mysql -u root -p

# Select the database
USE lj_lawnservice;

# View all admin users
SELECT id, email, first_name, last_name, role, status FROM users WHERE role = 'admin';

# Reset admin password manually (if needed)
UPDATE users
SET password_hash = '$2y$10$oxO43A9baQK4sETbwKzLmeDUI3dMnFhH5OA/pTY1cx.uPPak8myxm',
    status = 'active',
    email_verified = TRUE
WHERE email = 'lawrence@example.com';
```

The hash above is for password: `Admin123!`

---

## 🔄 Reset Database to Original State

If you want to completely reset the database:

```bash
cd /var/www/html/LJ-LawnService/sql

# Drop and recreate database
mysql -u root -p -e "DROP DATABASE IF EXISTS lj_lawnservice; CREATE DATABASE lj_lawnservice;"

# Run schema
mysql -u root -p lj_lawnservice < schema.sql

# Run migrations
mysql -u root -p lj_lawnservice < migrations/001_add_rate_limits_table.sql
mysql -u root -p lj_lawnservice < migrations/003_add_contact_submissions_table.sql
mysql -u root -p lj_lawnservice < migrations/004_add_performance_indexes.sql

# Seed test data
mysql -u root -p lj_lawnservice < seed-data.sql
```

---

## 📍 Important URLs

- **Public Homepage:** http://localhost/LJ-LawnService/public/
- **Login Page:** http://localhost/LJ-LawnService/auth/login.php
- **Admin Dashboard:** http://localhost/LJ-LawnService/admin/dashboard.php
- **Client Dashboard:** http://localhost/LJ-LawnService/client/dashboard.php

---

## 🔒 Security Notes

1. **Change default passwords** before deploying to production
2. **Delete reset-admin-password.php** after using it
3. **Never commit passwords** to version control
4. **Use environment variables** for production credentials
5. **Enable 2FA** for admin accounts in production

---

## ❓ Troubleshooting

### "Access Denied" Error
- Make sure you're using the correct email and password
- Check that the user status is 'active' in the database
- Verify email_verified is TRUE

### Can't Login After Reset
1. Clear your browser cookies
2. Try incognito/private browsing mode
3. Check PHP error logs: `/var/log/apache2/error.log`

### Database Connection Error
- Verify MySQL is running: `sudo systemctl status mysql`
- Check database credentials in `/var/www/html/LJ-LawnService/includes/config.php`

---

**Last Updated:** 2025-10-20
