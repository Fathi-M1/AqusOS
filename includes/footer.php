<?php if (!($isHomePage ?? false)): ?>
    </div>
<?php endif; ?>
</main>
<footer class="site-footer py-5 mt-0">
    <div class="container">
        <div class="row footer-cols g-4">
            <div class="col-md-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <?= render_logo(36, 'light') ?>
                    <strong><?= e(SITE_NAME) ?></strong>
                </div>
                <p class="small mb-0">Water-budget monitoring hardware for arid-region farms. Field-ready kits for smallholder plots and NGO deployments.</p>
            </div>
            <div class="col-6 col-md-2">
                <h3 class="footer-heading h6">Shop</h3>
                <ul class="list-unstyled small footer-links">
                    <li><a href="<?= e(url('/shop.php')) ?>">All products</a></li>
                    <li><a href="<?= e(url('/shop.php?category=Full+Kit')) ?>">Full kits</a></li>
                    <li><a href="<?= e(url('/shop.php?category=Add-on')) ?>">Add-ons</a></li>
                    <li><a href="<?= e(url('/cart.php')) ?>">Cart</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-2">
                <h3 class="footer-heading h6">Company</h3>
                <ul class="list-unstyled small footer-links">
                    <li><a href="<?= e(url('/')) ?>">Home</a></li>
                    <li><a href="<?= e(url('/about.php')) ?>">About</a></li>
                    <li><a href="<?= e(url('/shop.php')) ?>">Our kits</a></li>
                    <li><a href="<?= e(url('/shipping-returns.php')) ?>">Our technology</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-2">
                <h3 class="footer-heading h6">Support</h3>
                <ul class="list-unstyled small footer-links">
                    <li><a href="<?= e(url('/shipping-returns.php')) ?>">Shipping &amp; delivery</a></li>
                    <li><a href="<?= e(url('/shipping-returns.php')) ?>">Warranty &amp; returns</a></li>
                    <li><a href="<?= e(url('/orders.php')) ?>">Track order</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-2">
                <h3 class="footer-heading h6">Connect</h3>
                <ul class="list-unstyled small footer-links">
                    <li><a href="#" aria-label="Facebook">Facebook</a></li>
                    <li><a href="#" aria-label="Instagram">Instagram</a></li>
                    <li><a href="mailto:support@aquaos.local">Contact</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom small mt-4 pt-3">
            &copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php foreach ($extraScripts as $script): ?>
    <script src="<?= e(url($script)) ?>"></script>
<?php endforeach; ?>
</body>
</html>
