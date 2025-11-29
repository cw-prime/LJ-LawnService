<?php
/**
 * Get Revenue Breakdown
 * GET /api/mobile/dashboard/revenue
 *
 * Query params:
 * ?start_date=2025-11-01&end_date=2025-11-30 (optional, defaults to current month)
 *
 * Response:
 * {
 *   "success": true,
 *   "period": {
 *     "start_date": "2025-11-01",
 *     "end_date": "2025-11-30"
 *   },
 *   "revenue": {
 *     "total_invoiced": 2850.00,
 *     "total_collected": 1500.00,
 *     "total_pending": 1350.00,
 *     "by_service": [
 *       {
 *         "service_name": "Lawn Mowing",
 *         "count": 15,
 *         "total": 1275.00
 *       }
 *     ],
 *     "by_payment_status": {
 *       "paid": 1500.00,
 *       "unpaid": 1200.00,
 *       "partial": 150.00
 *     }
 *   }
 * }
 */

if (!defined('LJ_LAWN_SERVICE')) {
    die('Direct access not permitted');
}

try {
    $pdo = get_db();

    // Get date range from query params or use current month
    $startDate = $_GET['start_date'] ?? date('Y-m-01');
    $endDate = $_GET['end_date'] ?? date('Y-m-t');

    // Validate date formats
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)) {
        sendError('Invalid date format. Use YYYY-MM-DD', 400);
    }

    // Get total revenue statistics
    $stmt = $pdo->prepare("
        SELECT
            COALESCE(SUM(i.total_amount), 0) as total_invoiced,
            COALESCE(SUM(i.amount_paid), 0) as total_collected,
            COALESCE(SUM(i.total_amount - i.amount_paid), 0) as total_pending
        FROM invoices i
        WHERE i.service_date BETWEEN ? AND ?
    ");

    $stmt->execute([$startDate, $endDate]);
    $totals = $stmt->fetch(PDO::FETCH_ASSOC);

    // Get revenue by service
    $stmt = $pdo->prepare("
        SELECT
            s.name as service_name,
            COUNT(i.id) as count,
            COALESCE(SUM(i.total_amount), 0) as total
        FROM invoices i
        INNER JOIN services s ON i.service_id = s.id
        WHERE i.service_date BETWEEN ? AND ?
        GROUP BY s.id, s.name
        ORDER BY total DESC
    ");

    $stmt->execute([$startDate, $endDate]);
    $byService = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Format by service data
    foreach ($byService as &$service) {
        $service['count'] = (int)$service['count'];
        $service['total'] = round((float)$service['total'], 2);
    }

    // Get revenue by payment status
    $stmt = $pdo->prepare("
        SELECT
            i.payment_status,
            COALESCE(SUM(i.total_amount - i.amount_paid), 0) as amount
        FROM invoices i
        WHERE i.service_date BETWEEN ? AND ?
        GROUP BY i.payment_status
    ");

    $stmt->execute([$startDate, $endDate]);
    $statusData = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $byPaymentStatus = [
        'paid' => 0,
        'unpaid' => 0,
        'partial' => 0
    ];

    foreach ($statusData as $row) {
        if ($row['payment_status'] === 'paid') {
            // For paid invoices, show the total amount
            $stmt = $pdo->prepare("
                SELECT COALESCE(SUM(total_amount), 0)
                FROM invoices
                WHERE service_date BETWEEN ? AND ? AND payment_status = 'paid'
            ");
            $stmt->execute([$startDate, $endDate]);
            $byPaymentStatus['paid'] = round((float)$stmt->fetchColumn(), 2);
        } else {
            $byPaymentStatus[$row['payment_status']] = round((float)$row['amount'], 2);
        }
    }

    sendResponse([
        'success' => true,
        'period' => [
            'start_date' => $startDate,
            'end_date' => $endDate
        ],
        'revenue' => [
            'total_invoiced' => round((float)$totals['total_invoiced'], 2),
            'total_collected' => round((float)$totals['total_collected'], 2),
            'total_pending' => round((float)$totals['total_pending'], 2),
            'by_service' => $byService,
            'by_payment_status' => $byPaymentStatus
        ]
    ]);

} catch (Exception $e) {
    error_log("Get revenue breakdown error: " . $e->getMessage());
    sendError('Failed to retrieve revenue breakdown', 500);
}
