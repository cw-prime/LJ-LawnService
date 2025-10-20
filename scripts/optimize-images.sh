#!/bin/bash

# Image Optimization Script for Lawrence Jackson Lawn Service
# Compresses images and converts to WebP format for better performance
#
# Usage: ./scripts/optimize-images.sh
# Prerequisites: ImageMagick, jpegoptim, optipng, and webp tools
#   Ubuntu/Debian: apt-get install imagemagick jpegoptim optipng webp
#   macOS: brew install imagemagick jpegoptim optipng webp

# Get script directory and project root
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_ROOT="$(dirname "$SCRIPT_DIR")"

# Configuration variables
IMAGES_DIR="$PROJECT_ROOT/assets/images"
WEBP_QUALITY=85
JPEG_QUALITY=85
PNG_QUALITY=85
LOG_FILE="$PROJECT_ROOT/logs/image-optimization.log"

# Create log directory if it doesn't exist
mkdir -p "$(dirname "$LOG_FILE")"

# Initialize log file
echo "Image Optimization Log - $(date)" > "$LOG_FILE"
echo "=================================" >> "$LOG_FILE"

# Check if required tools are installed
check_dependencies() {
    local missing_tools=()
    local available_tools=()

    # Check for ImageMagick
    if command -v convert &> /dev/null; then
        available_tools+=("ImageMagick")
    else
        missing_tools+=("ImageMagick")
    fi

    # Check for jpegoptim
    if command -v jpegoptim &> /dev/null; then
        available_tools+=("jpegoptim")
    else
        missing_tools+=("jpegoptim")
    fi

    # Check for optipng
    if command -v optipng &> /dev/null; then
        available_tools+=("optipng")
    else
        missing_tools+=("optipng")
    fi

    # Check for cwebp
    if command -v cwebp &> /dev/null; then
        available_tools+=("cwebp")
    else
        missing_tools+=("cwebp")
    fi

    # Report available tools
    echo "Available optimization tools: ${available_tools[*]}" | tee -a "$LOG_FILE"

    if [ ${#missing_tools[@]} -ne 0 ]; then
        echo "WARNING: Missing recommended tools: ${missing_tools[*]}" | tee -a "$LOG_FILE"
        echo "Some optimizations will be skipped." | tee -a "$LOG_FILE"
        echo "" | tee -a "$LOG_FILE"
        echo "Installation instructions:" | tee -a "$LOG_FILE"
        echo "  Ubuntu/Debian: apt-get install imagemagick jpegoptim optipng webp" | tee -a "$LOG_FILE"
        echo "  macOS: brew install imagemagick jpegoptim optipng webp" | tee -a "$LOG_FILE"
        echo "  Online alternatives: tinypng.com, squoosh.app" | tee -a "$LOG_FILE"
        echo "" | tee -a "$LOG_FILE"

        # Ask for confirmation
        read -p "Continue with available tools? (y/N): " -n 1 -r
        echo
        if [[ ! $REPLY =~ ^[Yy]$ ]]; then
            echo "Aborting. Please install required tools first."
            exit 1
        fi
    fi
}

# Optimize JPEG images
optimize_jpeg() {
    if ! command -v jpegoptim &> /dev/null; then
        echo "Skipping JPEG optimization (jpegoptim not available)" | tee -a "$LOG_FILE"
        return
    fi

    echo "Optimizing JPEG images..." | tee -a "$LOG_FILE"

    local jpeg_count=0
    local total_original_size=0
    local total_optimized_size=0

    # Check if images directory exists
    if [ ! -d "$IMAGES_DIR" ]; then
        echo "  ⚠️ Images directory not found: $IMAGES_DIR" | tee -a "$LOG_FILE"
        echo "JPEG optimization skipped." | tee -a "$LOG_FILE"
        return
    fi

    # Find all JPEG files using process substitution
    while read -r jpeg_file; do
        filename=$(basename "$jpeg_file")

        # Get original file size
        original_size=$(stat -c%s "$jpeg_file" 2>/dev/null || stat -f%z "$jpeg_file" 2>/dev/null)
        total_original_size=$((total_original_size + original_size))

        # Optimize the file
        if jpegoptim --max=$JPEG_QUALITY --strip-all --preserve --quiet "$jpeg_file" 2>> "$LOG_FILE"; then
            # Get optimized file size
            optimized_size=$(stat -c%s "$jpeg_file" 2>/dev/null || stat -f%z "$jpeg_file" 2>/dev/null)
            total_optimized_size=$((total_optimized_size + optimized_size))

            # Calculate reduction percentage
            if [ $original_size -gt 0 ]; then
                reduction=$(( (original_size - optimized_size) * 100 / original_size ))
                echo "  ✅ $filename: ${original_size}B → ${optimized_size}B (${reduction}% reduction)" | tee -a "$LOG_FILE"
            else
                echo "  ⚠️ $filename: Empty file" | tee -a "$LOG_FILE"
            fi

            jpeg_count=$((jpeg_count + 1))
        else
            echo "  ❌ Failed to optimize $filename" | tee -a "$LOG_FILE"
        fi
    done < <(find "$IMAGES_DIR" -type f \( -name "*.jpg" -o -name "*.jpeg" \))

    echo "JPEG optimization complete. Processed $jpeg_count files." | tee -a "$LOG_FILE"
}

# Optimize PNG images
optimize_png() {
    if ! command -v optipng &> /dev/null; then
        echo "Skipping PNG optimization (optipng not available)" | tee -a "$LOG_FILE"
        return
    fi

    echo "Optimizing PNG images..." | tee -a "$LOG_FILE"

    local png_count=0
    local total_original_size=0
    local total_optimized_size=0

    # Check if images directory exists
    if [ ! -d "$IMAGES_DIR" ]; then
        echo "  ⚠️ Images directory not found: $IMAGES_DIR" | tee -a "$LOG_FILE"
        echo "PNG optimization skipped." | tee -a "$LOG_FILE"
        return
    fi

    # Find all PNG files using process substitution
    while read -r png_file; do
        filename=$(basename "$png_file")

        # Get original file size
        original_size=$(stat -c%s "$png_file" 2>/dev/null || stat -f%z "$png_file" 2>/dev/null)
        total_original_size=$((total_original_size + original_size))

        # Optimize the file
        if optipng -o2 -strip all -quiet "$png_file" 2>> "$LOG_FILE"; then
            # Get optimized file size
            optimized_size=$(stat -c%s "$png_file" 2>/dev/null || stat -f%z "$png_file" 2>/dev/null)
            total_optimized_size=$((total_optimized_size + optimized_size))

            # Calculate reduction percentage
            if [ $original_size -gt 0 ]; then
                reduction=$(( (original_size - optimized_size) * 100 / original_size ))
                echo "  ✅ $filename: ${original_size}B → ${optimized_size}B (${reduction}% reduction)" | tee -a "$LOG_FILE"
            else
                echo "  ⚠️ $filename: Empty file" | tee -a "$LOG_FILE"
            fi

            png_count=$((png_count + 1))
        else
            echo "  ❌ Failed to optimize $filename" | tee -a "$LOG_FILE"
        fi
    done < <(find "$IMAGES_DIR" -name "*.png")

    echo "PNG optimization complete. Processed $png_count files." | tee -a "$LOG_FILE"
}

# Convert images to WebP format
convert_to_webp() {
    if ! command -v cwebp &> /dev/null && ! command -v convert &> /dev/null; then
        echo "Skipping WebP conversion (cwebp and ImageMagick not available)" | tee -a "$LOG_FILE"
        return
    fi

    echo "Converting images to WebP format..." | tee -a "$LOG_FILE"

    local webp_count=0
    local total_original_size=0
    local total_webp_size=0

    # Check if images directory exists
    if [ ! -d "$IMAGES_DIR" ]; then
        echo "  ⚠️ Images directory not found: $IMAGES_DIR" | tee -a "$LOG_FILE"
        echo "WebP conversion skipped." | tee -a "$LOG_FILE"
        return
    fi

    # Find all JPEG and PNG files using process substitution
    while read -r image_file; do
        filename=$(basename "$image_file")
        filename_noext="${filename%.*}"
        webp_file="${image_file%.*}.webp"

        # Skip if WebP file already exists and is newer
        if [ -f "$webp_file" ] && [ "$webp_file" -nt "$image_file" ]; then
            echo "  ⏭️ $filename: WebP already exists and is up to date" | tee -a "$LOG_FILE"
            continue
        fi

        # Get original file size
        original_size=$(stat -c%s "$image_file" 2>/dev/null || stat -f%z "$image_file" 2>/dev/null)
        total_original_size=$((total_original_size + original_size))

        # Convert to WebP
        if command -v cwebp &> /dev/null; then
            # Use cwebp if available (better quality/size ratio)
            if cwebp -q $WEBP_QUALITY "$image_file" -o "$webp_file" 2>> "$LOG_FILE"; then
                webp_size=$(stat -c%s "$webp_file" 2>/dev/null || stat -f%z "$webp_file" 2>/dev/null)
                total_webp_size=$((total_webp_size + webp_size))

                if [ $original_size -gt 0 ]; then
                    reduction=$(( (original_size - webp_size) * 100 / original_size ))
                    echo "  ✅ $filename → ${filename_noext}.webp: ${original_size}B → ${webp_size}B (${reduction}% reduction)" | tee -a "$LOG_FILE"
                fi

                webp_count=$((webp_count + 1))
            else
                echo "  ❌ Failed to convert $filename to WebP" | tee -a "$LOG_FILE"
            fi
        elif command -v convert &> /dev/null; then
            # Fallback to ImageMagick
            if convert "$image_file" -quality $WEBP_QUALITY "$webp_file" 2>> "$LOG_FILE"; then
                webp_size=$(stat -c%s "$webp_file" 2>/dev/null || stat -f%z "$webp_file" 2>/dev/null)
                total_webp_size=$((total_webp_size + webp_size))

                if [ $original_size -gt 0 ]; then
                    reduction=$(( (original_size - webp_size) * 100 / original_size ))
                    echo "  ✅ $filename → ${filename_noext}.webp: ${original_size}B → ${webp_size}B (${reduction}% reduction)" | tee -a "$LOG_FILE"
                fi

                webp_count=$((webp_count + 1))
            else
                echo "  ❌ Failed to convert $filename to WebP" | tee -a "$LOG_FILE"
            fi
        fi
    done < <(find "$IMAGES_DIR" -type f \( -name "*.jpg" -o -name "*.jpeg" -o -name "*.png" \))

    echo "WebP conversion complete. Processed $webp_count files." | tee -a "$LOG_FILE"
}

# Generate responsive image sizes
generate_responsive_images() {
    if ! command -v convert &> /dev/null; then
        echo "Skipping responsive image generation (ImageMagick not available)" | tee -a "$LOG_FILE"
        return
    fi

    echo "Generating responsive image sizes..." | tee -a "$LOG_FILE"

    # Define sizes for responsive images
    declare -A sizes=(
        ["480"]="480"
        ["768"]="768"
        ["1200"]="1200"
        ["1920"]="1920"
    )

    local responsive_count=0

    # Check if images directory exists
    if [ ! -d "$IMAGES_DIR" ]; then
        echo "  ⚠️ Images directory not found: $IMAGES_DIR" | tee -a "$LOG_FILE"
        echo "Responsive image generation skipped." | tee -a "$LOG_FILE"
        return
    fi

    # Find hero images (typically larger images) using process substitution
    while read -r hero_image; do
        filename=$(basename "$hero_image")
        filename_noext="${filename%.*}"
        extension="${filename##*.}"
        dirname=$(dirname "$hero_image")

        echo "  📐 Processing responsive sizes for $filename" | tee -a "$LOG_FILE"

        for size_label in "${!sizes[@]}"; do
            size_value="${sizes[$size_label]}"
            responsive_file="${dirname}/${filename_noext}-${size_label}w.${extension}"

            # Skip if responsive file already exists and is newer
            if [ -f "$responsive_file" ] && [ "$responsive_file" -nt "$hero_image" ]; then
                echo "    ⏭️ ${size_label}w: Already exists and up to date" | tee -a "$LOG_FILE"
                continue
            fi

            # Generate responsive size
            if convert "$hero_image" -resize "${size_value}x" "$responsive_file" 2>> "$LOG_FILE"; then
                echo "    ✅ ${size_label}w: Generated successfully" | tee -a "$LOG_FILE"
                responsive_count=$((responsive_count + 1))

                # Also generate WebP version
                if command -v cwebp &> /dev/null; then
                    webp_responsive="${dirname}/${filename_noext}-${size_label}w.webp"
                    if cwebp -q $WEBP_QUALITY "$responsive_file" -o "$webp_responsive" 2>> "$LOG_FILE"; then
                        echo "      🌐 ${size_label}w WebP: Generated" | tee -a "$LOG_FILE"
                    fi
                fi
            else
                echo "    ❌ ${size_label}w: Failed to generate" | tee -a "$LOG_FILE"
            fi
        done
    done < <(find "$IMAGES_DIR" -type f \( -name "*hero*" -o -name "*banner*" -o -name "*background*" \) \( -name "*.jpg" -o -name "*.jpeg" -o -name "*.png" \))

    echo "Responsive image generation complete. Processed $responsive_count files." | tee -a "$LOG_FILE"
}

# Generate summary report
generate_summary() {
    echo "" | tee -a "$LOG_FILE"
    echo "SUMMARY REPORT" | tee -a "$LOG_FILE"
    echo "==============" | tee -a "$LOG_FILE"

    # Count optimized files
    jpeg_count=$(find "$IMAGES_DIR" -type f \( -name "*.jpg" -o -name "*.jpeg" \) | wc -l)
    png_count=$(find "$IMAGES_DIR" -name "*.png" | wc -l)
    webp_count=$(find "$IMAGES_DIR" -name "*.webp" | wc -l)

    echo "JPEG images: $jpeg_count" | tee -a "$LOG_FILE"
    echo "PNG images: $png_count" | tee -a "$LOG_FILE"
    echo "WebP images: $webp_count" | tee -a "$LOG_FILE"

    # Calculate total sizes
    total_size=$(find "$IMAGES_DIR" -type f \( -name "*.jpg" -o -name "*.jpeg" -o -name "*.png" -o -name "*.webp" \) -exec du -b {} + 2>/dev/null | awk '{sum+=$1} END {print sum+0}')

    if [ $total_size -gt 0 ]; then
        echo "" | tee -a "$LOG_FILE"
        
        # Check if numfmt is available, otherwise use raw byte counts
        if command -v numfmt &> /dev/null; then
            echo "Total images directory size: $(numfmt --to=iec $total_size)" | tee -a "$LOG_FILE"
        else
            echo "Total images directory size: $total_size bytes" | tee -a "$LOG_FILE"
        fi
    fi

    echo "" | tee -a "$LOG_FILE"
    echo "Image optimization completed successfully!" | tee -a "$LOG_FILE"
    echo "Remember to update your HTML to use picture elements with WebP sources." | tee -a "$LOG_FILE"
    echo "" | tee -a "$LOG_FILE"
    echo "Example HTML for responsive images:" | tee -a "$LOG_FILE"
    echo "<picture>" | tee -a "$LOG_FILE"
    echo "  <source srcset=\"image-480w.webp 480w, image-768w.webp 768w, image-1200w.webp 1200w\" type=\"image/webp\">" | tee -a "$LOG_FILE"
    echo "  <source srcset=\"image-480w.jpg 480w, image-768w.jpg 768w, image-1200w.jpg 1200w\" type=\"image/jpeg\">" | tee -a "$LOG_FILE"
    echo "  <img src=\"image.jpg\" alt=\"Description\" loading=\"lazy\">" | tee -a "$LOG_FILE"
    echo "</picture>" | tee -a "$LOG_FILE"
}

# Main execution
main() {
    echo "Lawrence Jackson Lawn Service - Image Optimization Script"
    echo "========================================================"
    echo ""

    # Check if images directory exists
    if [ ! -d "$IMAGES_DIR" ]; then
        echo "ERROR: Images directory not found: $IMAGES_DIR"
        exit 1
    fi

    # Check dependencies
    check_dependencies

    # Change to project root directory
    cd "$PROJECT_ROOT" || exit 1

    # Run optimizations
    optimize_jpeg
    echo ""
    optimize_png
    echo ""
    convert_to_webp
    echo ""
    generate_responsive_images

    # Generate summary
    generate_summary

    echo ""
    echo "Log file saved to: $LOG_FILE"
    echo "Consider updating your templates to use optimized WebP images!"
}

# Run the script
main "$@"
