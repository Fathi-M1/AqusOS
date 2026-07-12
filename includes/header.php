<?php

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/cart.php';
require_once __DIR__ . '/logo.php';

$pageTitle = $pageTitle ?? SITE_NAME;
$bodyClass = $bodyClass ?? '';
$extraScripts = $extraScripts ?? [];
$isHomePage = $isHomePage ?? false;
$splashScript = true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — <?= e(SITE_NAME) ?></title>
    <link rel="icon" href="<?= e(url('/assets/images/favicon.png')) ?>" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400&family=IBM+Plex+Sans:wght@400;500&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(url('/assets/css/style.css')) ?>" rel="stylesheet">
    <script src="<?= e(url('/assets/js/splash.js')) ?>" defer></script>
</head>
<body class="<?= e(trim($bodyClass . ($isHomePage ? ' page-home' : ''))) ?>">
<div id="splash" class="splash" hidden aria-hidden="true">
    <div class="splash__inner">
        <?= render_splash_logo(120, 'splash__logo') ?>
        <p class="splash__wordmark"><?= e(SITE_NAME) ?></p>
    </div>
</div>
<nav class="navbar navbar-expand-lg site-nav">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= e(url('/')) ?>">
            <?= render_logo(40, 'light') ?>
            <span><?= e(SITE_NAME) ?></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= e(url('/shop.php')) ?>">Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('/shop.php?category=Full+Kit')) ?>">Kits</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('/about.php')) ?>">About</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('/shipping-returns.php')) ?>">Shipping &amp; Returns</a></li>
            </ul>
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 nav-auth">
                <li class="nav-item">
                    <a class="nav-link cart-link" href="<?= e(url('/cart.php')) ?>">
                        Cart <span class="stock-count">(<?= (int) cart_count() ?>)</span>
                    </a>
                </li>
                <?php if (is_logged_in()): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('/orders.php')) ?>">Orders</a></li>
                    <li class="nav-item"><span class="nav-link nav-user"><?= e(current_user()['full_name']) ?></span></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('/logout.php')) ?>">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm nav-auth-btn" href="<?= e(url('/login.php')) ?>">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary btn-sm nav-auth-btn" href="<?= e(url('/register.php')) ?>">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="site-main<?= $isHomePage ? ' site-main--home' : '' ?>">
<?php if (!$isHomePage): ?>
    <div class="container py-4">
<?php endif; ?>
        <?php $flash = flash_get(); if ($flash): ?>
            <div class="container py-2<?= $isHomePage ? '' : ' px-0' ?>">
                <div class="alert alert-<?= e($flash['type']) ?> flash-alert mb-0" role="alert"><?= e($flash['message']) ?></div>
            </div>
        <?php endif; ?>
