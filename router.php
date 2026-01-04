<?php
/**
 * PHP Built-in Server Router
 * - Serves files from /public as docroot
 * - Supports extensionless URLs (e.g., /about -> /public/about.php)
 * - Routes /api/mobile/* to api/mobile/index.php
 */

$uri  = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($uri, PHP_URL_PATH) ?? '/';

$publicDir = __DIR__ . '/public';

// Normalize paths that include "/public" (common when repo root is served directly).
// This prevents double "/public/public" lookups for assets and pages.
if ($path === '/public') {
    $path = '/';
} elseif (strpos($path, '/public/') === 0) {
    $path = substr($path, strlen('/public'));
    if ($path === '') {
        $path = '/';
    }
}

// 1) Let the built-in server serve existing files under /public (assets, images, etc.)
//    First check direct path in /public
if ($path !== '/') {
    $directFile = $publicDir . $path;
    if (is_file($directFile)) {
        // Get file extension
        $extension = strtolower(pathinfo($directFile, PATHINFO_EXTENSION));

        // Don't serve PHP files as static - let them be executed
        if ($extension === 'php') {
            require $directFile;
            exit;
        }

        // Serve static files with correct MIME type
        $mimeTypes = [
            'css' => 'text/css',
            'js' => 'application/javascript',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
            'ttf' => 'font/ttf',
            'eot' => 'application/vnd.ms-fontobject',
            'ico' => 'image/x-icon',
            'json' => 'application/json',
            'xml' => 'application/xml',
            'html' => 'text/html',
            'txt' => 'text/plain'
        ];
        $mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';
        header('Content-Type: ' . $mimeType);
        header('Content-Length: ' . filesize($directFile));
        readfile($directFile);
        exit;
    }

    // If not found and this is an asset request, try /public prefix
    if (preg_match('#\.(css|js|jpg|jpeg|png|gif|webp|svg|woff|woff2|ttf|eot|ico|json|xml|html|txt)$#i', $path)) {
        $publicPrefixedFile = __DIR__ . '/public' . $path;
        if (is_file($publicPrefixedFile)) {
            // Serve the file manually with correct MIME type
            $extension = strtolower(pathinfo($publicPrefixedFile, PATHINFO_EXTENSION));
            $mimeTypes = [
                'css' => 'text/css',
                'js' => 'application/javascript',
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'gif' => 'image/gif',
                'webp' => 'image/webp',
                'svg' => 'image/svg+xml',
                'woff' => 'font/woff',
                'woff2' => 'font/woff2',
                'ttf' => 'font/ttf',
                'eot' => 'application/vnd.ms-fontobject',
                'ico' => 'image/x-icon',
                'json' => 'application/json',
                'xml' => 'application/xml',
                'html' => 'text/html',
                'txt' => 'text/plain'
            ];
            $mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';
            header('Content-Type: ' . $mimeType);
            header('Content-Length: ' . filesize($publicPrefixedFile));
            readfile($publicPrefixedFile);
            exit;
        }
    }
}

// 2) Admin routing: /admin/...
if (strpos($path, '/admin') === 0) {
    // Check if file exists in /admin directory
    $adminFile = __DIR__ . $path;
    if (is_file($adminFile) && pathinfo($adminFile, PATHINFO_EXTENSION) === 'php') {
        require $adminFile;
        exit;
    }
}

// 3) API routing: /api/mobile/...
if (strpos($path, '/api/mobile') === 0) {
    // Provide PATH_INFO relative to /api/mobile for the API router
    $_SERVER['PATH_INFO'] = substr($path, strlen('/api/mobile'));
    require __DIR__ . '/api/mobile/index.php';
    exit;
}

// 4) Home
if ($path === '/' || $path === '') {
    require $publicDir . '/index.php';
    exit;
}

// 5) Directory index: /mobile/ -> /public/mobile/index.html or /docs -> /public/docs/index.php
$cleanPath = rtrim($path, '/');
$dirCandidate = $publicDir . $cleanPath;
if (is_dir($dirCandidate)) {
    // Check for index.html first (for mobile app), then index.php
    if (is_file($dirCandidate . '/index.html')) {
        require $dirCandidate . '/index.html';
        exit;
    } elseif (is_file($dirCandidate . '/index.php')) {
        require $dirCandidate . '/index.php';
        exit;
    }
}

// 6) Extensionless pages: /about -> /public/about.php
$basename  = basename($cleanPath);
if ($basename !== '' && strpos($basename, '.') === false) {
    $candidate = $publicDir . $cleanPath . '.php';
    if (is_file($candidate)) {
        require $candidate;
        exit;
    }
}

// 7) Fallback to homepage (or you could include a 404 here)
require $publicDir . '/index.php';
