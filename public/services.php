<?php
/**
 * Services Page - Lawrence Jackson Lawn Service
 * Dynamic block rendering with fallback service cards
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
$page_title = 'Professional Lawn Care Services | Lawrence Jackson Lawn Service';
$meta_description = 'Comprehensive lawn care services in St. Louis: lawn mowing, fertilization, aeration, and weed control. Expert care for beautiful, healthy lawns.';

$services_sections = get_page_sections('services', 'published');

$fallback_services = [
    [
        'name' => 'Lawn Mowing',
        'tagline' => 'Professional mowing for a manicured lawn',
        'price' => 'Starting at $35',
        'items' => [
            'Precision mowing, edging, and trimming',
            'Grass height adjusted for optimal health',
            'Clean-up of clippings from hard surfaces'
        ]
    ],
    [
        'name' => 'Fertilization',
        'tagline' => 'Custom programs for vibrant, healthy lawns',
        'price' => 'Starting at $50',
        'items' => [
            'Soil analysis and seasonal treatments',
            'Premium slow-release fertilizers',
            'Weed control as needed'
        ]
    ],
    [
        'name' => 'Aeration',
        'tagline' => 'Relieve compaction and boost root growth',
        'price' => 'Starting at $75',
        'items' => [
            'Core aeration with professional equipment',
            'Improves water and nutrient absorption',
            'Best paired with overseeding'
        ]
    ],
    [
        'name' => 'Weed Control',
        'tagline' => 'Pre- and post-emergent treatments',
        'price' => 'Starting at $40',
        'items' => [
            'Targeted weed identification and treatment',
            'Family- and pet-safe once dry',
            'Seasonal programs available'
        ]
    ],
];

// The subdirectory preview sets its own page identifier before loading this controller.
if (!defined('LJ_REDESIGN')) {
    define('LJ_PRIMARY_ROUTE', true);
    define('LJ_REDESIGN', 'services');
}
require __DIR__ . '/../includes/redesign/page.php';
