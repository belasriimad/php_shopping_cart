<?php

require_once __DIR__ . '/bootstrap.php';

$stripeSecretKey = $_ENV['STRIPE_SECRET_KEY'] ?? '';

if (!$stripeSecretKey) {
    throw new RuntimeException('Stripe secret key is missing.');
}

\Stripe\Stripe::setApiKey($stripeSecretKey);