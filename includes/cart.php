<?php

require_once __DIR__ . '/auth.php';

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

function cart_add(int $productId, int $qty): bool
{
    if ($qty < 1) {
        return false;
    }

    $product = q1('SELECT id, stock_qty FROM products WHERE id = ?', [$productId]);
    if (!$product) {
        return false;
    }

    $current = $_SESSION['cart'][$productId] ?? 0;
    $newQty = $current + $qty;
    if ($newQty > (int) $product['stock_qty']) {
        return false;
    }

    $_SESSION['cart'][$productId] = $newQty;
    return true;
}

function cart_set(int $productId, int $qty): bool
{
    if ($qty < 1) {
        unset($_SESSION['cart'][$productId]);
        return true;
    }

    $product = q1('SELECT id, stock_qty FROM products WHERE id = ?', [$productId]);
    if (!$product) {
        unset($_SESSION['cart'][$productId]);
        return false;
    }

    if ($qty > (int) $product['stock_qty']) {
        return false;
    }

    $_SESSION['cart'][$productId] = $qty;
    return true;
}

function cart_remove(int $productId): void
{
    unset($_SESSION['cart'][$productId]);
}

function cart_clear(): void
{
    $_SESSION['cart'] = [];
}

function cart_count(): int
{
    return array_sum($_SESSION['cart']);
}

function cart_items(): array
{
    if (empty($_SESSION['cart'])) {
        return [];
    }

    $ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $products = q(
        "SELECT p.*, (
            SELECT image_path FROM product_images pi
            WHERE pi.product_id = p.id
            ORDER BY pi.sort_order ASC
            LIMIT 1
        ) AS image_path
        FROM products p
        WHERE p.id IN ($placeholders)",
        $ids
    );

    $byId = [];
    foreach ($products as $product) {
        $byId[$product['id']] = $product;
    }

    $items = [];
    foreach ($_SESSION['cart'] as $productId => $qty) {
        if (!isset($byId[$productId])) {
            unset($_SESSION['cart'][$productId]);
            continue;
        }
        $product = $byId[$productId];
        $items[] = [
            'product' => $product,
            'quantity' => (int) $qty,
            'line_total' => (float) $product['price'] * (int) $qty,
        ];
    }

    return $items;
}

function cart_subtotal(): float
{
    $total = 0.0;
    foreach (cart_items() as $item) {
        $total += $item['line_total'];
    }
    return $total;
}

function cart_total(): float
{
    return cart_subtotal() * (1 + TAX_RATE);
}
