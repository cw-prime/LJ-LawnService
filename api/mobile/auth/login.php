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

// Debug logging (avoid logging passwords)
if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
    error_log("Login request - email: " . ($requestBody['email'] ?? ''));
}

// Get request body
$email = $requestBody['email'] ?? '';
$password = $requestBody['password'] ?? '';

// Validate input
if (empty($email) || empty($password)) {
    error_log("Login validation failed - email: '$email', password empty: " . (empty($password) ? 'yes' : 'no'));
    sendError('Email and password are required', 400);
}

try {
    $pdo = get_db();

    // Find user by email
    $stmt = $pdo->prepare("
        SELECT id, email, password_hash, first_name, last_name, role
        FROM users
        WHERE email = ? AND role = 'admin'
    ");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        sendError('Invalid credentials', 401);
    }

    // Verify password
    if (!password_verify($password, $user['password_hash'])) {
        sendError('Invalid credentials', 401);
    }

    // Combine name
    $fullName = trim($user['first_name'] . ' ' . $user['last_name']);

    // Generate JWT token
    $token = generateJWT($user['id'], $user['email'], $fullName);

    // Update last login time (portable across DB engines)
    $now = date('Y-m-d H:i:s');
    $stmt = $pdo->prepare("UPDATE users SET last_login = ? WHERE id = ?");
    $stmt->execute([$now, $user['id']]);

    // Return success with token
    sendResponse([
        'success' => true,
        'token' => $token,
        'user' => [
            'id' => (int)$user['id'],
            'email' => $user['email'],
            'name' => $fullName,
            'role' => $user['role']
        ]
    ]);

} catch (Exception $e) {
    error_log("Login error: " . $e->getMessage());
    sendError('Login failed', 500);
}
