<?php
define('LJ_LAWN_SERVICE', true);
define('LJ_PRIMARY_ROUTE', true);
define('LJ_REDESIGN', 'home');
require_once __DIR__ . '/../includes/headers.php';
require_once __DIR__ . '/../includes/config.php';

$page_title = 'St. Louis Lawn Care | Lawrence Jackson Lawn Service';
$meta_description = 'Meet Lawrence Jackson and get a free quote for lawn mowing, fertilization, aeration and weed control in St. Louis.';
require __DIR__ . '/../includes/redesign/site.php';

// The offline portfolio builder uses this same campaign file. Only the public
// site has clean routes, local business metadata and live integrations.
$html = file_get_contents(__DIR__ . '/redesign/index.html');
$replace = [
    '<meta name="robots" content="noindex" />' => '',
];
foreach (['services', 'about', 'contact', 'careers', 'login'] as $page) {
    $replace['href="' . $page . '.php'] = 'href="' . $links[$page];
}
foreach (['mark.svg', 'style.css', 'arch-draw.svg', 'crest.svg', 'sulky-daylight.mp4',
          'central-west-end.webp', 'lawrence.webp', 'route.mp4', 'nav.js', 'script.js'] as $file) {
    $replace['="' . $file . '"'] = '="' . $assetRoot . $file . '"';
}
ob_start();
require __DIR__ . '/../includes/redesign/metadata.php';
$replace['</head>'] = ob_get_clean() . '</head>';
ob_start();
require __DIR__ . '/../includes/partials/site-integrations.php';
$replace['</body>'] = ob_get_clean() . '</body>';
echo strtr($html, $replace);
