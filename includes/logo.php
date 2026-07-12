<?php

require_once __DIR__ . '/db_helpers.php';

define('LOGO_DARK', '/assets/images/logo-dark.png');
define('LOGO_LIGHT', '/assets/images/logo-light.png');
define('LOGO_LIGHT_OUTLINE', '/assets/images/logo-light-outline.png');

/**
 * @param int $size Height in pixels (width scales to teardrop aspect ratio 80:96)
 * @param string $theme 'light' = cream stroke for dark backgrounds; 'dark' = basalt stroke for sand backgrounds
 */
function render_logo(int $size = 40, string $theme = 'dark', string $class = ''): string
{
    $src = $theme === 'light' ? LOGO_LIGHT : LOGO_DARK;
    $h = (int) $size;
    $w = (int) round($size * 80 / 96);
    $classAttr = trim('site-logo ' . $class);

    return '<img src="' . e(url($src)) . '" alt="' . e(SITE_NAME) . '" class="' . e($classAttr) . '" width="' . $w . '" height="' . $h . '">';
}

function render_splash_logo(int $size = 120, string $class = ''): string
{
    $h = (int) $size;
    $w = (int) round($size * 80 / 96);
    $classAttr = trim('splash__logo-stack ' . $class);

    return '<div class="' . e($classAttr) . '" style="width:' . $w . 'px;height:' . $h . 'px">'
        . '<div class="splash__fill" aria-hidden="true">'
        . '<div class="splash-water">'
        . '<div class="splash-water__body"></div>'
        . '<div class="splash-wave splash-wave--1"></div>'
        . '<div class="splash-wave splash-wave--2"></div>'
        . '</div>'
        . '</div>'
        . '<img src="' . e(url(LOGO_LIGHT_OUTLINE)) . '" alt="" class="splash__logo-outline" width="' . $w . '" height="' . $h . '">'
        . '</div>';
}

function render_page_brand(): string
{
    return '<div class="page-brand d-flex align-items-center gap-2 mb-3">'
        . render_logo(32, 'dark')
        . '<span class="page-brand__name">' . e(SITE_NAME) . '</span>'
        . '</div>';
}

function render_auth_logo(): string
{
    return '<div class="auth-logo text-center mb-4">'
        . render_logo(56, 'dark')
        . '</div>';
}
