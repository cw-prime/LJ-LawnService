<?php
/**
 * Flash Messages Partial
 *
 * Purpose: Display one-time success/error/warning messages from session
 * Features: Auto-dismiss, multiple message support, accessibility
 * Dependencies: includes/session.php for get_flash_messages()
 *
 * @author Lawrence Jackson Lawn Service - Phase 5: Authentication System
 * @version 1.0
 */

// Security check
if (!defined('LJ_LAWN_SERVICE')) {
    exit('Direct access to this file is not allowed.');
}

// Get flash messages from session
$messages = get_flash_messages();

// Only output if there are messages
if (!empty($messages)):
?>
<!-- Flash Messages Container -->
<div class="flash-messages-container" role="status" aria-live="polite">
    <?php foreach ($messages as $message): ?>
        <div class="flash-message flash-<?php echo sanitize_string($message['type']); ?>" role="alert">
            <div class="flash-icon">
                <?php
                // Display appropriate icon based on message type
                switch ($message['type']) {
                    case 'success':
                        echo '✓';
                        break;
                    case 'error':
                        echo '✕';
                        break;
                    case 'warning':
                        echo '!';
                        break;
                    case 'info':
                    default:
                        echo 'i';
                        break;
                }
                ?>
            </div>
            <div class="flash-text">
                <?php echo sanitize_string($message['message']); ?>
            </div>
            <button class="flash-close" aria-label="Close message" type="button">
                ×
            </button>
        </div>
<?php endforeach; ?>
</div>

<script>
// Auto-dismiss flash messages after a few seconds
document.addEventListener('DOMContentLoaded', () => {
    const messages = document.querySelectorAll('.flash-message');

    messages.forEach((msg) => {
        // Close on click
        const closeBtn = msg.querySelector('.flash-close');
        const dismiss = () => msg.classList.add('dismissing');

        if (closeBtn) {
            closeBtn.addEventListener('click', dismiss);
        }

        // Auto fade after 4 seconds
        setTimeout(dismiss, 4000);

        // Remove from DOM after animation
        msg.addEventListener('animationend', () => {
            if (msg.classList.contains('dismissing')) {
                msg.remove();
            }
        });
    });
});
</script>

<style>
/* Flash Messages Styles */
.flash-messages-container {
    position: fixed;
    top: 80px;
    right: 20px;
    z-index: 1000;
    max-width: 400px;
    pointer-events: none;
}

.flash-message {
    padding: var(--space-md);
    border-radius: var(--border-radius-md);
    box-shadow: var(--shadow-medium);
    margin-bottom: var(--space-sm);
    display: flex;
    align-items: flex-start;
    gap: var(--space-sm);
    pointer-events: auto;
    animation: slideInRight 300ms ease-out;
    transition: opacity 300ms ease-out, transform 300ms ease-out;
}

.flash-message.dismissing {
    animation: fadeOut 300ms ease-out forwards;
}

.flash-success {
    background-color: #d4edda;
    color: #155724;
    border-left: 4px solid var(--color-success);
}

.flash-error {
    background-color: #f8d7da;
    color: #721c24;
    border-left: 4px solid var(--color-error);
}

.flash-warning {
    background-color: #fff3cd;
    color: #856404;
    border-left: 4px solid var(--color-warning);
}

.flash-info {
    background-color: #d1ecf1;
    color: #0c5460;
    border-left: 4px solid var(--color-info);
}

.flash-icon {
    font-size: 20px;
    font-weight: bold;
    flex-shrink: 0;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.3);
}

.flash-success .flash-icon {
    color: var(--color-success);
}

.flash-error .flash-icon {
    color: var(--color-error);
}

.flash-warning .flash-icon {
    color: var(--color-warning);
}

.flash-info .flash-icon {
    color: var(--color-info);
}

.flash-text {
    flex: 1;
    line-height: 1.4;
}

.flash-close {
    background: none;
    border: none;
    font-size: 20px;
    cursor: pointer;
    padding: var(--space-xs);
    color: inherit;
    opacity: 0.7;
    border-radius: var(--border-radius-sm);
    transition: opacity 0.2s ease, background-color 0.2s ease;
    line-height: 1;
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.flash-close:hover {
    opacity: 1;
    background-color: rgba(0, 0, 0, 0.1);
}

.flash-close:focus {
    outline: 2px solid currentColor;
    outline-offset: 2px;
    opacity: 1;
}

/* Animations */
@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes fadeOut {
    from {
        opacity: 1;
        transform: translateX(0);
    }
    to {
        opacity: 0;
        transform: translateX(100%);
    }
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .flash-messages-container {
        top: 70px;
        left: 50%;
        transform: translateX(-50%);
        right: auto;
        max-width: 90%;
    }

    .flash-message {
        padding: var(--space-sm);
        font-size: var(--text-small);
    }

    .flash-icon {
        font-size: 18px;
        width: 22px;
        height: 22px;
    }

    .flash-close {
        font-size: 18px;
        width: 24px;
        height: 24px;
    }
}

/* High Contrast Mode Support */
@media (prefers-contrast: high) {
    .flash-message {
        border: 2px solid;
    }

    .flash-success {
        border-color: var(--color-success);
    }

    .flash-error {
        border-color: var(--color-error);
    }

    .flash-warning {
        border-color: var(--color-warning);
    }

    .flash-info {
        border-color: var(--color-info);
    }
}

/* Reduced Motion Support */
@media (prefers-reduced-motion: reduce) {
    .flash-message {
        animation: none;
        transition: none;
    }

    .flash-message.dismissing {
        animation: none;
        transition: opacity 200ms ease-out;
    }

    .flash-close {
        transition: none;
    }
}
</style>

<?php endif; ?>
