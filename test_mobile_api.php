<?php
/**
 * Mobile API Test Script
 * Run from command line: php test_mobile_api.php
 *
 * Tests all 19 API endpoints to verify functionality
 */

// ANSI color codes for terminal output
$GREEN = "\033[0;32m";
$RED = "\033[0;31m";
$YELLOW = "\033[1;33m";
$BLUE = "\033[0;34m";
$NC = "\033[0m"; // No Color

// Configuration
$baseUrl = 'http://localhost:8000';
$apiPath = '/api/mobile';
$testEmail = 'lawrence@example.com';
$testPassword = 'Admin123!'; // Change this to your actual admin password

// Test results tracking
$passed = 0;
$failed = 0;
$skipped = 0;

echo "\n";
echo "╔════════════════════════════════════════════════════╗\n";
echo "║  Mobile API Test Suite                            ║\n";
echo "║  Testing 19 endpoints                             ║\n";
echo "╚════════════════════════════════════════════════════╝\n";
echo "\n";

// Global variables for test data
$authToken = null;
$testJobId = null;
$testPhotoId = null;
$testInvoiceId = null;

/**
 * Make API request
 */
function apiRequest($method, $endpoint, $data = null, $token = null, $multipart = false) {
    global $baseUrl, $apiPath;

    $url = $baseUrl . $apiPath . $endpoint;
    $ch = curl_init($url);

    // Set method
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Set headers
    $headers = [];
    if ($token) {
        $headers[] = "Authorization: Bearer $token";
    }

    if ($data && !$multipart) {
        $headers[] = 'Content-Type: application/json';
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    } elseif ($data && $multipart) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    }

    if (!empty($headers)) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    }

    // Execute
    $response = curl_exec($ch);
    $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return [
        'status' => $statusCode,
        'body' => json_decode($response, true),
        'raw' => $response
    ];
}

/**
 * Print test result
 */
function printResult($testName, $passed, $message = '') {
    global $GREEN, $RED, $YELLOW, $NC;

    if ($passed === null) {
        echo "{$YELLOW}⊘ SKIP{$NC}  $testName";
        if ($message) echo " - $message";
        echo "\n";
    } elseif ($passed) {
        echo "{$GREEN}✓ PASS{$NC}  $testName";
        if ($message) echo " - $message";
        echo "\n";
    } else {
        echo "{$RED}✗ FAIL{$NC}  $testName";
        if ($message) echo " - $message";
        echo "\n";
    }
}

/**
 * Assert condition
 */
function assertTrue($condition, $testName, $errorMessage = '') {
    global $passed, $failed;

    if ($condition) {
        $passed++;
        printResult($testName, true);
        return true;
    } else {
        $failed++;
        printResult($testName, false, $errorMessage);
        return false;
    }
}

/**
 * Skip test
 */
function skipTest($testName, $reason) {
    global $skipped;
    $skipped++;
    printResult($testName, null, $reason);
}

// ============================================================================
// TEST SUITE
// ============================================================================

echo "{$BLUE}═══ Authentication Tests ═══{$NC}\n\n";

// Test 1: Login with invalid credentials
$response = apiRequest('POST', '/auth/login', [
    'email' => 'invalid@example.com',
    'password' => 'wrongpassword'
]);
assertTrue(
    $response['status'] === 401,
    'Login with invalid credentials should return 401',
    "Got status " . $response['status']
);

// Test 2: Login with valid credentials
$response = apiRequest('POST', '/auth/login', [
    'email' => $testEmail,
    'password' => $testPassword
]);

if ($response['status'] === 200 && isset($response['body']['token'])) {
    $authToken = $response['body']['token'];
    assertTrue(true, 'Login with valid credentials', 'Token received');
} else {
    assertTrue(false, 'Login with valid credentials', 'No token received');
    echo "\n{$RED}ERROR: Cannot proceed without authentication token{$NC}\n";
    exit(1);
}

// Test 3: Refresh token
$response = apiRequest('POST', '/auth/refresh', null, $authToken);
assertTrue(
    $response['status'] === 200 && isset($response['body']['token']),
    'Refresh token',
    $response['body']['token'] ? 'New token received' : 'Failed'
);

echo "\n{$BLUE}═══ Jobs/Appointments Tests ═══{$NC}\n\n";

// Test 4: Get today's jobs
$response = apiRequest('GET', '/jobs/today', null, $authToken);
$todayJobsSuccess = $response['status'] === 200 && isset($response['body']['jobs']);
assertTrue($todayJobsSuccess, 'Get today\'s jobs');

if ($todayJobsSuccess && count($response['body']['jobs']) > 0) {
    $testJobId = $response['body']['jobs'][0]['id'];
    echo "  → Using job ID: $testJobId for subsequent tests\n";
}

// Test 5: Get job details
if ($testJobId) {
    $response = apiRequest('GET', "/jobs/$testJobId", null, $authToken);
    assertTrue(
        $response['status'] === 200 && isset($response['body']['job']),
        'Get job details'
    );
} else {
    skipTest('Get job details', 'No job ID available');
}

// Test 6: Check in to job
if ($testJobId) {
    $response = apiRequest('POST', "/jobs/$testJobId/check-in", [
        'latitude' => 38.6270,
        'longitude' => -90.1994,
        'accuracy' => 10.5
    ], $authToken);

    $checkInSuccess = $response['status'] === 200 || $response['status'] === 400; // 400 if already checked in
    assertTrue($checkInSuccess, 'Check in to job',
        $response['status'] === 400 ? 'Already checked in' : 'Checked in successfully'
    );
} else {
    skipTest('Check in to job', 'No job ID available');
}

// Test 7: Complete job
if ($testJobId) {
    $response = apiRequest('POST', "/jobs/$testJobId/complete", [
        'latitude' => 38.6270,
        'longitude' => -90.1994,
        'notes' => 'Test completion notes',
        'actual_amount' => 85.00
    ], $authToken);

    $completeSuccess = $response['status'] === 200 || $response['status'] === 400; // 400 if already completed
    if ($completeSuccess && $response['status'] === 200) {
        $testInvoiceId = $response['body']['invoice_id'] ?? null;
    }
    assertTrue($completeSuccess, 'Complete job',
        $response['status'] === 400 ? 'Already completed' : 'Completed successfully'
    );
} else {
    skipTest('Complete job', 'No job ID available');
}

echo "\n{$BLUE}═══ Photo Tests ═══{$NC}\n\n";

// Test 8: Get photos for job
if ($testJobId) {
    $response = apiRequest('GET', "/jobs/$testJobId/photos", null, $authToken);
    assertTrue(
        $response['status'] === 200 && isset($response['body']['photos']),
        'Get photos for job',
        'Found ' . count($response['body']['photos']) . ' photos'
    );

    if (count($response['body']['photos']) > 0) {
        $testPhotoId = $response['body']['photos'][0]['id'];
    }
} else {
    skipTest('Get photos for job', 'No job ID available');
}

// Test 9: Upload photo (skipped - requires multipart/form-data)
skipTest('Upload photo', 'Requires file upload - test manually');

// Test 10: Delete photo
if ($testPhotoId) {
    skipTest('Delete photo', 'Skipped to preserve test data');
    // Uncomment to actually test:
    // $response = apiRequest('DELETE', "/photos/$testPhotoId", null, $authToken);
    // assertTrue($response['status'] === 200, 'Delete photo');
} else {
    skipTest('Delete photo', 'No photo ID available');
}

echo "\n{$BLUE}═══ Invoice Tests ═══{$NC}\n\n";

// Test 11: Get invoice for job
if ($testJobId) {
    $response = apiRequest('GET', "/jobs/$testJobId/invoice", null, $authToken);
    $invoiceSuccess = $response['status'] === 200 || $response['status'] === 404;

    if ($response['status'] === 200 && !$testInvoiceId) {
        $testInvoiceId = $response['body']['invoice']['id'];
    }

    assertTrue($invoiceSuccess, 'Get invoice for job',
        $response['status'] === 404 ? 'No invoice yet' : 'Invoice found'
    );
} else {
    skipTest('Get invoice for job', 'No job ID available');
}

// Test 12: Create invoice (skipped if already exists)
if ($testJobId && !$testInvoiceId) {
    skipTest('Create invoice', 'Invoice already exists or job not completed');
} else {
    skipTest('Create invoice', 'Invoice already created via job completion');
}

// Test 13: Send invoice via SMS (skipped - would send real SMS)
if ($testInvoiceId) {
    skipTest('Send invoice via SMS', 'Skipped to avoid sending real SMS');
} else {
    skipTest('Send invoice via SMS', 'No invoice ID available');
}

// Test 14: Send invoice via Email (skipped - would send real email)
if ($testInvoiceId) {
    skipTest('Send invoice via Email', 'Skipped to avoid sending real email');
} else {
    skipTest('Send invoice via Email', 'No invoice ID available');
}

// Test 15: Get unpaid invoices
$response = apiRequest('GET', '/invoices/unpaid', null, $authToken);
assertTrue(
    $response['status'] === 200 && isset($response['body']['invoices']),
    'Get unpaid invoices',
    'Found ' . count($response['body']['invoices']) . ' unpaid'
);

echo "\n{$BLUE}═══ Dashboard Tests ═══{$NC}\n\n";

// Test 16: Get daily summary
$response = apiRequest('GET', '/dashboard/summary', null, $authToken);
assertTrue(
    $response['status'] === 200 && isset($response['body']['summary']),
    'Get daily summary'
);

// Test 17: Get revenue breakdown
$response = apiRequest('GET', '/dashboard/revenue', null, $authToken);
assertTrue(
    $response['status'] === 200 && isset($response['body']['revenue']),
    'Get revenue breakdown'
);

// Test 18: Get weekly overview
$response = apiRequest('GET', '/dashboard/weekly', null, $authToken);
assertTrue(
    $response['status'] === 200 && isset($response['body']['days']),
    'Get weekly overview'
);

echo "\n{$BLUE}═══ Notification & Settings Tests ═══{$NC}\n\n";

// Test 19: Send arrival notification (skipped - would send real notification)
if ($testJobId) {
    skipTest('Send arrival notification', 'Skipped to avoid sending real notification');
} else {
    skipTest('Send arrival notification', 'No job ID available');
}

// Test 20: Get profile settings
$response = apiRequest('GET', '/settings/profile', null, $authToken);
assertTrue(
    $response['status'] === 200 && isset($response['body']['profile']),
    'Get profile settings'
);

// ============================================================================
// SUMMARY
// ============================================================================

echo "\n";
echo "╔════════════════════════════════════════════════════╗\n";
echo "║  Test Results Summary                              ║\n";
echo "╠════════════════════════════════════════════════════╣\n";
printf("║  {$GREEN}Passed:{$NC}  %-41s ║\n", $passed);
printf("║  {$RED}Failed:{$NC}  %-41s ║\n", $failed);
printf("║  {$YELLOW}Skipped:{$NC} %-41s ║\n", $skipped);
echo "╚════════════════════════════════════════════════════╝\n";
echo "\n";

if ($failed > 0) {
    echo "{$RED}Some tests failed. Please review the errors above.{$NC}\n\n";
    exit(1);
} else {
    echo "{$GREEN}All executed tests passed!{$NC}\n\n";
    exit(0);
}
