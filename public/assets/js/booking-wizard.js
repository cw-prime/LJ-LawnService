/**
 * Booking Wizard JavaScript
 *
 * Purpose: Multi-step booking form navigation, validation, and summary updates
 * Dependencies: None (vanilla JavaScript)
 * Usage: Included in book-appointment.php and reschedule-appointment.php
 *
 * @author Lawrence Jackson Lawn Service - Phase 7: Appointment Booking System
 * @version 1.0
 */

// Booking Wizard Module
(function() {
    'use strict';

    // State management
    let currentStep = 1;
    const totalSteps = 4;
    const bookingData = {
        service: null,
        property: null,
        isNewProperty: false,
        appointment: {},
        notes: ''
    };

    // DOM elements
    const steps = document.querySelectorAll('.form-step');
    const progressSteps = document.querySelectorAll('.step');
    const nextButtons = document.querySelectorAll('.btn-next');
    const prevButtons = document.querySelectorAll('.btn-prev');
    const submitButton = document.querySelector('.btn-submit');
    const bookingForm = document.getElementById('bookingForm');
    const stepNextButtons = {
        1: document.querySelector('#step1 .btn-next'),
        2: document.querySelector('#step2 .btn-next'),
        3: document.querySelector('#step3 .btn-next')
    };

    // Initialize the booking wizard
    function init() {
        if (!bookingForm) return;

        // Add JS-enabled class to form for progressive enhancement
        bookingForm.classList.add('js-wizard');

        // Set up event listeners
        setupEventListeners();

        // Initialize first step
        showStep(1);

        // Initialize summary
        updateSummary();
    }

    // Set up event listeners
    function setupEventListeners() {
        // Next button clicks
        nextButtons.forEach(button => {
            button.addEventListener('click', nextStep);
        });

        // Previous button clicks
        prevButtons.forEach(button => {
            button.addEventListener('click', prevStep);
        });

        // Form submission
        if (submitButton) {
            submitButton.addEventListener('click', handleSubmit);
        }

        // Service selection
        const serviceOptions = document.querySelectorAll('.service-option');
        serviceOptions.forEach(option => {
            option.addEventListener('click', selectService);
        });

        // Property selection
        const propertyOptions = document.querySelectorAll('.property-card-option');
        propertyOptions.forEach(option => {
            option.addEventListener('click', selectProperty);
        });

        // Time slot selection
        const timeOptions = document.querySelectorAll('.time-option');
        timeOptions.forEach(option => {
            option.addEventListener('click', selectTime);
        });

        // Date selection
        const dateInput = document.getElementById('appointment_date');
        if (dateInput) {
            dateInput.addEventListener('change', handleDateChange);
        }

        // Notes change
        const notesInput = document.getElementById('notes');
        if (notesInput) {
            notesInput.addEventListener('input', handleNotesChange);
        }

        // Terms checkbox
        const termsCheckbox = document.getElementById('terms');
        if (termsCheckbox) {
            termsCheckbox.addEventListener('change', updateSubmitButton);
        }

        refreshStepNextState();
    }

    // Show specific step
    function showStep(stepNumber) {
        // Validate step number
        if (stepNumber < 1 || stepNumber > totalSteps) return;

        // Hide all steps
        steps.forEach(step => {
            step.classList.remove('active');
        });

        // Show current step
        const currentStepElement = document.getElementById(`step${stepNumber}`);
        if (currentStepElement) {
            currentStepElement.classList.add('active');
        }

        // Update progress indicator
        updateProgressIndicator(stepNumber);

        // Update navigation buttons
        updateNavigationButtons(stepNumber);

        // Update current step
        currentStep = stepNumber;

        // Focus first input in current step
        focusFirstInput(stepNumber);

        // Announce to screen readers
        announceStepChange(stepNumber);
    }

    // Update progress indicator
    function updateProgressIndicator(stepNumber) {
        progressSteps.forEach((step, index) => {
            const stepNum = index + 1;

            // Remove all classes
            step.classList.remove('active', 'completed');

            // Add appropriate class
            if (stepNum === stepNumber) {
                step.classList.add('active');
            } else if (stepNum < stepNumber) {
                step.classList.add('completed');
            }
        });

        // Update progress line
        const progressLine = document.querySelector('.progress-line');
        if (progressLine) {
            const progressWidth = ((stepNumber - 1) / (totalSteps - 1)) * 100;
            progressLine.style.background = `linear-gradient(to right, var(--color-primary-green) ${progressWidth}%, var(--color-light-gray) ${progressWidth}%)`;
        }
    }

    // Update navigation buttons
    function updateNavigationButtons(stepNumber) {
        // Hide/show previous button
        prevButtons.forEach(button => {
            button.style.display = stepNumber === 1 ? 'none' : 'block';
        });

        // Update next/submit button
        nextButtons.forEach(button => {
            button.style.display = stepNumber === totalSteps ? 'none' : 'block';
        });

        if (submitButton) {
            submitButton.style.display = stepNumber === totalSteps ? 'block' : 'none';
        }

        // Update button states
        updateSubmitButton();
        refreshStepNextState();
    }

    // Focus first input in current step
    function focusFirstInput(stepNumber) {
        const currentStepElement = document.getElementById(`step${stepNumber}`);
        if (!currentStepElement) return;

        const firstInput = currentStepElement.querySelector('input, select, textarea');
        if (firstInput && firstInput.type !== 'hidden') {
            setTimeout(() => firstInput.focus(), 100);
        }
    }

    // Announce step change to screen readers
    function announceStepChange(stepNumber) {
        const announcement = document.createElement('div');
        announcement.setAttribute('aria-live', 'polite');
        announcement.setAttribute('aria-atomic', 'true');
        announcement.className = 'sr-only';
        announcement.textContent = `Step ${stepNumber} of ${totalSteps}`;

        document.body.appendChild(announcement);
        setTimeout(() => document.body.removeChild(announcement), 1000);
    }

    // Validate current step
    function validateStep(stepNumber) {
        let isValid = true;
        let errorMessage = '';

        // Clear previous errors
        clearErrors();

        switch (stepNumber) {
            case 1:
                // Validate service selection
                if (!bookingData.service) {
                    isValid = false;
                    errorMessage = 'Please select a service';
                    showFieldError('service_id', errorMessage);
                }
                break;

            case 2:
                // Validate property selection
                if (!bookingData.property && !bookingData.isNewProperty) {
                    isValid = false;
                    errorMessage = 'Please select a property or add a new one';
                    showFieldError('property_id', errorMessage);
                } else if (bookingData.isNewProperty) {
                    // Validate new property form
                    const address = document.getElementById('address');
                    const city = document.getElementById('city');
                    const state = document.getElementById('state');
                    const zipCode = document.getElementById('zip_code');

                    if (!address || !address.value.trim()) {
                        isValid = false;
                        showFieldError('address', 'Please enter a valid address');
                    }

                    if (!city || !city.value.trim()) {
                        isValid = false;
                        showFieldError('city', 'Please enter a valid city');
                    }

                    if (!state || !state.value.trim()) {
                        isValid = false;
                        showFieldError('state', 'Please enter a valid state');
                    }

                    if (!zipCode || !zipCode.value.trim()) {
                        isValid = false;
                        showFieldError('zip_code', 'Please enter a valid ZIP code');
                    }
                }
                break;

            case 3:
                // Validate date and time
                const dateInput = document.getElementById('appointment_date');
                const selectedTime = document.querySelector('.time-option.selected');

                if (!dateInput || !dateInput.value) {
                    isValid = false;
                    showFieldError('appointment_date', 'Please select a date');
                } else if (new Date(dateInput.value) < new Date().setHours(0,0,0,0)) {
                    isValid = false;
                    showFieldError('appointment_date', 'Appointment date must be in the future');
                }

                if (!selectedTime) {
                    isValid = false;
                    showFieldError('appointment_time', 'Please select a time');
                }
                break;

            case 4:
                // Validate terms acceptance
                const termsCheckbox = document.getElementById('terms');
                if (!termsCheckbox || !termsCheckbox.checked) {
                    isValid = false;
                    showFieldError('terms', 'You must accept the terms and conditions');
                }
                break;
        }

        return isValid;
    }

    // Clear all error messages
    function clearErrors() {
        const errorElements = document.querySelectorAll('.form-error');
        errorElements.forEach(element => element.remove());

        const errorInputs = document.querySelectorAll('.input-error');
        errorInputs.forEach(input => input.classList.remove('input-error'));
    }

    // Show field error
    function showFieldError(fieldName, message) {
        // Find the input element
        let inputElement = document.getElementById(fieldName) ||
                          document.querySelector(`input[name="${fieldName}"]`);

        if (inputElement) {
            // Add error class to input
            inputElement.classList.add('input-error');

            // Create error message element
            const errorElement = document.createElement('div');
            errorElement.className = 'form-error';
            errorElement.textContent = message;

            // Insert error after input
            inputElement.parentNode.insertBefore(errorElement, inputElement.nextSibling);
        }
    }

    // Navigate to next step
    function nextStep(event) {
        if (event) event.preventDefault();
        if (validateStep(currentStep)) {
            if (currentStep < totalSteps) {
                showStep(currentStep + 1);
            }
        }
    }

    // Navigate to previous step
    function prevStep(event) {
        if (event) event.preventDefault();
        if (currentStep > 1) {
            showStep(currentStep - 1);
        }
    }

    // Handle service selection
    function selectService(event) {
        const serviceOption = event.currentTarget;
        const serviceId = serviceOption.dataset.serviceId;
        const serviceName = serviceOption.querySelector('h3').textContent;
        const servicePrice = serviceOption.querySelector('.price').textContent;

        // Remove selected class from all options
        document.querySelectorAll('.service-option').forEach(option => {
            option.classList.remove('selected');
        });

        // Add selected class to clicked option
        serviceOption.classList.add('selected');

        // Check the radio input (now visible/accessible)
        const radioInput = serviceOption.querySelector('input[type="radio"]');
        if (radioInput) {
            radioInput.checked = true;
        }

        // Store service data
        bookingData.service = {
            id: serviceId,
            name: serviceName,
            price: servicePrice
        };

        refreshStepNextState();

        // Update summary
        updateSummary();
        refreshStepNextState();
    }

    // Handle property selection
    function selectProperty(event) {
        const propertyOption = event.currentTarget;
        const propertyId = propertyOption.dataset.propertyId;
        const isNewProperty = propertyId === 'new';

        // Remove selected class from all options
        document.querySelectorAll('.property-card-option').forEach(option => {
            option.classList.remove('selected');
        });

        // Add selected class to clicked option
        propertyOption.classList.add('selected');

        // Check the radio input (now visible/accessible)
        const radioInput = propertyOption.querySelector('input[type="radio"]');
        if (radioInput) {
            radioInput.checked = true;
        }

        // Show/hide new property form
        const newPropertyForm = document.getElementById('new-property-form');
        if (newPropertyForm) {
            newPropertyForm.style.display = isNewProperty ? 'block' : 'none';
        }

        // Store property data
        if (isNewProperty) {
            bookingData.isNewProperty = true;
            bookingData.property = null;
        } else {
            bookingData.isNewProperty = false;
            const addressElement = propertyOption.querySelector('.property-address');
            if (addressElement) {
                bookingData.property = {
                    id: propertyId,
                    address: addressElement.textContent.trim()
                };
            }
        }

        // Update summary
        updateSummary();
        refreshStepNextState();
    }

    // Handle time selection
    function selectTime(event) {
        const timeOption = event.currentTarget;
        const timeValue = timeOption.dataset.time;
        const timeText = timeOption.querySelector('h4').textContent;

        // Remove selected class from all options
        document.querySelectorAll('.time-option').forEach(option => {
            option.classList.remove('selected');
        });

        // Add selected class to clicked option
        timeOption.classList.add('selected');

        // Check the radio input (now visible/accessible)
        const radioInput = timeOption.querySelector('input[type="radio"]');
        if (radioInput) {
            radioInput.checked = true;
        }

        // Store time data
        bookingData.appointment.time = {
            value: timeValue,
            text: timeText
        };

        // Update summary
        updateSummary();

        // Check availability (optional)
        checkAvailability();
    }

    // Handle date change
    function handleDateChange(event) {
        const dateInput = event.target;
        const dateValue = dateInput.value;

        if (dateValue) {
            bookingData.appointment.date = dateValue;
            updateSummary();
            refreshStepNextState();

            // Check availability if time is already selected
            if (bookingData.appointment.time) {
                checkAvailability();
            }
        } else {
            refreshStepNextState();
        }
    }

    // Handle notes change
    function handleNotesChange(event) {
        bookingData.notes = event.target.value;
        updateSummary();
    }

    // Check availability (optional AJAX feature)
    function checkAvailability() {
        if (!bookingData.appointment.date || !bookingData.appointment.time) {
            return;
        }

        // This would make an AJAX call to check availability
        // For now, we'll just show the available status
        const availabilityElement = document.querySelector('.time-option.selected .availability');
        if (availabilityElement) {
            availabilityElement.textContent = 'Checking...';

            // Simulate API call
            setTimeout(() => {
                availabilityElement.textContent = 'Available';
                availabilityElement.style.color = 'var(--color-success)';
            }, 500);
        }
    }

    // Update booking summary
    function updateSummary() {
        // Update service
        const serviceElement = document.getElementById('summary-service');
        if (serviceElement && bookingData.service) {
            serviceElement.textContent = bookingData.service.name;
        }

        // Update property
        const addressElement = document.getElementById('summary-address');
        if (addressElement) {
            if (bookingData.property) {
                addressElement.textContent = bookingData.property.address;
            } else if (bookingData.isNewProperty) {
                const addressInput = document.getElementById('address');
                const cityInput = document.getElementById('city');
                const stateInput = document.getElementById('state');
                const zipInput = document.getElementById('zip_code');

                if (addressInput && cityInput && stateInput && zipInput) {
                    const address = `${addressInput.value}, ${cityInput.value}, ${stateInput.value} ${zipInput.value}`;
                    addressElement.textContent = address;
                }
            }
        }

        // Update date and time
        const datetimeElement = document.getElementById('summary-datetime');
        if (datetimeElement && bookingData.appointment.date && bookingData.appointment.time) {
            const date = new Date(bookingData.appointment.date);
            const formattedDate = date.toLocaleDateString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            datetimeElement.textContent = `${formattedDate} at ${bookingData.appointment.time.text}`;
        }

        // Update estimated cost
        const costElement = document.getElementById('summary-cost');
        if (costElement && bookingData.service) {
            // Extract price from service price text
            const priceText = bookingData.service.price;
            const priceMatch = priceText.match(/\$(\d+(?:\.\d+)?)/);

            if (priceMatch) {
                const basePrice = parseFloat(priceMatch[1]);
                let multiplier = 1.0;

                if (bookingData.isNewProperty) {
                    // Use property size from new property form
                    const propertySize = document.querySelector('input[name="property_size"]:checked');
                    if (propertySize) {
                        switch (propertySize.value) {
                            case 'medium':
                                multiplier = 1.2;
                                break;
                            case 'large':
                                multiplier = 1.5;
                                break;
                        }
                    }
                } else if (bookingData.property) {
                    // For existing properties, we'll need to fetch the size from the server
                    // For now, use a default multiplier since we don't have the property size in JS
                    // This will be calculated correctly on the server side
                    multiplier = 1.0;
                }

                const estimatedCost = basePrice * multiplier;
                costElement.textContent = `$${estimatedCost.toFixed(2)} (estimated)`;
            }
        }
    }

    // Update submit button state
    function updateSubmitButton() {
        if (currentStep === 4 && submitButton) {
            const termsCheckbox = document.getElementById('terms');
            submitButton.disabled = !termsCheckbox || !termsCheckbox.checked;
        }
    }

    // Enable/disable Next buttons based on minimal required inputs per step
    function refreshStepNextState() {
        // Step 1: needs a service selection
        if (stepNextButtons[1]) {
            stepNextButtons[1].disabled = !bookingData.service;
        }

        // Step 2: needs an existing property or valid new property basics
        if (stepNextButtons[2]) {
            const hasExisting = !!bookingData.property;
            let newPropertyValid = false;

            if (bookingData.isNewProperty) {
                const address = document.getElementById('address');
                const city = document.getElementById('city');
                const state = document.getElementById('state');
                const zipCode = document.getElementById('zip_code');

                newPropertyValid =
                    address && address.value.trim().length > 0 &&
                    city && city.value.trim().length > 0 &&
                    state && state.value.trim().length > 0 &&
                    zipCode && zipCode.value.trim().length > 0;
            }

            stepNextButtons[2].disabled = !(hasExisting || newPropertyValid);
        }

        // Step 3: needs date and time selection
        if (stepNextButtons[3]) {
            const dateInput = document.getElementById('appointment_date');
            const selectedTime = document.querySelector('.time-option.selected');
            const hasDate = dateInput && dateInput.value;
            stepNextButtons[3].disabled = !(hasDate && selectedTime);
        }
    }

    // Handle form submission
    function handleSubmit(event) {
        event.preventDefault();

        if (validateStep(currentStep)) {
            // Show loading state
            if (submitButton) {
                submitButton.classList.add('loading');
                submitButton.disabled = true;
            }

            // Add hidden input for property choice
            if (bookingData.isNewProperty) {
                const propertyChoiceInput = document.createElement('input');
                propertyChoiceInput.type = 'hidden';
                propertyChoiceInput.name = 'property_choice';
                propertyChoiceInput.value = 'new';
                bookingForm.appendChild(propertyChoiceInput);
            } else if (bookingData.property) {
                const propertyChoiceInput = document.createElement('input');
                propertyChoiceInput.type = 'hidden';
                propertyChoiceInput.name = 'property_choice';
                propertyChoiceInput.value = 'existing';
                bookingForm.appendChild(propertyChoiceInput);

                // Property ID is already handled by the unified radio group
            }

            // Submit the form
            bookingForm.submit();
        }
    }

    // Remove internal DOMContentLoaded initialization - will be called from main.js

    // Expose public functions
    window.BookingWizard = {
        init,
        showStep,
        validateStep,
        updateSummary
    };
})();
