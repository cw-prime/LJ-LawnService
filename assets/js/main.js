/**
 * Main JavaScript File
 * Initializes all interactive features and serves as the entry point
 * Includes smooth scroll, sticky header, FAQ accordions, lazy loading, and more
 */

(function() {
  'use strict';

  /**
   * Initialize all features when DOM is ready
   */
  function init() {
    // Initialize mobile menu
    if (window.MobileMenu) {
      window.MobileMenu.init();
    }

    // Initialize form validation
    if (window.FormValidation) {
      window.FormValidation.init();
    }

    // Initialize smooth scroll
    initSmoothScroll();

    // Initialize sticky header
    initStickyHeader();

    // Initialize FAQ accordions
    initFAQAccordions();


    // Initialize scroll animations
    initScrollAnimations();

    // Initialize service navigation
    initServiceNavigation();

    // Initialize process accordions
    initProcessAccordions();

    // Initialize file upload drag and drop
    initFileUploadDragDrop();

    // Initialize password strength indicator
    initPasswordStrength();

    // Initialize flash message auto-dismiss
    initFlashMessages();

    // Initialize user menu dropdown
    initUserMenu();

    // Initialize booking wizard
    initBookingWizard();
    
    // Initialize admin panel
    initAdminPanelFeatures();
  }

  /**
   * Initialize smooth scroll for anchor links
   */
  function initSmoothScroll() {
    const anchorLinks = document.querySelectorAll('a[href^="#"]');

    anchorLinks.forEach(link => {
      link.addEventListener('click', function(e) {
        const targetId = this.getAttribute('href');

        // Skip if it's just "#"
        if (targetId === '#') return;

        const targetElement = document.querySelector(targetId);

        if (targetElement) {
          e.preventDefault();

          // Calculate offset for fixed header
          const headerHeight = document.querySelector('.site-header')?.offsetHeight || 0;
          const targetPosition = targetElement.offsetTop - headerHeight - 20;

          // Smooth scroll to target
          window.scrollTo({
            top: targetPosition,
            behavior: 'smooth'
          });

          // Update URL hash without jumping
          history.pushState(null, null, targetId);
        }
      });
    });

    // Handle hash changes
    window.addEventListener('hashchange', function() {
      const hash = window.location.hash;
      if (hash) {
        const targetElement = document.querySelector(hash);
        if (targetElement) {
          const headerHeight = document.querySelector('.site-header')?.offsetHeight || 0;
          const targetPosition = targetElement.offsetTop - headerHeight - 20;
          window.scrollTo({
            top: targetPosition,
            behavior: 'smooth'
          });
        }
      }
    });

    // Handle initial hash
    if (window.location.hash) {
      setTimeout(() => {
        const targetElement = document.querySelector(window.location.hash);
        if (targetElement) {
          const headerHeight = document.querySelector('.site-header')?.offsetHeight || 0;
          const targetPosition = targetElement.offsetTop - headerHeight - 20;
          window.scrollTo({
            top: targetPosition,
            behavior: 'smooth'
          });
        }
      }, 100);
    }
  }

  /**
   * Initialize sticky header behavior
   */
  function initStickyHeader() {
    const header = document.querySelector('.site-header');
    if (!header) return;

    let lastScrollY = window.scrollY;
    let ticking = false;

    function updateHeader() {
      const scrollY = window.scrollY;

      if (scrollY > 50) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }

      lastScrollY = scrollY;
      ticking = false;
    }

    function requestTick() {
      if (!ticking) {
        requestAnimationFrame(updateHeader);
        ticking = true;
      }
    }

    window.addEventListener('scroll', requestTick, { passive: true });
  }

  /**
   * Initialize FAQ accordions
   */
  function initFAQAccordions() {
    const faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach(item => {
      const question = item.querySelector('.faq-question');
      const answer = item.querySelector('.faq-answer');
      const toggleIcon = item.querySelector('.faq-toggle-icon');

      if (!question || !answer) return;

      // Set initial ARIA attributes
      question.setAttribute('aria-expanded', 'false');
      question.setAttribute('aria-controls', answer.id || 'faq-answer-' + Math.random().toString(36).substr(2, 9));
      answer.setAttribute('aria-hidden', 'true');
      answer.setAttribute('role', 'region');
      answer.setAttribute('aria-labelledby', question.id || 'faq-question-' + Math.random().toString(36).substr(2, 9));

      // Ensure IDs exist for ARIA references
      if (!question.id) {
        question.id = 'faq-question-' + Math.random().toString(36).substr(2, 9);
      }
      if (!answer.id) {
        answer.id = 'faq-answer-' + Math.random().toString(36).substr(2, 9);
      }

      // Update ARIA attributes to match
      question.setAttribute('aria-controls', answer.id);
      answer.setAttribute('aria-labelledby', question.id);

      question.addEventListener('click', function() {
        const isActive = item.classList.contains('active');

        // Close all other FAQs (optional - remove if you want multiple open)
        faqItems.forEach(otherItem => {
          if (otherItem !== item) {
            otherItem.classList.remove('active');
            const otherAnswer = otherItem.querySelector('.faq-answer');
            const otherQuestion = otherItem.querySelector('.faq-question');
            const otherToggleIcon = otherItem.querySelector('.faq-toggle-icon');

            if (otherAnswer && otherQuestion) {
              otherAnswer.style.maxHeight = '0';
              otherAnswer.style.paddingTop = '0';
              otherAnswer.style.paddingBottom = '0';
              otherAnswer.setAttribute('aria-hidden', 'true');
              otherQuestion.setAttribute('aria-expanded', 'false');

              if (otherToggleIcon) {
                otherToggleIcon.textContent = '▼';
                otherToggleIcon.setAttribute('aria-label', 'Expand this FAQ item');
              }
            }
          }
        });

        // Toggle current FAQ
        if (isActive) {
          item.classList.remove('active');
          answer.style.maxHeight = '0';
          answer.style.paddingTop = '0';
          answer.style.paddingBottom = '0';
          answer.setAttribute('aria-hidden', 'true');
          question.setAttribute('aria-expanded', 'false');

          if (toggleIcon) {
            toggleIcon.textContent = '▼';
            toggleIcon.setAttribute('aria-label', 'Expand this FAQ item');
          }
        } else {
          item.classList.add('active');
          answer.style.maxHeight = answer.scrollHeight + 'px';
          answer.style.paddingTop = '';
          answer.style.paddingBottom = '';
          answer.setAttribute('aria-hidden', 'false');
          question.setAttribute('aria-expanded', 'true');

          if (toggleIcon) {
            toggleIcon.textContent = '▲';
            toggleIcon.setAttribute('aria-label', 'Collapse this FAQ item');
          }
        }
      });

      // Add keyboard support
      question.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          question.click();
        }
      });
    });
  }


  /**
   * Initialize scroll animations
   */
  function initScrollAnimations() {
    // Check if Intersection Observer is supported
    if (!('IntersectionObserver' in window)) {
      // Fallback: show all elements immediately
      const animatedElements = document.querySelectorAll('.fade-in-section, .stagger-item');
      animatedElements.forEach(el => {
        el.classList.add('visible');
      });
      return;
    }

    const animationObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, {
      rootMargin: '0px 0px -50px 0px',
      threshold: 0.1
    });

    // Observe all animated elements
    const animatedElements = document.querySelectorAll('.fade-in-section, .stagger-item');
    animatedElements.forEach(el => {
      animationObserver.observe(el);
    });
  }

  /**
   * Initialize service navigation (for services page)
   */
  function initServiceNavigation() {
    const servicePills = document.querySelectorAll('.service-pill');
    const serviceSections = document.querySelectorAll('.service-detail');

    if (!servicePills.length || !serviceSections.length) return;

    // Update active pill on scroll
    function updateActivePill() {
      const scrollY = window.scrollY;
      const headerHeight = document.querySelector('.site-header')?.offsetHeight || 0;
      const navHeight = document.querySelector('.service-pills')?.offsetHeight || 0;

      serviceSections.forEach((section, index) => {
        const sectionTop = section.offsetTop - headerHeight - navHeight - 100;
        const sectionBottom = sectionTop + section.offsetHeight;

        if (scrollY >= sectionTop && scrollY < sectionBottom) {
          servicePills.forEach(pill => pill.classList.remove('active'));
          if (servicePills[index]) {
            servicePills[index].classList.add('active');
          }
        }
      });
    }

    // Scroll event with throttling
    let ticking = false;
    function onScroll() {
      if (!ticking) {
        requestAnimationFrame(() => {
          updateActivePill();
          ticking = false;
        });
        ticking = true;
      }
    }

    window.addEventListener('scroll', onScroll, { passive: true });

    // Initial update
    updateActivePill();
  }

  /**
   * Initialize process accordions
   */
  function initProcessAccordions() {
    const processHeaders = document.querySelectorAll('.process-header');

    processHeaders.forEach(header => {
      header.addEventListener('click', function() {
        const processStep = this.closest('.process-step');
        const processContent = processStep.querySelector('.process-content');
        const toggleIcon = this.querySelector('.process-toggle-icon');
        const isActive = processStep.classList.contains('active');

        // Set initial ARIA attributes if not already set
        if (!this.hasAttribute('aria-expanded')) {
          this.setAttribute('aria-expanded', 'false');
          this.setAttribute('aria-controls', processContent.id || 'process-content-' + Math.random().toString(36).substr(2, 9));
          processContent.setAttribute('aria-hidden', 'true');
          processContent.setAttribute('role', 'region');
          processContent.setAttribute('aria-labelledby', this.id || 'process-header-' + Math.random().toString(36).substr(2, 9));

          // Ensure IDs exist for ARIA references
          if (!this.id) {
            this.id = 'process-header-' + Math.random().toString(36).substr(2, 9);
          }
          if (!processContent.id) {
            processContent.id = 'process-content-' + Math.random().toString(36).substr(2, 9);
          }

          // Update ARIA attributes to match
          this.setAttribute('aria-controls', processContent.id);
          processContent.setAttribute('aria-labelledby', this.id);
        }

        // Toggle current accordion
        if (isActive) {
          processStep.classList.remove('active');
          processContent.style.maxHeight = '0';
          processContent.style.paddingTop = '0';
          processContent.style.paddingBottom = '0';
          processContent.setAttribute('aria-hidden', 'true');
          this.setAttribute('aria-expanded', 'false');

          if (toggleIcon) {
            toggleIcon.textContent = '▼';
            toggleIcon.setAttribute('aria-label', 'Expand this process step');
          }
        } else {
          // Close all other accordions in the same accordion
          const accordionContainer = this.closest('.process-accordion');
          const allSteps = accordionContainer.querySelectorAll('.process-step');

          allSteps.forEach(otherStep => {
            if (otherStep !== processStep) {
              const otherHeader = otherStep.querySelector('.process-header');
              const otherContent = otherStep.querySelector('.process-content');
              const otherToggleIcon = otherHeader.querySelector('.process-toggle-icon');

              otherStep.classList.remove('active');
              otherContent.style.maxHeight = '0';
              otherContent.style.paddingTop = '0';
              otherContent.style.paddingBottom = '0';
              otherContent.setAttribute('aria-hidden', 'true');
              otherHeader.setAttribute('aria-expanded', 'false');

              if (otherToggleIcon) {
                otherToggleIcon.textContent = '▼';
                otherToggleIcon.setAttribute('aria-label', 'Expand this process step');
              }
            }
          });

          // Open current accordion
          processStep.classList.add('active');
          processContent.style.maxHeight = processContent.scrollHeight + 'px';
          processContent.style.paddingTop = '';
          processContent.style.paddingBottom = '';
          processContent.setAttribute('aria-hidden', 'false');
          this.setAttribute('aria-expanded', 'true');

          if (toggleIcon) {
            toggleIcon.textContent = '▲';
            toggleIcon.setAttribute('aria-label', 'Collapse this process step');
          }
        }
      });

      // Add keyboard support
      header.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          header.click();
        }
      });
    });
  }

  /**
   * Initialize file upload drag and drop
   */
  function initFileUploadDragDrop() {
    const fileUploadAreas = document.querySelectorAll('.file-upload-area');

    fileUploadAreas.forEach(area => {
      const input = area.querySelector('input[type="file"]');
      if (!input) return;

      // Prevent default drag behaviors
      ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        area.addEventListener(eventName, preventDefaults, false);
        document.body.addEventListener(eventName, preventDefaults, false);
      });

      // Highlight drop area when item is dragged over it
      ['dragenter', 'dragover'].forEach(eventName => {
        area.addEventListener(eventName, highlight, false);
      });

      ['dragleave', 'drop'].forEach(eventName => {
        area.addEventListener(eventName, unhighlight, false);
      });

      // Handle dropped files
      area.addEventListener('drop', handleDrop, false);

      function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
      }

      function highlight(e) {
        area.classList.add('dragover');
      }

      function unhighlight(e) {
        area.classList.remove('dragover');
      }

      function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;

        if (files.length > 0) {
          input.files = files;

          // Trigger change event
          const event = new Event('change', { bubbles: true });
          input.dispatchEvent(event);
        }
      }
    });
  }

  /**
   * Initialize password strength indicator
   */
  function initPasswordStrength() {
    // Check if password strength script is loaded
    if (typeof window.PasswordStrength !== 'undefined' && window.PasswordStrength.init) {
      window.PasswordStrength.init();
    }
  }

  /**
   * Initialize flash message auto-dismiss functionality
   */
  function initFlashMessages() {
    // Find all flash messages
    const flashMessages = document.querySelectorAll('.flash-message');

    if (flashMessages.length === 0) {
      return; // No flash messages found
    }

    flashMessages.forEach(function(message) {
      // Auto-dismiss after 5 seconds
      const dismissTimer = setTimeout(function() {
        dismissFlashMessage(message);
      }, 5000);

      // Manual dismiss on close button click
      const closeButton = message.querySelector('.flash-close');
      if (closeButton) {
        closeButton.addEventListener('click', function() {
          clearTimeout(dismissTimer);
          dismissFlashMessage(message);
        });
      }
    });

    /**
     * Dismiss a flash message with animation
     * @param {HTMLElement} messageElement - The flash message element
     */
    function dismissFlashMessage(messageElement) {
      // Add dismissing class for fade-out animation
      messageElement.classList.add('dismissing');

      // Remove from DOM after animation completes
      setTimeout(function() {
        if (messageElement.parentNode) {
          messageElement.parentNode.removeChild(messageElement);
        }
      }, 300);
    }
  }

  /**
   * Initialize user menu dropdown functionality
   */
  function initUserMenu() {
    const userMenuToggles = document.querySelectorAll('.user-menu-toggle');

    if (userMenuToggles.length === 0) {
      return; // No user menus found
    }

    userMenuToggles.forEach(toggle => {
      const userMenu = toggle.closest('.user-menu');
      const dropdown = userMenu.querySelector('.user-menu-dropdown');

      if (!dropdown) return;

      // Toggle dropdown on click
      toggle.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();

        const isExpanded = toggle.getAttribute('aria-expanded') === 'true';

        // Close all other dropdowns
        closeAllUserMenus();

        // Toggle current dropdown
        if (!isExpanded) {
          toggle.setAttribute('aria-expanded', 'true');
          dropdown.setAttribute('aria-hidden', 'false');

          // Add click outside listener
          document.addEventListener('click', handleOutsideClick);

          // Add escape key listener
          document.addEventListener('keydown', handleEscapeKey);
        }
      });

      // Handle keyboard navigation
      toggle.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          toggle.click();
        } else if (e.key === 'ArrowDown') {
          e.preventDefault();
          toggle.click();

          // Focus first menu item
          const firstMenuItem = dropdown.querySelector('.user-menu-link');
          if (firstMenuItem) {
            firstMenuItem.focus();
          }
        }
      });

      // Handle menu item keyboard navigation
      const menuItems = dropdown.querySelectorAll('.user-menu-link');
      menuItems.forEach((item, index) => {
        item.addEventListener('keydown', function(e) {
          if (e.key === 'ArrowDown') {
            e.preventDefault();
            const nextItem = menuItems[index + 1];
            if (nextItem) {
              nextItem.focus();
            }
          } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            const prevItem = menuItems[index - 1];
            if (prevItem) {
              prevItem.focus();
            } else {
              // Focus back to toggle
              toggle.focus();
            }
          } else if (e.key === 'Escape') {
            e.preventDefault();
            closeUserMenu(userMenu);
            toggle.focus();
          }
        });
      });
    });

    /**
     * Handle clicks outside the user menu
     */
    function handleOutsideClick(e) {
      if (!e.target.closest('.user-menu')) {
        closeAllUserMenus();
        document.removeEventListener('click', handleOutsideClick);
        document.removeEventListener('keydown', handleEscapeKey);
      }
    }

    /**
     * Handle escape key press
     */
    function handleEscapeKey(e) {
      if (e.key === 'Escape') {
        closeAllUserMenus();
        document.removeEventListener('click', handleOutsideClick);
        document.removeEventListener('keydown', handleEscapeKey);
      }
    }

    /**
     * Close all user menus
     */
    function closeAllUserMenus() {
      userMenuToggles.forEach(toggle => {
        const userMenu = toggle.closest('.user-menu');
        closeUserMenu(userMenu);
      });
    }

    /**
     * Close a specific user menu
     */
    function closeUserMenu(userMenu) {
      const toggle = userMenu.querySelector('.user-menu-toggle');
      const dropdown = userMenu.querySelector('.user-menu-dropdown');

      if (toggle && dropdown) {
        toggle.setAttribute('aria-expanded', 'false');
        dropdown.setAttribute('aria-hidden', 'true');
      }
    }
  }

  /**
   * Initialize booking wizard
   */
  function initBookingWizard() {
    // Check if booking wizard script is loaded
    if (typeof window.BookingWizard !== 'undefined' && window.BookingWizard.init) {
      window.BookingWizard.init();
    }
  }

  /**
   * Initialize admin panel
   */
  function initAdminPanelFeatures() {
    // Check if admin script is loaded and we're on an admin page
    if (typeof window.initAdminPanel === 'function' && document.querySelector('.admin-layout')) {
      window.initAdminPanel();
    }
  }

  /**
   * Utility functions
   */
  const utils = {
    /**
     * Debounce function
     */
    debounce: function(func, wait) {
      let timeout;
      return function executedFunction(...args) {
        const later = () => {
          clearTimeout(timeout);
          func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
      };
    },

    /**
     * Throttle function
     */
    throttle: function(func, limit) {
      let inThrottle;
      return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
          func.apply(context, args);
          inThrottle = true;
          setTimeout(() => inThrottle = false, limit);
        }
      };
    },

    /**
     * Get scroll position
     */
    getScrollPosition: function() {
      return {
        x: window.pageXOffset || document.documentElement.scrollLeft,
        y: window.pageYOffset || document.documentElement.scrollTop
      };
    },

    /**
     * Scroll to element with offset
     */
    scrollToElement: function(element, offset = 0) {
      if (!element) return;

      const elementPosition = element.offsetTop - offset;

      window.scrollTo({
        top: elementPosition,
        behavior: 'smooth'
      });
    },

    /**
     * Check if element is in viewport
     */
    isInViewport: function(element) {
      const rect = element.getBoundingClientRect();
      return (
        rect.top >= 0 &&
        rect.left >= 0 &&
        rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
        rect.right <= (window.innerWidth || document.documentElement.clientWidth)
      );
    }
  };

  // Make utils available globally
  window.LJLawnUtils = utils;

  /**
   * Error handling
   */
  window.addEventListener('error', function(e) {
    console.error('JavaScript error:', e.error);
  });

  /**
   * Initialize when DOM is ready
   */
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

  /**
   * Re-initialize on dynamic content load
   */
  window.reinitializeScripts = function() {
    init();
  };
})();
