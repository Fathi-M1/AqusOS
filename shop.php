<?php
require_once __DIR__ . '/includes/header.php';

$category = trim($_GET['category'] ?? '');
$params = [];
$sql = "SELECT p.*, (
    SELECT image_path FROM product_images pi
    WHERE pi.product_id = p.id
    ORDER BY pi.sort_order ASC
    LIMIT 1
) AS image_path
FROM products p";

if ($category !== '') {
    $sql .= ' WHERE p.category = ?';
    $params[] = $category;
}

$sql .= ' ORDER BY p.category ASC, p.name ASC';
$products = q($sql, $params);
$categories = q('SELECT DISTINCT category FROM products ORDER BY category ASC');

$pageTitle = $category !== '' ? $category : 'Shop';
?>

<div class="page-heading d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div>
        <h1 class="h2 mb-1">Shop</h1>
        <p class="text-muted mb-0">AquaOS kits and field add-ons.</p>
    </div>
    <div class="filter-pills">
        <a href="<?= e(url('/shop.php')) ?>" class="btn btn-sm btn-outline-primary<?= $category === '' ? ' active' : '' ?>">All</a>
        <?php foreach ($categories as $cat): ?>
            <a href="<?= e(url('/shop.php?category=' . urlencode($cat['category']))) ?>" class="btn btn-sm btn-outline-primary<?= $category === $cat['category'] ? ' active' : '' ?>"><?= e($cat['category']) ?></a>
        <?php endforeach; ?>
    </div>
</div>

<?php if (empty($products)): ?>
    <div class="empty-state">
        <p class="mb-3">No products in this category.</p>
        <a href="<?= e(url('/shop.php')) ?>" class="btn btn-primary">View all products</a>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($products as $product): ?>
            <div class="col-md-6 col-lg-4">
                <article class="card product-card h-100">
                    <a href="<?= e(url('/product.php?id=' . (int) $product['id'])) ?>">
                        <img src="<?= e($product['image_path']) ?>" alt="<?= e($product['name']) ?>">
                    </a>
                    <div class="card-body d-flex flex-column">
                        <p class="sku mb-1"><?= e($product['sku']) ?></p>
                        <h2 class="h5"><a href="<?= e(url('/product.php?id=' . (int) $product['id'])) ?>" class="text-decoration-none text-reset"><?= e($product['name']) ?></a></h2>
                        <p class="small text-muted flex-grow-1"><?= e($product['short_description']) ?></p>
                        <p class="price mb-1"><?= e(money((float) $product['price'])) ?></p>
                        <?= render_tank_gauge((int) $product['stock_qty']) ?>
                        <a href="<?= e(url('/product.php?id=' . (int) $product['id'])) ?>" class="btn btn-outline-primary btn-sm mt-3 align-self-start">View details</a>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
