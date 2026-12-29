<?php
if (!defined('LJ_PRIMARY_ROUTE')) exit;
$base = rtrim(BASE_URL, '/');
$canonical = $base . $links[LJ_REDESIGN];
$shareImage = $base . '/redesign/central-west-end.webp';
?>
<meta name="theme-color" content="#0d3823">
<?php if (LJ_REDESIGN === 'login'): ?>
<meta name="robots" content="noindex">
<?php else: ?>
<?php if (LJ_REDESIGN !== 'home'): ?>
<meta name="description" content="<?= $esc($meta_description) ?>">
<?php endif ?>
<link rel="canonical" href="<?= $esc($canonical) ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= $esc($page_title) ?>">
<meta property="og:description" content="<?= $esc($meta_description) ?>">
<meta property="og:url" content="<?= $esc($canonical) ?>">
<meta property="og:image" content="<?= $esc($shareImage) ?>">
<meta name="twitter:card" content="summary_large_image">
<?php if (LJ_REDESIGN === 'home'): ?>
<link rel="preload" as="image" href="/redesign/daylight.webp">
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'LocalBusiness',
    'name' => 'Lawrence Jackson Lawn Service',
    'url' => $canonical,
    'description' => $meta_description,
    'telephone' => defined('BUSINESS_PHONE') ? BUSINESS_PHONE : '314-557-6660',
    'email' => defined('BUSINESS_EMAIL') ? BUSINESS_EMAIL : 'service@ljlawnservice-stl.com',
    'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'St. Louis', 'addressRegion' => 'MO', 'addressCountry' => 'US'],
    'image' => $shareImage,
    'logo' => $base . '/redesign/crest.svg',
], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<?php endif ?>
<?php endif ?>
