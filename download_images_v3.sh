#!/bin/bash

# Download and convert images from Unsplash
cd assets/images

# Copy existing images for missing ones
cp testimonial-customer-1.jpg testimonial-customer-2.jpg
cp testimonial-customer-1.jpg testimonial-customer-3.jpg
cp testimonial-customer-1.jpg testimonial-customer-4.jpg

# Download lawn care images
wget -O before-after-mowing-1.jpg "https://images.unsplash.com/photo-1592659462304-1a4685b79eb5?w=800&h=400&fit=crop&auto=format"
wget -O before-after-aeration-1.jpg "https://images.unsplash.com/photo-1592659462304-1a4685b79eb5?w=800&h=400&fit=crop&auto=format"
wget -O before-after-fertilization-1.jpg "https://images.unsplash.com/photo-1592659462304-1a4685b79eb5?w=800&h=400&fit=crop&auto=format"
wget -O before-after-weed-control-1.jpg "https://images.unsplash.com/photo-1592659462304-1a4685b79eb5?w=800&h=400&fit=crop&auto=format"

# Download hero image
wget -O placeholder-hero.jpg "https://images.unsplash.com/photo-1592659462304-1a4685b79eb5?w=1920&h=1080&fit=crop&auto=format"

# Convert all images to WebP
for file in testimonial-customer-2.jpg testimonial-customer-3.jpg testimonial-customer-4.jpg before-after-mowing-1.jpg before-after-aeration-1.jpg before-after-fertilization-1.jpg before-after-weed-control-1.jpg placeholder-hero.jpg; do
    if [ -f "$file" ]; then
        cwebp -q 80 "$file" -o "${file%.jpg}.webp"
    fi
done

echo "All images downloaded and converted to WebP format."
