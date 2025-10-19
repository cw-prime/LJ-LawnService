/**
 * Password Strength Indicator
 *
 * Purpose: Real-time password strength checking and visual feedback
 * Features: Strength calculation, requirements checklist, visual indicator
 * Dependencies: None (vanilla JavaScript)
 *
 * @author Lawrence Jackson Lawn Service - Phase 5: Authentication System
 * @version 1.0
 */

/**
 * Initialize password strength indicator
 * Attaches event listeners to password fields and updates UI
 */
function initPasswordStrength() {
    // Find password fields on the page
    const passwordFields = document.querySelectorAll('input[type="password"][name="password"]');

    if (passwordFields.length === 0) {
        return; // No password fields found
    }

    // Process each password field
    passwordFields.forEach(passwordField => {
        // Find related elements
        const strengthBar = document.getElementById('strength-fill');
        const strengthText = document.getElementById('strength-text');
        const reqLength = document.getElementById('req-length');
        const reqUppercase = document.getElementById('req-uppercase');
        const reqLowercase = document.getElementById('req-lowercase');
        const reqNumber = document.getElementById('req-number');
        const reqSpecial = document.getElementById('req-special');

        // Skip if strength indicator elements don't exist
        if (!strengthBar || !strengthText) {
            return;
        }

        // Add input event listener with debouncing
        let debounceTimer;
        passwordField.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                updatePasswordStrength(this.value);
            }, 100);
        });

        /**
         * Update password strength indicator
         * @param {string} password - The password to analyze
         */
        function updatePasswordStrength(password) {
            const strength = calculatePasswordStrength(password);

            // Update strength bar
            strengthBar.style.width = strength.score + '%';

            // Update strength bar color and text
            strengthBar.parentElement.className = 'strength-bar strength-' + strength.level;
            strengthText.className = 'strength-text strength-' + strength.level;
            strengthText.textContent = strength.message;

            // Update requirements checklist
            if (reqLength) {
                updateRequirement(reqLength, password.length >= 8);
            }

            if (reqUppercase) {
                updateRequirement(reqUppercase, /[A-Z]/.test(password));
            }

            if (reqLowercase) {
                updateRequirement(reqLowercase, /[a-z]/.test(password));
            }

            if (reqNumber) {
                updateRequirement(reqNumber, /[0-9]/.test(password));
            }

            if (reqSpecial) {
                updateRequirement(reqSpecial, /[^A-Za-z0-9]/.test(password));
            }
        }

        /**
         * Update requirement item UI
         * @param {HTMLElement} element - The requirement element
         * @param {boolean} met - Whether the requirement is met
         */
        function updateRequirement(element, met) {
            if (met) {
                element.classList.remove('requirement-unmet');
                element.classList.add('requirement-met');
            } else {
                element.classList.remove('requirement-met');
                element.classList.add('requirement-unmet');
            }
        }
    });
}

/**
 * Calculate password strength
 * @param {string} password - The password to analyze
 * @returns {Object} Strength information with score, level, and message
 */
function calculatePasswordStrength(password) {
    // Base score starts at 0
    let score = 0;

    // Length scoring
    if (password.length >= 8) score += 20;
    if (password.length >= 12) score += 20;
    if (password.length >= 16) score += 10;

    // Character variety scoring
    if (/[a-z]/.test(password)) score += 10; // Lowercase
    if (/[A-Z]/.test(password)) score += 10; // Uppercase
    if (/[0-9]/.test(password)) score += 10; // Numbers
    if (/[^A-Za-z0-9]/.test(password)) score += 10; // Special characters

    // Deductions for common patterns
    if (isCommonPassword(password)) score -= 30;
    if (hasSequentialChars(password)) score -= 20;
    if (hasRepeatingChars(password)) score -= 10;

    // Ensure score is within bounds
    score = Math.max(0, Math.min(100, score));

    // Determine strength level and message
    let level, message;
    if (score < 40) {
        level = 'weak';
        message = 'Weak password';
    } else if (score < 70) {
        level = 'medium';
        message = 'Medium password';
    } else {
        level = 'strong';
        message = 'Strong password';
    }

    return {
        score: score,
        level: level,
        message: message
    };
}

/**
 * Check if password is a common password
 * @param {string} password - The password to check
 * @returns {boolean} True if it's a common password
 */
function isCommonPassword(password) {
    const commonPasswords = [
        'password', '12345678', 'qwerty', 'abc123', 'password123',
        'admin', 'letmein', 'welcome', 'monkey', '123456789',
        'password1', '123123', '1234', 'qwerty123', 'iloveyou',
        '12345', '123456', '1234567', '1234567890', '1234567890'
    ];

    const lowerPassword = password.toLowerCase();
    return commonPasswords.some(common => lowerPassword.includes(common));
}

/**
 * Check if password has sequential characters
 * @param {string} password - The password to check
 * @returns {boolean} True if it has sequential characters
 */
function hasSequentialChars(password) {
    const lowerPassword = password.toLowerCase();

    // Check for sequential letters (abc, bcd, etc.)
    for (let i = 0; i < lowerPassword.length - 2; i++) {
        const char1 = lowerPassword.charCodeAt(i);
        const char2 = lowerPassword.charCodeAt(i + 1);
        const char3 = lowerPassword.charCodeAt(i + 2);

        // Check ascending sequence
        if (char2 === char1 + 1 && char3 === char2 + 1) {
            return true;
        }

        // Check descending sequence
        if (char2 === char1 - 1 && char3 === char2 - 1) {
            return true;
        }
    }

    // Check for sequential numbers (123, 234, etc.)
    const numberSequences = ['0123', '1234', '2345', '3456', '4567', '5678', '6789', '7890'];
    return numberSequences.some(seq => lowerPassword.includes(seq));
}

/**
 * Check if password has repeating characters
 * @param {string} password - The password to check
 * @returns {boolean} True if it has repeating characters
 */
function hasRepeatingChars(password) {
    // Check for 3 or more repeating characters
    const repeatPattern = /(.)\1\1+/;
    return repeatPattern.test(password);
}

/**
 * Check if a specific requirement is met
 * @param {string} password - The password to check
 * @param {string} requirement - The requirement type
 * @returns {boolean} True if the requirement is met
 */
function checkRequirement(password, requirement) {
    switch (requirement) {
        case 'length':
            return password.length >= 8;
        case 'uppercase':
            return /[A-Z]/.test(password);
        case 'lowercase':
            return /[a-z]/.test(password);
        case 'number':
            return /[0-9]/.test(password);
        case 'special':
            return /[^A-Za-z0-9]/.test(password);
        default:
            return false;
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    initPasswordStrength();
});

// Export functions for potential use by other scripts
window.PasswordStrength = {
    init: initPasswordStrength,
    calculate: calculatePasswordStrength,
    checkRequirement: checkRequirement
};
