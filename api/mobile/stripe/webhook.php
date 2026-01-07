<?php
/**
 * Stripe Webhook Handler
 * POST /api/mobile/stripe/webhook
 *
 * Handles Stripe webhook events for payment confirmations
 * This endpoint does NOT require JWT authentication - Stripe signature verification instead
 *
 * Supported events:
 * - checkout.session.completed: Payment successful
 * - payment_intent.succeeded: Payment processed
 * - payment_intent.payment_failed: Payment failed
 */

if (!defined('LJ_LAWN_SERVICE')) {
    die('Direct access not permitted');
}

try {
    // Get raw POST body
    $payload = @file_get_contents('php://input');
    $sigHeader = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

    // If Stripe is not configured, log and exit
    if (empty(STRIPE_WEBHOOK_SECRET)) {
        error_log("Stripe webhook received but STRIPE_WEBHOOK_SECRET not configured");
        http_response_code(200); // Return 200 to prevent retries
        echo json_encode(['received' => true, 'note' => 'Stripe not configured']);
        exit();
    }

    // Verify Stripe signature
    try {
        require_once __DIR__ . '/../../../vendor/stripe/stripe-php/init.php';

        \Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

        $event = \Stripe\Webhook::constructEvent(
            $payload,
            $sigHeader,
            STRIPE_WEBHOOK_SECRET
        );

    } catch (\UnexpectedValueException $e) {
        // Invalid payload
        error_log("Stripe webhook invalid payload: " . $e->getMessage());
        http_response_code(400);
        echo json_encode(['error' => 'Invalid payload']);
        exit();

    } catch (\Stripe\Exception\SignatureVerificationException $e) {
        // Invalid signature
        error_log("Stripe webhook invalid signature: " . $e->getMessage());
        http_response_code(400);
        echo json_encode(['error' => 'Invalid signature']);
        exit();
    }

    $pdo = get_db();

    // Handle the event
    switch ($event->type) {
        case 'checkout.session.completed':
            $session = $event->data->object;

            // Extract invoice ID from metadata
            $invoiceId = $session->metadata->invoice_id ?? null;

            if (!$invoiceId) {
                error_log("Stripe webhook: checkout.session.completed but no invoice_id in metadata");
                break;
            }

            // Get invoice
            $stmt = $pdo->prepare("SELECT * FROM invoices WHERE id = ?");
            $stmt->execute([$invoiceId]);
            $invoice = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$invoice) {
                error_log("Stripe webhook: Invoice $invoiceId not found");
                break;
            }

            // Update invoice as paid (portable across DB engines)
            $now = date('Y-m-d H:i:s');
            $today = date('Y-m-d');
            $stmt = $pdo->prepare("
                UPDATE invoices
                SET
                    payment_status = 'paid',
                    payment_method = 'stripe',
                    payment_date = ?,
                    amount_paid = total_amount,
                    stripe_payment_id = ?,
                    updated_at = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $now,
                $session->payment_intent ?? $session->id,
                $now,
                $invoiceId
            ]);

            // Update appointment payment received date
            $stmt = $pdo->prepare("
                UPDATE appointments
                SET payment_received_date = ?
                WHERE id = (SELECT appointment_id FROM invoices WHERE id = ?)
            ");

            $stmt->execute([$today, $invoiceId]);

            error_log("Stripe webhook: Invoice $invoiceId marked as paid");

            // TODO: Send payment confirmation email/SMS to client

            break;

        case 'payment_intent.succeeded':
            $paymentIntent = $event->data->object;

            // Find invoice by payment intent ID
            $stmt = $pdo->prepare("
                SELECT id FROM invoices
                WHERE stripe_payment_id = ?
            ");

            $stmt->execute([$paymentIntent->id]);
            $invoiceId = $stmt->fetchColumn();

            if ($invoiceId) {
                // Update invoice
                $now = date('Y-m-d H:i:s');
                $stmt = $pdo->prepare("
                    UPDATE invoices
                    SET
                        payment_status = 'paid',
                        payment_method = 'stripe',
                        payment_date = ?,
                        amount_paid = total_amount,
                        updated_at = ?
                    WHERE id = ?
                ");

                $stmt->execute([$now, $now, $invoiceId]);

                error_log("Stripe webhook: Payment intent succeeded for invoice $invoiceId");
            }

            break;

        case 'payment_intent.payment_failed':
            $paymentIntent = $event->data->object;

            error_log("Stripe webhook: Payment failed - " . $paymentIntent->id);

            // TODO: Notify admin about failed payment

            break;

        default:
            error_log("Stripe webhook: Unhandled event type - " . $event->type);
    }

    // Return 200 response
    http_response_code(200);
    echo json_encode(['received' => true, 'event_type' => $event->type]);

} catch (Exception $e) {
    error_log("Stripe webhook error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Webhook handler failed']);
}
