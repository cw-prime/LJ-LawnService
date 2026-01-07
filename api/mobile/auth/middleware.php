<?php
/**
 * JWT Authentication Middleware
 * Validates JWT tokens for mobile app API requests
 */

/**
 * Authenticate request using JWT token
 * Returns authenticated user data or sends error response
 */
function authenticateRequest() {
    $headers = function_exists('getallheaders') ? getallheaders() : [];
    $authHeader =
        $headers['Authorization'] ??
        $headers['authorization'] ??
        ($_SERVER['HTTP_AUTHORIZATION'] ?? '') ??
        ($_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '');

    if (empty($authHeader)) {
        sendError('Authorization header missing', 401);
    }

    // Extract token from "Bearer <token>"
    if (!preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
        sendError('Invalid authorization header format', 401);
    }

    $token = $matches[1];

    try {
        $userData = validateJWT($token);
        return $userData;
    } catch (Exception $e) {
        sendError('Invalid or expired token: ' . $e->getMessage(), 401);
    }
}

/**
 * Validate JWT token and return user data
 */
function validateJWT($token) {
    // Split token into parts
    $parts = explode('.', $token);

    if (count($parts) !== 3) {
        throw new Exception('Invalid token format');
    }

    list($headerEncoded, $payloadEncoded, $signatureEncoded) = $parts;

    // Decode header and payload
    $header = json_decode(base64_decode(strtr($headerEncoded, '-_', '+/')), true);
    $payload = json_decode(base64_decode(strtr($payloadEncoded, '-_', '+/')), true);

    if (!$header || !$payload) {
        throw new Exception('Invalid token encoding');
    }

    // Verify signature
    $signature = base64_decode(strtr($signatureEncoded, '-_', '+/'));
    $expectedSignature = hash_hmac('sha256', "$headerEncoded.$payloadEncoded", JWT_SECRET, true);

    if (!hash_equals($signature, $expectedSignature)) {
        throw new Exception('Invalid token signature');
    }

    // Check expiration
    if (isset($payload['exp']) && time() > $payload['exp']) {
        throw new Exception('Token expired');
    }

    // Verify user exists and is admin/owner
    $pdo = get_db();
    $stmt = $pdo->prepare("SELECT id, email, first_name, last_name, role FROM users WHERE id = ? AND role = 'admin'");
    $stmt->execute([$payload['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        throw new Exception('User not found or unauthorized');
    }

    // Combine name for compatibility
    $user['name'] = trim($user['first_name'] . ' ' . $user['last_name']);

    return $user;
}

/**
 * Generate JWT token for user
 */
function generateJWT($userId, $email, $name) {
    $header = [
        'typ' => 'JWT',
        'alg' => 'HS256'
    ];

    $payload = [
        'user_id' => $userId,
        'email' => $email,
        'name' => $name,
        'iat' => time(),
        'exp' => time() + (7 * 24 * 60 * 60) // 7 days
    ];

    $headerEncoded = rtrim(strtr(base64_encode(json_encode($header)), '+/', '-_'), '=');
    $payloadEncoded = rtrim(strtr(base64_encode(json_encode($payload)), '+/', '-_'), '=');

    $signature = hash_hmac('sha256', "$headerEncoded.$payloadEncoded", JWT_SECRET, true);
    $signatureEncoded = rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');

    return "$headerEncoded.$payloadEncoded.$signatureEncoded";
}
