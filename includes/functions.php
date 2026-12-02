<?php

require_once __DIR__ . '/../config/bootstrap.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

// Generate or retrieve CSRF token
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Validate CSRF token
function verifyCsrfToken(): void
{
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals(csrfToken(), $token)
    ) {
        http_response_code(403);
        exit('Invalid CSRF token.');
    }
}

// Get all products in the cart
function getCartItems(): array
{
    global $pdo;

    $cart = $_SESSION['cart'] ?? [];

    if (empty($cart)) {
        return [];
    }

    $ids = array_keys($cart);

    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $pdo->prepare(
        "SELECT * FROM products WHERE id IN ($placeholders)"
    );

    $stmt->execute($ids);

    $products = $stmt->fetchAll();

    $items = [];

    foreach ($products as $product) {

        $quantity = (int) $cart[$product['id']];

        $items[] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => (float) $product['price'],
            'quantity' => $quantity,
            'subtotal' => (float) $product['price'] * $quantity,
        ];
    }

    return $items;
}

// Calculate cart total
function getCartTotal(): float
{
    $total = 0;

    foreach (getCartItems() as $item) {
        $total += $item['subtotal'];
    }

    return $total;
}