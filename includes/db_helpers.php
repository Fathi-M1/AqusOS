<?php

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';

function db(): PDO
{
    return get_pdo();
}

function q(string $sql, array $params = []): array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function q1(string $sql, array $params = []): ?array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return $row ?: null;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    if (strpos($path, 'http') === 0) {
        header('Location: ' . $path);
    } else {
        header('Location: ' . BASE_URL . $path);
    }
    exit;
}

function money(float $amount): string
{
    return CURRENCY . number_format($amount, 2);
}

function url(string $path = ''): string
{
    return BASE_URL . $path;
}

function flash_set(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function flash_get(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function stock_label(int $qty): string
{
    if ($qty <= 0) {
        return 'Out of stock';
    }
    if ($qty <= 5) {
        return 'Only ' . $qty . ' left';
    }
    return 'In stock';
}

function stock_fill_percent(int $qty, int $max = 20): int
{
    if ($qty <= 0) {
        return 0;
    }
    return (int) min(100, round(($qty / $max) * 100));
}

function stock_state_class(int $qty): string
{
    if ($qty <= 0) {
        return 'tank-gauge--empty';
    }
    if ($qty <= 5) {
        return 'tank-gauge--low';
    }
    return 'tank-gauge--full';
}

function render_tank_gauge(int $qty, int $max = 20): string
{
    $percent = stock_fill_percent($qty, $max);
    $label = stock_label($qty);
    $state = stock_state_class($qty);

    return '<div class="tank-gauge ' . e($state) . '" role="status" aria-label="' . e($label) . '">'
        . '<div class="tank-gauge__fill" style="--fill-width:' . $percent . '%"></div>'
        . '<span class="tank-gauge__label stock-count">' . e($label) . '</span>'
        . '</div>';
}

function render_stars(float $rating): string
{
    $full = (int) floor($rating);
    $html = '<span class="star-rating" aria-label="' . e(number_format($rating, 1)) . ' out of 5">';
    for ($i = 1; $i <= 5; $i++) {
        $html .= '<span class="star' . ($i <= $full ? ' star--filled' : '') . '">★</span>';
    }
    $html .= '</span>';
    return $html;
}

function parse_specs(string $longDescription): array
{
    $lines = preg_split('/\r\n|\r|\n/', trim($longDescription));
    $specs = [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        if (strpos($line, ':') !== false) {
            [$key, $value] = explode(':', $line, 2);
            $specs[] = ['key' => trim($key), 'value' => trim($value)];
        } else {
            $specs[] = ['key' => $line, 'value' => ''];
        }
    }
    return $specs;
}
