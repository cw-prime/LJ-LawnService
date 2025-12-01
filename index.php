<?php
// Redirect root requests to the public front-facing site.
header('Location: /public/index.php', true, 302);
exit;
