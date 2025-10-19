#!/bin/bash

# Download and convert images from Unsplash
cd assets/images

# Download testimonial customer images
wget -O testimonial-customer-2.jpg "https://images.unsplash.com/photo-1603468167583-f39829a9e5a9?w=120&h=120&fit=crop&crop=face&auto=format"
wget -O testimonial-customer-3.jpg "https://images.unsplash.com/photo-1603468167583-f39829a9e5a9?w=120&h=120&fit=crop&crop=face&auto=format"
wget -O testimonial-customer-4.jpg "https://images.unsplash.com/photo-1603468167583-f39829a9e5a9?w=120&h=120&fit=crop&crop=face&auto=format"

# Download team member images
wget -O team-member-1.jpg "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=400&fit=crop&crop=face&auto=format"
wget -O team-member-2.jpg "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=400&fit=crop&crop=face&auto=format"

# Download Lawrence Jackson headshot
wget -O lawrence-jackson-headshot.jpg "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=400&fit=crop&crop=face&auto=format"

# Download before/after images
wget -O before-after-mowing-1.jpg "https://images.unsplash.com/photo-1585290510885-0118a899d5db?w=800&h=400&fit=crop&auto=format"
wget -O before-after-aeration-1.jpg "https://images.unsplash.com/photo-1585290510885-0118a899d5db?w=800&h=400&fit=crop&auto=format"
wget -O before-after-fertilization-1.jpg "https://images.unsplash.com/photo-1585290510885-0118a899d5db?w=800&h=400&fit=crop&auto=format"
wget -O before-after-weed-control-1.jpg "https://images.unsplash.com/photo-1585290510885-0118a899d5db?w=800&h=400&fit=crop&auto=format"

# Download signature (using a simple black square as placeholder)
convert -size 200x100 xc:black lawrence-signature.jpg

# Download hero image
wget -O placeholder-hero.jpg "https://images.unsplash.com/photo-1585290510885-0118a899d5db?w=1920&h=1080&fit=crop&auto=format"

# Convert all images to WebP
for file in testimonial-customer-2.jpg testimonial-customer-3.jpg testimonial-customer-4.jpg team-member-1.jpg team-member-2.jpg lawrence-jackson-headshot.jpg before-after-mowing-1.jpg before-after-aeration-1.jpg before-after-fertilization-1.jpg before-after-weed-control-1.jpg lawrence-signature.jpg placeholder-hero.jpg; do
    if [ -f "$file" ]; then
        cwebp -q 80 "$file" -o "${file%.jpg}.webp"
    fi
done

echo "All images downloaded and converted to WebP format."
