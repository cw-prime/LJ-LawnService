<?php
/**
 * Get Job Details
 * GET /api/mobile/jobs/{id}
 *
 * Response:
 * {
 *   "success": true,
 *   "job": {
 *     "id": 1,
 *     "client": {...},
 *     "service": {...},
 *     "property": {...},
 *     "appointment": {...},
 *     "invoice": {...},
 *     "photos": [...]
 *   }
 * }
 */

if (!defined('LJ_LAWN_SERVICE')) {
    die('Direct access not permitted');
}

try {
    $pdo = get_db();

    // Get job details
    $stmt = $pdo->prepare("
        SELECT
            a.*,
            u.first_name as client_first_name,
            u.last_name as client_last_name,
            u.phone as client_phone,
            u.email as client_email,
            s.name as service_name,
            s.description as service_description,
            s.base_price as service_price,
            s.duration_minutes as service_duration,
            p.address as property_address,
            p.city as property_city,
            p.state as property_state,
            p.zip_code as property_zip,
            p.latitude as property_latitude,
            p.longitude as property_longitude,
            i.id as invoice_id,
            i.invoice_number,
            i.total_amount as invoice_amount,
            i.payment_status as invoice_status,
            i.payment_method,
            i.due_date
        FROM appointments a
        INNER JOIN users u ON a.user_id = u.id
        INNER JOIN services s ON a.service_id = s.id
        INNER JOIN properties p ON a.property_id = p.id
        LEFT JOIN invoices i ON a.id = i.appointment_id
        WHERE a.id = ?
    ");

    $stmt->execute([$jobId]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$data) {
        sendError('Job not found', 404);
    }

    // Get photos for this job
    $stmt = $pdo->prepare("
        SELECT
            id,
            photo_filename,
            photo_url,
            photo_latitude,
            photo_longitude,
            caption,
            photo_type,
            file_size_bytes,
            created_at
        FROM job_photos
        WHERE appointment_id = ?
        ORDER BY created_at ASC
    ");

    $stmt->execute([$jobId]);
    $photos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Format photos
    foreach ($photos as &$photo) {
        $photo['id'] = (int)$photo['id'];
        $photo['photo_latitude'] = $photo['photo_latitude'] ? (float)$photo['photo_latitude'] : null;
        $photo['photo_longitude'] = $photo['photo_longitude'] ? (float)$photo['photo_longitude'] : null;
        $photo['file_size_bytes'] = $photo['file_size_bytes'] ? (int)$photo['file_size_bytes'] : null;
    }

    // Structure the response
    $job = [
        'id' => (int)$data['id'],
        'client' => [
            'name' => trim(($data['client_first_name'] ?? '') . ' ' . ($data['client_last_name'] ?? '')),
            'phone' => $data['client_phone'],
            'email' => $data['client_email']
        ],
        'service' => [
            'name' => $data['service_name'],
            'description' => $data['service_description'],
            'price' => (float)$data['service_price'],
            'duration_minutes' => (int)$data['service_duration']
        ],
        'property' => [
            'address' => $data['property_address'],
            'city' => $data['property_city'],
            'state' => $data['property_state'],
            'zip' => $data['property_zip'],
            'latitude' => $data['property_latitude'] ? (float)$data['property_latitude'] : null,
            'longitude' => $data['property_longitude'] ? (float)$data['property_longitude'] : null
        ],
        'appointment' => [
            'scheduled_date' => $data['appointment_date'],
            'scheduled_time' => $data['appointment_time'],
            'status' => $data['status'],
            'special_instructions' => $data['notes'],
            'check_in_time' => $data['check_in_time'],
            'check_out_time' => $data['check_out_time'],
            'check_in_latitude' => $data['check_in_latitude'] ? (float)$data['check_in_latitude'] : null,
            'check_in_longitude' => $data['check_in_longitude'] ? (float)$data['check_in_longitude'] : null,
            'check_out_latitude' => $data['check_out_latitude'] ? (float)$data['check_out_latitude'] : null,
            'check_out_longitude' => $data['check_out_longitude'] ? (float)$data['check_out_longitude'] : null,
            'owner_notes' => $data['owner_notes'],
            'actual_duration_minutes' => $data['actual_duration_minutes'] ? (int)$data['actual_duration_minutes'] : null
        ],
        'invoice' => $data['invoice_id'] ? [
            'id' => (int)$data['invoice_id'],
            'invoice_number' => $data['invoice_number'],
            'total_amount' => (float)$data['invoice_amount'],
            'payment_status' => $data['invoice_status'],
            'payment_method' => $data['payment_method'],
            'due_date' => $data['due_date']
        ] : null,
        'photos' => $photos
    ];

    sendResponse([
        'success' => true,
        'job' => $job
    ]);

} catch (Exception $e) {
    error_log("Get job details error: " . $e->getMessage());
    sendError('Failed to retrieve job details', 500);
}
