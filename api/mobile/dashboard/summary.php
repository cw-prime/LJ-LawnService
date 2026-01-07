<?php
/**
 * Get Daily Summary
 * GET /api/mobile/dashboard/summary
 *
 * Query params:
 * ?date=2025-11-29 (optional, defaults to today)
 *
 * Response:
 * {
 *   "success": true,
 *   "date": "2025-11-29",
 *   "summary": {
 *     "jobs_total": 5,
 *     "jobs_completed": 3,
 *     "jobs_in_progress": 1,
 *     "jobs_pending": 1,
 *     "revenue_total": 425.00,
 *     "revenue_collected": 85.00,
 *     "revenue_pending": 340.00,
 *     "hours_worked": 2.5,
 *     "photos_taken": 12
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

    // Get job counts by status
    $stmt = $pdo->prepare("
        SELECT
            COUNT(*) as total,
            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
            SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress,
            SUM(CASE WHEN status = 'confirmed' OR status = 'pending' THEN 1 ELSE 0 END) as pending
        FROM appointments
        WHERE appointment_date = ?
    ");

    $stmt->execute([$date]);
    $jobStats = $stmt->fetch(PDO::FETCH_ASSOC);

    // Get revenue statistics
    $stmt = $pdo->prepare("
        SELECT
            COALESCE(SUM(s.base_price), 0) as total_revenue,
            COALESCE(SUM(CASE WHEN i.payment_status = 'paid' THEN i.total_amount ELSE 0 END), 0) as collected_revenue,
            COALESCE(SUM(CASE WHEN i.payment_status != 'paid' OR i.id IS NULL THEN s.base_price ELSE 0 END), 0) as pending_revenue
        FROM appointments a
        INNER JOIN services s ON a.service_id = s.id
        LEFT JOIN invoices i ON a.id = i.appointment_id
        WHERE a.appointment_date = ?
    ");

    $stmt->execute([$date]);
    $revenueStats = $stmt->fetch(PDO::FETCH_ASSOC);

    // Calculate hours worked
    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(actual_duration_minutes), 0) as total_minutes
        FROM appointments
        WHERE appointment_date = ? AND status = 'completed'
    ");

    $stmt->execute([$date]);
    $totalMinutes = (int)$stmt->fetchColumn();
    $hoursWorked = round($totalMinutes / 60, 1);

    // Get photo count
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as photo_count
        FROM job_photos jp
        INNER JOIN appointments a ON jp.appointment_id = a.id
        WHERE a.appointment_date = ?
    ");

    $stmt->execute([$date]);
    $photoCount = (int)$stmt->fetchColumn();

    sendResponse([
        'success' => true,
        'date' => $date,
        'summary' => [
            'jobs_total' => (int)$jobStats['total'],
            'jobs_completed' => (int)$jobStats['completed'],
            'jobs_in_progress' => (int)$jobStats['in_progress'],
            'jobs_pending' => (int)$jobStats['pending'],
            'revenue_total' => round((float)$revenueStats['total_revenue'], 2),
            'revenue_collected' => round((float)$revenueStats['collected_revenue'], 2),
            'revenue_pending' => round((float)$revenueStats['pending_revenue'], 2),
            'hours_worked' => $hoursWorked,
            'photos_taken' => $photoCount
        ]
    ]);

} catch (Exception $e) {
    error_log("Get daily summary error: " . $e->getMessage());
    $message = 'Failed to retrieve daily summary';
    if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
        $message .= ': ' . $e->getMessage();
    }
    sendError($message, 500);
}
