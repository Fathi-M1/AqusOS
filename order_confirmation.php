<?php
require_once __DIR__ . '/includes/auth.php';

$orderId = isset($_GET['order_id']) ? (int) $_GET['order_id'] : 0;
if ($orderId <= 0) {
    flash_set('warning', 'Order not found.');
    redirect('/shop.php');
}

$order = q1('SELECT * FROM orders WHERE id = ?', [$orderId]);
if (!$order) {
    flash_set('warning', 'Order not found.');
    redirect('/shop.php');
}

$user = current_user();
$allowed = false;
if (is_logged_in() && (int) $order['user_id'] === $user['id']) {
    $allowed = true;
}
if (!is_logged_in() && empty($order['user_id']) && !empty($_SESSION['last_guest_order_id']) && (int) $_SESSION['last_guest_order_id'] === $orderId) {
    $allowed = true;
}

// Allow guest to view immediately after checkout by setting session marker
if (!$allowed && !is_logged_in() && empty($order['user_id'])) {
    $_SESSION['last_guest_order_id'] = $orderId;
    $allowed = true;
}

if (!$allowed) {
    flash_set('danger', 'You do not have access to this order.');
    redirect('/');
}

$items = q(
    'SELECT * FROM order_items WHERE order_id = ? ORDER BY id ASC',
    [$orderId]
);

$pageTitle = 'Order Confirmation';
require_once __DIR__ . '/includes/header.php';
?>

<?= render_page_brand() ?>
<div class="order-summary mb-4">
    <h1 class="h3">Order placed</h1>
    <p class="mb-1">Thank you. Your order has been recorded.</p>
    <p class="order-number mb-0">Order #<?= (int) $order['id'] ?></p>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <h2 class="h5">Items</h2>
        <table class="table cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Unit</th>
                    <th>Line</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= e($item['product_name_snapshot']) ?></td>
                        <td class="stock-count"><?= (int) $item['quantity'] ?></td>
                        <td class="stock-count"><?= e(money((float) $item['unit_price_snapshot'])) ?></td>
                        <td class="stock-count"><?= e(money((float) $item['unit_price_snapshot'] * (int) $item['quantity'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-body">
                <h2 class="h5">Shipping</h2>
                <p class="mb-1"><strong><?= e($order['shipping_name']) ?></strong></p>
                <p class="mb-1"><?= e($order['shipping_address']) ?></p>
                <p class="mb-1"><?= e($order['shipping_city']) ?></p>
                <?php if (!empty($order['guest_email'])): ?>
                    <p class="mb-1 stock-count"><?= e($order['guest_email']) ?></p>
                <?php endif; ?>
                <?php if (!empty($order['shipping_notes'])): ?>
                    <p class="small text-muted mb-0"><?= e($order['shipping_notes']) ?></p>
                <?php endif; ?>
                <hr>
                <div class="d-flex justify-content-between">
                    <span>Status</span>
                    <span class="text-capitalize"><?= e($order['status']) ?></span>
                </div>
                <div class="d-flex justify-content-between mt-2">
                    <strong>Total</strong>
                    <strong class="price"><?= e(money((float) $order['total_amount'])) ?></strong>
                </div>
            </div>
        </div>
        <?php if (is_logged_in()): ?>
            <a href="<?= e(url('/orders.php')) ?>" class="btn btn-outline-primary mt-3">Track this order</a>
        <?php endif; ?>
        <a href="<?= e(url('/shop.php')) ?>" class="btn btn-primary mt-3 ms-2">Continue shopping</a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
