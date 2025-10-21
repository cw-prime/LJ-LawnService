<?php
/**
 * Admin Password Reset Script
 * SECURITY WARNING: Delete this file after use!
 *
 * This script resets the admin password to a new one.
 * Usage: Run this script once via browser, then DELETE IT immediately.
 */

// Prevent running in production
if (isset($_SERVER['HTTP_HOST']) && strpos($_SERVER['HTTP_HOST'], 'localhost') === false) {
    die('This script can only be run on localhost for security reasons.');
}

require_once __DIR__ . '/includes/config.php';

// New credentials (CHANGE THESE!)
$admin_email = 'lawrence@ljlawn.com';  // Change to your email
$new_password = 'NewAdmin2025!';       // Change to your desired password

// Connect to database
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

    // Hash the new password
    $password_hash = password_hash($new_password, PASSWORD_BCRYPT);

    // Check if admin user exists
    $stmt = $pdo->prepare("SELECT id, email, first_name, last_name FROM users WHERE email = ? OR role = 'admin' LIMIT 1");
    $stmt->execute([$admin_email]);
    $user = $stmt->fetch();

    if ($user) {
        // Update existing admin
        $stmt = $pdo->prepare("UPDATE users SET password_hash = ?, email = ?, status = 'active', email_verified = TRUE WHERE id = ?");
        $stmt->execute([$password_hash, $admin_email, $user['id']]);

        echo "<!DOCTYPE html>
<html>
<head>
    <title>Password Reset Success</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        .success { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 20px; border-radius: 5px; }
        .warning { background: #fff3cd; border: 1px solid #ffeaa7; color: #856404; padding: 20px; border-radius: 5px; margin-top: 20px; }
        .credentials { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0; font-family: monospace; }
        .danger { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 20px; border-radius: 5px; margin-top: 20px; font-weight: bold; }
    </style>
</head>
<body>
    <div class='success'>
        <h2>✓ Admin Password Reset Successful</h2>
        <p>The admin account has been updated.</p>
    </div>

    <div class='credentials'>
        <h3>New Admin Credentials:</h3>
        <p><strong>Email:</strong> {$admin_email}</p>
        <p><strong>Password:</strong> {$new_password}</p>
        <p><strong>Login URL:</strong> <a href='" . BASE_URL . "/auth/login.php'>" . BASE_URL . "/auth/login.php</a></p>
    </div>

    <div class='warning'>
        <h3>⚠️ Important Next Steps:</h3>
        <ol>
            <li>Copy the credentials above</li>
            <li>Login to the admin dashboard</li>
            <li>Change your password to something more secure</li>
            <li><strong>DELETE THIS FILE IMMEDIATELY:</strong> <code>reset-admin-password.php</code></li>
        </ol>
    </div>

    <div class='danger'>
        🚨 SECURITY WARNING: DELETE THIS FILE NOW!<br>
        This file poses a serious security risk if left on the server.
    </div>
</body>
</html>";

    } else {
        // Create new admin if none exists
        $stmt = $pdo->prepare("
            INSERT INTO users (email, password_hash, first_name, last_name, phone, role, status, email_verified)
            VALUES (?, ?, 'Admin', 'User', '314-258-3229', 'admin', 'active', TRUE)
        ");
        $stmt->execute([$admin_email, $password_hash]);

        echo "<!DOCTYPE html>
<html>
<head>
    <title>Admin Account Created</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        .success { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 20px; border-radius: 5px; }
        .credentials { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0; font-family: monospace; }
        .danger { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 20px; border-radius: 5px; margin-top: 20px; font-weight: bold; }
    </style>
</head>
<body>
    <div class='success'>
        <h2>✓ New Admin Account Created</h2>
        <p>A new admin account has been created successfully.</p>
    </div>

    <div class='credentials'>
        <h3>Admin Credentials:</h3>
        <p><strong>Email:</strong> {$admin_email}</p>
        <p><strong>Password:</strong> {$new_password}</p>
        <p><strong>Login URL:</strong> <a href='" . BASE_URL . "/auth/login.php'>" . BASE_URL . "/auth/login.php</a></p>
    </div>

    <div class='danger'>
        🚨 SECURITY WARNING: DELETE THIS FILE NOW!<br>
        Run: <code>rm /var/www/html/LJ-LawnService/reset-admin-password.php</code>
    </div>
</body>
</html>";
    }

} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
