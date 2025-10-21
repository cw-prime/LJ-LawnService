<?php
/**
 * Configuration File
 *
 * This file contains the configuration settings for the application.
 * It was automatically generated from config-template.php.
 *
 * IMPORTANT: This file should NOT be committed to version control.
 * Update settings as needed for your environment.
 */

// Environment Settings
if (!defined('ENVIRONMENT')) define('ENVIRONMENT', 'development'); // 'development', 'staging', 'production'
if (!defined('BASE_URL')) define('BASE_URL', 'http://localhost/LJ-LawnService');
if (!defined('SITE_NAME')) define('SITE_NAME', 'Lawrence Jackson Lawn Service');

// Database Configuration
if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_NAME')) define('DB_NAME', 'lj_lawnservice');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');
if (!defined('DB_CHARSET')) define('DB_CHARSET', 'utf8mb4');

// Security Settings
if (!defined('SESSION_TIMEOUT')) define('SESSION_TIMEOUT', 1800); // 30 minutes
if (!defined('ADMIN_SESSION_TIMEOUT')) define('ADMIN_SESSION_TIMEOUT', 900); // 15 minutes
if (!defined('MAX_LOGIN_ATTEMPTS')) define('MAX_LOGIN_ATTEMPTS', 5);
if (!defined('LOGIN_LOCKOUT_TIME')) define('LOGIN_LOCKOUT_TIME', 900); // 15 minutes

// Email Configuration
if (!defined('SMTP_HOST')) define('SMTP_HOST', 'mail.yourdomain.com');
if (!defined('SMTP_PORT')) define('SMTP_PORT', 587);
if (!defined('SMTP_USER')) define('SMTP_USER', 'noreply@yourdomain.com');
if (!defined('SMTP_PASS')) define('SMTP_PASS', 'smtp_password');
if (!defined('SMTP_FROM_EMAIL')) define('SMTP_FROM_EMAIL', 'noreply@yourdomain.com');
if (!defined('SMTP_FROM_NAME')) define('SMTP_FROM_NAME', 'Lawrence Jackson Lawn Service');
if (!defined('ADMIN_EMAIL')) define('ADMIN_EMAIL', 'lawrence@example.com');

// Business Information
if (!defined('BUSINESS_PHONE')) define('BUSINESS_PHONE', '314-258-3229');
if (!defined('BUSINESS_NAME')) define('BUSINESS_NAME', 'Lawrence Jackson Lawn Service');
if (!defined('BUSINESS_ADDRESS')) define('BUSINESS_ADDRESS', '123 Main St, St. Louis, MO 63101');

// API Keys
if (!defined('GOOGLE_ANALYTICS_ID')) define('GOOGLE_ANALYTICS_ID', 'G-XXXXXXXXXX');
if (!defined('TAWK_TO_WIDGET_ID')) define('TAWK_TO_WIDGET_ID', 'widget_id');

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
