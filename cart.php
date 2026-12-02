<?php

require_once 'includes/functions.php';

$pageTitle = 'Shopping Cart';

$items = getCartItems();

$total = getCartTotal();

require_once 'includes/header.php';

?>

<h1 class="fw-bold mb-4">
    <i class="bi bi-cart3"></i> Shopping Cart
</h1>

<?php if (empty($items)): ?>

    <div class="card border-0 shadow-sm text-center p-5">

        <i class="bi bi-cart-x display-1 text-muted"></i>

        <h4 class="mt-3">Your cart is empty</h4>

        <p class="text-muted">
            You haven't added any products yet.
        </p>

        <a href="index.php" class="btn btn-primary mx-auto">
            Continue Shopping
        </a>

    </div>

<?php else: ?>

    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($items as $item): ?>

                            <tr>

                                <td class="fw-semibold">
                                    <?= htmlspecialchars($item['name']) ?>
                                </td>

                                <td>
                                    $<?= number_format($item['price'], 2) ?>
                                </td>

                                <td>

                                    <form
                                        action="update-cart.php"
                                        method="POST"
                                        class="d-flex gap-2"
                                    >
                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= htmlspecialchars(csrfToken()) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="product_id"
                                            value="<?= (int) $item['id'] ?>"
                                        >

                                        <input
                                            type="number"
                                            name="quantity"
                                            value="<?= $item['quantity'] ?>"
                                            min="1"
                                            max="99"
                                            class="form-control"
                                            style="width: 80px;"
                                        >

                                        <button class="btn btn-outline-primary btn-sm">
                                            Update
                                        </button>

                                    </form>

                                </td>

                                <td class="fw-bold">
                                    $<?= number_format($item['subtotal'], 2) ?>
                                </td>

                                <td>

                                    <form
                                        action="remove-from-cart.php"
                                        method="POST"
                                    >
                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= htmlspecialchars(csrfToken()) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="product_id"
                                            value="<?= (int) $item['id'] ?>"
                                        >

                                        <button class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">

                <a href="index.php" class="btn btn-outline-secondary">
                    Continue Shopping
                </a>

                <div class="text-end">

                    <h4>
                        Total:
                        <span class="text-primary fw-bold">
                            $<?= number_format($total, 2) ?>
                        </span>
                    </h4>

                </div>

            </div>

        </div>

    </div>

    <div class="card border-0 shadow-sm mt-4">

        <div class="card-body">

            <h5 class="fw-bold mb-3">
                Checkout Information
            </h5>

            <form action="checkout.php" method="POST">
                
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars(csrfToken()) ?>"
                >

                <div class="mb-3">

                    <label class="form-label">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="example@email.com"
                        required
                    >

                </div>

                <button class="btn btn-success w-100">
                    <i class="bi bi-credit-card"></i>
                    Pay with Stripe
                </button>

            </form>

        </div>

    </div>

<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>