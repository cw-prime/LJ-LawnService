<?php
define('LJ_LAWN_SERVICE', true);
require_once __DIR__ . '/../includes/headers.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/security.php';

// Ensure table exists
execute_update("CREATE TABLE IF NOT EXISTS job_applications (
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

header('Location: /?applied=1');
exit;
