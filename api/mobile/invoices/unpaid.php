<?php
/**
 * Get All Unpaid Invoices
 * GET /api/mobile/invoices/unpaid
 *
 * Response:
 * {
 *   "success": true,
 *   "invoices": [
 *     {
 *       "id": 1,
 *       "invoice_number": "INV-20251129-0001",
 *       "client_name": "John Doe",
 *       "client_phone": "314-555-1234",
 *       "client_email": "john@example.com",
 *       "service_name": "Lawn Mowing",
 *       "service_date": "2025-11-29",
 *       "total_amount": 85.00,
 *       "amount_paid": 0.00,
 *       "balance_due": 85.00,
 *       "due_date": "2025-12-29",
 *       "days_overdue": 0,
 *       "payment_status": "unpaid"
 *     }
 *   ],
 *   "summary": {
 *     "total_unpaid": 285.00,
 *     "count": 3,
 *     "overdue_count": 1,
 *     "overdue_amount": 95.00
 *   }
 * }
 */

if (!defined('LJ_LAWN_SERVICE')) {
    die('Direct access not permitted');
}

try {
    $pdo = get_db();

    // Get all unpaid and partially paid invoices
    $stmt = $pdo->prepare("
        SELECT
            i.id,
            i.invoice_number,
            i.service_date,
            i.total_amount,
            i.amount_paid,
            i.due_date,
            i.payment_status,
            i.payment_terms,
            u.first_name as client_first_name,
            u.last_name as client_last_name,
            u.phone as client_phone,
            u.email as client_email,
            s.name as service_name,
            p.address as property_address,
            p.city as property_city
        FROM invoices i
        INNER JOIN users u ON i.client_id = u.id
        INNER JOIN services s ON i.service_id = s.id
        INNER JOIN appointments a ON i.appointment_id = a.id
        INNER JOIN properties p ON a.property_id = p.id
        WHERE i.payment_status IN ('unpaid', 'partial')
        ORDER BY i.due_date ASC
    ");

    $stmt->execute();
    $invoices = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calculate summary statistics
    $totalUnpaid = 0;
    $overdueCount = 0;
    $overdueAmount = 0;
    $today = new DateTime();

    foreach ($invoices as &$invoice) {
        // Convert numeric fields
        $invoice['id'] = (int)$invoice['id'];
        $invoice['total_amount'] = (float)$invoice['total_amount'];
        $invoice['amount_paid'] = (float)$invoice['amount_paid'];
        $invoice['client_name'] = trim(($invoice['client_first_name'] ?? '') . ' ' . ($invoice['client_last_name'] ?? ''));
        unset($invoice['client_first_name'], $invoice['client_last_name']);

        // Calculate balance due
        $balanceDue = $invoice['total_amount'] - $invoice['amount_paid'];
        $invoice['balance_due'] = round($balanceDue, 2);

        // Calculate days overdue
        $dueDate = new DateTime($invoice['due_date']);
        $daysOverdue = 0;
        if ($dueDate < $today) {
            $interval = $today->diff($dueDate);
            $daysOverdue = $interval->days;
        }
        $invoice['days_overdue'] = $daysOverdue;
        $invoice['is_overdue'] = $daysOverdue > 0;

        // Update totals
        $totalUnpaid += $balanceDue;
        if ($daysOverdue > 0) {
            $overdueCount++;
            $overdueAmount += $balanceDue;
        }
    }

    sendResponse([
        'success' => true,
        'invoices' => $invoices,
        'summary' => [
            'total_unpaid' => round($totalUnpaid, 2),
            'count' => count($invoices),
            'overdue_count' => $overdueCount,
            'overdue_amount' => round($overdueAmount, 2)
        ]
    ]);

} catch (Exception $e) {
    error_log("Get unpaid invoices error: " . $e->getMessage());
    $message = 'Failed to retrieve unpaid invoices';
    if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
        $message .= ': ' . $e->getMessage();
    }
    sendError($message, 500);
}
