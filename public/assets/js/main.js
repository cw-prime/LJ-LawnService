/**
 * LJ Lawn Service - Main JavaScript
 * Mobile-first interactive features
 */

(function() {
    'use strict';

    // Wait for DOM to be fully loaded
    document.addEventListener('DOMContentLoaded', function() {
        console.log('LJ Lawn Service - Site loaded');

        // Initialize components
        initSmoothScroll();
        initMobileMenu();
        initFormValidation();
        initFAQAccordion();
        initProcessAccordion();
    });

    /**
     * Smooth scrolling for anchor links
     */
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href !== '#') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });
    }

    /**
     * Mobile menu toggle
     */
    function initMobileMenu() {
        const hamburger = document.querySelector('.hamburger-menu');
        const mobileMenu = document.querySelector('.mobile-menu');
        const mobileOverlay = document.querySelector('.mobile-menu-overlay');
        const closeBtn = document.querySelector('.mobile-close-btn');

        if (!hamburger || !mobileMenu) return;

        // Open menu
        hamburger.addEventListener('click', function() {
            const isOpen = mobileMenu.getAttribute('aria-hidden') === 'false';
            toggleMobileMenu(!isOpen);
        });

        // Close menu with close button
        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                toggleMobileMenu(false);
            });
        }

        // Close menu with overlay click
        if (mobileOverlay) {
            mobileOverlay.addEventListener('click', function() {
                toggleMobileMenu(false);
            });
        }

        // Close menu when clicking nav links
        const mobileNavLinks = document.querySelectorAll('.mobile-nav-link');
        mobileNavLinks.forEach(link => {
            link.addEventListener('click', function() {
                toggleMobileMenu(false);
            });
        });

        function toggleMobileMenu(open) {
            if (open) {
                mobileMenu.setAttribute('aria-hidden', 'false');
                if (mobileOverlay) mobileOverlay.setAttribute('aria-hidden', 'false');
                hamburger.setAttribute('aria-expanded', 'true');
                document.body.style.overflow = 'hidden';
            } else {
                mobileMenu.setAttribute('aria-hidden', 'true');
                if (mobileOverlay) mobileOverlay.setAttribute('aria-hidden', 'true');
                hamburger.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            }
        }
    }

    /**
     * Form validation
     */
    function initFormValidation() {
        const forms = document.querySelectorAll('form[data-validate]');

        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!validateForm(this)) {
                    e.preventDefault();
                }
            });
        });
    }

    /**
     * Validate form fields
     */
    function validateForm(form) {
        let isValid = true;
        const requiredFields = form.querySelectorAll('[required]');

        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                showFieldError(field, 'This field is required');
            } else {
                clearFieldError(field);
            }
        });

        return isValid;
    }

    /**
     * Show field error
     */
    function showFieldError(field, message) {
        field.classList.add('error');
        let errorMsg = field.parentElement.querySelector('.error-message');

        if (!errorMsg) {
            errorMsg = document.createElement('div');
            errorMsg.className = 'error-message';
            field.parentElement.appendChild(errorMsg);
        }

        errorMsg.textContent = message;
    }

    /**
     * Clear field error
     */
    function clearFieldError(field) {
        field.classList.remove('error');
        const errorMsg = field.parentElement.querySelector('.error-message');
        if (errorMsg) {
            errorMsg.remove();
        }
    }

    /**
     * FAQ Accordion
     */
    function initFAQAccordion() {
        const faqQuestions = document.querySelectorAll('.faq-question');
        console.log('FAQ Accordion: Found ' + faqQuestions.length + ' FAQ questions');

        faqQuestions.forEach(question => {
            question.addEventListener('click', function() {
                console.log('FAQ clicked:', this.querySelector('.faq-text').textContent);
                const faqItem = this.parentElement;
                const isActive = faqItem.classList.contains('active');

                // Find the parent FAQ section
                const faqSection = faqItem.closest('.faq-section, .faq-list');

                // Close all FAQ items in the same section
                if (faqSection) {
                    faqSection.querySelectorAll('.faq-item').forEach(item => {
                        item.classList.remove('active');
                    });
                } else {
                    // Fallback: close all FAQ items on the page
                    document.querySelectorAll('.faq-item').forEach(item => {
                        item.classList.remove('active');
                    });
                }

                // Open clicked item if it wasn't active
                if (!isActive) {
                    faqItem.classList.add('active');
                }
            });
        });
    }

    /**
     * Process Accordion (for service process steps)
     */
    function initProcessAccordion() {
        const processHeaders = document.querySelectorAll('.process-header');
        console.log('Process Accordion: Found ' + processHeaders.length + ' process steps');

        processHeaders.forEach(header => {
            header.addEventListener('click', function() {
                const processStep = this.parentElement;
                const isActive = processStep.classList.contains('active');

                // Find the parent process accordion
                const processAccordion = processStep.closest('.process-accordion');

                // Close all process steps in the same accordion
                if (processAccordion) {
                    processAccordion.querySelectorAll('.process-step').forEach(step => {
                        step.classList.remove('active');
                    });
                }

                // Open clicked step if it wasn't active
                if (!isActive) {
                    processStep.classList.add('active');
                    console.log('Process step opened:', this.querySelector('.process-title').textContent.trim());
                }
            });
        });
    }

})();

