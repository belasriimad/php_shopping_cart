<?php

$pageTitle = 'Payment Cancelled';

require_once 'includes/functions.php';

require_once 'includes/header.php';

?>

<div class="card border-0 shadow-sm text-center p-5">

    <i class="bi bi-x-circle-fill text-danger display-1"></i>

    <h2 class="fw-bold mt-3">
        Payment Cancelled
    </h2>

    <p class="text-muted">
        Your payment was not completed.
        You can return to your shopping cart and try again.
    </p>

    <a href="cart.php" class="btn btn-primary mx-auto">
        Return to Cart
    </a>

</div>

<?php require_once 'includes/footer.php'; ?>