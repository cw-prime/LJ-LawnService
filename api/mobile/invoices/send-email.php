<?php
/**
 * Send Invoice via Email
 * POST /api/mobile/invoices/{id}/send-email
 *
 * Request body:
 * {
 *   "email": "client@example.com" (optional, uses client email if not provided),
 *   "include_photos": true (optional, default true)
 * }
 *
 * Response:
 * {
 *   "success": true,
 *   "message": "Email sent successfully",
 *   "communication_log_id": 124,
 *   "payment_link": "https://pay.stripe.com/..."
 * }
 */

if (!defined('LJ_LAWN_SERVICE')) {
    die('Direct access not permitted');
}

try {
    $pdo = get_db();

    // Get email address from request or use client's email
    $emailAddress = $requestBody['email'] ?? null;
    $includePhotos = $requestBody['include_photos'] ?? true;

    // Get invoice details with client info
    $stmt = $pdo->prepare("
        SELECT
            i.*,
            u.first_name as client_first_name,
            u.last_name as client_last_name,
            u.phone as client_phone,
            u.email as client_email,
            s.name as service_name,
            s.description as service_description,
            a.id as appointment_id,
            p.address as property_address,
            p.city as property_city,
            p.state as property_state,
            p.zip_code as property_zip
        FROM invoices i
        INNER JOIN users u ON i.client_id = u.id
        INNER JOIN services s ON i.service_id = s.id
        INNER JOIN appointments a ON i.appointment_id = a.id
        INNER JOIN properties p ON a.property_id = p.id
        WHERE i.id = ?
    ");

    $stmt->execute([$invoiceId]);
    $invoice = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$invoice) {
        sendError('Invoice not found', 404);
    }

    // Normalize client name for email templates
    $invoice['client_name'] = trim(($invoice['client_first_name'] ?? '') . ' ' . ($invoice['client_last_name'] ?? ''));

    // Use provided email or client's email
    $emailAddress = $emailAddress ?? $invoice['client_email'];

    if (empty($emailAddress) || !filter_var($emailAddress, FILTER_VALIDATE_EMAIL)) {
        sendError('Valid email address is required', 400);
    }

    // Get photos if requested
    $photos = [];
    if ($includePhotos) {
        $stmt = $pdo->prepare("
            SELECT photo_url, caption, photo_type
            FROM job_photos
            WHERE appointment_id = ?
            ORDER BY created_at ASC
        ");
        $stmt->execute([$invoice['appointment_id']]);
        $photos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Create Stripe payment link (reuse function from send-sms.php)
    require_once __DIR__ . '/send-sms.php';
    $paymentLink = createStripePaymentLink($invoice);

    // Compose email
    $subject = "Invoice {$invoice['invoice_number']} from " . BUSINESS_NAME;

    $emailBody = buildInvoiceEmailHTML($invoice, $paymentLink, $photos);

    // Send email via PHPMailer
    $clientName = trim(($invoice['client_first_name'] ?? '') . ' ' . ($invoice['client_last_name'] ?? ''));
    $emailResult = sendInvoiceEmail($emailAddress, $clientName, $subject, $emailBody);

    // Log communication
    $now = date('Y-m-d H:i:s');
    $stmt = $pdo->prepare("
        INSERT INTO communication_logs (
            appointment_id,
            communication_type,
            recipient_email,
            message_type,
            message_subject,
            message_body,
            payment_link,
            delivery_status,
            sent_at,
            created_at
        ) VALUES (?, 'email', ?, 'invoice', ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $invoice['appointment_id'],
        $emailAddress,
        $subject,
        strip_tags($emailBody),
        $paymentLink,
        $emailResult['status'],
        $now,
        $now
    ]);

    $logId = $pdo->lastInsertId();

    sendResponse([
        'success' => true,
        'message' => 'Email sent successfully',
        'communication_log_id' => (int)$logId,
        'payment_link' => $paymentLink,
        'recipient' => $emailAddress,
        'photos_included' => count($photos)
    ]);

} catch (Exception $e) {
    error_log("Send email error: " . $e->getMessage());
    sendError('Failed to send email: ' . $e->getMessage(), 500);
}

/**
 * Build HTML email body for invoice
 */
function buildInvoiceEmailHTML($invoice, $paymentLink, $photos) {
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #2ecc71; color: white; padding: 20px; text-align: center; }
            .content { padding: 20px; background: #f9f9f9; }
            .invoice-details { background: white; padding: 15px; margin: 15px 0; border-radius: 5px; }
            .total { font-size: 24px; font-weight: bold; color: #2ecc71; }
            .button { display: inline-block; padding: 12px 30px; background: #2ecc71; color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; }
            .photos { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin: 20px 0; }
            .photo img { width: 100%; border-radius: 5px; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>' . BUSINESS_NAME . '</h1>
                <p>Professional Lawn Care Services</p>
            </div>

            <div class="content">
                <h2>Hi ' . htmlspecialchars($invoice['client_name']) . ',</h2>
                <p>Thank you for choosing ' . BUSINESS_NAME . '! Your service has been completed.</p>

                <div class="invoice-details">
                    <h3>Invoice Details</h3>
                    <p><strong>Invoice Number:</strong> ' . htmlspecialchars($invoice['invoice_number']) . '</p>
                    <p><strong>Service Date:</strong> ' . date('F j, Y', strtotime($invoice['service_date'])) . '</p>
                    <p><strong>Service:</strong> ' . htmlspecialchars($invoice['service_name']) . '</p>
                    <p><strong>Property:</strong> ' . htmlspecialchars($invoice['property_address']) . ', ' . htmlspecialchars($invoice['property_city']) . '</p>
                    <hr>
                    <p><strong>Amount:</strong> <span class="total">$' . number_format($invoice['total_amount'], 2) . '</span></p>
                    <p><strong>Due Date:</strong> ' . date('F j, Y', strtotime($invoice['due_date'])) . '</p>
                    <p><strong>Payment Terms:</strong> ' . strtoupper($invoice['payment_terms']) . '</p>
                </div>

                <div style="text-align: center;">
                    <a href="' . htmlspecialchars($paymentLink) . '" class="button">Pay Invoice Online</a>
                    <p style="font-size: 12px; color: #666;">Secure payment powered by Stripe</p>
                </div>';

    if (!empty($photos)) {
        $html .= '<h3>Job Photos</h3><div class="photos">';
        foreach ($photos as $photo) {
            $html .= '<div class="photo">';
            $html .= '<img src="' . htmlspecialchars($photo['photo_url']) . '" alt="' . htmlspecialchars($photo['caption'] ?? 'Job photo') . '">';
            if ($photo['caption']) {
                $html .= '<p style="font-size: 12px; text-align: center;">' . htmlspecialchars($photo['caption']) . '</p>';
            }
            $html .= '</div>';
        }
        $html .= '</div>';
    }

    $html .= '
                <p>If you have any questions about this invoice, please don\'t hesitate to contact us.</p>

                <p>Thank you for your business!</p>
            </div>

            <div class="footer">
                <p>' . BUSINESS_NAME . '</p>
                <p>' . BUSINESS_PHONE . '</p>
                <p>' . BUSINESS_ADDRESS . '</p>
            </div>
        </div>
    </body>
    </html>';

    return $html;
}

/**
 * Send email via PHPMailer
 */
function sendInvoiceEmail($to, $toName, $subject, $htmlBody) {
    // If email is not configured, simulate success
    if (empty(SMTP_HOST)) {
        error_log("Email not configured. Would send to $to: $subject");
        return ['status' => 'sent', 'message' => 'Simulated (SMTP not configured)'];
    }

    try {
        require_once __DIR__ . '/../../../vendor/phpmailer/phpmailer/src/PHPMailer.php';
        require_once __DIR__ . '/../../../vendor/phpmailer/phpmailer/src/SMTP.php';
        require_once __DIR__ . '/../../../vendor/phpmailer/phpmailer/src/Exception.php';

        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

        // Server settings
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER;
        $mail->Password = SMTP_PASS;
        $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = SMTP_PORT;

        // Recipients
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($to, $toName);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $htmlBody;
        $mail->AltBody = strip_tags($htmlBody);

        $mail->send();

        return ['status' => 'sent'];

    } catch (Exception $e) {
        error_log("Email send error: " . $e->getMessage());
        return [
            'status' => 'failed',
            'error' => $e->getMessage()
        ];
    }
}
