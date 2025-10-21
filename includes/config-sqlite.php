<?php
/**
 * SQLite Configuration File
 *
 * This is a fallback configuration using SQLite for local development
 * when MySQL is not available or configured.
 *
 * To use this configuration:
 * 1. Rename this file to config.php (backup the existing one)
 * 2. Create the database directory: mkdir -p data
 * 3. Make it writable: chmod 777 data
 * 4. Visit the website to auto-create the database
 */

// Environment Settings
if (!defined('ENVIRONMENT')) define('ENVIRONMENT', 'development');
if (!defined('BASE_URL')) define('BASE_URL', 'http://localhost:8080');
if (!defined('SITE_NAME')) define('SITE_NAME', 'Lawrence Jackson Lawn Service');

// SQLite Database Configuration
if (!defined('DB_TYPE')) define('DB_TYPE', 'sqlite');
if (!defined('DB_PATH')) define('DB_PATH', __DIR__ . '/../data/lj_lawnservice.sqlite');
if (!defined('DB_CHARSET')) define('DB_CHARSET', 'utf8mb4');

// Security Settings
if (!defined('SESSION_TIMEOUT')) define('SESSION_TIMEOUT', 1800); // 30 minutes
if (!defined('ADMIN_SESSION_TIMEOUT')) define('ADMIN_SESSION_TIMEOUT', 900); // 15 minutes
if (!defined('MAX_LOGIN_ATTEMPTS')) define('MAX_LOGIN_ATTEMPTS', 5);
if (!defined('LOGIN_LOCKOUT_TIME')) define('LOGIN_LOCKOUT_TIME', 900); // 15 minutes

// Email Configuration (disabled for SQLite demo)
if (!defined('SMTP_HOST')) define('SMTP_HOST', '');
if (!defined('SMTP_PORT')) define('SMTP_PORT', 587);
if (!defined('SMTP_USER')) define('SMTP_USER', '');
if (!defined('SMTP_PASS')) define('SMTP_PASS', '');
if (!defined('SMTP_FROM_EMAIL')) define('SMTP_FROM_EMAIL', 'noreply@localhost');
if (!defined('SMTP_FROM_NAME')) define('SMTP_FROM_NAME', 'Lawrence Jackson Lawn Service');
if (!defined('ADMIN_EMAIL')) define('ADMIN_EMAIL', 'lawrence@example.com');

// Business Information
if (!defined('BUSINESS_PHONE')) define('BUSINESS_PHONE', '314-258-3229');
if (!defined('BUSINESS_NAME')) define('BUSINESS_NAME', 'Lawrence Jackson Lawn Service');
if (!defined('BUSINESS_ADDRESS')) define('BUSINESS_ADDRESS', '123 Main St, St. Louis, MO 63101');

// API Keys (disabled for demo)
if (!defined('GOOGLE_ANALYTICS_ID')) define('GOOGLE_ANALYTICS_ID', '');
if (!defined('TAWK_TO_WIDGET_ID')) define('TAWK_TO_WIDGET_ID', '');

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

// Session configuration (only if headers haven't been sent)
if (!headers_sent()) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_samesite', 'Strict');

    // Set secure flag for HTTPS or non-development environments
    if (ENVIRONMENT !== 'development' || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')) {
        ini_set('session.cookie_secure', 1);
    }
}

// Auto-create database directory if it doesn't exist
if (!is_dir(dirname(DB_PATH))) {
    mkdir(dirname(DB_PATH), 0777, true);
}
