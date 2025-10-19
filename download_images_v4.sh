#!/bin/bash

# Create placeholder images for missing ones
cd assets/images

# Copy existing images for missing ones
cp testimonial-customer-1.jpg testimonial-customer-2.jpg
cp testimonial-customer-1.jpg testimonial-customer-3.jpg
cp testimonial-customer-1.jpg testimonial-customer-4.jpg

# Create simple placeholder images for before/after and hero
convert -size 800x400 xc:#90EE90 before-after-mowing-1.jpg
convert -size 800x400 xc:#90EE90 before-after-aeration-1.jpg
convert -size 800x400 xc:#90EE90 before-after-fertilization-1.jpg
convert -size 800x400 xc:#90EE90 before-after-weed-control-1.jpg
convert -size 1920x1080 xc:#90EE90 placeholder-hero.jpg

# Convert all images to WebP
for file in testimonial-customer-2.jpg testimonial-customer-3.jpg testimonial-customer-4.jpg before-after-mowing-1.jpg before-after-aeration-1.jpg before-after-fertilization-1.jpg before-after-weed-control-1.jpg placeholder-hero.jpg; do
    if [ -f "$file" ]; then
        cwebp -q 80 "$file" -o "${file%.jpg}.webp"
    fi
done

echo "All images created and converted to WebP format."
