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

if (!$productId || $productId < 1) {
    http_response_code(400);
    exit('Invalid product.');
}

// Check that the product exists
$stmt = $pdo->prepare(
    "SELECT id FROM products WHERE id = ?"
);

$stmt->execute([$productId]);

if (!$stmt->fetch()) {
    http_response_code(404);
    exit('Product not found.');
}

// Initialize cart
$_SESSION['cart'] ??= [];

// Add product or increase quantity
$_SESSION['cart'][$productId] =
    ($_SESSION['cart'][$productId] ?? 0) + 1;

header('Location: cart.php');
exit;