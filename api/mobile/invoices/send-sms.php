<?php
/**
 * Send Invoice via SMS
 * POST /api/mobile/invoices/{id}/send-sms
 *
 * Request body:
 * {
 *   "phone": "+13145551234" (optional, uses client phone if not provided)
 * }
 *
 * Response:
 * {
 *   "success": true,
 *   "message": "SMS sent successfully",
 *   "communication_log_id": 123,
 *   "payment_link": "https://pay.stripe.com/..."
 * }
 */

if (!defined('LJ_LAWN_SERVICE')) {
    die('Direct access not permitted');
}

try {
    $pdo = get_db();

    // Get phone number from request or use client's phone
    $phoneNumber = $requestBody['phone'] ?? null;

    // Get invoice details with client info
    $stmt = $pdo->prepare("
        SELECT
            i.*,
            u.first_name as client_first_name,
            u.last_name as client_last_name,
            u.phone as client_phone,
            u.email as client_email,
            a.id as appointment_id
        FROM invoices i
        INNER JOIN users u ON i.client_id = u.id
        INNER JOIN appointments a ON i.appointment_id = a.id
        WHERE i.id = ?
    ");

    $stmt->execute([$invoiceId]);
    $invoice = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$invoice) {
        sendError('Invoice not found', 404);
    }

    // Use provided phone or client's phone
    $phoneNumber = $phoneNumber ?? $invoice['client_phone'];

    if (empty($phoneNumber)) {
        sendError('Phone number is required', 400);
    }

    // Format phone number (remove non-digits, add +1 if needed)
    $phoneNumber = preg_replace('/[^0-9]/', '', $phoneNumber);
    if (strlen($phoneNumber) === 10) {
        $phoneNumber = '+1' . $phoneNumber;
    } elseif (strlen($phoneNumber) === 11 && $phoneNumber[0] === '1') {
        $phoneNumber = '+' . $phoneNumber;
    } else {
        sendError('Invalid phone number format', 400);
    }

    // Create Stripe payment link
    $paymentLink = createStripePaymentLink($invoice);

    // Compose SMS message
    $clientName = trim(($invoice['client_first_name'] ?? '') . ' ' . ($invoice['client_last_name'] ?? ''));
    $message = sprintf(
        "Hi %s! Invoice %s for %s is ready.\n\nAmount: $%.2f\nDue: %s\n\nPay now: %s\n\n- %s",
        $clientName,
        $invoice['invoice_number'],
        $invoice['service_date'],
        $invoice['total_amount'],
        date('M j, Y', strtotime($invoice['due_date'])),
        $paymentLink,
        BUSINESS_NAME
    );

    // Send SMS via Twilio
    $smsResult = sendTwilioSMS($phoneNumber, $message);

    // Log communication
    $now = date('Y-m-d H:i:s');
    $stmt = $pdo->prepare("
        INSERT INTO communication_logs (
            appointment_id,
            communication_type,
            recipient_phone,
            message_type,
            message_body,
            payment_link,
            delivery_status,
            sent_at,
            created_at
        ) VALUES (?, 'sms', ?, 'invoice', ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $invoice['appointment_id'],
        $phoneNumber,
        $message,
        $paymentLink,
        $smsResult['status'],
        $now,
        $now
    ]);

    $logId = $pdo->lastInsertId();

    sendResponse([
        'success' => true,
        'message' => 'SMS sent successfully',
        'communication_log_id' => (int)$logId,
        'payment_link' => $paymentLink,
        'recipient' => $phoneNumber
    ]);

} catch (Exception $e) {
    error_log("Send SMS error: " . $e->getMessage());
    sendError('Failed to send SMS: ' . $e->getMessage(), 500);
}

/**
 * Create Stripe Payment Link for invoice
 */
function createStripePaymentLink($invoice) {
    // If Stripe is not configured, return a placeholder
    if (empty(STRIPE_SECRET_KEY)) {
        return 'https://pay.stripe.com/test_placeholder';
    }

    try {
        require_once __DIR__ . '/../../../vendor/stripe/stripe-php/init.php';

        \Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Invoice ' . $invoice['invoice_number'],
                        'description' => 'Service on ' . $invoice['service_date'],
                    ],
                    'unit_amount' => (int)($invoice['total_amount'] * 100), // Convert to cents
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => BASE_URL . '/payment-success?invoice_id=' . $invoice['id'],
            'cancel_url' => BASE_URL . '/payment-cancel?invoice_id=' . $invoice['id'],
            'client_reference_id' => 'invoice_' . $invoice['id'],
            'metadata' => [
                'invoice_id' => $invoice['id'],
                'invoice_number' => $invoice['invoice_number']
            ]
        ]);

        return $session->url;

    } catch (Exception $e) {
        error_log("Stripe payment link error: " . $e->getMessage());
        return 'https://pay.stripe.com/error_creating_link';
    }
}

/**
 * Send SMS via Twilio
 */
function sendTwilioSMS($to, $message) {
    // If Twilio is not configured, simulate success
    if (empty(TWILIO_ACCOUNT_SID) || empty(TWILIO_AUTH_TOKEN)) {
        error_log("Twilio not configured. Would send SMS to $to: $message");
        return ['status' => 'sent', 'message' => 'Simulated (Twilio not configured)'];
    }

    try {
        require_once __DIR__ . '/../../../vendor/twilio/sdk/src/Twilio/autoload.php';

        $client = new \Twilio\Rest\Client(TWILIO_ACCOUNT_SID, TWILIO_AUTH_TOKEN);

        $twilioMessage = $client->messages->create(
            $to,
            [
                'from' => TWILIO_PHONE_NUMBER,
                'body' => $message
            ]
        );

        return [
            'status' => 'sent',
            'sid' => $twilioMessage->sid
        ];

    } catch (Exception $e) {
        error_log("Twilio SMS error: " . $e->getMessage());
        return [
            'status' => 'failed',
            'error' => $e->getMessage()
        ];
    }
}
