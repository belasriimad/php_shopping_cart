<?php

require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

verifyCsrfToken();

$productId = filter_input(
    INPUT_POST,
    'product_id',
    FILTER_VALIDATE_INT
);

$quantity = filter_input(
    INPUT_POST,
    'quantity',
    FILTER_VALIDATE_INT
);

if (
    !$productId ||
    !$quantity ||
    $quantity < 1 ||
    $quantity > 99 ||
    !isset($_SESSION['cart'][$productId])
) {
    http_response_code(400);
    exit('Invalid cart information.');
}

$_SESSION['cart'][$productId] = $quantity;

header('Location: cart.php');
exit;