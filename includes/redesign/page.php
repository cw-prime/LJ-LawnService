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
$esc = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8', false);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= $pages[LJ_REDESIGN] ?> | Lawrence Jackson Lawn Service</title>
  <link rel="icon" href="mark.svg">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="pages.css">
</head>
<body id="home">
<header>
  <a class="brand" href="index.html"><img src="crest.svg" width="240" height="62" alt="Lawrence Jackson Lawn Service"></a>
  <nav id="nav" aria-label="Main">
    <?php foreach ($pages as $path => $label): ?>
    <a href="<?= $path ?>.php" <?= LJ_REDESIGN === $path ? 'aria-current="page"' : '' ?>><?= $label ?><?= $path === 'login' ? ' ↗' : '' ?></a>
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
  <a href="index.html">Home</a>
  <a href="index.html#area">Service area</a>
  <a href="contact.php#form">Get a free quote</a>
  <a href="#home">Back to top ↑</a>
</footer>
<script src="nav.js"></script>
</body>
</html>
