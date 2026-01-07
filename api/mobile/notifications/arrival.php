<?php
/**
 * Send Arrival Notification to Client
 * POST /api/mobile/jobs/{id}/notify-arrival
 *
 * Request body:
 * {
 *   "method": "sms" | "email" | "both",
 *   "eta_minutes": 5 (optional)
 * }
 *
 * Response:
 * {
 *   "success": true,
 *   "sms_sent": true,
 *   "email_sent": true,
 *   "message": "Arrival notification sent successfully"
 * }
 */

if (!defined('LJ_LAWN_SERVICE')) {
    die('Direct access not permitted');
}

try {
    $pdo = get_db();

    // Get request data
    $method = $requestBody['method'] ?? 'both';
    $etaMinutes = $requestBody['eta_minutes'] ?? 5;

    // Validate method
    $validMethods = ['sms', 'email', 'both'];
    if (!in_array($method, $validMethods)) {
        sendError('Invalid notification method. Use: sms, email, or both', 400);
    }

    // Get job and client details
    $stmt = $pdo->prepare("
        SELECT
            a.id,
            a.appointment_time as scheduled_time,
            a.arrival_notification_sent,
            u.first_name as client_first_name,
            u.last_name as client_last_name,
            u.phone as client_phone,
            u.email as client_email,
            s.name as service_name,
            p.address as property_address,
            p.city as property_city
        FROM appointments a
        INNER JOIN users u ON a.user_id = u.id
        INNER JOIN services s ON a.service_id = s.id
        INNER JOIN properties p ON a.property_id = p.id
        WHERE a.id = ?
    ");

    $stmt->execute([$jobId]);
    $job = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$job) {
        sendError('Job not found', 404);
    }

    $clientName = trim(($job['client_first_name'] ?? '') . ' ' . ($job['client_last_name'] ?? ''));

    // Check if already sent
    if ($job['arrival_notification_sent']) {
        sendError('Arrival notification already sent at ' . $job['arrival_notification_sent'], 400);
    }

    $smsSent = false;
    $emailSent = false;

    // Send SMS if requested
    if ($method === 'sms' || $method === 'both') {
        if (empty($job['client_phone'])) {
            sendError('Client phone number not available', 400);
        }

        // Format phone number
        $phoneNumber = preg_replace('/[^0-9]/', '', $job['client_phone']);
        if (strlen($phoneNumber) === 10) {
            $phoneNumber = '+1' . $phoneNumber;
        } elseif (strlen($phoneNumber) === 11 && $phoneNumber[0] === '1') {
            $phoneNumber = '+' . $phoneNumber;
        }

        // Compose SMS message
        $message = sprintf(
            "Hi %s! This is %s. We're about %d minutes away for your %s at %s. See you soon!",
            $clientName,
            BUSINESS_NAME,
            $etaMinutes,
            $job['service_name'],
            $job['property_address']
        );

        // Send SMS (reuse function from send-sms.php)
        require_once __DIR__ . '/../invoices/send-sms.php';
        $smsResult = sendTwilioSMS($phoneNumber, $message);
        $smsSent = $smsResult['status'] === 'sent';

        // Log communication
        $now = date('Y-m-d H:i:s');
        $stmt = $pdo->prepare("
            INSERT INTO communication_logs (
                appointment_id,
                communication_type,
                recipient_phone,
                message_type,
                message_body,
                delivery_status,
                sent_at,
                created_at
            ) VALUES (?, 'sms', ?, 'arrival_notification', ?, ?, ?, ?)
        ");

        $stmt->execute([
            $jobId,
            $phoneNumber,
            $message,
            $smsResult['status'],
            $now,
            $now
        ]);
    }

    // Send Email if requested
    if ($method === 'email' || $method === 'both') {
        if (empty($job['client_email'])) {
            sendError('Client email not available', 400);
        }

        // Compose email
        $subject = "We're on our way! - " . BUSINESS_NAME;

        $emailBody = '
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #2ecc71; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .highlight { background: white; padding: 15px; margin: 15px 0; border-left: 4px solid #2ecc71; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>' . BUSINESS_NAME . '</h1>
                </div>
                <div class="content">
                    <h2>Hi ' . htmlspecialchars($clientName) . ',</h2>
                    <p>We\'re on our way to your property!</p>

                    <div class="highlight">
                        <p><strong>Service:</strong> ' . htmlspecialchars($job['service_name']) . '</p>
                        <p><strong>Location:</strong> ' . htmlspecialchars($job['property_address']) . ', ' . htmlspecialchars($job['property_city']) . '</p>
                        <p><strong>Scheduled Time:</strong> ' . date('g:i A', strtotime($job['scheduled_time'])) . '</p>
                        <p><strong>ETA:</strong> Approximately ' . $etaMinutes . ' minutes</p>
                    </div>

                    <p>We\'ll start work shortly. If you have any questions or need to reach us, please call ' . BUSINESS_PHONE . '.</p>

                    <p>Thank you!</p>
                </div>
            </div>
        </body>
        </html>';

        // Send email (reuse function from send-email.php)
        require_once __DIR__ . '/../invoices/send-email.php';
        $emailResult = sendInvoiceEmail($job['client_email'], $clientName, $subject, $emailBody);
        $emailSent = $emailResult['status'] === 'sent';

        // Log communication
        $now = $now ?? date('Y-m-d H:i:s');
        $stmt = $pdo->prepare("
            INSERT INTO communication_logs (
                appointment_id,
                communication_type,
                recipient_email,
                message_type,
                message_subject,
                message_body,
                delivery_status,
                sent_at,
                created_at
            ) VALUES (?, 'email', ?, 'arrival_notification', ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $jobId,
            $job['client_email'],
            $subject,
            strip_tags($emailBody),
            $emailResult['status'],
            $now,
            $now
        ]);
    }

    // Update appointment with notification timestamp
    $now = $now ?? date('Y-m-d H:i:s');
    $stmt = $pdo->prepare("
        UPDATE appointments
        SET arrival_notification_sent = ?
        WHERE id = ?
    ");

    $stmt->execute([$now, $jobId]);

    sendResponse([
        'success' => true,
        'sms_sent' => $smsSent,
        'email_sent' => $emailSent,
        'message' => 'Arrival notification sent successfully'
    ]);

} catch (Exception $e) {
    error_log("Send arrival notification error: " . $e->getMessage());
    sendError('Failed to send arrival notification: ' . $e->getMessage(), 500);
}
