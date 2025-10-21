j# SQLite Setup Instructions

## What I've Done

I've set up the website to use SQLite instead of MySQL for local development. This allows you to view the website without needing to configure MySQL.

## Configuration Changes

1. **Created SQLite configuration** (`includes/config-sqlite.php`)
2. **Created SQLite database wrapper** (`includes/db-sqlite.php`)
3. **Switched to SQLite configuration** (copied to `includes/config.php`)
4. **Created data directory** for SQLite database file

## Login Credentials

The SQLite database will be automatically created with the following test accounts:

### Admin Account
- **Email:** `lawrence@example.com`
- **Password:** `Admin123!`

### Test Client Accounts (all use the same password)
- **Email:** `john.doe@example.com`
- **Email:** `jane.smith@example.com`
- **Email:** `robert.johnson@example.com`
- **Password:** `Client123!`

## Access the Website

1. The local server is running on: **http://localhost:8080**
2. Go to the login page: **http://localhost:8080/auth/login.php**
3. Use any of the credentials above to log in

## Database File

The SQLite database will be created at: `data/lj_lawnservice.sqlite`

This file contains all the data and will be automatically populated with:
- Services (lawn mowing, fertilization, etc.)
- Admin account
- Test client accounts
- Sample appointments

## Switching Back to MySQL

If you want to switch back to MySQL later:

1. Restore the MySQL configuration:
   ```bash
   cp includes/config-mysql-backup.php includes/config.php
   ```

2. Restore the MySQL database wrapper:
   ```bash
   cp includes/db-mysql-original.php includes/db.php
   ```

3. Set up your MySQL database and update credentials in `includes/config.php`

## Notes

- Email functionality is disabled in SQLite mode
- Google Analytics and Tawk.to widgets are disabled
- All other features should work normally
- The database is automatically created on first page load

## Troubleshooting

If you get database errors:
1. Make sure the `data` directory exists and is writable
2. Check that `includes/config.php` has the SQLite configuration
3. Try refreshing the page to trigger database initialization

The website should now be fully functional with the SQLite database!
