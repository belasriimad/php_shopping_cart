<?php

require_once 'includes/functions.php';
require_once 'config/stripe.php';

$webhookSecret = getenv('STRIPE_WEBHOOK_SECRET');

if (!$webhookSecret) {
    http_response_code(500);
    exit('Webhook configuration missing.');
}

$payload = file_get_contents('php://input');

$signature = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

try {

    // Verify Stripe signature
    $event = \Stripe\Webhook::constructEvent(
        $payload,
        $signature,
        $webhookSecret
    );

} catch (UnexpectedValueException $e) {

    http_response_code(400);
    exit('Invalid payload.');

} catch (\Stripe\Exception\SignatureVerificationException $e) {

    http_response_code(400);
    exit('Invalid signature.');

}

// Handle successful payments
if (
    in_array($event->type, [
        'checkout.session.completed',
        'checkout.session.async_payment_succeeded'
    ], true)
) {

    $session = $event->data->object;

    if ($session->payment_status === 'paid') {

        $stmt = $pdo->prepare("
            UPDATE orders
            SET payment_status = 'paid'
            WHERE stripe_session_id = ?
        ");

        $stmt->execute([$session->id]);

    }

}

// Handle failed asynchronous payments
if ($event->type === 'checkout.session.async_payment_failed') {

    $session = $event->data->object;

    $stmt = $pdo->prepare("
        UPDATE orders
        SET payment_status = 'failed'
        WHERE stripe_session_id = ?
        AND payment_status = 'pending'
    ");

    $stmt->execute([$session->id]);

}

http_response_code(200);

echo 'Webhook received.';