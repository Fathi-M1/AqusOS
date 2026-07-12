<?php
require_once __DIR__ . '/includes/auth.php';

require_login();

$orders = q(
    'SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC',
    [current_user()['id']]
);

$orderItemsByOrder = [];
if (!empty($orders)) {
    $orderIds = array_column($orders, 'id');
    $placeholders = implode(',', array_fill(0, count($orderIds), '?'));
    $allItems = q(
        "SELECT * FROM order_items WHERE order_id IN ($placeholders) ORDER BY id ASC",
        $orderIds
    );
    foreach ($allItems as $item) {
        $orderItemsByOrder[$item['order_id']][] = $item;
    }
}

$pageTitle = 'Orders';
require_once __DIR__ . '/includes/header.php';
?>

<h1 class="h2 page-heading">Order history</h1>

<?php if (empty($orders)): ?>
    <div class="empty-state">
        <p class="mb-3">You have not placed any orders yet.</p>
        <a href="<?= e(url('/shop.php')) ?>" class="btn btn-primary">Shop kits</a>
    </div>
<?php else: ?>
    <?php foreach ($orders as $order): ?>
        <article class="card mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                    <div>
                        <p class="order-number mb-1">Order #<?= (int) $order['id'] ?></p>
                        <p class="small text-muted mb-0"><?= e(date('M j, Y g:i A', strtotime($order['created_at']))) ?></p>
                    </div>
                    <div class="text-md-end">
                        <span class="text-capitalize"><?= e($order['status']) ?></span>
                        <p class="price mb-0"><?= e(money((float) $order['total_amount'])) ?></p>
                    </div>
                </div>
                <ul class="list-unstyled mb-0">
                    <?php foreach ($orderItemsByOrder[$order['id']] ?? [] as $item): ?>
                        <li class="d-flex justify-content-between gap-2 border-top pt-2 mt-2">
                            <span><?= e($item['product_name_snapshot']) ?> × <span class="stock-count"><?= (int) $item['quantity'] ?></span></span>
                            <span class="stock-count"><?= e(money((float) $item['unit_price_snapshot'] * (int) $item['quantity'])) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <a href="<?= e(url('/order_confirmation.php?order_id=' . (int) $order['id'])) ?>" class="btn btn-sm btn-outline-primary mt-3">View details</a>
            </div>
        </article>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
