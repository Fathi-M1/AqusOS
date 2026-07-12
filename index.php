<?php
$isHomePage = true;
$bodyClass = 'page-home';
$extraScripts = ['/assets/js/hero.js', '/assets/js/impact.js'];
$pageTitle = 'Home';

require_once __DIR__ . '/includes/header.php';

$products = q(
    "SELECT p.*, (
        SELECT image_path FROM product_images pi
        WHERE pi.product_id = p.id
        ORDER BY pi.sort_order ASC
        LIMIT 1
    ) AS image_path
    FROM products p
    ORDER BY FIELD(p.category, 'Full Kit', 'Add-on'), p.name ASC"
);

$reviews = q(
    "SELECT r.rating, r.reviewer_name, r.comment, p.name AS product_name
     FROM reviews r
     JOIN products p ON p.id = r.product_id
     ORDER BY r.rating DESC, r.created_at DESC
     LIMIT 3"
);

$heroSlides = [
    ['src' => url('/assets/images/hero/hero-1.jpg'), 'alt' => 'Farmer monitoring field sensors with mobile app in arid crop rows'],
    ['src' => url('/assets/images/hero/hero-2.jpg'), 'alt' => 'Autonomous field robot navigating between crop rows at golden hour'],
    ['src' => url('/assets/images/hero/hero-3.jpg'), 'alt' => 'Solar-powered agricultural robot on tilled soil rows'],
];
?>

<section class="hero-slideshow" data-hero-slideshow aria-label="AquaOS field deployments">
    <div class="hero-slideshow__slides">
        <?php foreach ($heroSlides as $index => $slide): ?>
            <div class="hero-slide<?= $index === 0 ? ' is-active' : '' ?>" data-hero-slide>
                <img src="<?= e($slide['src']) ?>" alt="<?= e($slide['alt']) ?>">
            </div>
        <?php endforeach; ?>
    </div>
    <div class="hero-overlay" aria-hidden="true"></div>

    <div class="hero-content container">
        <div class="hero-content__inner">
            <h1>Field-ready water monitoring for arid-land farms.</h1>
            <p class="hero-lead">Hardware kits that measure flow, soil moisture, and water budget in real field conditions.</p>
            <div class="hero-cta d-flex flex-wrap gap-2">
                <a href="<?= e(url('/shop.php')) ?>" class="btn btn-primary btn-lg">Shop the kits →</a>
                <a href="<?= e(url('/register.php')) ?>" class="btn btn-outline-light btn-lg">Create account</a>
            </div>
        </div>
        <aside class="hero-readout-badge" aria-label="Water saved per kit">
            <span class="hero-readout-badge__label">Water saved / kit</span>
            <span class="hero-readout-badge__value readout-value">~40,000 L / season</span>
        </aside>
    </div>

    <div class="hero-controls">
        <button type="button" class="hero-arrow hero-arrow--prev" data-hero-prev aria-label="Previous slide">‹</button>
        <button type="button" class="hero-arrow hero-arrow--next" data-hero-next aria-label="Next slide">›</button>
    </div>

    <div class="hero-dots" role="tablist" aria-label="Hero slideshow">
        <?php foreach ($heroSlides as $index => $slide): ?>
            <button type="button"
                class="hero-dot<?= $index === 0 ? ' is-active' : '' ?>"
                data-hero-dot
                role="tab"
                aria-label="Slide <?= $index + 1 ?>"
                aria-selected="<?= $index === 0 ? 'true' : 'false' ?>"></button>
        <?php endforeach; ?>
    </div>
</section>

<section class="home-section kits-section">
    <div class="container">
        <div class="section-heading d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <p class="section-eyebrow mb-1">The ultimate kits</p>
                <h2 class="h3 mb-0">Shop AquaOS hardware</h2>
            </div>
            <a href="<?= e(url('/shop.php')) ?>" class="btn btn-outline-primary btn-sm">View all products</a>
        </div>
        <div class="kits-rail">
            <?php foreach ($products as $product): ?>
                <article class="card product-card kit-card">
                    <a href="<?= e(url('/product.php?id=' . (int) $product['id'])) ?>">
                        <img src="<?= e($product['image_path']) ?>" alt="<?= e($product['name']) ?>">
                    </a>
                    <div class="card-body">
                        <p class="sku mb-1"><?= e($product['sku']) ?></p>
                        <h3 class="h6"><a href="<?= e(url('/product.php?id=' . (int) $product['id'])) ?>" class="text-decoration-none text-reset"><?= e($product['name']) ?></a></h3>
                        <p class="small text-muted mb-2"><?= e($product['short_description']) ?></p>
                        <p class="price mb-1"><?= e(money((float) $product['price'])) ?></p>
                        <?= render_tank_gauge((int) $product['stock_qty']) ?>
                        <a href="<?= e(url('/product.php?id=' . (int) $product['id'])) ?>" class="btn btn-outline-primary btn-sm mt-3">View details</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="home-section">
    <div class="container">
        <div class="feature-row">
            <div class="feature-row__media">
                <img src="<?= e(url('/assets/images/hero/hero-2.jpg')) ?>" alt="Field robot between crop rows">
            </div>
            <div class="feature-row__copy">
                <p class="section-eyebrow">Built for the field</p>
                <h2 class="h3">Rugged monitoring where irrigation data matters</h2>
                <p>AquaOS kits are designed for dust, heat, and long seasons between visits. UV-stabilized enclosures, sealed probes, and LoRa logging keep measurements running when you are not on-site.</p>
                <p class="mb-0">Deploy on a smallholder plot or NGO trial field — calibrate on the bench, then run in the row.</p>
                <a href="<?= e(url('/shop.php?category=Full+Kit')) ?>" class="btn btn-primary mt-3">Explore kits</a>
            </div>
        </div>
    </div>
</section>

<section class="home-section">
    <div class="container">
        <div class="feature-row feature-row--reverse">
            <div class="feature-row__media feature-row__media--demo">
                <div class="gauge-demo card">
                    <div class="card-body">
                        <p class="sku mb-2">Stock readout</p>
                        <?= render_tank_gauge(18) ?>
                        <p class="small text-muted mt-3 mb-2">Full tank = well-stocked. Low fill + copper outline = only a few left.</p>
                        <?= render_tank_gauge(2) ?>
                        <p class="small text-muted mt-3 mb-0">Empty gauge = out of stock. Text label always paired for clarity.</p>
                    </div>
                </div>
            </div>
            <div class="feature-row__copy">
                <p class="section-eyebrow">Check stock</p>
                <h2 class="h3">Read availability at a glance</h2>
                <p>Every SKU shows a tank gauge — the same visual language as the hardware itself. No generic badges, no guesswork before you order.</p>
                <p class="mb-0">Stock is checked again at checkout so you never place an order on depleted inventory.</p>
                <a href="<?= e(url('/shop.php')) ?>" class="btn btn-outline-primary mt-3">Check stock now</a>
            </div>
        </div>
    </div>
</section>

<section class="impact-band" data-impact-comparison aria-label="Water budget comparison">
    <div class="container text-center">
        <p class="impact-band__label mb-4">Water budget / season</p>

        <div class="impact-compare">
            <div class="impact-compare__col">
                <p class="impact-compare__heading">Before AquaOS</p>
                <div class="tank-gauge impact-tank impact-tank--before" role="img" aria-label="Before AquaOS: approximately 120,000 litres per season">
                    <div class="tank-gauge__fill impact-tank__fill"></div>
                </div>
                <p class="impact-compare__stat stock-count mb-0">~120,000 L / season</p>
            </div>

            <div class="impact-compare__saved" aria-live="polite">
                <p class="impact-compare__saved-label mb-1">Saved</p>
                <p class="impact-compare__saved-value readout-value mb-0">
                    <span data-impact-saved>0</span> L / season
                </p>
            </div>

            <div class="impact-compare__col">
                <p class="impact-compare__heading">With AquaOS</p>
                <div class="tank-gauge impact-tank impact-tank--after" role="img" aria-label="With AquaOS: approximately 80,000 litres per season">
                    <div class="tank-gauge__fill impact-tank__fill"></div>
                </div>
                <p class="impact-compare__stat stock-count mb-0">~80,000 L / season</p>
            </div>
        </div>

        <p class="impact-band__caption mt-4 mb-0">Based on Field Kit deployment averages in arid Somaliland plots.</p>
    </div>
</section>

<section class="home-section reviews-strip">
    <div class="container">
        <div class="section-heading mb-4">
            <p class="section-eyebrow mb-1">Field reports</p>
            <h2 class="h3 mb-0">What deployers are saying</h2>
        </div>
        <div class="row g-4">
            <?php foreach ($reviews as $review): ?>
                <div class="col-md-4">
                    <article class="card review-card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <strong class="small"><?= e($review['reviewer_name']) ?></strong>
                                <?= render_stars((int) $review['rating']) ?>
                            </div>
                            <p class="sku small mb-2"><?= e($review['product_name']) ?></p>
                            <p class="small mb-0"><?= e($review['comment']) ?></p>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="home-section">
    <div class="container">
        <div class="trust-strip trust-strip--home">
            <div class="trust-item">
                <strong>Check stock</strong>
                <span class="small">Live tank gauge on every SKU — no guesswork before you order.</span>
            </div>
            <div class="trust-item">
                <strong>Domestic PH shipping</strong>
                <span class="small">Field Kit: 5–7 business days. Bench Kit: 3–5 business days.</span>
            </div>
            <div class="trust-item">
                <strong>30-day returns</strong>
                <span class="small">Unused kits only. Buyer covers return shipping on non-defective items.</span>
            </div>
        </div>
    </div>
</section>

<section class="home-section newsletter-section">
    <div class="container">
        <div class="newsletter card">
            <div class="card-body text-center">
                <h2 class="h4">Subscribe for deployment updates</h2>
                <p class="small text-muted mb-3">Product restocks, field notes, and kit availability.</p>
                <form class="newsletter-form mx-auto" data-newsletter-form action="#" novalidate>
                    <div class="input-group">
                        <input type="email" class="form-control" name="email" placeholder="Email address" aria-label="Email address" required>
                        <button type="submit" class="btn btn-primary">Subscribe</button>
                    </div>
                    <p class="small mt-2 mb-0 d-none" data-newsletter-message role="status"></p>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="account-cta-band">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="d-flex align-items-start gap-3">
            <?= render_logo(28, 'light') ?>
            <div>
                <h2 class="h5 mb-1">Track orders and reorder kits faster</h2>
                <p class="small mb-0">Create an account to view order history and check out without re-entering details.</p>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= e(url('/register.php')) ?>" class="btn btn-primary">Create account</a>
            <a href="<?= e(url('/login.php')) ?>" class="btn btn-outline-light">Login</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
