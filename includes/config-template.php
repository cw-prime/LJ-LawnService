<?php
/**
 * Configuration Template
 *
 * Copy this file to config.php and update with your actual values.
 * NEVER commit config.php to version control.
 *
 * cp config-template.php config.php
 * chmod 600 config.php
 */

// Environment Settings
define('ENVIRONMENT', 'development'); // 'development', 'staging', 'production'
define('BASE_URL', 'http://localhost/LJ-LawnService');
define('SITE_NAME', 'Lawrence Jackson Lawn Service');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'lj_lawnservice');
define('DB_USER', 'db_username');
define('DB_PASS', 'db_password');
define('DB_CHARSET', 'utf8mb4');

// Security Settings
define('SESSION_TIMEOUT', 1800); // 30 minutes
define('ADMIN_SESSION_TIMEOUT', 900); // 15 minutes
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutes

// Email Configuration
define('SMTP_HOST', 'mail.yourdomain.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'noreply@yourdomain.com');
define('SMTP_PASS', 'smtp_password');
define('SMTP_FROM_EMAIL', 'noreply@yourdomain.com');
define('SMTP_FROM_NAME', 'Lawrence Jackson Lawn Service');
define('ADMIN_EMAIL', 'lawrence@example.com');

// Business Information
define('BUSINESS_PHONE', '314-258-3229');
define('BUSINESS_NAME', 'Lawrence Jackson Lawn Service');
define('BUSINESS_ADDRESS', '123 Main St, St. Louis, MO 63101');

// API Keys and Third-Party Services

// Google Analytics 4 Configuration
// Get Measurement ID from Google Analytics 4 property (format: G-XXXXXXXXXX)
// 1. Create GA4 property at analytics.google.com
// 2. Create Web data stream
// 3. Copy Measurement ID from stream details
// 4. Paste into this constant
// Leave empty to disable analytics tracking
// Tracking only loads in production environment (ENVIRONMENT === 'production')
define('GOOGLE_ANALYTICS_ID', 'G-XXXXXXXXXX');

// Tawk.to Live Chat Configuration
// Get widget ID from Tawk.to dashboard
define('TAWK_TO_WIDGET_ID', 'widget_id');

// PHP Settings
date_default_timezone_set('America/Chicago');

// Error reporting based on environment
if (ENVIRONMENT === 'development') {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT);
    ini_set('log_errors', 1);
    ini_set('error_log', '/home/username/logs/php_errors.log');
}

// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Strict');

// Set secure flag for HTTPS or non-development environments
if (ENVIRONMENT !== 'development' || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')) {
    ini_set('session.cookie_secure', 1);
}
