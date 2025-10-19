<?php
/**
 * Image Verification Script
 * Checks if all referenced images exist in the assets/images directory
 */

// Define security constant
define('LJ_LAWN_SERVICE', true);

// Include configuration
require_once __DIR__ . '/includes/config.php';

// List of all images referenced in the code
$referencedImages = [
    // Hero images
    'placeholder-hero.jpg',
    'placeholder-hero.webp',

    // Service images
    'placeholder-service-mowing.jpg',
    'placeholder-service-mowing.webp',
    'placeholder-service-fertilization.jpg',
    'placeholder-service-fertilization.webp',
    'placeholder-service-aeration.jpg',
    'placeholder-service-aeration.webp',
    'placeholder-service-weed-control.jpg',
    'placeholder-service-weed-control.webp',

    // Testimonial images
    'testimonial-customer-1.jpg',
    'testimonial-customer-1.webp',
    'testimonial-customer-2.jpg',
    'testimonial-customer-2.webp',
    'testimonial-customer-3.jpg',
    'testimonial-customer-3.webp',
    'testimonial-customer-4.jpg',
    'testimonial-customer-4.webp',

    // Before/After images
    'before-after-mowing-1.jpg',
    'before-after-mowing-1.webp',
    'before-after-fertilization-1.jpg',
    'before-after-fertilization-1.webp',
    'before-after-aeration-1.jpg',
    'before-after-aeration-1.webp',
    'before-after-weed-control-1.jpg',
    'before-after-weed-control-1.webp',

    // Team images
    'lawrence-jackson-headshot.jpg',
    'lawrence-jackson-headshot.webp',
    'team-member-1.jpg',
    'team-member-1.webp',
    'team-member-2.jpg',
    'team-member-2.webp',

    // Signature
    'lawrence-signature.jpg',
    'lawrence-signature.webp',
];

// Check each image
$missingImages = [];
$existingImages = [];

foreach ($referencedImages as $image) {
    $imagePath = __DIR__ . '/assets/images/' . $image;
    if (file_exists($imagePath)) {
        $existingImages[] = $image;
    } else {
        $missingImages[] = $image;
    }
}

// Display results
echo "<!DOCTYPE html>\n";
echo "<html lang=\"en\">\n";
echo "<head>\n";
echo "    <meta charset=\"UTF-8\">\n";
echo "    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n";
echo "    <title>Image Verification Results</title>\n";
echo "    <style>\n";
echo "        body { font-family: Arial, sans-serif; margin: 20px; }\n";
echo "        .success { color: green; }\n";
echo "        .error { color: red; }\n";
echo "        table { border-collapse: collapse; width: 100%; margin-top: 20px; }\n";
echo "        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }\n";
echo "        th { background-color: #f2f2f2; }\n";
echo "        .summary { margin-bottom: 20px; font-size: 18px; }\n";
echo "    </style>\n";
echo "</head>\n";
echo "<body>\n";
echo "    <h1>Image Verification Results</h1>\n";
echo "    <div class=\"summary\">\n";
echo "        <p>Total images referenced: " . count($referencedImages) . "</p>\n";
echo "        <p class=\"success\">Images found: " . count($existingImages) . "</p>\n";
echo "        <p class=\"error\">Images missing: " . count($missingImages) . "</p>\n";
echo "    </div>\n";

if (!empty($missingImages)) {
    echo "    <h2 class=\"error\">Missing Images</h2>\n";
    echo "    <table>\n";
    echo "        <tr><th>Image Name</th><th>Expected Path</th></tr>\n";
    foreach ($missingImages as $image) {
        echo "        <tr>\n";
        echo "            <td class=\"error\">" . htmlspecialchars($image) . "</td>\n";
        echo "            <td>" . htmlspecialchars(BASE_URL . '/assets/images/' . $image) . "</td>\n";
        echo "        </tr>\n";
    }
    echo "    </table>\n";
}

if (!empty($existingImages)) {
    echo "    <h2 class=\"success\">Existing Images</h2>\n";
    echo "    <table>\n";
    echo "        <tr><th>Image Name</th><th>Preview</th></tr>\n";
    foreach ($existingImages as $image) {
        echo "        <tr>\n";
        echo "            <td class=\"success\">" . htmlspecialchars($image) . "</td>\n";
        echo "            <td><img src=\"" . BASE_URL . '/assets/images/' . $image . "\" alt=\"Preview\" width=\"100\" height=\"100\" style=\"object-fit: cover;\"></td>\n";
        echo "        </tr>\n";
    }
    echo "    </table>\n";
}

echo "</body>\n";
echo "</html>\n";
?>
