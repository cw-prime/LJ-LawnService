/**
 * Form Validation JavaScript Module
 * Handles client-side form validation for contact forms
 * Includes real-time validation, error handling, and accessibility features
 */

(function() {
  'use strict';

  // Validation rules
  const validationRules = {
    required: (value) => value.trim() !== '',
    email: (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value),
    phone: (value) => /^[\d\s\-\(\)]+$/.test(value) && value.replace(/\D/g, '').length >= 10,
    minLength: (value, min) => value.length >= min,
    maxLength: (value, max) => value.length <= max,
    fileSize: (file, maxSize) => file.size <= maxSize * 1024 * 1024, // maxSize in MB
    fileType: (file, allowedTypes) => allowedTypes.includes(file.type)
  };

  // Error messages
  const errorMessages = {
    required: 'This field is required',
    email: 'Please enter a valid email address',
    phone: 'Please enter a valid phone number',
    minLength: (min) => `Minimum ${min} characters required`,
    maxLength: (max) => `Maximum ${max} characters allowed`,
    fileSize: (maxSize) => `File size must be less than ${maxSize}MB`,
    fileType: 'Invalid file type'
  };

  /**
   * FormValidator class
   */
  class FormValidator {
    constructor(form, options = {}) {
      this.form = form;
      this.options = {
        validateOnBlur: true,
        validateOnInput: false,
        showErrorSummary: true,
        ...options
      };

      this.fields = [];
      this.isValid = false;

      this.init();
    }

    /**
     * Initialize the form validator
     */
    init() {
      // Find all form fields with validation attributes
      this.findFields();

      // Add event listeners
      this.addEventListeners();

      // Create error summary container
      if (this.options.showErrorSummary) {
        this.createErrorSummary();
      }
    }

    /**
     * Find all form fields that need validation
     */
    findFields() {
      const inputs = this.form.querySelectorAll('input, textarea, select');

      inputs.forEach(input => {
        const rules = this.getValidationRules(input);

        if (rules.length > 0) {
          this.fields.push({
            element: input,
            rules: rules,
            isValid: false,
            errorMessage: ''
          });
        }
      });
    }

    /**
     * Get validation rules for an input
     */
    getValidationRules(input) {
      const rules = [];

      // Required field
      if (input.hasAttribute('required') || input.hasAttribute('data-required')) {
        rules.push({ type: 'required' });
      }

      // Email validation
      if (input.type === 'email' || input.hasAttribute('data-email')) {
        rules.push({ type: 'email' });
      }

      // Phone validation
      if (input.type === 'tel' || input.hasAttribute('data-phone')) {
        rules.push({ type: 'phone' });
      }

      // Min length
      if (input.hasAttribute('minlength')) {
        const min = parseInt(input.getAttribute('minlength'), 10);
        rules.push({ type: 'minLength', value: min });
      }

      // Max length
      if (input.hasAttribute('maxlength')) {
        const max = parseInt(input.getAttribute('maxlength'), 10);
        rules.push({ type: 'maxLength', value: max });
      }

      // File validation
      if (input.type === 'file') {
        const maxSize = input.getAttribute('data-max-size') || 5; // Default 5MB
        const maxFiles = input.getAttribute('data-max-files');
        const allowedTypes = input.getAttribute('data-allowed-types')?.split(',') || [];

        rules.push({ type: 'fileSize', value: maxSize });

        if (maxFiles) {
          rules.push({ type: 'maxFiles', value: parseInt(maxFiles, 10) });
        }

        if (allowedTypes.length > 0) {
          rules.push({ type: 'fileType', value: allowedTypes });
        }
      }

      return rules;
    }

    /**
     * Add event listeners
     */
    addEventListeners() {
      // Form submit
      this.form.addEventListener('submit', (e) => this.handleSubmit(e));

      // Field validation events
      this.fields.forEach(field => {
        const input = field.element;

        // Validate on blur
        if (this.options.validateOnBlur) {
          input.addEventListener('blur', () => this.validateField(field));
        }

        // Validate on input
        if (this.options.validateOnInput) {
          input.addEventListener('input', () => this.validateField(field));
        }

        // Clear error on focus
        input.addEventListener('focus', () => this.clearFieldError(field));

        // File input change
        if (input.type === 'file') {
          input.addEventListener('change', () => this.validateField(field));
        }
      });
    }

    /**
     * Create error summary container
     */
    createErrorSummary() {
      this.errorSummary = document.createElement('div');
      this.errorSummary.className = 'form-error-summary';
      this.errorSummary.setAttribute('role', 'alert');
      this.errorSummary.setAttribute('aria-live', 'polite');
      this.errorSummary.style.display = 'none';

      const title = document.createElement('h3');
      title.textContent = 'Please correct the following errors:';
      title.className = 'sr-only';

      const list = document.createElement('ul');
      list.className = 'error-list';

      this.errorSummary.appendChild(title);
      this.errorSummary.appendChild(list);

      this.form.insertBefore(this.errorSummary, this.form.firstChild);
    }

    /**
     * Handle form submission
     */
    handleSubmit(event) {
      event.preventDefault();

      // Validate all fields
      this.validateAll();

      // Check if form is valid
      if (this.isValid) {
        // Show loading state
        this.showLoadingState();

        // Submit the form via fetch to handle response properly
        this.submitForm();
      } else {
        this.showErrors();
        this.focusFirstInvalidField();
      }
    }

    /**
     * Validate all fields
     */
    validateAll() {
      let allValid = true;

      this.fields.forEach(field => {
        const isValid = this.validateField(field);
        if (!isValid) {
          allValid = false;
        }
      });

      this.isValid = allValid;
      return allValid;
    }

    /**
     * Validate a single field
     */
    validateField(field) {
      const input = field.element;
      const value = input.value.trim();
      let isValid = true;
      let errorMessage = '';

      // Skip validation for disabled fields
      if (input.disabled) {
        field.isValid = true;
        field.errorMessage = '';
        this.clearFieldError(field);
        return true;
      }

      // Check each rule
      for (const rule of field.rules) {
        // Special handling for required file inputs - check before other file rules
        if (input.type === 'file' && rule.type === 'required') {
          const files = input.files;
          if (files.length === 0) {
            isValid = false;
            errorMessage = errorMessages.required;
            break;
          }
          // Skip to next rule since this one passed
          continue;
        }

        const result = this.validateRule(rule, value, input);

        if (!result.isValid) {
          isValid = false;
          errorMessage = result.message;
          break;
        }
      }

      // Update field state
      field.isValid = isValid;
      field.errorMessage = errorMessage;

      // Update UI
      if (isValid) {
        this.clearFieldError(field);
      } else {
        this.showFieldError(field);
      }

      return isValid;
    }

    /**
     * Validate a single rule
     */
    validateRule(rule, value, input) {
      const validator = validationRules[rule.type];

      if (!validator) {
        return { isValid: true };
      }

      let isValid;

      if (rule.type === 'fileSize' || rule.type === 'fileType') {
        // File validation (excluding maxFiles)
        const files = input.files;

        if (files.length > 0) {
          for (const file of files) {
            if (rule.type === 'fileSize') {
              isValid = validator(file, rule.value);
            } else if (rule.type === 'fileType') {
              isValid = validator(file, rule.value);
            }

            if (!isValid) {
              const message = rule.type === 'fileSize'
                ? errorMessages.fileSize(rule.value)
                : errorMessages.fileType;

              return { isValid: false, message };
            }
          }
        }

        return { isValid: true };
      } else if (rule.type === 'maxFiles') {
        // Handle maxFiles without using validator
        const files = input.files;
        if (files.length > rule.value) {
          return {
            isValid: false,
            message: `Please upload no more than ${rule.value} files.`
          };
        }
        return { isValid: true };
      } else {
        // Text/input validation
        isValid = validator(value, rule.value);
      }

      if (!isValid) {
        let message = errorMessages[rule.type];

        if (typeof message === 'function') {
          message = message(rule.value);
        }

        return { isValid: false, message };
      }

      return { isValid: true };
    }

    /**
     * Show field error
     */
    showFieldError(field) {
      const input = field.element;

      // Add error class
      input.classList.add('error');
      input.setAttribute('aria-invalid', 'true');

      // Create or update error message
      let errorElement = input.parentNode.querySelector('.form-error');

      if (!errorElement) {
        errorElement = document.createElement('div');
        errorElement.className = 'form-error';
        errorElement.setAttribute('role', 'alert');
        input.parentNode.appendChild(errorElement);
      }

      errorElement.textContent = field.errorMessage;
      errorElement.id = `${input.id || input.name}-error`;
      input.setAttribute('aria-describedby', errorElement.id);
    }

    /**
     * Clear field error
     */
    clearFieldError(field) {
      const input = field.element;

      // Remove error class
      input.classList.remove('error');
      input.removeAttribute('aria-invalid');

      // Remove error message
      const errorElement = input.parentNode.querySelector('.form-error');
      if (errorElement) {
        errorElement.remove();
      }

      input.removeAttribute('aria-describedby');
    }

    /**
     * Show error summary
     */
    showErrors() {
      if (!this.options.showErrorSummary) return;

      const errorList = this.errorSummary.querySelector('.error-list');
      errorList.innerHTML = '';

      // Add errors to summary
      this.fields.forEach(field => {
        if (!field.isValid) {
          const listItem = document.createElement('li');
          const link = document.createElement('a');

          link.href = '#';
          link.textContent = field.errorMessage;
          link.addEventListener('click', (e) => {
            e.preventDefault();
            field.element.focus();
          });

          listItem.appendChild(link);
          errorList.appendChild(listItem);
        }
      });

      // Show summary
      this.errorSummary.style.display = 'block';
    }

    /**
     * Hide error summary
     */
    hideErrors() {
      if (this.errorSummary) {
        this.errorSummary.style.display = 'none';
      }
    }

    /**
     * Show success message
     */
    showSuccess() {
      // Create success message
      const successMessage = document.createElement('div');
      successMessage.className = 'form-message success';
      successMessage.setAttribute('role', 'alert');
      successMessage.innerHTML = `
        <span class="success-icon">✓</span>
        <span>Thank you! Your message has been sent successfully.</span>
      `;

      // Insert before form
      this.form.parentNode.insertBefore(successMessage, this.form);

      // Hide form
      this.form.style.display = 'none';

      // Scroll to success message
      successMessage.scrollIntoView({ behavior: 'smooth' });

      // Auto-hide after 5 seconds
      setTimeout(() => {
        successMessage.remove();
        this.form.style.display = '';
        this.resetForm();
      }, 5000);
    }

    /**
     * Focus first invalid field
     */
    focusFirstInvalidField() {
      const firstInvalidField = this.fields.find(field => !field.isValid);

      if (firstInvalidField) {
        firstInvalidField.element.focus();
      }
    }

    /**
     * Reset form
     */
    resetForm() {
      this.form.reset();
      this.fields.forEach(field => {
        this.clearFieldError(field);
        field.isValid = false;
        field.errorMessage = '';
      });
      this.hideErrors();
    }

    /**
     * Show loading state on form submission
     */
    showLoadingState() {
      const submitButton = this.form.querySelector('button[type="submit"], input[type="submit"]');

      if (submitButton) {
        // Store original text
        submitButton.dataset.originalText = submitButton.textContent || submitButton.value;

        // Disable button
        submitButton.disabled = true;
        submitButton.classList.add('loading');

        // Update button text
        if (submitButton.tagName === 'BUTTON') {
          submitButton.innerHTML = '<span class="loading-spinner"></span> Sending...';
        } else {
          submitButton.value = 'Sending...';
        }
      }

      // Disable all form inputs
      this.fields.forEach(field => {
        field.element.disabled = true;
      });
    }

    /**
     * Hide loading state
     */
    hideLoadingState() {
      const submitButton = this.form.querySelector('button[type="submit"], input[type="submit"]');

      if (submitButton) {
        // Restore original text
        const originalText = submitButton.dataset.originalText;
        if (originalText) {
          if (submitButton.tagName === 'BUTTON') {
            submitButton.textContent = originalText;
          } else {
            submitButton.value = originalText;
          }
        }

        // Enable button
        submitButton.disabled = false;
        submitButton.classList.remove('loading');
      }

      // Re-enable form inputs
      this.fields.forEach(field => {
        field.element.disabled = false;
      });
    }

    /**
     * Submit form via fetch with proper error handling
     */
    submitForm() {
      const formData = new FormData(this.form);

      fetch(this.form.action || window.location.href, {
        method: this.form.method || 'POST',
        body: formData,
        credentials: 'same-origin'
      })
      .then(response => {
        // Check if response is JSON
        const contentType = response.headers.get('content-type');
        if (contentType && contentType.includes('application/json')) {
          return response.json().then(data => {
            if (response.ok) {
              return { success: true, data };
            } else {
              return { success: false, error: data.error || data.message || 'Server error' };
            }
          });
        } else {
          // Handle HTML response (traditional form submission)
          if (response.ok) {
            return { success: true, html: response.url };
          } else {
            return { success: false, error: 'Form submission failed' };
          }
        }
      })
      .then(result => {
        this.hideLoadingState();

        if (result.success) {
          if (result.data) {
            // Handle JSON response
            if (result.data.redirect) {
              window.location.href = result.data.redirect;
            } else if (result.data.message) {
              this.showSuccessMessage(result.data.message);
            } else {
              this.showSuccess();
            }
          } else if (result.html) {
            // Handle successful HTML submission (redirect)
            window.location.href = result.html;
          } else {
            // Default success handling
            this.showSuccess();
          }
        } else {
          // Handle error
          this.showErrorMessage(result.error || 'An error occurred. Please try again.');
        }
      })
      .catch(error => {
        this.hideLoadingState();
        console.error('Form submission error:', error);
        this.showErrorMessage('Network error. Please check your connection and try again.');
      });
    }

    /**
     * Show error message
     */
    showErrorMessage(message) {
      // Create error message
      const errorMessage = document.createElement('div');
      errorMessage.className = 'form-message error';
      errorMessage.setAttribute('role', 'alert');
      errorMessage.innerHTML = `
        <span class="error-icon">✕</span>
        <span>${message}</span>
      `;

      // Insert before form
      this.form.parentNode.insertBefore(errorMessage, this.form);

      // Scroll to error message
      errorMessage.scrollIntoView({ behavior: 'smooth' });

      // Auto-hide after 5 seconds
      setTimeout(() => {
        errorMessage.remove();
      }, 5000);
    }
  }

  /**
   * Phone number formatting
   */
  function formatPhoneNumber(input) {
    input.addEventListener('input', function(e) {
      let value = e.target.value.replace(/\D/g, '');
      let formattedValue = '';

      if (value.length > 0) {
        if (value.length <= 3) {
          formattedValue = value;
        } else if (value.length <= 6) {
          formattedValue = `(${value.slice(0, 3)}) ${value.slice(3)}`;
        } else {
          formattedValue = `(${value.slice(0, 3)}) ${value.slice(3, 6)}-${value.slice(6, 10)}`;
        }
      }

      e.target.value = formattedValue;
    });
  }

  /**
   * File upload handling
   */
  function handleFileUpload(input) {
    const container = input.closest('.form-group');
    const previewContainer = container.querySelector('.file-preview');

    if (!previewContainer) return;

    input.addEventListener('change', function(e) {
      const files = Array.from(e.target.files);
      previewContainer.innerHTML = '';

      files.forEach((file, index) => {
        const previewItem = document.createElement('div');
        previewItem.className = 'file-preview-item';

        if (file.type.startsWith('image/')) {
          const img = document.createElement('img');
          img.className = 'file-preview-image';
          img.src = URL.createObjectURL(file);
          img.onload = () => URL.revokeObjectURL(img.src);
          previewItem.appendChild(img);
        } else {
          const icon = document.createElement('div');
          icon.className = 'file-preview-icon';
          icon.textContent = '📄';
          previewItem.appendChild(icon);
        }

        const removeBtn = document.createElement('button');
        removeBtn.className = 'file-preview-remove';
        removeBtn.textContent = '×';
        removeBtn.type = 'button';
        removeBtn.addEventListener('click', () => {
          const dt = new DataTransfer();
          const filesArray = Array.from(input.files);
          filesArray.splice(index, 1);
          filesArray.forEach(file => dt.items.add(file));
          input.files = dt.files;
          previewItem.remove();
        });

        previewItem.appendChild(removeBtn);
        previewContainer.appendChild(previewItem);
      });
    });
  }

  /**
   * Initialize form validation
   */
  function init() {
    // Find all forms with data-validate attribute
    const forms = document.querySelectorAll('form[data-validate]');

    forms.forEach(form => {
      new FormValidator(form);
    });

    // Initialize phone formatting
    const phoneInputs = document.querySelectorAll('input[type="tel"], input[data-phone]');
    phoneInputs.forEach(formatPhoneNumber);

    // Initialize file uploads
    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(handleFileUpload);
  }

  /**
   * Public API
   */
  window.FormValidation = {
    init: init,
    FormValidator: FormValidator
  };

})();
