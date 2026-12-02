<?php

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/stripe.php';

// Get Stripe session ID
$sessionId = $_GET['session_id'] ?? '';

if (
    !is_string($sessionId) ||
    !preg_match('/^cs_(test|live)_[a-zA-Z0-9]+$/', $sessionId)
) {
    http_response_code(400);
    exit('Invalid checkout session.');
}

try {

    // Retrieve Checkout Session from Stripe
    $session = \Stripe\Checkout\Session::retrieve($sessionId);

    // Find the corresponding order
    $stmt = $pdo->prepare("
        SELECT *
        FROM orders
        WHERE stripe_session_id = ?
        LIMIT 1
    ");

    $stmt->execute([$session->id]);

    $order = $stmt->fetch();

    if (!$order) {
        http_response_code(404);
        exit('Order not found.');
    }

    // Verify payment information
    $isPaid = (
        $session->payment_status === 'paid' &&
        $session->currency === 'usd' &&
        $session->amount_total === (int) round((float) $order['total'] * 100)
    );

    if ($isPaid) {
        unset($_SESSION['cart']);
    }

    $pageTitle = 'Payment Result';

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);
    exit('Unable to retrieve payment information.');

}

require_once __DIR__ . '/includes/header.php';

?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">

        <div class="card border-0 shadow-sm text-center">
            <div class="card-body p-5">

                <?php if ($isPaid): ?>

                    <div class="text-success mb-3">
                        <i class="bi bi-check-circle-fill display-1"></i>
                    </div>

                    <h2 class="fw-bold mb-3">Payment Successful!</h2>

                    <p class="text-muted">
                        Thank you for your purchase.
                        Your payment has been received successfully.
                    </p>

                    <p class="mb-4">
                        Order Number:
                        <strong>#<?= htmlspecialchars((string) $order['id']) ?></strong>
                    </p>

                    <a href="index.php" class="btn btn-primary">
                        Continue Shopping
                    </a>

                <?php else: ?>

                    <div class="text-warning mb-3">
                        <i class="bi bi-clock-history display-1"></i>
                    </div>

                    <h2 class="fw-bold mb-3">Payment Not Completed</h2>

                    <p class="text-muted">
                        Your payment has not been confirmed yet.
                        Please check your order status again later.
                    </p>

                    <a href="index.php" class="btn btn-primary">
                        Return to Shop
                    </a>

                <?php endif; ?>

            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>