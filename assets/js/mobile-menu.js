/**
 * Mobile Menu JavaScript Module
 * Handles mobile navigation menu functionality
 * Includes accessibility features and keyboard navigation
 */

(function() {
  'use strict';

  // DOM Elements
  let hamburgerMenu;
  let mobileMenu;
  let mobileMenuOverlay;
  let mobileCloseBtn;
  let mobileNavLinks;
  let body;

  // State
  let isMenuOpen = false;
  let lastFocusedElement;

  /**
   * Initialize the mobile menu
   */
  function init() {
    // Get DOM elements
    hamburgerMenu = document.querySelector('.hamburger-menu');
    mobileMenu = document.querySelector('.mobile-menu');
    mobileMenuOverlay = document.querySelector('.mobile-menu-overlay');
    mobileCloseBtn = document.querySelector('.mobile-close-btn');
    mobileNavLinks = document.querySelectorAll('.mobile-nav-link');
    body = document.body;

    // Check if elements exist
    if (!hamburgerMenu || !mobileMenu || !mobileMenuOverlay) {
      return; // Mobile menu not present on this page
    }

    // Add event listeners
    addEventListeners();

    // Initialize ARIA attributes
    initializeARIA();
  }

  /**
   * Add event listeners
   */
  function addEventListeners() {
    // Hamburger menu click
    hamburgerMenu.addEventListener('click', toggleMobileMenu);

    // Overlay click
    mobileMenuOverlay.addEventListener('click', closeMobileMenu);

    // Close button click
    if (mobileCloseBtn) {
      mobileCloseBtn.addEventListener('click', closeMobileMenu);
    }

    // Navigation links click
    mobileNavLinks.forEach(link => {
      link.addEventListener('click', handleNavLinkClick);
    });

    // Escape key
    document.addEventListener('keydown', handleKeyDown);

    // Window resize
    window.addEventListener('resize', handleResize);
  }

  /**
   * Initialize ARIA attributes
   */
  function initializeARIA() {
    hamburgerMenu.setAttribute('aria-expanded', 'false');
    hamburgerMenu.setAttribute('aria-controls', 'mobile-menu');
    hamburgerMenu.setAttribute('aria-label', 'Open navigation menu');

    mobileMenu.setAttribute('id', 'mobile-menu');
    mobileMenu.setAttribute('role', 'navigation');
    mobileMenu.setAttribute('aria-label', 'Mobile navigation');

    mobileMenuOverlay.setAttribute('aria-hidden', 'true');

    if (mobileCloseBtn) {
      mobileCloseBtn.setAttribute('aria-label', 'Close navigation menu');
    }
  }

  /**
   * Toggle mobile menu open/closed
   */
  function toggleMobileMenu() {
    if (isMenuOpen) {
      closeMobileMenu();
    } else {
      openMobileMenu();
    }
  }

  /**
   * Open mobile menu
   */
  function openMobileMenu() {
    if (isMenuOpen) return;

    // Store the last focused element
    lastFocusedElement = document.activeElement;

    // Add active classes
    hamburgerMenu.classList.add('active');
    mobileMenu.classList.add('active');
    mobileMenuOverlay.classList.add('active');
    body.classList.add('menu-open');

    // Update ARIA attributes
    hamburgerMenu.setAttribute('aria-expanded', 'true');
    hamburgerMenu.setAttribute('aria-label', 'Close navigation menu');
    mobileMenuOverlay.setAttribute('aria-hidden', 'false');

    // Focus first menu item
    const firstNavLink = mobileMenu.querySelector('.mobile-nav-link');
    if (firstNavLink) {
      setTimeout(() => {
        firstNavLink.focus();
      }, 100);
    }

    // Update state
    isMenuOpen = true;

    // Prevent body scroll
    preventBodyScroll();
  }

  /**
   * Close mobile menu
   */
  function closeMobileMenu() {
    if (!isMenuOpen) return;

    // Remove active classes
    hamburgerMenu.classList.remove('active');
    mobileMenu.classList.remove('active');
    mobileMenuOverlay.classList.remove('active');
    body.classList.remove('menu-open');

    // Update ARIA attributes
    hamburgerMenu.setAttribute('aria-expanded', 'false');
    hamburgerMenu.setAttribute('aria-label', 'Open navigation menu');
    mobileMenuOverlay.setAttribute('aria-hidden', 'true');

    // Return focus to hamburger button
    if (lastFocusedElement) {
      setTimeout(() => {
        lastFocusedElement.focus();
      }, 100);
    }

    // Update state
    isMenuOpen = false;

    // Restore body scroll
    allowBodyScroll();
  }

  /**
   * Handle navigation link click
   */
  function handleNavLinkClick(event) {
    // Close menu on navigation
    closeMobileMenu();
  }

  /**
   * Handle keyboard events
   */
  function handleKeyDown(event) {
    if (!isMenuOpen) return;

    switch (event.key) {
      case 'Escape':
        closeMobileMenu();
        break;
      case 'Tab':
        handleTabKey(event);
        break;
    }
  }

  /**
   * Handle Tab key for focus trapping
   */
  function handleTabKey(event) {
    if (!isMenuOpen) return;

    const focusableElements = mobileMenu.querySelectorAll(
      'a[href], button, textarea, input[type="text"], input[type="radio"], input[type="checkbox"], select'
    );

    const firstElement = focusableElements[0];
    const lastElement = focusableElements[focusableElements.length - 1];

    if (event.shiftKey) {
      // Shift + Tab
      if (document.activeElement === firstElement) {
        event.preventDefault();
        lastElement.focus();
      }
    } else {
      // Tab
      if (document.activeElement === lastElement) {
        event.preventDefault();
        firstElement.focus();
      }
    }
  }

  /**
   * Handle window resize
   */
  function handleResize() {
    // Close menu if switching to desktop view
    if (window.innerWidth >= 768 && isMenuOpen) {
      closeMobileMenu();
    }
  }

  /**
   * Prevent body scroll when menu is open
   */
  function preventBodyScroll() {
    // Save current scroll position
    const scrollY = window.scrollY;
    
    // Add styles to prevent scroll
    body.style.position = 'fixed';
    body.style.top = `-${scrollY}px`;
    body.style.width = '100%';
    body.style.overflow = 'hidden';
  }

  /**
   * Restore body scroll when menu is closed
   */
  function allowBodyScroll() {
    // Get saved scroll position
    const scrollY = parseInt(body.style.top || '0', 10) * -1;
    
    // Remove styles
    body.style.position = '';
    body.style.top = '';
    body.style.width = '';
    body.style.overflow = '';
    
    // Restore scroll position
    window.scrollTo(0, scrollY);
  }

  /**
   * Public API
   */
  window.MobileMenu = {
    init: init,
    open: openMobileMenu,
    close: closeMobileMenu,
    toggle: toggleMobileMenu,
    isOpen: () => isMenuOpen
  };

  // Auto-initialize when DOM is ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();