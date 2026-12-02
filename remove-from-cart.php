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

if (!$productId) {
    http_response_code(400);
    exit('Invalid product.');
}

unset($_SESSION['cart'][$productId]);

header('Location: cart.php');
exit;