<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/cart.php';

$items = cart_items();
if (empty($items)) {
    flash_set('warning', 'Your cart is empty.');
    redirect('/shop.php');
}

$errors = [];
$user = current_user();
$form = [
    'shipping_name' => $user['full_name'] ?? '',
    'guest_email' => $user['email'] ?? '',
    'shipping_address' => '',
    'shipping_city' => '',
    'shipping_notes' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        $errors[] = 'Invalid form submission. Please try again.';
    } else {
        $form = [
            'shipping_name' => trim($_POST['shipping_name'] ?? ''),
            'guest_email' => trim($_POST['guest_email'] ?? ''),
            'shipping_address' => trim($_POST['shipping_address'] ?? ''),
            'shipping_city' => trim($_POST['shipping_city'] ?? ''),
            'shipping_notes' => trim($_POST['shipping_notes'] ?? ''),
        ];

        if ($form['shipping_name'] === '') {
            $errors[] = 'Shipping name is required.';
        }
        if (!is_logged_in()) {
            if ($form['guest_email'] === '' || !filter_var($form['guest_email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'A valid email is required for guest checkout.';
            }
        }
        if ($form['shipping_address'] === '') {
            $errors[] = 'Shipping address is required.';
        }
        if ($form['shipping_city'] === '') {
            $errors[] = 'Shipping city is required.';
        }

        if (empty($errors)) {
            $pdo = db();
            try {
                $pdo->beginTransaction();

                foreach ($items as $item) {
                    $product = q1(
                        'SELECT id, name, price, stock_qty FROM products WHERE id = ? FOR UPDATE',
                        [(int) $item['product']['id']]
                    );
                    if (!$product || (int) $product['stock_qty'] < (int) $item['quantity']) {
                        throw new RuntimeException('Insufficient stock for ' . $item['product']['name'] . '.');
                    }
                }

                $total = cart_total();
                $orderStmt = $pdo->prepare(
                    'INSERT INTO orders (
                        user_id, guest_email, shipping_name, shipping_address,
                        shipping_city, shipping_notes, total_amount, status
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $orderStmt->execute([
                    is_logged_in() ? current_user()['id'] : null,
                    is_logged_in() ? null : $form['guest_email'],
                    $form['shipping_name'],
                    $form['shipping_address'],
                    $form['shipping_city'],
                    $form['shipping_notes'] !== '' ? $form['shipping_notes'] : null,
                    $total,
                    'paid',
                ]);
                $orderId = (int) $pdo->lastInsertId();

                $itemStmt = $pdo->prepare(
                    'INSERT INTO order_items (
                        order_id, product_id, product_name_snapshot, unit_price_snapshot, quantity
                    ) VALUES (?, ?, ?, ?, ?)'
                );
                $stockStmt = $pdo->prepare(
                    'UPDATE products SET stock_qty = stock_qty - ? WHERE id = ? AND stock_qty >= ?'
                );

                foreach ($items as $item) {
                    $productId = (int) $item['product']['id'];
                    $qty = (int) $item['quantity'];

                    $itemStmt->execute([
                        $orderId,
                        $productId,
                        $item['product']['name'],
                        $item['product']['price'],
                        $qty,
                    ]);

                    $stockStmt->execute([$qty, $productId, $qty]);
                    if ($stockStmt->rowCount() !== 1) {
                        throw new RuntimeException('Stock update failed for ' . $item['product']['name'] . '.');
                    }
                }

                $pdo->commit();
                cart_clear();
                if (!is_logged_in()) {
                    $_SESSION['last_guest_order_id'] = $orderId;
                }
                redirect('/order_confirmation.php?order_id=' . $orderId);
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $errors[] = $e->getMessage();
            }
        }
    }
}

$pageTitle = 'Checkout';
require_once __DIR__ . '/includes/header.php';
?>

<?= render_page_brand() ?>
<h1 class="h2 page-heading">Checkout</h1>
<div class="checkout-steps">
    <span class="active">Shipping</span>
    <span>Review</span>
    <span>Confirm</span>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-7">
        <form method="post" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="shipping_name" class="form-label">Full name</label>
                <input type="text" class="form-control" id="shipping_name" name="shipping_name" value="<?= e($form['shipping_name']) ?>" required>
            </div>
            <?php if (!is_logged_in()): ?>
                <div class="mb-3">
                    <label for="guest_email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="guest_email" name="guest_email" value="<?= e($form['guest_email']) ?>" required>
                </div>
            <?php endif; ?>
            <div class="mb-3">
                <label for="shipping_address" class="form-label">Shipping address</label>
                <input type="text" class="form-control" id="shipping_address" name="shipping_address" value="<?= e($form['shipping_address']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="shipping_city" class="form-label">City</label>
                <input type="text" class="form-control" id="shipping_city" name="shipping_city" value="<?= e($form['shipping_city']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="shipping_notes" class="form-label">Delivery notes (optional)</label>
                <textarea class="form-control" id="shipping_notes" name="shipping_notes" rows="3"><?= e($form['shipping_notes']) ?></textarea>
            </div>
            <p class="small text-muted">Payment is simulated for this demo — clicking Place Order marks the order as paid.</p>
            <button type="submit" class="btn btn-primary">Place order</button>
        </form>
    </div>
    <div class="col-lg-5">
        <div class="order-summary">
            <h2 class="h5">Order review</h2>
            <ul class="list-unstyled mb-3">
                <?php foreach ($items as $item): ?>
                    <li class="d-flex justify-content-between gap-2 mb-2">
                        <span><?= e($item['product']['name']) ?> × <span class="stock-count"><?= (int) $item['quantity'] ?></span></span>
                        <span class="stock-count"><?= e(money((float) $item['line_total'])) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="d-flex justify-content-between">
                <strong>Total</strong>
                <strong class="price"><?= e(money(cart_total())) ?></strong>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
