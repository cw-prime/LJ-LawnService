<?php
/**
 * Careers Page - Lawrence Jackson Lawn Service
 * Job application form and career information
 */

// Define security constant
define('LJ_LAWN_SERVICE', true);

// Include security headers
require_once __DIR__ . '/../includes/headers.php';

// Include configuration
require_once __DIR__ . '/../includes/config.php';

// Include helpers
require_once __DIR__ . '/../includes/settings.php';

// Load career positions from settings
$defaults = [
    'careers_position_1_title' => 'Lawn Technician',
    'careers_position_1_description' => 'Full-time and seasonal',
    'careers_position_2_title' => 'Crew Lead',
    'careers_position_2_description' => 'Leadership experience preferred',
    'careers_position_3_title' => 'Seasonal Helper',
    'careers_position_3_description' => 'Spring through fall',
    'careers_position_4_title' => '',
    'careers_position_4_description' => '',
    'careers_position_5_title' => '',
    'careers_position_5_description' => '',
];

$career_settings = get_settings(array_keys($defaults), $defaults);

// Build positions array (only include positions with titles)
$positions = [];
for ($i = 1; $i <= 5; $i++) {
    $title = $career_settings["careers_position_{$i}_title"];
    if (!empty($title)) {
        $positions[] = [
            'title' => $title,
            'description' => $career_settings["careers_position_{$i}_description"]
        ];
    }
}

// Set page-specific variables
$page_title = 'Careers - Join Our Team | Lawrence Jackson Lawn Service';
$meta_description = 'See open positions with Lawrence Jackson Lawn Service in St. Louis and apply to join the crew.';

// The subdirectory preview sets its own page identifier before loading this controller.
if (!defined('LJ_REDESIGN')) {
    define('LJ_PRIMARY_ROUTE', true);
    define('LJ_REDESIGN', 'careers');
}

require_once __DIR__ . '/../includes/auth.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] ?? '';
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $application_error = 'Your form expired. Please try again.';
    } elseif (!in_array($role, array_column($positions, 'title'), true)) {
        $application_error = 'Please choose one of the current openings.';
    } elseif (trim($_POST['full_name'] ?? '') === '' || !validate_email($_POST['email'] ?? '') || !validate_phone($_POST['phone'] ?? '')) {
        $application_error = 'Check your name, email and phone number.';
    } else {
        require __DIR__ . '/apply-career.php';
        return;
    }
}
$csrf_token = get_csrf_token();
require __DIR__ . '/../includes/redesign/page.php';
