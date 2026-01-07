<?php
/**
 * Check In to Job
 * POST /api/mobile/jobs/{id}/check-in
 *
 * Request body:
 * {
 *   "latitude": 38.6270,
 *   "longitude": -90.1994,
 *   "accuracy": 10.5
 * }
 *
 * Response:
 * {
 *   "success": true,
 *   "check_in_time": "2025-11-29 09:30:00",
 *   "within_proximity": true,
 *   "distance_meters": 45.2
 * }
 */

if (!defined('LJ_LAWN_SERVICE')) {
    die('Direct access not permitted');
}

try {
    $pdo = get_db();

    // Get request data
    $latitude = $requestBody['latitude'] ?? null;
    $longitude = $requestBody['longitude'] ?? null;
    $accuracy = $requestBody['accuracy'] ?? null;

    // Validate input
    if ($latitude === null || $longitude === null) {
        sendError('GPS coordinates are required', 400);
    }

    // Get job details with property coordinates
    $stmt = $pdo->prepare("
        SELECT
            a.id,
            a.check_in_time,
            a.status,
            p.latitude as property_latitude,
            p.longitude as property_longitude,
            p.address
        FROM appointments a
        INNER JOIN properties p ON a.property_id = p.id
        WHERE a.id = ?
    ");

    $stmt->execute([$jobId]);
    $job = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$job) {
        sendError('Job not found', 404);
    }

    // Check if already checked in
    if ($job['check_in_time']) {
        sendError('Already checked in at ' . $job['check_in_time'], 400);
    }

    // Calculate distance if property has coordinates
    $withinProximity = false;
    $distance = null;

    if ($job['property_latitude'] && $job['property_longitude']) {
        $distance = calculateDistance(
            $latitude,
            $longitude,
            $job['property_latitude'],
            $job['property_longitude']
        );

        // Check if within 200 meters
        $withinProximity = $distance <= 200;
    }

    // Record check-in (portable across DB engines)
    $now = date('Y-m-d H:i:s');
    $stmt = $pdo->prepare("
        UPDATE appointments
        SET
            check_in_time = ?,
            check_in_latitude = ?,
            check_in_longitude = ?,
            status = 'in_progress'
        WHERE id = ?
    ");

    $stmt->execute([$now, $latitude, $longitude, $jobId]);

    // Get the check-in time that was just set
    $stmt = $pdo->prepare("SELECT check_in_time FROM appointments WHERE id = ?");
    $stmt->execute([$jobId]);
    $checkInTime = $stmt->fetchColumn();

    sendResponse([
        'success' => true,
        'check_in_time' => $checkInTime,
        'within_proximity' => $withinProximity,
        'distance_meters' => $distance ? round($distance, 2) : null,
        'accuracy_meters' => $accuracy
    ]);

} catch (Exception $e) {
    error_log("Check-in error: " . $e->getMessage());
    sendError('Check-in failed', 500);
}

/**
 * Calculate distance between two GPS coordinates using Haversine formula
 * Returns distance in meters
 */
function calculateDistance($lat1, $lon1, $lat2, $lon2) {
    $earthRadius = 6371000; // meters

    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);

    $a = sin($dLat/2) * sin($dLat/2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dLon/2) * sin($dLon/2);

    $c = 2 * atan2(sqrt($a), sqrt(1-$a));

    return $earthRadius * $c;
}
