<?php
/**
 * Get Invoice for Job
 * GET /api/mobile/jobs/{id}/invoice
 *
 * Response:
 * {
 *   "success": true,
 *   "invoice": {
 *     "id": 1,
 *     "invoice_number": "INV-20251129-0001",
 *     "service_date": "2025-11-29",
 *     "subtotal": 85.00,
 *     "discount": 0.00,
 *     "tax": 0.00,
 *     "total_amount": 85.00,
 *     "payment_terms": "net-30",
 *     "due_date": "2025-12-29",
 *     "payment_status": "unpaid",
 *     "client": {...},
 *     "service": {...},
 *     "photos_count": 2
 *   }
 * }
 */

if (!defined('LJ_LAWN_SERVICE')) {
    die('Direct access not permitted');
}

try {
    $pdo = get_db();

    // Get invoice for this job
    $stmt = $pdo->prepare("
        SELECT
            i.*,
            u.first_name as client_first_name,
            u.last_name as client_last_name,
            u.email as client_email,
            u.phone as client_phone,
            s.name as service_name,
            s.description as service_description,
            p.address as property_address,
            p.city as property_city,
            p.state as property_state,
            p.zip_code as property_zip
        FROM invoices i
        INNER JOIN users u ON i.client_id = u.id
        INNER JOIN services s ON i.service_id = s.id
        INNER JOIN appointments a ON i.appointment_id = a.id
        INNER JOIN properties p ON a.property_id = p.id
        WHERE i.appointment_id = ?
    ");

    $stmt->execute([$jobId]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$data) {
        sendError('Invoice not found for this job', 404);
    }

    // Get photo count for this job
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM job_photos WHERE appointment_id = ?");
    $stmt->execute([$jobId]);
    $photosCount = (int)$stmt->fetchColumn();

    // Structure response
    $invoice = [
        'id' => (int)$data['id'],
        'invoice_number' => $data['invoice_number'],
        'service_date' => $data['service_date'],
        'description' => $data['description'],
        'subtotal' => (float)$data['subtotal'],
        'discount' => (float)$data['discount'],
        'tax' => (float)$data['tax'],
        'total_amount' => (float)$data['total_amount'],
        'payment_terms' => $data['payment_terms'],
        'due_date' => $data['due_date'],
        'payment_status' => $data['payment_status'],
        'payment_method' => $data['payment_method'],
        'amount_paid' => (float)$data['amount_paid'],
        'payment_date' => $data['payment_date'],
        'stripe_payment_id' => $data['stripe_payment_id'],
        'notes' => $data['notes'],
        'client' => [
            'name' => trim(($data['client_first_name'] ?? '') . ' ' . ($data['client_last_name'] ?? '')),
            'email' => $data['client_email'],
            'phone' => $data['client_phone']
        ],
        'service' => [
            'name' => $data['service_name'],
            'description' => $data['service_description']
        ],
        'property' => [
            'address' => $data['property_address'],
            'city' => $data['property_city'],
            'state' => $data['property_state'],
            'zip' => $data['property_zip']
        ],
        'photos_count' => $photosCount,
        'created_at' => $data['created_at'],
        'updated_at' => $data['updated_at']
    ];

    sendResponse([
        'success' => true,
        'invoice' => $invoice
    ]);

} catch (Exception $e) {
    error_log("Get invoice error: " . $e->getMessage());
    sendError('Failed to retrieve invoice', 500);
}
