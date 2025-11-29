<?php
/**
 * AJAX Endpoint: Update Appointment Status
 * 
 * This endpoint handles AJAX requests to update appointment status
 * from the admin panel.
 * 
 * Only accessible by admin users.
 */

// Define security constant
define('LJ_LAWN_SERVICE', true);

// Include required files
require_once __DIR__ . '/../../includes/headers.php';
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../includes/security.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';

// Initialize secure session (AJAX safe)
init_session();

// Require admin role
require_admin();

// Set JSON content type after authentication succeeds
header('Content-Type: application/json');

// Handle POST requests only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

// CSRF validation
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
    exit;
}

// Input validation
$appointment_id = sanitize_int($_POST['appointment_id'] ?? 0);
$new_status = validate_enum($_POST['new_status'] ?? '', ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled']);
$actual_cost = !empty($_POST['actual_cost']) ? sanitize_float($_POST['actual_cost']) : null;
$admin_notes = sanitize_string($_POST['admin_notes'] ?? '');

if (empty($appointment_id) || empty($new_status)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Missing required fields']);
    exit;
}

// Fetch current appointment
$current_appointment = fetch_one(
    "SELECT status FROM appointments WHERE id = ?",
    [$appointment_id]
);

if (!$current_appointment) {
    http_response_code(404);
    echo json_encode(['success' => false, 'error' => 'Appointment not found']);
    exit;
}

$old_status = $current_appointment['status'];

// Validate status transition
$valid_transitions = [
    'pending' => ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'],
    'confirmed' => ['confirmed', 'in_progress', 'completed', 'cancelled'],
    'in_progress' => ['in_progress', 'completed', 'cancelled'],
    'completed' => ['completed'],
    'cancelled' => ['cancelled']
];

if (!in_array($new_status, $valid_transitions[$old_status])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid status transition from ' . $old_status . ' to ' . $new_status]);
    exit;
}

// Prepare update data
$completed_at = ($new_status === 'completed') ? date('Y-m-d H:i:s') : null;

// Update appointment
try {
    if ($new_status === 'completed') {
        execute_update(
            "UPDATE appointments SET status = ?, actual_cost = ?, admin_notes = ?, completed_at = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?",
            [$new_status, $actual_cost, $admin_notes, $completed_at, $appointment_id]
        );
    } else {
        execute_update(
            "UPDATE appointments SET status = ?, actual_cost = ?, admin_notes = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?",
            [$new_status, $actual_cost, $admin_notes, $appointment_id]
        );
    }
    
    // Log admin action
    log_auth_event('appointment_status_updated', [
        'appointment_id' => $appointment_id,
        'old_status' => $old_status,
        'new_status' => $new_status,
        'admin_id' => get_current_user_id()
    ]);
    
    // Return success response
    echo json_encode([
        'success' => true,
        'message' => 'Status updated successfully',
        'new_status' => $new_status,
        'old_status' => $old_status
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
?>
