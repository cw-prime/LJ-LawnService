<?php
/**
 * HTTP Security Headers Configuration
 *
 * Purpose: Configure HTTP security headers for all pages
 * Dependencies: None (standalone file)
 * Usage: Include at the very top of every page (before any output): require_once '../includes/headers.php';
 *
 * IMPORTANT: This file must be included BEFORE any HTML output or header() calls will fail
 * with "headers already sent" error.
 *
 * @author Lawrence Jackson Lawn Service - Phase 3: Security Foundation
 * @version 1.0
 */

/* Prevent direct access */
if (!defined('LJ_LAWN_SERVICE')) {
    header('HTTP/1.0 403 Forbidden');
    exit('Direct access to this file is not allowed.');
}

/* Ensure config is loaded before setting headers so ENVIRONMENT/BASE_URL are available.
   Many pages include headers.php before config.php; without this, ENVIRONMENT defaults to
   'production' and CSP becomes too strict for local development (localhost vs 127.0.0.1). */
if (!defined('ENVIRONMENT') || !defined('BASE_URL')) {
    $configPath = __DIR__ . '/config.php';
    if (is_file($configPath)) {
        require_once $configPath;
    }
}

/* As an additional safeguard, if ENVIRONMENT is still undefined and we are running via
   PHP's built-in server, assume development for permissive CSP while debugging locally. */
if (!defined('ENVIRONMENT') && php_sapi_name() === 'cli-server') {
    define('ENVIRONMENT', 'development');
}

/**
 * Set security headers
 *
 * Sets all HTTP security headers
 * Should be called once per page load
 *
 * @return void
 */
function set_security_headers() {
    // X-Frame-Options: DENY
    // Prevents clickjacking by disallowing page to be embedded in iframe
    header('X-Frame-Options: DENY');

    // X-Content-Type-Options: nosniff
    // Prevents MIME type sniffing
    // Forces browser to respect declared content type
    header('X-Content-Type-Options: nosniff');

    // X-XSS-Protection: 1; mode=block
    // Enables browser XSS filter (legacy browsers)
    // Modern browsers use CSP instead
    header('X-XSS-Protection: 1; mode=block');

    // Referrer-Policy: strict-origin-when-cross-origin
    // Controls referrer information sent with requests
    // Sends full URL for same-origin, only origin for cross-origin
    header('Referrer-Policy: strict-origin-when-cross-origin');

    // Content-Security-Policy (CSP)
    // Restricts sources for scripts, styles, images, etc.
    set_content_security_policy();

    // Strict-Transport-Security (HSTS)
    // Forces HTTPS for 1 year (31536000 seconds)
    // Includes all subdomains
    // IMPORTANT: Only set in production with working SSL certificate
    set_hsts_header();

    // Permissions-Policy (formerly Feature-Policy)
    // Restricts browser features (camera, microphone, geolocation, etc.)
    set_permissions_policy();
}

/**
 * Set Content Security Policy header
 *
 * Restricts sources for scripts, styles, images, etc.
 * Default policy for this project
 * Note: CSP policy may need adjustment based on actual third-party services used
 *
 * @return void
 */
function set_content_security_policy() {
    // Check environment to adjust CSP policy
    $environment = defined('ENVIRONMENT') ? ENVIRONMENT : 'production';

    // Base CSP directives as associative array
    $directives = [
        'default-src' => "'self'",                           // Only load resources from same origin
        'script-src' => "'self' 'unsafe-inline' https://unpkg.com", // Allow scripts from self, inline, Leaflet CDN
        'style-src' => "'self' 'unsafe-inline' https://fonts.googleapis.com https://unpkg.com", // Allow styles from self, inline, Google Fonts, Leaflet
        'img-src' => "'self' data: https:",                  // Allow images from self, data URIs, any HTTPS (includes map tiles)
        'font-src' => "'self' https://fonts.gstatic.com",    // Allow fonts from self and Google Fonts
        'connect-src' => "'self'",                           // Allow AJAX to self
        'frame-ancestors' => "'none'",                       // Prevent embedding (redundant with X-Frame-Options)
        'base-uri' => "'self'",                              // Restrict base tag to same origin
        'form-action' => "'self'",                           // Restrict form submissions to same origin
    ];

    // Add third-party domains for analytics and chat based on environment
    $third_party_domains = [
        'script-src' => " https://embed.tawk.to https://www.googletagmanager.com https://www.google-analytics.com",
        'connect-src' => " https://embed.tawk.to https://www.google-analytics.com https://unpkg.com"
    ];

    foreach ($third_party_domains as $directive => $domains) {
        $directives[$directive] .= $domains;
    }

    // Development environment allowances for local assets/tools
    if ($environment === 'development') {
        $local_sources = [
            'script-src' => " 'unsafe-eval' http://localhost http://localhost:* http://127.0.0.1:*",
            'style-src' => " http://localhost http://localhost:* http://127.0.0.1:*",
            'img-src' => " http://localhost http://localhost:* http://127.0.0.1:*",
            'font-src' => " http://localhost http://localhost:* http://127.0.0.1:*",
            'connect-src' => " http://localhost http://localhost:* http://127.0.0.1:*"
        ];

        foreach ($local_sources as $directive => $sources) {
            if (isset($directives[$directive])) {
                $directives[$directive] .= $sources;
            } else {
                $directives[$directive] = trim($sources);
            }
        }
    }

    // Build CSP header value by joining directive-value pairs
    $csp_parts = [];
    foreach ($directives as $directive => $value) {
        $csp_parts[] = "$directive $value";
    }
    $csp_value = implode('; ', $csp_parts);

    header("Content-Security-Policy: $csp_value");
}

/**
 * Set HSTS header
 *
 * Forces HTTPS for specified duration
 * Only set in production with working SSL certificate
 *
 * @return void
 */
function set_hsts_header() {
    // Only set HSTS in production with HTTPS
    $environment = defined('ENVIRONMENT') ? ENVIRONMENT : 'production';
    $is_https = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';

    if ($environment === 'production' && $is_https) {
        // 1 year (31536000 seconds) with includeSubDomains
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

/**
 * Set Permissions Policy header
 *
 * Restricts browser features (camera, microphone, geolocation, etc.)
 * Disables features not needed by the application
 *
 * @return void
 */
function set_permissions_policy() {
    // Disable unused features for better privacy
    $features = [
        'geolocation=()',
        'microphone=()',
        'camera=()',
        'payment=()',
        'usb=()',
        'magnetometer=()',
        'gyroscope=()',
        'accelerometer=()',
        'autoplay=(self)',
        'encrypted-media=(self)',
        'fullscreen=(self)',
        'picture-in-picture=(self)',
    ];

    $policy_value = implode(', ', $features);
    header("Permissions-Policy: $policy_value");
}

/**
 * Set Content-Type header
 *
 * Sets Content-Type header with charset
 * Default: text/html; charset=UTF-8
 * For JSON responses: set_content_type_header('application/json')
 *
 * @param string $type Content type
 * @param string $charset Character set
 * @return void
 */
function set_content_type_header($type = 'text/html', $charset = 'UTF-8') {
    header("Content-Type: $type; charset=$charset");
}

/**
 * Set cache control headers
 *
 * Sets cache control headers
 * Default: No caching (for authenticated pages)
 * For public pages: set_cache_headers('public, max-age=3600')
 * Also sets Pragma and Expires headers for compatibility
 *
 * @param string $cache_control Cache control value
 * @return void
 */
function set_cache_headers($cache_control = 'no-cache, no-store, must-revalidate') {
    header("Cache-Control: $cache_control");
    header('Pragma: no-cache');
    header('Expires: 0');
}

/**
 * Set CORS headers
 *
 * Sets CORS headers for API endpoints
 * Default: Allow all origins (use with caution)
 * For production: Specify exact origin(s)
 * Sets: Access-Control-Allow-Origin, Access-Control-Allow-Methods, Access-Control-Allow-Headers
 *
 * @param string $allowed_origin Allowed origin
 * @param string $allowed_methods Allowed HTTP methods
 * @param string $allowed_headers Allowed headers
 * @return void
 */
function set_cors_headers($allowed_origin = null, $allowed_methods = 'GET, POST, PUT, DELETE, OPTIONS', $allowed_headers = 'Content-Type, Authorization, X-Requested-With') {
    // If no origin specified, use the request origin or default to same-origin
    if ($allowed_origin === null) {
        $allowed_origin = $_SERVER['HTTP_ORIGIN'] ?? 'same-origin';
    }

    // If credentials are needed, echo back the specific Origin and set Vary: Origin
    if ($allowed_origin !== '*' && $allowed_origin !== 'same-origin') {
        header("Access-Control-Allow-Origin: $allowed_origin");
        header('Vary: Origin');
        header('Access-Control-Allow-Credentials: true');
    } else {
        // Keep wildcard origin without credentials
        header("Access-Control-Allow-Origin: *");
        // Don't set Access-Control-Allow-Credentials with wildcard origin
    }

    header("Access-Control-Allow-Methods: $allowed_methods");
    header("Access-Control-Allow-Headers: $allowed_headers");

    // Add preflight caching for better performance
    header('Access-Control-Max-Age: 86400'); // 24 hours

    // Handle preflight requests
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        header('HTTP/1.1 200 OK');
        exit;
    }
}

/**
 * Set custom security headers
 *
 * Allows setting additional custom headers
 *
 * @param array $headers Associative array of headers
 * @return void
 */
function set_custom_headers($headers) {
    foreach ($headers as $name => $value) {
        header("$name: $value");
    }
}

/*
 * Automatic Execution:
 *
 * At the bottom of the file, automatically call set_security_headers() so headers are set when file is included:
 */

// Automatically set security headers when this file is included
set_security_headers();
set_content_type_header();

/*
 * Environment-Specific Headers:
 *
 * Check ENVIRONMENT constant to adjust headers:
 * - Development: More permissive CSP for easier debugging
 * - Staging: Similar to production but may allow additional sources
 * - Production: Strict CSP, HSTS enabled
 */

/*
 * CSP Reporting (Optional):
 *
 * Add CSP reporting endpoint for monitoring violations:
 * - report-uri /csp-report.php in CSP header
 * - Create /public/csp-report.php to log violations
 * - Useful for detecting XSS attempts and CSP misconfigurations
 */

/*
 * Security Notes:
 * - Include this file at the very top of every page (before any output)
 * - HSTS should only be enabled in production with working SSL
 * - CSP policy may need adjustment based on third-party services
 * - Test CSP in development before deploying to production
 * - Use browser developer tools to check for CSP violations
 * - Some headers (X-Frame-Options, HSTS) can also be set in .htaccess
 * - PHP headers take precedence over .htaccess headers if both are set
 */

/*
 * Usage Examples:
 *
 * // Include at very top of HTML page:
 * <?php require_once '../includes/headers.php'; ?>
 * <!DOCTYPE html>
 * <html>
 * <!-- page content -->
 *
 * // Include at very top of API endpoint:
 * <?php
 * require_once '../includes/headers.php';
 * set_content_type_header('application/json');
 * set_cors_headers('https://yourdomain.com');
 *
 * // Customizing cache headers for public pages:
 * <?php
 * require_once '../includes/headers.php';
 * set_cache_headers('public, max-age=3600');
 *
 * // Setting JSON content type for API responses:
 * <?php
 * require_once '../includes/headers.php';
 * set_content_type_header('application/json');
 *
 * // Setting custom headers:
 * <?php
 * require_once '../includes/headers.php';
 * set_custom_headers([
 *     'X-Custom-Header' => 'CustomValue',
 *     'X-API-Version' => '1.0'
 * ]);
 */

/*
 * Testing Headers:
 *
 * Provide instructions for testing headers:
 * - Use browser developer tools (Network tab → Headers)
 * - Use online tools: securityheaders.com, observatory.mozilla.org
 * - Use curl: curl -I https://yourdomain.com
 * - Check for CSP violations in browser console
 */

/*
 * Integration with .htaccess:
 *
 * Note that some headers are also set in public/.htaccess.example.
 * PHP headers will override .htaccess headers if both are set.
 * Recommend using PHP headers for dynamic control (environment-specific)
 * and .htaccess for static headers.
 */

?>
