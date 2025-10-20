#!/bin/bash

# Asset Minification Script for Lawrence Jackson Lawn Service
# Minifies CSS and JavaScript files for production deployment
#
# Usage: ./scripts/minify-assets.sh
# Prerequisites: cssnano-cli and terser installed via npm
#   npm install -g cssnano-cli terser

# Get script directory and project root
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_ROOT="$(dirname "$SCRIPT_DIR")"

# Configuration variables
CSS_SOURCE_DIR="$PROJECT_ROOT/assets/css"
JS_SOURCE_DIR="$PROJECT_ROOT/assets/js"
CSS_OUTPUT_DIR="$PROJECT_ROOT/assets/css/min"
JS_OUTPUT_DIR="$PROJECT_ROOT/assets/js/min"
LOG_FILE="$PROJECT_ROOT/logs/minification.log"

# Create output directories if they don't exist
mkdir -p "$CSS_OUTPUT_DIR"
mkdir -p "$JS_OUTPUT_DIR"
mkdir -p "$(dirname "$LOG_FILE")"

# Initialize log file
echo "Asset Minification Log - $(date)" > "$LOG_FILE"
echo "======================================" >> "$LOG_FILE"

# Check if required tools are installed
check_dependencies() {
    local missing_tools=()

    if ! command -v cssnano &> /dev/null; then
        missing_tools+=("cssnano")
    fi

    if ! command -v terser &> /dev/null; then
        missing_tools+=("terser")
    fi

    if [ ${#missing_tools[@]} -ne 0 ]; then
        echo "ERROR: Missing required tools: ${missing_tools[*]}"
        echo "Please install with: npm install -g ${missing_tools[*]}"
        echo "Or use online tools: cssminifier.com, javascript-minifier.com"
        exit 1
    fi
}

# Minify CSS files
minify_css() {
    echo "Minifying CSS files..." | tee -a "$LOG_FILE"

    local css_files=0
    local total_original_size=0
    local total_minified_size=0

    # Check if CSS source directory exists
    if [ ! -d "$CSS_SOURCE_DIR" ]; then
        echo "  ⚠️ CSS source directory not found: $CSS_SOURCE_DIR" | tee -a "$LOG_FILE"
        echo "CSS minification skipped." | tee -a "$LOG_FILE"
        return
    fi

    # Find all CSS files (excluding minified files) using process substitution
    while read -r css_file; do
        filename=$(basename "$css_file")
        output_file="$CSS_OUTPUT_DIR/${filename%.css}.min.css"

        # Get original file size
        original_size=$(stat -c%s "$css_file" 2>/dev/null || stat -f%z "$css_file" 2>/dev/null)
        total_original_size=$((total_original_size + original_size))

        # Minify the file
        if cssnano "$css_file" "$output_file" 2>> "$LOG_FILE"; then
            # Get minified file size
            minified_size=$(stat -c%s "$output_file" 2>/dev/null || stat -f%z "$output_file" 2>/dev/null)
            total_minified_size=$((total_minified_size + minified_size))

            # Calculate reduction percentage
            if [ $original_size -gt 0 ]; then
                reduction=$(( (original_size - minified_size) * 100 / original_size ))
                echo "  ✅ $filename: ${original_size}B → ${minified_size}B (${reduction}% reduction)" | tee -a "$LOG_FILE"
            else
                echo "  ⚠️ $filename: Empty file" | tee -a "$LOG_FILE"
            fi

            css_files=$((css_files + 1))
        else
            echo "  ❌ Failed to minify $filename" | tee -a "$LOG_FILE"
        fi
    done < <(find "$CSS_SOURCE_DIR" -name "*.css" -not -path "*/min/*")

    echo "CSS minification complete. Processed $css_files files." | tee -a "$LOG_FILE"
}

# Minify JavaScript files
minify_js() {
    echo "Minifying JavaScript files..." | tee -a "$LOG_FILE"

    local js_files=0
    local total_original_size=0
    local total_minified_size=0

    # Check if JS source directory exists
    if [ ! -d "$JS_SOURCE_DIR" ]; then
        echo "  ⚠️ JS source directory not found: $JS_SOURCE_DIR" | tee -a "$LOG_FILE"
        echo "JavaScript minification skipped." | tee -a "$LOG_FILE"
        return
    fi

    # Find all JavaScript files (excluding minified files) using process substitution
    while read -r js_file; do
        filename=$(basename "$js_file")
        output_file="$JS_OUTPUT_DIR/${filename%.js}.min.js"

        # Get original file size
        original_size=$(stat -c%s "$js_file" 2>/dev/null || stat -f%z "$js_file" 2>/dev/null)
        total_original_size=$((total_original_size + original_size))

        # Minify the file with compression and mangling
        if terser "$js_file" -o "$output_file" -c -m 2>> "$LOG_FILE"; then
            # Get minified file size
            minified_size=$(stat -c%s "$output_file" 2>/dev/null || stat -f%z "$output_file" 2>/dev/null)
            total_minified_size=$((total_minified_size + minified_size))

            # Calculate reduction percentage
            if [ $original_size -gt 0 ]; then
                reduction=$(( (original_size - minified_size) * 100 / original_size ))
                echo "  ✅ $filename: ${original_size}B → ${minified_size}B (${reduction}% reduction)" | tee -a "$LOG_FILE"
            else
                echo "  ⚠️ $filename: Empty file" | tee -a "$LOG_FILE"
            fi

            js_files=$((js_files + 1))
        else
            echo "  ❌ Failed to minify $filename" | tee -a "$LOG_FILE"
        fi
    done < <(find "$JS_SOURCE_DIR" -name "*.js" -not -path "*/min/*")

    echo "JavaScript minification complete. Processed $js_files files." | tee -a "$LOG_FILE"
}

# Generate summary report
generate_summary() {
    echo "" | tee -a "$LOG_FILE"
    echo "SUMMARY REPORT" | tee -a "$LOG_FILE"
    echo "==============" | tee -a "$LOG_FILE"

    # Count minified files
    css_count=$(find "$CSS_OUTPUT_DIR" -name "*.min.css" | wc -l)
    js_count=$(find "$JS_OUTPUT_DIR" -name "*.min.js" | wc -l)

    echo "CSS files minified: $css_count" | tee -a "$LOG_FILE"
    echo "JavaScript files minified: $js_count" | tee -a "$LOG_FILE"

    # Calculate total sizes
    css_original_size=$(find "$CSS_SOURCE_DIR" -name "*.css" -not -path "*/min/*" -exec du -b {} + 2>/dev/null | awk '{sum+=$1} END {print sum+0}')
    css_minified_size=$(find "$CSS_OUTPUT_DIR" -name "*.min.css" -exec du -b {} + 2>/dev/null | awk '{sum+=$1} END {print sum+0}')

    js_original_size=$(find "$JS_SOURCE_DIR" -name "*.js" -not -path "*/min/*" -exec du -b {} + 2>/dev/null | awk '{sum+=$1} END {print sum+0}')
    js_minified_size=$(find "$JS_OUTPUT_DIR" -name "*.min.js" -exec du -b {} + 2>/dev/null | awk '{sum+=$1} END {print sum+0}')

    total_original=$((css_original_size + js_original_size))
    total_minified=$((css_minified_size + js_minified_size))

    if [ $total_original -gt 0 ]; then
        total_reduction=$(( (total_original - total_minified) * 100 / total_original ))
        echo "" | tee -a "$LOG_FILE"

        # Check if numfmt is available, otherwise use raw byte counts
        if command -v numfmt &> /dev/null; then
            echo "Total original size: $(numfmt --to=iec $total_original)" | tee -a "$LOG_FILE"
            echo "Total minified size: $(numfmt --to=iec $total_minified)" | tee -a "$LOG_FILE"
        else
            echo "Total original size: $total_original bytes" | tee -a "$LOG_FILE"
            echo "Total minified size: $total_minified bytes" | tee -a "$LOG_FILE"
        fi

        echo "Total reduction: $total_reduction%" | tee -a "$LOG_FILE"
    fi

    echo "" | tee -a "$LOG_FILE"
    echo "Minification completed successfully!" | tee -a "$LOG_FILE"
    echo "Minified files are ready for production deployment." | tee -a "$LOG_FILE"
}

# Main execution
main() {
    echo "Lawrence Jackson Lawn Service - Asset Minification Script"
    echo "========================================================"
    echo ""

    # Check dependencies
    check_dependencies

    # Change to project root directory
    cd "$PROJECT_ROOT" || exit 1

    # Run minification
    minify_css
    echo ""
    minify_js

    # Generate summary
    generate_summary

    echo ""
    echo "Log file saved to: $LOG_FILE"
    echo "Remember to update your templates to use .min.css and .min.js files in production!"
}

# Run the script
main "$@"
