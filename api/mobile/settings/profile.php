<?php
/**
 * Get Owner Profile Settings
 * GET /api/mobile/settings/profile
 *
 * Response:
 * {
 *   "success": true,
 *   "profile": {
 *     "id": 1,
 *     "name": "Lawrence Jackson",
 *     "email": "lawrence@example.com",
 *     "phone": "314-258-3229",
 *     "business_name": "Lawrence Jackson Lawn Service",
 *     "business_phone": "314-258-3229",
 *     "business_address": "123 Main St, St. Louis, MO 63101"
 *   }
 * }
 */

if (!defined('LJ_LAWN_SERVICE')) {
    die('Direct access not permitted');
}

try {
    // User is already authenticated via middleware
    // $user contains the authenticated user data

    sendResponse([
        'success' => true,
        'profile' => [
            'id' => (int)$user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'business_name' => BUSINESS_NAME,
            'business_phone' => BUSINESS_PHONE,
            'business_address' => BUSINESS_ADDRESS
        ]
    ]);

} catch (Exception $e) {
    error_log("Get profile error: " . $e->getMessage());
    sendError('Failed to retrieve profile', 500);
}
