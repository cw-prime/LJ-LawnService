<?php
/**
 * Get Weekly Overview
 * GET /api/mobile/dashboard/weekly
 *
 * Query params:
 * ?week_start=2025-11-25 (optional, defaults to current week's Monday)
 *
 * Response:
 * {
 *   "success": true,
 *   "week_start": "2025-11-25",
 *   "week_end": "2025-12-01",
 *   "days": [
 *     {
 *       "date": "2025-11-25",
 *       "day_name": "Monday",
 *       "jobs_count": 3,
 *       "jobs_completed": 2,
 *       "revenue": 170.00,
 *       "hours_worked": 1.5
 *     }
 *   ],
 *   "weekly_totals": {
 *     "jobs_total": 15,
 *     "jobs_completed": 12,
 *     "revenue_total": 1275.00,
 *     "revenue_collected": 850.00,
 *     "hours_worked": 12.5
 *   }
 * }
 */

if (!defined('LJ_LAWN_SERVICE')) {
    die('Direct access not permitted');
}

try {
    $pdo = get_db();

    // Get week start date from query params or use current week's Monday
    $weekStart = $_GET['week_start'] ?? date('Y-m-d', strtotime('monday this week'));

    // Validate date format
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $weekStart)) {
        sendError('Invalid date format. Use YYYY-MM-DD', 400);
    }

    // Calculate week end (Sunday)
    $weekEnd = date('Y-m-d', strtotime($weekStart . ' +6 days'));

    // Initialize weekly totals
    $weeklyTotals = [
        'jobs_total' => 0,
        'jobs_completed' => 0,
        'revenue_total' => 0,
        'revenue_collected' => 0,
        'hours_worked' => 0
    ];

    // Get data for each day of the week
    $days = [];
    $currentDate = $weekStart;

    for ($i = 0; $i < 7; $i++) {
        // Get job stats for this day
        $stmt = $pdo->prepare("
            SELECT
                COUNT(*) as jobs_count,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as jobs_completed,
                COALESCE(SUM(actual_duration_minutes), 0) as total_minutes
            FROM appointments
            WHERE appointment_date = ?
        ");

        $stmt->execute([$currentDate]);
        $dayStats = $stmt->fetch(PDO::FETCH_ASSOC);

        // Get revenue for this day
        $stmt = $pdo->prepare("
            SELECT
                COALESCE(SUM(s.base_price), 0) as day_revenue,
                COALESCE(SUM(CASE WHEN i.payment_status = 'paid' THEN i.total_amount ELSE 0 END), 0) as collected
            FROM appointments a
            INNER JOIN services s ON a.service_id = s.id
            LEFT JOIN invoices i ON a.id = i.appointment_id
            WHERE a.appointment_date = ?
        ");

        $stmt->execute([$currentDate]);
        $revenueStats = $stmt->fetch(PDO::FETCH_ASSOC);

        $hoursWorked = round((int)$dayStats['total_minutes'] / 60, 1);
        $jobsCount = (int)$dayStats['jobs_count'];
        $jobsCompleted = (int)$dayStats['jobs_completed'];
        $revenue = (float)$revenueStats['day_revenue'];
        $collected = (float)$revenueStats['collected'];

        $days[] = [
            'date' => $currentDate,
            'day_name' => date('l', strtotime($currentDate)),
            'jobs_count' => $jobsCount,
            'jobs_completed' => $jobsCompleted,
            'revenue' => round($revenue, 2),
            'revenue_collected' => round($collected, 2),
            'hours_worked' => $hoursWorked
        ];

        // Update weekly totals
        $weeklyTotals['jobs_total'] += $jobsCount;
        $weeklyTotals['jobs_completed'] += $jobsCompleted;
        $weeklyTotals['revenue_total'] += $revenue;
        $weeklyTotals['revenue_collected'] += $collected;
        $weeklyTotals['hours_worked'] += $hoursWorked;

        // Move to next day
        $currentDate = date('Y-m-d', strtotime($currentDate . ' +1 day'));
    }

    // Round weekly totals
    $weeklyTotals['revenue_total'] = round($weeklyTotals['revenue_total'], 2);
    $weeklyTotals['revenue_collected'] = round($weeklyTotals['revenue_collected'], 2);
    $weeklyTotals['hours_worked'] = round($weeklyTotals['hours_worked'], 1);

    sendResponse([
        'success' => true,
        'week_start' => $weekStart,
        'week_end' => $weekEnd,
        'days' => $days,
        'weekly_totals' => $weeklyTotals
    ]);

} catch (Exception $e) {
    error_log("Get weekly overview error: " . $e->getMessage());
    sendError('Failed to retrieve weekly overview', 500);
}
