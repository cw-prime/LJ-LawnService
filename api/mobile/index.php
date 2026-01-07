<?php
/**
 * Mobile App API Router
 * Entry point for all mobile API requests
 */

// Security headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Define constant to allow access
define('LJ_LAWN_SERVICE', true);

// Include required files
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/schema.php';
require_once __DIR__ . '/auth/middleware.php';

// Ensure the DB schema supports the mobile API (additive only).
try {
    ensureMobileSchema(get_db());
} catch (Exception $e) {
    error_log('Mobile schema ensure failed: ' . $e->getMessage());
    // Continue; endpoint handlers will return their normal errors if needed.
}

// Get request method and path
$method = $_SERVER['REQUEST_METHOD'];
$path = $_SERVER['PATH_INFO'] ?? $_SERVER['REQUEST_URI'];

// Remove query string if present
$path = strtok($path, '?');

// Remove /LJ-LawnService prefix if present (for Apache subdirectory installs)
$path = preg_replace('#^/LJ-LawnService#', '', $path);

// Remove /api/mobile prefix if present
$path = preg_replace('#^/api/mobile#', '', $path);

// Parse request body for POST/PUT requests
$requestBody = null;
if (in_array($method, ['POST', 'PUT', 'PATCH'])) {
    $rawBody = file_get_contents('php://input');
    $requestBody = json_decode($rawBody, true);
}

// Response helper function
function sendResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode($data);
    exit();
}

// Error handler function
function sendError($message, $statusCode = 400) {
    http_response_code($statusCode);
    echo json_encode([
        'success' => false,
        'error' => $message
    ]);
    exit();
}

// Route the request
try {
    // Authentication endpoints (no auth required)
    if ($path === '/auth/login' && $method === 'POST') {
        require_once __DIR__ . '/auth/login.php';
        exit();
    }

    if ($path === '/auth/refresh' && $method === 'POST') {
        require_once __DIR__ . '/auth/refresh.php';
        exit();
    }

    // All other endpoints require authentication
    $user = authenticateRequest();

    // Jobs endpoints
    if (preg_match('#^/jobs/today$#', $path) && $method === 'GET') {
        require_once __DIR__ . '/jobs/today.php';
        exit();
    }

    if (preg_match('#^/jobs/(\d+)$#', $path, $matches) && $method === 'GET') {
        $jobId = $matches[1];
        require_once __DIR__ . '/jobs/details.php';
        exit();
    }

    if (preg_match('#^/jobs/(\d+)/check-in$#', $path, $matches) && $method === 'POST') {
        $jobId = $matches[1];
        require_once __DIR__ . '/jobs/check-in.php';
        exit();
    }

    if (preg_match('#^/jobs/(\d+)/complete$#', $path, $matches) && $method === 'POST') {
        $jobId = $matches[1];
        require_once __DIR__ . '/jobs/complete.php';
        exit();
    }

    // Notification endpoint
    if (preg_match('#^/jobs/(\d+)/notify-arrival$#', $path, $matches) && $method === 'POST') {
        $jobId = $matches[1];
        require_once __DIR__ . '/notifications/arrival.php';
        exit();
    }

    // Photo endpoints
    if (preg_match('#^/jobs/(\d+)/photos$#', $path, $matches) && $method === 'GET') {
        $jobId = $matches[1];
        require_once __DIR__ . '/photos/list.php';
        exit();
    }

    if (preg_match('#^/jobs/(\d+)/photos$#', $path, $matches) && $method === 'POST') {
        $jobId = $matches[1];
        require_once __DIR__ . '/photos/upload.php';
        exit();
    }

    if (preg_match('#^/photos/(\d+)$#', $path, $matches) && $method === 'DELETE') {
        $photoId = $matches[1];
        require_once __DIR__ . '/photos/delete.php';
        exit();
    }

    // Invoice endpoints
    if (preg_match('#^/jobs/(\d+)/invoice$#', $path, $matches) && $method === 'GET') {
        $jobId = $matches[1];
        require_once __DIR__ . '/invoices/get.php';
        exit();
    }

    if (preg_match('#^/jobs/(\d+)/invoice$#', $path, $matches) && $method === 'POST') {
        $jobId = $matches[1];
        require_once __DIR__ . '/invoices/create.php';
        exit();
    }

    if (preg_match('#^/invoices/(\d+)/send-sms$#', $path, $matches) && $method === 'POST') {
        $invoiceId = $matches[1];
        require_once __DIR__ . '/invoices/send-sms.php';
        exit();
    }

    if (preg_match('#^/invoices/(\d+)/send-email$#', $path, $matches) && $method === 'POST') {
        $invoiceId = $matches[1];
        require_once __DIR__ . '/invoices/send-email.php';
        exit();
    }

    if ($path === '/invoices/unpaid' && $method === 'GET') {
        require_once __DIR__ . '/invoices/unpaid.php';
        exit();
    }

    // Dashboard endpoints
    if ($path === '/dashboard/summary' && $method === 'GET') {
        require_once __DIR__ . '/dashboard/summary.php';
        exit();
    }

    if ($path === '/dashboard/revenue' && $method === 'GET') {
        require_once __DIR__ . '/dashboard/revenue.php';
        exit();
    }

    if ($path === '/dashboard/weekly' && $method === 'GET') {
        require_once __DIR__ . '/dashboard/weekly.php';
        exit();
    }

    // Settings endpoint
    if ($path === '/settings/profile' && $method === 'GET') {
        require_once __DIR__ . '/settings/profile.php';
        exit();
    }

    // Stripe webhook (no auth required, verified by Stripe signature)
    if ($path === '/stripe/webhook' && $method === 'POST') {
        require_once __DIR__ . '/stripe/webhook.php';
        exit();
    }

    // Route not found
    sendError('Endpoint not found', 404);

} catch (Exception $e) {
    error_log("Mobile API Error: " . $e->getMessage());
    sendError('Internal server error: ' . $e->getMessage(), 500);
}
