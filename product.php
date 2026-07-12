<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/cart.php';

$productId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        flash_set('danger', 'Invalid form submission. Please try again.');
        redirect('/product.php?id=' . $productId);
    }

    $productId = (int) ($_POST['product_id'] ?? 0);
    $qty = (int) ($_POST['quantity'] ?? 1);
    $action = $_POST['action'] ?? 'add';

    if (cart_add($productId, $qty)) {
        if ($action === 'buy_now') {
            redirect('/checkout.php');
        }
        flash_set('success', 'Added to cart.');
        redirect('/product.php?id=' . $productId);
    }

    $errors[] = 'Could not add to cart. Check stock and try again.';
}

$product = $productId > 0
    ? q1('SELECT * FROM products WHERE id = ?', [$productId])
    : null;

if (!$product) {
    flash_set('warning', 'Product not found.');
    redirect('/shop.php');
}

$images = q(
    'SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order ASC',
    [$productId]
);
$isSvg = static fn(array $img): bool => (bool) preg_match('/\.svg$/i', $img['image_path']);
$photos = array_values(array_filter($images, static fn($img) => !$isSvg($img)));
$blueprints = array_values(array_filter($images, $isSvg));
$reviews = q(
    'SELECT * FROM reviews WHERE product_id = ? ORDER BY created_at DESC',
    [$productId]
);
$reviewSummary = q1(
    'SELECT AVG(rating) AS avg_rating, COUNT(*) AS review_count FROM reviews WHERE product_id = ?',
    [$productId]
);
$specs = parse_specs($product['long_description']);
$inStock = (int) $product['stock_qty'] > 0;

$pageTitle = $product['name'];
$extraScripts = ['/assets/js/cart.js', '/assets/js/gallery.js'];

require_once __DIR__ . '/includes/header.php';
?>

<div class="product-layout">
    <section class="product-gallery">
        <?php $mainImage = $photos[0] ?? null; ?>
        <div class="product-gallery__main">
            <img id="galleryMain" src="<?= e($mainImage['image_path'] ?? '') ?>" alt="<?= e($product['name']) ?>">
        </div>
        <?php if (count($photos) > 1): ?>
            <div class="product-gallery__thumbs">
                <?php foreach ($photos as $index => $image): ?>
                    <button type="button"
                        class="product-gallery__thumb<?= $index === 0 ? ' is-active' : '' ?>"
                        data-gallery-thumb
                        data-src="<?= e($image['image_path']) ?>"
                        data-alt="<?= e($product['name']) ?> image <?= $index + 1 ?>"
                        aria-label="Show image <?= $index + 1 ?>">
                        <img src="<?= e($image['image_path']) ?>" alt="">
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section>
        <p class="sku mb-1"><?= e($product['sku']) ?></p>
        <h1 class="h2"><?= e($product['name']) ?></h1>
        <p class="price fs-4 mb-2"><?= e(money((float) $product['price'])) ?></p>
        <?= render_tank_gauge((int) $product['stock_qty']) ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger mt-3"><?= e($errors[0]) ?></div>
        <?php endif; ?>

        <form method="post" class="mt-4">
            <?= csrf_field() ?>
            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
            <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                <label for="quantity" class="mb-0">Qty</label>
                <div class="input-group qty-input" data-qty-stepper>
                    <button type="button" class="btn btn-outline-secondary" data-qty-minus aria-label="Decrease quantity">−</button>
                    <input type="number" class="form-control text-center" id="quantity" name="quantity" value="1" min="1" max="<?= (int) $product['stock_qty'] ?>" <?= $inStock ? '' : 'disabled' ?>>
                    <button type="button" class="btn btn-outline-secondary" data-qty-plus aria-label="Increase quantity">+</button>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="submit" name="action" value="add" class="btn btn-primary" <?= $inStock ? '' : 'disabled' ?>>Add to cart</button>
                <button type="submit" name="action" value="buy_now" class="btn btn-outline-primary" <?= $inStock ? '' : 'disabled' ?>>Buy now</button>
            </div>
        </form>

        <table class="spec-table mt-4">
            <tbody>
                <?php foreach ($specs as $spec): ?>
                    <tr>
                        <th scope="row"><?= e($spec['key']) ?></th>
                        <td><?= e($spec['value']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</div>

<?php if (!empty($blueprints)): ?>
<section class="tech-drawings">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="h4 mb-0">Technical drawings</h2>
        <span class="stock-count">Reference schematics — not to scale</span>
    </div>
    <div class="tech-drawings__grid">
        <?php foreach ($blueprints as $index => $drawing): ?>
            <figure class="tech-drawing">
                <img src="<?= e($drawing['image_path']) ?>" alt="<?= e($product['name']) ?> technical drawing <?= $index + 1 ?>" loading="lazy">
            </figure>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section class="reviews-section">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="h4 mb-0">Reviews</h2>
        <?php if ($reviewSummary && (int) $reviewSummary['review_count'] > 0): ?>
            <div>
                <?= render_stars((float) $reviewSummary['avg_rating']) ?>
                <span class="stock-count ms-2"><?= e(number_format((float) $reviewSummary['avg_rating'], 1)) ?> (<?= (int) $reviewSummary['review_count'] ?>)</span>
            </div>
        <?php endif; ?>
    </div>

    <?php if (empty($reviews)): ?>
        <p class="text-muted">No reviews yet.</p>
    <?php else: ?>
        <?php foreach ($reviews as $review): ?>
            <article class="review-item">
                <div class="d-flex justify-content-between gap-2">
                    <strong><?= e($review['reviewer_name']) ?></strong>
                    <?= render_stars((int) $review['rating']) ?>
                </div>
                <p class="mb-0 mt-2"><?= e($review['comment']) ?></p>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
