<?php

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/stripe.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

verifyCsrfToken();

// Validate customer email
$email = filter_input(
    INPUT_POST,
    'email',
    FILTER_VALIDATE_EMAIL
);

if (!$email) {
    http_response_code(422);
    exit('Please provide a valid email address.');
}

// Get cart items from the database
$items = getCartItems();

if (empty($items)) {
    header('Location: cart.php');
    exit;
}

// Calculate total using database prices
$total = getCartTotal();

if ($total <= 0) {
    http_response_code(400);
    exit('Invalid cart total.');
}

$baseUrl = rtrim($_ENV['APP_URL'], '/');

try {

    // Create the order and order items
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        INSERT INTO orders (customer_email, total)
        VALUES (?, ?)
    ");

    $stmt->execute([$email, $total]);

    $orderId = (int) $pdo->lastInsertId();

    $stmt = $pdo->prepare("
        INSERT INTO order_items
        (order_id, product_id, quantity, price)
        VALUES (?, ?, ?, ?)
    ");

    foreach ($items as $item) {

        $stmt->execute([
            $orderId,
            $item['id'],
            $item['quantity'],
            $item['price']
        ]);

    }

    $pdo->commit();

    // Prepare Stripe line items
    $lineItems = [];

    foreach ($items as $item) {

        $lineItems[] = [
            'price_data' => [
                'currency' => 'usd',

                'product_data' => [
                    'name' => $item['name'],
                ],

                'unit_amount' => (int) round(
                    $item['price'] * 100
                ),
            ],

            'quantity' => $item['quantity'],
        ];

    }

    // Create Stripe Checkout Session
    $checkoutSession = \Stripe\Checkout\Session::create([

        'mode' => 'payment',

        'customer_email' => $email,

        'line_items' => $lineItems,

        'client_reference_id' => (string) $orderId,

        'metadata' => [
            'order_id' => (string) $orderId,
        ],

        'success_url' =>
            $baseUrl . '/success.php?session_id={CHECKOUT_SESSION_ID}',

        'cancel_url' =>
            $baseUrl . '/cancel.php',

    ]);

    // Save Stripe Checkout Session ID
    $stmt = $pdo->prepare("
        UPDATE orders
        SET stripe_session_id = ?
        WHERE id = ?
    ");

    $stmt->execute([
        $checkoutSession->id,
        $orderId
    ]);

    // Redirect customer to Stripe
    header(
        'Location: ' . $checkoutSession->url,
        true,
        303
    );

    exit;

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    http_response_code(500);

    exit('Unable to start checkout. Please try again.');

}
