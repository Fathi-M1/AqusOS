<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/cart.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        flash_set('danger', 'Invalid form submission. Please try again.');
        redirect('/cart.php');
    }

    $action = $_POST['action'] ?? '';
    $productId = (int) ($_POST['product_id'] ?? 0);
    $qty = (int) ($_POST['quantity'] ?? 1);

    if ($action === 'update') {
        if (cart_set($productId, $qty)) {
            flash_set('success', 'Cart updated.');
        } else {
            flash_set('danger', 'Could not update quantity. Check stock availability.');
        }
    } elseif ($action === 'remove') {
        cart_remove($productId);
        flash_set('success', 'Item removed from cart.');
    } elseif ($action === 'add') {
        if (cart_add($productId, $qty)) {
            flash_set('success', 'Added to cart.');
        } else {
            flash_set('danger', 'Could not add item. Check stock availability.');
        }
    }

    redirect('/cart.php');
}

$items = cart_items();
$pageTitle = 'Cart';
$extraScripts = ['/assets/js/cart.js'];

require_once __DIR__ . '/includes/header.php';
?>

<h1 class="h2 page-heading">Cart</h1>

<?php if (empty($items)): ?>
    <div class="empty-state">
        <p class="mb-3">Your cart is empty.</p>
        <a href="<?= e(url('/shop.php')) ?>" class="btn btn-primary">Shop kits</a>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table cart-table align-middle">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Line total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <?php $product = $item['product']; ?>
                    <tr>
                        <td>
                            <div class="d-flex gap-3 align-items-center">
                                <img class="cart-item__image" src="<?= e($product['image_path']) ?>" alt="<?= e($product['name']) ?>">
                                <div>
                                    <a href="<?= e(url('/product.php?id=' . (int) $product['id'])) ?>" class="fw-medium text-decoration-none"><?= e($product['name']) ?></a>
                                    <div class="sku small"><?= e($product['sku']) ?></div>
                                    <?= render_tank_gauge((int) $product['stock_qty']) ?>
                                </div>
                            </div>
                        </td>
                        <td class="stock-count"><?= e(money((float) $product['price'])) ?></td>
                        <td>
                            <form method="post" class="d-flex align-items-center gap-2">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                <div class="input-group qty-input" data-qty-stepper>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" data-qty-minus>−</button>
                                    <input type="number" class="form-control form-control-sm text-center" name="quantity" value="<?= (int) $item['quantity'] ?>" min="1" max="<?= (int) $product['stock_qty'] ?>">
                                    <button type="button" class="btn btn-outline-secondary btn-sm" data-qty-plus>+</button>
                                </div>
                                <button type="submit" class="btn btn-sm btn-outline-primary">Update</button>
                            </form>
                        </td>
                        <td class="stock-count"><?= e(money((float) $item['line_total'])) ?></td>
                        <td>
                            <form method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-link text-danger">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="row justify-content-end">
        <div class="col-md-5">
            <div class="order-summary">
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span>
                    <span class="stock-count"><?= e(money(cart_subtotal())) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <strong>Total</strong>
                    <strong class="price"><?= e(money(cart_total())) ?></strong>
                </div>
                <a href="<?= e(url('/checkout.php')) ?>" class="btn btn-primary w-100">Proceed to checkout</a>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
