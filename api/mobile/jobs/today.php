<?php
/**
 * Get Today's Jobs
 * GET /api/mobile/jobs/today
 *
 * Query params:
 * ?date=2025-11-29 (optional, defaults to today)
 *
 * Response:
 * {
 *   "success": true,
 *   "date": "2025-11-29",
 *   "jobs": [
 *     {
 *       "id": 1,
 *       "client_name": "John Doe",
 *       "client_phone": "314-555-1234",
 *       "client_email": "john@example.com",
 *       "service_name": "Lawn Mowing",
 *       "service_price": 85.00,
 *       "scheduled_time": "09:00:00",
 *       "scheduled_date": "2025-11-29",
 *       "status": "scheduled",
 *       "property_address": "123 Main St",
 *       "property_city": "St. Louis",
 *       "property_latitude": 38.6270,
 *       "property_longitude": -90.1994,
 *       "special_instructions": "Gate code is 1234",
 *       "check_in_time": null,
 *       "check_out_time": null,
 *       "invoice_status": null
 *     }
 *   ],
 *   "summary": {
 *     "total_jobs": 3,
 *     "completed_jobs": 1,
 *     "estimated_revenue": 285.00,
 *     "completed_revenue": 85.00,
 *     "pending_revenue": 200.00
 *   }
 * }
 */

if (!defined('LJ_LAWN_SERVICE')) {
    die('Direct access not permitted');
}

try {
    $pdo = get_db();

    // Get date from query params or use today
    $date = $_GET['date'] ?? date('Y-m-d');

    // Validate date format
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        sendError('Invalid date format. Use YYYY-MM-DD', 400);
    }

    // Get all jobs for the specified date
    $stmt = $pdo->prepare("
        SELECT
            a.id,
            a.appointment_date as scheduled_date,
            a.appointment_time as scheduled_time,
            a.status,
            a.notes as special_instructions,
            a.check_in_time,
            a.check_out_time,
            a.owner_notes,
            u.first_name as client_first_name,
            u.last_name as client_last_name,
            u.phone as client_phone,
            u.email as client_email,
            s.name as service_name,
            s.base_price as service_price,
            p.address as property_address,
            p.city as property_city,
            p.state as property_state,
            p.zip_code as property_zip,
            p.latitude as property_latitude,
            p.longitude as property_longitude,
            i.id as invoice_id,
            i.payment_status as invoice_status,
            i.total_amount as invoice_amount
        FROM appointments a
        INNER JOIN users u ON a.user_id = u.id
        INNER JOIN services s ON a.service_id = s.id
        INNER JOIN properties p ON a.property_id = p.id
        LEFT JOIN invoices i ON a.id = i.appointment_id
        WHERE a.appointment_date = ?
        ORDER BY a.appointment_time ASC
    ");

    $stmt->execute([$date]);
    $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calculate summary statistics
    $totalJobs = count($jobs);
    $completedJobs = 0;
    $estimatedRevenue = 0;
    $completedRevenue = 0;
    $pendingRevenue = 0;

    foreach ($jobs as &$job) {
        // Convert numeric fields
        $job['id'] = (int)$job['id'];
        $job['service_price'] = (float)$job['service_price'];
        $job['property_latitude'] = $job['property_latitude'] ? (float)$job['property_latitude'] : null;
        $job['property_longitude'] = $job['property_longitude'] ? (float)$job['property_longitude'] : null;
        $job['invoice_id'] = $job['invoice_id'] ? (int)$job['invoice_id'] : null;
        $job['invoice_amount'] = $job['invoice_amount'] ? (float)$job['invoice_amount'] : null;
        $job['client_name'] = trim(($job['client_first_name'] ?? '') . ' ' . ($job['client_last_name'] ?? ''));
        unset($job['client_first_name'], $job['client_last_name']);

        // Calculate revenue
        $estimatedRevenue += $job['service_price'];

        if ($job['status'] === 'completed' || $job['check_out_time']) {
            $completedJobs++;
            if ($job['invoice_status'] === 'paid') {
                $completedRevenue += $job['invoice_amount'] ?? $job['service_price'];
            } else {
                $pendingRevenue += $job['invoice_amount'] ?? $job['service_price'];
            }
        }
    }

    sendResponse([
        'success' => true,
        'date' => $date,
        'jobs' => $jobs,
        'summary' => [
            'total_jobs' => $totalJobs,
            'completed_jobs' => $completedJobs,
            'estimated_revenue' => round($estimatedRevenue, 2),
            'completed_revenue' => round($completedRevenue, 2),
            'pending_revenue' => round($pendingRevenue, 2)
        ]
    ]);

} catch (Exception $e) {
    error_log("Get today's jobs error: " . $e->getMessage());
    $message = 'Failed to retrieve jobs';
    if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
        $message .= ': ' . $e->getMessage();
    }
    sendError($message, 500);
}
