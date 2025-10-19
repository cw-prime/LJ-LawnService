#!/bin/bash

# Download and convert images from Unsplash
cd assets/images

# Download testimonial customer images
wget -O testimonial-customer-2.jpg "https://images.unsplash.com/photo-1494790108755-2616b332c1ca?w=120&h=120&fit=crop&crop=face&auto=format"
wget -O testimonial-customer-3.jpg "https://images.unsplash.com/photo-1570295999919-56ceb5ecca61?w=120&h=120&fit=crop&crop=face&auto=format"
wget -O testimonial-customer-4.jpg "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=120&h=120&fit=crop&crop=face&auto=format"

# Download team member images
wget -O team-member-1.jpg "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&h=400&fit=crop&crop=face&auto=format"
wget -O team-member-2.jpg "https://images.unsplash.com/photo-1489424731084-a5d8b219a5bb?w=400&h=400&fit=crop&crop=face&auto=format"

# Download Lawrence Jackson headshot
wget -O lawrence-jackson-headshot.jpg "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=400&fit=crop&crop=face&auto=format"

# Download before/after images
wget -O before-after-mowing-1.jpg "https://images.unsplash.com/photo-1585290510885-0118a899d5db?w=800&h=400&fit=crop&auto=format"
wget -O before-after-aeration-1.jpg "https://images.unsplash.com/photo-1580412853093-86b4b9a4b2c2?w=800&h=400&fit=crop&auto=format"
wget -O before-after-fertilization-1.jpg "https://images.unsplash.com/photo-1585436089155-7320b4b5b4b5?w=800&h=400&fit=crop&auto=format"
wget -O before-after-weed-control-1.jpg "https://images.unsplash.com/photo-1585436089155-7320b4b5b4b5?w=800&h=400&fit=crop&auto=format"

# Download signature
wget -O lawrence-signature.jpg "https://images.unsplash.com/photo-1633762728305-8222a8b9c2e2?w=200&h=100&fit=crop&auto=format"

# Download hero image
wget -O placeholder-hero.jpg "https://images.unsplash.com/photo-1580412853093-86b4b9a4b2c2?w=1920&h=1080&fit=crop&auto=format"

# Convert all images to WebP
for file in *.jpg; do
    cwebp -q 80 "$file" -o "${file%.jpg}.webp"
done

echo "All images downloaded and converted to WebP format."