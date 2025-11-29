<?php
/**
 * Mobile App Token Refresh Endpoint
 * POST /api/mobile/auth/refresh
 *
 * Headers:
 * Authorization: Bearer <old_token>
 *
 * Response:
 * {
 *   "success": true,
 *   "token": "new_jwt_token_here"
 * }
 */

if (!defined('LJ_LAWN_SERVICE')) {
    die('Direct access not permitted');
}

try {
    // Authenticate with existing token
    $user = authenticateRequest();

    // Generate new token
    $newToken = generateJWT($user['id'], $user['email'], $user['name']);

    sendResponse([
        'success' => true,
        'token' => $newToken
    ]);

} catch (Exception $e) {
    error_log("Token refresh error: " . $e->getMessage());
    sendError('Token refresh failed', 401);
}
