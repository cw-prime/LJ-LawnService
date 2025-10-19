/**
 * File Upload Validation JavaScript Module
 * Handles client-side file upload validation for contact forms
 * Includes real-time validation, error handling, and preview functionality
 */

(function() {
  'use strict';

  /**
   * FileUploadValidator class
   */
  class FileUploadValidator {
    constructor(options = {}) {
      this.options = {
        maxFiles: 3,
        maxSize: 5, // MB
        allowedTypes: ['image/jpeg', 'image/png', 'image/webp'],
        ...options
      };

      this.init();
    }

    /**
     * Initialize the file upload validator
     */
    init() {
      // Find file upload inputs
      const fileInputs = document.querySelectorAll('input[type="file"][data-max-files]');

      fileInputs.forEach(input => {
        this.setupFileUpload(input);
      });
    }

    /**
     * Setup file upload functionality for an input
     */
    setupFileUpload(input) {
      const container = input.closest('.form-group');
      const errorElement = container.querySelector('.file-upload-error');
      const previewContainer = container.querySelector('.file-preview');

      if (!errorElement) return;

      // Override the data attributes with options if provided
      const maxFiles = input.getAttribute('data-max-files') || this.options.maxFiles;
      const maxSize = input.getAttribute('data-max-size') || this.options.maxSize;
      const allowedTypes = input.getAttribute('data-allowed-types')?.split(',') || this.options.allowedTypes;

      // Validate files on selection
      input.addEventListener('change', (e) => this.handleFileSelect(e, input, {
        maxFiles,
        maxSize,
        allowedTypes,
        errorElement,
        previewContainer
      }));

      // Setup drag and drop if container has the appropriate class
      const uploadArea = container.querySelector('.file-upload-area');
      if (uploadArea) {
        this.setupDragAndDrop(uploadArea, input, {
          maxFiles,
          maxSize,
          allowedTypes,
          errorElement,
          previewContainer
        });
      }
    }

    /**
     * Handle file selection
     */
    handleFileSelect(event, input, config) {
      const files = Array.from(event.target.files);

      // Clear previous error
      config.errorElement.textContent = '';
      config.errorElement.className = 'file-upload-error';

      // Validate files
      const validationResult = this.validateFiles(files, config);

      if (!validationResult.isValid) {
        config.errorElement.textContent = validationResult.message;
        config.errorElement.className = 'file-upload-error show';
        input.value = '';
        this.clearFilePreview(config.previewContainer);
        return;
      }

      // Show preview for valid files
      this.showFilePreview(files, config.previewContainer);
    }

    /**
     * Validate files
     */
    validateFiles(files, config) {
      // Check file count
      if (files.length > config.maxFiles) {
        return {
          isValid: false,
          message: `Please upload no more than ${config.maxFiles} files.`
        };
      }

      // Check each file
      for (const file of files) {
        // Check file type
        if (!config.allowedTypes.includes(file.type)) {
          return {
            isValid: false,
            message: `"${file.name}" is not a valid image type. Please upload JPG, PNG, or WebP images.`
          };
        }

        // Check file size
        const maxSizeBytes = config.maxSize * 1024 * 1024; // Convert MB to bytes
        if (file.size > maxSizeBytes) {
          return {
            isValid: false,
            message: `"${file.name}" is too large. Please upload images smaller than ${config.maxSize}MB.`
          };
        }
      }

      return { isValid: true };
    }

    /**
     * Setup drag and drop functionality
     */
    setupDragAndDrop(area, input, config) {
      // Prevent default drag behaviors
      ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        area.addEventListener(eventName, this.preventDefaults, false);
        document.body.addEventListener(eventName, this.preventDefaults, false);
      });

      // Highlight drop area when item is dragged over it
      ['dragenter', 'dragover'].forEach(eventName => {
        area.addEventListener(eventName, () => area.classList.add('dragover'), false);
      });

      ['dragleave', 'drop'].forEach(eventName => {
        area.addEventListener(eventName, () => area.classList.remove('dragover'), false);
      });

      // Handle dropped files
      area.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const files = dt.files;

        if (files.length > 0) {
          input.files = files;

          // Trigger change event
          const event = new Event('change', { bubbles: true });
          input.dispatchEvent(event);
        }
      }, false);
    }

    /**
     * Show file preview
     */
    showFilePreview(files, previewContainer) {
      if (!previewContainer) return;

      // Clear previous preview
      this.clearFilePreview(previewContainer);

      // Create preview for each file
      files.forEach(file => {
        const reader = new FileReader();

        reader.onload = (e) => {
          const previewItem = document.createElement('div');
          previewItem.className = 'file-preview-item';

          const img = document.createElement('img');
          img.src = e.target.result;
          img.alt = file.name;
          img.className = 'file-preview-image';

          const info = document.createElement('div');
          info.className = 'file-preview-info';

          const name = document.createElement('div');
          name.className = 'file-preview-name';
          name.textContent = file.name;

          const size = document.createElement('div');
          size.className = 'file-preview-size';
          size.textContent = this.formatFileSize(file.size);

          const remove = document.createElement('button');
          remove.className = 'file-preview-remove';
          remove.textContent = '×';
          remove.setAttribute('aria-label', 'Remove ' + file.name);
          remove.type = 'button';

          remove.addEventListener('click', () => {
            previewItem.remove();

            // Create new file list without this file
            const input = previewContainer.closest('.form-group').querySelector('input[type="file"]');
            const dt = new DataTransfer();
            const currentFiles = Array.from(input.files);

            currentFiles.forEach(currentFile => {
              if (currentFile.name !== file.name) {
                dt.items.add(currentFile);
              }
            });

            input.files = dt.files;

            // Trigger change event to update validation
            const changeEvent = new Event('change', { bubbles: true });
            input.dispatchEvent(changeEvent);
          });

          info.appendChild(name);
          info.appendChild(size);

          previewItem.appendChild(img);
          previewItem.appendChild(info);
          previewItem.appendChild(remove);

          previewContainer.appendChild(previewItem);
        };

        reader.readAsDataURL(file);
      });
    }

    /**
     * Clear file preview
     */
    clearFilePreview(previewContainer) {
      if (!previewContainer) return;
      previewContainer.innerHTML = '';
    }

    /**
     * Format file size
     */
    formatFileSize(bytes) {
      if (bytes === 0) return '0 Bytes';

      const k = 1024;
      const sizes = ['Bytes', 'KB', 'MB', 'GB'];
      const i = Math.floor(Math.log(bytes) / Math.log(k));

      return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    /**
     * Prevent default event behavior
     */
    preventDefaults(e) {
      e.preventDefault();
      e.stopPropagation();
    }
  }

  /**
   * Initialize file upload validation
   */
  function init() {
    new FileUploadValidator();
  }

  /**
   * Public API
   */
  window.FileUploadValidation = {
    init: init,
    FileUploadValidator: FileUploadValidator
  };

  // Auto-initialize when DOM is ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
