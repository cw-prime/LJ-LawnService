<?php
if (!defined('LJ_LAWN_SERVICE') || !defined('LJ_REDESIGN')) exit;

$primary = defined('LJ_PRIMARY_ROUTE');
$esc = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8', false);
$assetRoot = $primary ? '/redesign/' : '';
$links = [
    'home' => $primary ? '/' : 'index.html',
    'login' => $primary ? '/auth/login' : 'login.php',
    'forgot' => $primary ? '/auth/forgot-password' : '../auth/forgot-password.php',
    'register' => $primary ? '/auth/register' : '../auth/register.php',
];
foreach (['services', 'about', 'contact', 'careers'] as $route) {
    $links[$route] = $primary ? '/' . $route : $route . '.php';
}

if (!$primary) {
    header('X-Robots-Tag: noindex');
} elseif (LJ_REDESIGN === 'login') {
    header('Cache-Control: private, no-store');
} else {
    // Track the path only. Never include form fields or account links in analytics.
    require_once __DIR__ . '/../analytics.php';
    track_page_view($links[LJ_REDESIGN], $page_title);
    header('Cache-Control: private, no-cache');
}
