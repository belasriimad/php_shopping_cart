<?php

require_once 'includes/functions.php';

$pageTitle = 'Our Products';

$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");

$products = $stmt->fetchAll();

require_once 'includes/header.php';

?>

<div class="text-center mb-5">

    <h1 class="fw-bold">Our Products</h1>

    <p class="text-muted">
        Discover our products and add your favorites to the cart.
    </p>

</div>

<div class="row g-4">

    <?php foreach ($products as $product): ?>

        <div class="col-md-6 col-lg-4">

            <div class="card h-100 shadow-sm border-0">

                <div class="card-body">

                    <div class="bg-light rounded text-center py-4 mb-3">
                        <i class="bi bi-box-seam display-3 text-primary"></i>
                    </div>

                    <h5 class="card-title fw-bold">
                        <?= htmlspecialchars($product['name']) ?>
                    </h5>

                    <p class="text-muted">
                        <?= htmlspecialchars($product['description'] ?? '') ?>
                    </p>

                    <h5 class="text-primary fw-bold">
                        $<?= number_format($product['price'], 2) ?>
                    </h5>

                    <form action="add-to-cart.php" method="POST">
                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(csrfToken()) ?>"
                        >
                        
                        <input
                            type="hidden"
                            name="product_id"
                            value="<?= (int) $product['id'] ?>"
                        >

                        <button class="btn btn-primary w-100">
                            <i class="bi bi-cart-plus"></i>
                            Add to Cart
                        </button>

                    </form>

                </div>

            </div>

        </div>

    <?php endforeach; ?>

</div>

<?php require_once 'includes/footer.php'; ?>