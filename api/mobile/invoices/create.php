<?php
/**
 * Create Invoice for Job
 * POST /api/mobile/jobs/{id}/invoice
 *
 * Request body:
 * {
 *   "amount": 85.00,
 *   "discount": 0.00,
 *   "tax": 0.00,
 *   "notes": "Additional notes",
 *   "payment_terms": "net-30"
 * }
 *
 * Response:
 * {
 *   "success": true,
 *   "invoice": {
 *     "id": 1,
 *     "invoice_number": "INV-20251129-0001",
 *     "total_amount": 85.00,
 *     "due_date": "2025-12-29"
 *   }
 * }
 */

if (!defined('LJ_LAWN_SERVICE')) {
    die('Direct access not permitted');
}

try {
    $pdo = get_db();

    // Get request data
    $amount = $requestBody['amount'] ?? null;
    $discount = $requestBody['discount'] ?? 0;
    $tax = $requestBody['tax'] ?? 0;
    $notes = $requestBody['notes'] ?? null;
    $paymentTerms = $requestBody['payment_terms'] ?? 'net-30';

    // Validate input
    if ($amount === null || $amount <= 0) {
        sendError('Valid amount is required', 400);
    }

    // Validate payment terms
    $validTerms = ['immediate', 'net-30', 'net-60'];
    if (!in_array($paymentTerms, $validTerms)) {
        $paymentTerms = 'net-30';
    }

    // Get job details
    $stmt = $pdo->prepare("
        SELECT
            a.user_id,
            a.service_id,
            a.appointment_date as scheduled_date,
            a.status
        FROM appointments a
        WHERE a.id = ?
    ");

    $stmt->execute([$jobId]);
    $job = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$job) {
        sendError('Job not found', 404);
    }

    // Check if invoice already exists
    $stmt = $pdo->prepare("SELECT id FROM invoices WHERE appointment_id = ?");
    $stmt->execute([$jobId]);
    if ($stmt->fetch()) {
        sendError('Invoice already exists for this job', 400);
    }

    // Generate invoice number (format: INV-YYYYMMDD-####)
    $invoiceNumber = 'INV-' . date('Ymd') . '-' . str_pad($jobId, 4, '0', STR_PAD_LEFT);

    // Calculate due date based on payment terms
    $daysToAdd = 0;
    if ($paymentTerms === 'net-30') {
        $daysToAdd = 30;
    } elseif ($paymentTerms === 'net-60') {
        $daysToAdd = 60;
    }
    $dueDate = date('Y-m-d', strtotime("+{$daysToAdd} days"));

    // Calculate totals
    $subtotal = $amount;
    $total = $subtotal - $discount + $tax;

    // Create invoice (portable across DB engines)
    $now = date('Y-m-d H:i:s');
    $stmt = $pdo->prepare("
        INSERT INTO invoices (
            appointment_id,
            invoice_number,
            service_date,
            client_id,
            service_id,
            subtotal,
            discount,
            tax,
            total_amount,
            payment_terms,
            due_date,
            payment_status,
            notes,
            created_by,
            created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'unpaid', ?, ?, ?)
    ");

    $stmt->execute([
        $jobId,
        $invoiceNumber,
        $job['scheduled_date'],
        $job['user_id'],
        $job['service_id'],
        $subtotal,
        $discount,
        $tax,
        $total,
        $paymentTerms,
        $dueDate,
        $notes,
        $user['id'], // from authenticated user
        $now
    ]);

    $invoiceId = $pdo->lastInsertId();

    sendResponse([
        'success' => true,
        'invoice' => [
            'id' => (int)$invoiceId,
            'invoice_number' => $invoiceNumber,
            'subtotal' => (float)$subtotal,
            'discount' => (float)$discount,
            'tax' => (float)$tax,
            'total_amount' => (float)$total,
            'payment_terms' => $paymentTerms,
            'due_date' => $dueDate,
            'payment_status' => 'unpaid'
        ]
    ], 201);

} catch (Exception $e) {
    error_log("Create invoice error: " . $e->getMessage());
    sendError('Failed to create invoice: ' . $e->getMessage(), 500);
}
