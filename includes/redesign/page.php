<?php
if (!defined('LJ_REDESIGN') || !defined('LJ_LAWN_SERVICE')) exit;
$pages = [
    'services' => 'Services',
    'about' => 'About',
    'contact' => 'Contact',
    'careers' => 'Careers',
    'login' => 'Client login'
];
if (!isset($pages[LJ_REDESIGN])) exit;
$page_title = $pages[LJ_REDESIGN] . ' | Lawrence Jackson Lawn Service';
require __DIR__ . '/site.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= $esc($page_title) ?></title>
  <?php if ($primary) require __DIR__ . '/metadata.php'; ?>
  <link rel="icon" href="<?= $assetRoot ?>mark.svg">
  <link rel="stylesheet" href="<?= $assetRoot ?>style.css">
  <link rel="stylesheet" href="<?= $assetRoot ?>pages.css">
</head>
<body id="home">
<header>
  <a class="brand" href="<?= $links['home'] ?>"><img src="<?= $assetRoot ?>crest.svg" width="240" height="62" alt="Lawrence Jackson Lawn Service"></a>
  <nav id="nav" aria-label="Main">
    <?php foreach ($pages as $path => $label): ?>
    <a href="<?= $links[$path] ?>" <?= LJ_REDESIGN === $path ? 'aria-current="page"' : '' ?>><?= $label ?><?= $path === 'login' ? ' ↗' : '' ?></a>
    <?php endforeach ?>
  </nav>
  <a class="phone" href="tel:+13145576660">
    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3H3C1 14 10 23 21 21v-5l-5-2-2 2q-5-2-7-7l2-2-2-5Z" stroke-linejoin="round"/></svg>314-557-6660
  </a>
  <button id="menu" aria-expanded="false" aria-controls="nav">Menu</button>
</header>
<main class="inside">
<?php require __DIR__ . '/' . LJ_REDESIGN . '.php'; ?>
</main>
<footer>
  <a href="<?= $links['home'] ?>">Home</a>
  <a href="<?= $links['home'] ?>#area">Service area</a>
  <a href="<?= $links['contact'] ?>#form">Get a free quote</a>
  <a href="#home">Back to top ↑</a>
</footer>
<script src="<?= $assetRoot ?>nav.js"></script>
<?php if ($primary && LJ_REDESIGN !== 'login') require __DIR__ . '/../partials/site-integrations.php'; ?>
</body>
</html>
