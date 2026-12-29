<?php
if (!defined('LJ_LAWN_SERVICE')) define('LJ_LAWN_SERVICE', true);
require_once __DIR__ . '/../includes/headers.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/email.php';
require_once __DIR__ . '/../includes/settings.php';

// Ensure table exists without requiring CREATE privileges if already installed.
try {
    fetch_one("SELECT 1 FROM job_applications LIMIT 1", []);
} catch (Exception $e) {
    execute_update("CREATE TABLE job_applications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(180) NOT NULL,
        email VARCHAR(180) NOT NULL,
        phone VARCHAR(50) NOT NULL,
        role VARCHAR(120) NOT NULL,
        availability VARCHAR(120) DEFAULT NULL,
        experience TEXT,
        resume_url TEXT,
        status ENUM('new','contacted','interviewed','hired','archived') DEFAULT 'new',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /');
    exit;
}

$full_name = sanitize_string($_POST['full_name'] ?? '');
$email = sanitize_string($_POST['email'] ?? '');
$phone = sanitize_string($_POST['phone'] ?? '');
$role = sanitize_string($_POST['role'] ?? '');
$availability = sanitize_string($_POST['availability'] ?? '');
$experience = sanitize_string($_POST['experience'] ?? '');
$resume_url = sanitize_string($_POST['resume_url'] ?? '');

if (!$full_name || !$email || !$phone || !$role) {
    header('Location: /?applied=0');
    exit;
}

execute_insert(
    "INSERT INTO job_applications (full_name, email, phone, role, availability, experience, resume_url) VALUES (?, ?, ?, ?, ?, ?, ?)",
    [$full_name, $email, $phone, $role, $availability, $experience, $resume_url]
);

// Send admin email notification if configured
$admin_email = get_setting('business_email', BUSINESS_EMAIL ?? ''); 
if (validate_email($admin_email)) {
    $subject = 'New Job Applicant: ' . $full_name;
    $lines = [
        'Name: ' . $full_name,
        'Email: ' . $email,
        'Phone: ' . $phone,
        'Role: ' . $role,
        'Availability: ' . ($availability ?: 'Not provided'),
        'Experience/Notes: ' . ($experience ?: 'Not provided'),
        'Resume URL: ' . ($resume_url ?: 'Not provided'),
    ];
    $body = implode("<br>", array_map('htmlspecialchars', $lines));
    send_email($admin_email, $subject, $body, strip_tags(str_replace('<br>', "\n", $body)));
}

if (defined('LJ_REDESIGN')) {
    $_SESSION['application_received'] = true;
    header('Location: ' . (defined('LJ_PRIMARY_ROUTE') ? '/careers' : 'careers.php') . '#apply', true, 303);
} else {
    header('Location: /?applied=1');
}
exit;
