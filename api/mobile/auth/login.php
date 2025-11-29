<?php
/**
 * Mobile App Login Endpoint
 * POST /api/mobile/auth/login
 *
 * Request body:
 * {
 *   "email": "lawrence@example.com",
 *   "password": "password"
 * }
 *
 * Response:
 * {
 *   "success": true,
 *   "token": "jwt_token_here",
 *   "user": {
 *     "id": 1,
 *     "email": "lawrence@example.com",
 *     "name": "Lawrence Jackson",
 *     "role": "admin"
 *   }
 * }
 */

if (!defined('LJ_LAWN_SERVICE')) {
    die('Direct access not permitted');
}

// Get request body
$email = $requestBody['email'] ?? '';
$password = $requestBody['password'] ?? '';

// Validate input
if (empty($email) || empty($password)) {
    sendError('Email and password are required', 400);
}

try {
    $pdo = get_db();

    // Find user by email
    $stmt = $pdo->prepare("
        SELECT id, email, password, name, role
        FROM users
        WHERE email = ? AND role = 'admin'
    ");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        sendError('Invalid credentials', 401);
    }

    // Verify password
    if (!password_verify($password, $user['password'])) {
        sendError('Invalid credentials', 401);
    }

    // Generate JWT token
    $token = generateJWT($user['id'], $user['email'], $user['name']);

    // Update last login time
    $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
    $stmt->execute([$user['id']]);

    // Return success with token
    sendResponse([
        'success' => true,
        'token' => $token,
        'user' => [
            'id' => (int)$user['id'],
            'email' => $user['email'],
            'name' => $user['name'],
            'role' => $user['role']
        ]
    ]);

} catch (Exception $e) {
    error_log("Login error: " . $e->getMessage());
    sendError('Login failed', 500);
}
