<?php
// Dev-only wrapper to expose phpinfo via the public docroot.
// This restricts access to localhost and includes the real script located outside public.

$remote = $_SERVER['REMOTE_ADDR'] ?? '';
$allowed = in_array($remote, ['127.0.0.1', '::1'], true) || php_sapi_name() === 'cli-server';
if (!$allowed) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo "Forbidden\n";
    exit;
}

// Optional: prevent indexing/caching
header('X-Robots-Tag: noindex, nofollow', true);
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0', true);

require __DIR__ . '/../../admin/phpinfo.php';
