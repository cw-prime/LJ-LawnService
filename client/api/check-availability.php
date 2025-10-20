<?php
/**
 * Availability Check API Endpoint
 *
 * Purpose: AJAX endpoint for real-time availability checking
 * Dependencies: Requires 'auth.php', 'security.php', 'db.php' for authentication and database operations
 * Usage: Called by booking-wizard.js to check appointment availability
 *
 * @author Lawrence Jackson Lawn Service - Phase 7: Appointment Booking System
 * @version 1.0
 */

// Define security constant
define('LJ_LAWN_SERVICE', true);

// Include required files
require_once '../../includes/headers.php';
require_once '../../includes/config.php';
require_once '../../includes/session.php';
require_once '../../includes/auth.php';
require_once '../../includes/db.php';
require_once '../../includes/security.php';

// Set content type to JSON
header('Content-Type: application/json');

// Initialize session
init_session();

// Require login to check availability
require_login();

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Only allow GET and POST requests
if (!in_array($method, ['GET', 'POST'])) {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Method not allowed'
    ]);
    exit;
}

// Get date and time from request
$date = $_GET['date'] ?? $_POST['date'] ?? '';
$time = $_GET['time'] ?? $_POST['time'] ?? '';

// Validate inputs
$errors = [];

if (empty($date) || !validate_date($date, 'Y-m-d')) {
    $errors[] = 'Invalid date format';
}

if (empty($time) || !validate_time($time, 'H:i')) {
    // Try H:i:s format as well
    if (!validate_time($time, 'H:i:s')) {
        $errors[] = 'Invalid time format';
    } else {
        // Convert H:i:s to H:i for consistency
        $time = substr($time, 0, 5);
    }
}

// If validation errors, return error response
if (!empty($errors)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => implode(', ', $errors)
    ]);
    exit;
}

try {
    // Check if date is in the past
    if (strtotime($date) < strtotime('today')) {
        echo json_encode([
            'success' => true,
            'available' => false,
            'message' => 'Cannot book appointments in the past'
        ]);
        exit;
    }

    // Check availability in database
    $availabilityCheck = fetch_one(
        "SELECT COUNT(*) as conflict_count FROM appointments
         WHERE appointment_date = ? AND appointment_time = ?
         AND status IN ('pending', 'confirmed', 'in_progress')",
        [$date, $time . ':00']  // Add seconds for database format
    );

    $conflictCount = $availabilityCheck['conflict_count'] ?? 0;
    $isAvailable = $conflictCount === 0;

    // Get available time slots for the same day (optional enhancement)
    $availableSlots = [];
    if (!$isAvailable) {
        $timeSlots = ['08:00', '10:00', '12:00', '14:00', '16:00'];

        foreach ($timeSlots as $slot) {
            $slotCheck = fetch_one(
                "SELECT COUNT(*) as conflict_count FROM appointments
                 WHERE appointment_date = ? AND appointment_time = ?
                 AND status IN ('pending', 'confirmed', 'in_progress')",
                [$date, $slot . ':00']
            );

            if ($slotCheck['conflict_count'] === 0) {
                $availableSlots[] = $slot;
            }
        }
    }

    // Build response
    $response = [
        'success' => true,
        'available' => $isAvailable,
        'date' => $date,
        'time' => $time
    ];

    if ($isAvailable) {
        $response['message'] = 'This time slot is available';
    } else {
        $response['message'] = 'This time slot is already booked';

        if (!empty($availableSlots)) {
            $response['alternative_slots'] = $availableSlots;
            $response['message'] .= '. Available times: ' . implode(', ', $availableSlots);
        } else {
            $response['message'] .= '. No other time slots available on this date';
        }
    }

    // Log availability check for analytics
    log_auth_event('availability_checked', [
        'date' => $date,
        'time' => $time,
        'available' => $isAvailable,
        'conflict_count' => $conflictCount
    ]);

    echo json_encode($response);

} catch (Exception $e) {
    error_log('Availability check failed: ' . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'An error occurred while checking availability'
    ]);
}
?>
