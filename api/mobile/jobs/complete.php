<?php
/**
 * Complete Job
 * POST /api/mobile/jobs/{id}/complete
 *
 * Request body:
 * {
 *   "latitude": 38.6270,
 *   "longitude": -90.1994,
 *   "notes": "Job completed successfully. Client was very happy.",
 *   "actual_amount": 85.00 (optional, defaults to service price)
 * }
 *
 * Response:
 * {
 *   "success": true,
 *   "check_out_time": "2025-11-29 10:15:00",
 *   "actual_duration_minutes": 45,
 *   "invoice_created": true,
 *   "invoice_id": 123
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
    $notes = $requestBody['notes'] ?? null;
    $actualAmount = $requestBody['actual_amount'] ?? null;

    // Validate input
    if ($latitude === null || $longitude === null) {
        sendError('GPS coordinates are required', 400);
    }

    // Get job details
    $stmt = $pdo->prepare("
        SELECT
            a.id,
            a.user_id,
            a.service_id,
            a.check_in_time,
            a.check_out_time,
            a.appointment_date as scheduled_date,
            s.base_price as service_price
        FROM appointments a
        INNER JOIN services s ON a.service_id = s.id
        WHERE a.id = ?
    ");

    $stmt->execute([$jobId]);
    $job = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$job) {
        sendError('Job not found', 404);
    }

    // Check if already completed
    if ($job['check_out_time']) {
        sendError('Job already completed at ' . $job['check_out_time'], 400);
    }

    // Check if checked in
    if (!$job['check_in_time']) {
        sendError('Must check in before completing job', 400);
    }

    // Calculate actual duration
    $checkInTime = new DateTime($job['check_in_time']);
    $checkOutTime = new DateTime(); // now
    $duration = $checkInTime->diff($checkOutTime);
    $actualDurationMinutes = ($duration->h * 60) + $duration->i;

    // Use actual amount or default to service price
    $amount = $actualAmount ?? $job['service_price'];

    // Begin transaction
    $pdo->beginTransaction();

    try {
        // Update appointment with check-out details (portable across DB engines)
        $now = date('Y-m-d H:i:s');
        $stmt = $pdo->prepare("
            UPDATE appointments
            SET
                check_out_time = ?,
                check_out_latitude = ?,
                check_out_longitude = ?,
                owner_notes = ?,
                actual_duration_minutes = ?,
                status = 'completed'
            WHERE id = ?
        ");

        $stmt->execute([
            $now,
            $latitude,
            $longitude,
            $notes,
            $actualDurationMinutes,
            $jobId
        ]);

        // Get the check-out time that was just set
        $stmt = $pdo->prepare("SELECT check_out_time FROM appointments WHERE id = ?");
        $stmt->execute([$jobId]);
        $checkOutTime = $stmt->fetchColumn();

        // Generate invoice number (format: INV-YYYYMMDD-####)
        $invoiceNumber = 'INV-' . date('Ymd') . '-' . str_pad($jobId, 4, '0', STR_PAD_LEFT);

        // Calculate due date (net-30)
        $dueDate = date('Y-m-d', strtotime('+30 days'));

        // Create invoice
        $stmt = $pdo->prepare("
            INSERT INTO invoices (
                appointment_id,
                invoice_number,
                service_date,
                client_id,
                service_id,
                subtotal,
                total_amount,
                payment_terms,
                due_date,
                payment_status,
                created_by,
                created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, 'net-30', ?, 'unpaid', ?, ?)
        ");

        $stmt->execute([
            $jobId,
            $invoiceNumber,
            $job['scheduled_date'],
            $job['user_id'],
            $job['service_id'],
            $amount,
            $amount,
            $dueDate,
            $user['id'], // from authenticated user
            $now
        ]);

        $invoiceId = $pdo->lastInsertId();

        // Commit transaction
        $pdo->commit();

        sendResponse([
            'success' => true,
            'check_out_time' => $checkOutTime,
            'actual_duration_minutes' => $actualDurationMinutes,
            'invoice_created' => true,
            'invoice_id' => (int)$invoiceId,
            'invoice_number' => $invoiceNumber,
            'total_amount' => (float)$amount,
            'due_date' => $dueDate
        ]);

    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }

} catch (Exception $e) {
    error_log("Complete job error: " . $e->getMessage());
    sendError('Failed to complete job: ' . $e->getMessage(), 500);
}
