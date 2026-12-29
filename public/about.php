<?php
/**
 * About Page - Lawrence Jackson Lawn Service
 * Founder story layout with company information
 * Based on design/code-exports/02-about/about-variant-1.html
 */

// Define security constant
define('LJ_LAWN_SERVICE', true);

// Include security headers
require_once __DIR__ . '/../includes/headers.php';

// Include configuration
require_once __DIR__ . '/../includes/config.php';

// Content helpers
require_once __DIR__ . '/../includes/content.php';

// Set page-specific variables
$page_title = 'About Lawrence Jackson Lawn Service | St. Louis Lawn Care Experts';
$meta_description = 'Learn about Lawrence Jackson Lawn Service, your trusted St. Louis lawn care experts since 2013. Discover our mission, values, and commitment to quality lawn care.';

$about_sections = get_page_sections('about', 'published');

// The subdirectory preview sets its own page identifier before loading this controller.
if (!defined('LJ_REDESIGN')) {
    define('LJ_PRIMARY_ROUTE', true);
    define('LJ_REDESIGN', 'about');
}
require __DIR__ . '/../includes/redesign/page.php';
