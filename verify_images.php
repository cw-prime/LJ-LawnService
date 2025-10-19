<?php
/**
 * Script to verify all image references exist
 */

$baseDir = __DIR__ . '/assets/images';
$baseURL = 'http://localhost/ljlawnservice'; // Adjust if needed

// List of all referenced images
$imageReferences = [
    'placeholder-hero.jpg',
    'placeholder-hero.webp',
    'testimonial-customer-1.jpg',
    'testimonial-customer-1.webp',
    'testimonial-customer-2.jpg',
    'testimonial-customer-2.webp',
    'testimonial-customer-3.jpg',
    'testimonial-customer-3.webp',
    'testimonial-customer-4.jpg',
    'testimonial-customer-4.webp',
    'before-after-mowing-1.jpg',
    'before-after-mowing-1.webp',
    'before-after-aeration-1.jpg',
    'before-after-aeration-1.webp',
    'before-after-fertilization-1.jpg',
    'before-after-fertilization-1.webp',
    'before-after-weed-control-1.jpg',
    'before-after-weed-control-1.webp',
    'lawrence-jackson-headshot.jpg',
    'lawrence-jackson-headshot.webp',
    'lawrence-signature.jpg',
    'lawrence-signature.webp',
    'team-member-1.jpg',
    'team-member-1.webp',
    'team-member-2.jpg',
    'team-member-2.webp',
    'placeholder-service-mowing.jpg',
    'placeholder-service-mowing.webp',
    'placeholder-service-fertilization.jpg',
    'placeholder-service-fertilization.webp',
    'placeholder-service-aeration.jpg',
    'placeholder-service-aeration.webp',
    'placeholder-service-weed-control.jpg',
    'placeholder-service-weed-control.webp',
];

echo "<h2>Image Verification Report</h2>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Image File</th><th>Exists</th><th>File Size</th><th>Status</th></tr>";

$allExist = true;
foreach ($imageReferences as $image) {
    $filePath = $baseDir . '/' . $image;
    $exists = file_exists($filePath);
    $fileSize = $exists ? filesize($filePath) : 0;
    $status = $exists ? '✓ OK' : '✗ MISSING';

    if (!$exists) {
        $allExist = false;
    }

    echo "<tr>";
    echo "<td>{$image}</td>";
    echo "<td>" . ($exists ? 'Yes' : 'No') . "</td>";
    echo "<td>" . ($exists ? number_format($fileSize) . ' bytes' : 'N/A') . "</td>";
    echo "<td>{$status}</td>";
    echo "</tr>";
}

echo "</table>";

if ($allExist) {
    echo "<h3 style='color: green;'>✓ All referenced images exist!</h3>";
} else {
    echo "<h3 style='color: red;'>✗ Some images are missing!</h3>";
}

// Check if all referenced images follow the naming convention
echo "<h3>File Naming Convention Check</h3>";
$invalidNames = [];
foreach ($imageReferences as $image) {
    if (!preg_match('/^[a-z0-9\-]+\.(jpg|jpeg|png|webp|svg)$/', $image)) {
        $invalidNames[] = $image;
    }
}

if (empty($invalidNames)) {
    echo "<p style='color: green;'>✓ All images follow proper naming convention (lowercase with hyphens)</p>";
} else {
    echo "<p style='color: red;'>✗ Some images don't follow naming convention:</p>";
    echo "<ul>";
    foreach ($invalidNames as $invalid) {
        echo "<li>{$invalid}</li>";
    }
    echo "</ul>";
}

// Check if images are properly optimized (basic check)
echo "<h3>Image Optimization Check</h3>";
$largeImages = [];
foreach ($imageReferences as $image) {
    $filePath = $baseDir . '/' . $image;
    if (file_exists($filePath)) {
        $fileSize = filesize($filePath);
        $sizeKB = $fileSize / 1024;

        // Check if images are too large
        if (strpos($image, 'hero') !== false && $sizeKB > 100) {
            $largeImages[] = "$image (" . number_format($sizeKB, 2) . "KB - should be <100KB)";
        } elseif (strpos($image, 'hero') === false && $sizeKB > 50) {
            $largeImages[] = "$image (" . number_format($sizeKB, 2) . "KB - should be <50KB)";
        }
    }
}

if (empty($largeImages)) {
    echo "<p style='color: green;'>✓ All images are properly optimized</p>";
} else {
    echo "<p style='color: orange;'>⚠ Some images may need optimization:</p>";
    echo "<ul>";
    foreach ($largeImages as $large) {
        echo "<li>{$large}</li>";
    }
    echo "</ul>";
}
?>
