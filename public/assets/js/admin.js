/**
 * Admin Panel JavaScript
 *
 * JavaScript functionality for the admin panel including sidebar toggle,
 * appointment modals, status updates, and service reordering.
 */

/**
 * Initialize Admin Panel
 *
 * Main initialization function that sets up all admin functionality.
 * Should be called on DOMContentLoaded.
 */
function initAdminPanel() {
    initAdminSidebar();
    initModals();
    initTabs();
    initServiceReordering();
    initUserMenu();
    initFormValidation();
}

/**
 * Sidebar Toggle (Mobile)
 *
 * Handles opening and closing the sidebar on mobile devices.
 */
function initAdminSidebar() {
    const sidebar = document.querySelector('.admin-sidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    const toggleButtons = document.querySelectorAll('.mobile-menu-toggle');

    if (!sidebar || !overlay) return;

    // Toggle sidebar
    toggleButtons.forEach(button => {
        button.addEventListener('click', toggleSidebar);
    });

    // Close sidebar on overlay click
    overlay.addEventListener('click', closeSidebar);

    // Close sidebar on escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && sidebar.classList.contains('active')) {
            closeSidebar();
        }
    });

    // Close sidebar on navigation link click (mobile)
    const navLinks = document.querySelectorAll('.nav-item');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 768) {
                closeSidebar();
            }
        });
    });
}

function toggleSidebar() {
    const sidebar = document.querySelector('.admin-sidebar');
    const overlay = document.querySelector('.sidebar-overlay');

    if (!sidebar || !overlay) return;

    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');

    // Prevent body scroll when sidebar is open
    if (sidebar.classList.contains('active')) {
        document.body.style.overflow = 'hidden';
    } else {
        document.body.style.overflow = '';
    }
}

function closeSidebar() {
    const sidebar = document.querySelector('.admin-sidebar');
    const overlay = document.querySelector('.sidebar-overlay');

    if (!sidebar || !overlay) return;

    sidebar.classList.remove('active');
    overlay.classList.remove('active');
    document.body.style.overflow = '';
}

/**
 * Modals
 *
 * Handles opening and closing modal dialogs.
 */
function initModals() {
    // Close buttons
    const closeButtons = document.querySelectorAll('.btn-close');
    closeButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            const modal = e.target.closest('.admin-modal');
            if (modal) {
                closeModal(modal);
            }
        });
    });

    // Close on overlay click
    const modals = document.querySelectorAll('.admin-modal');
    modals.forEach(modal => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal(modal);
            }
        });
    });

    // Close on escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const openModal = document.querySelector('.admin-modal[style*="display: block"]');
            if (openModal) {
                closeModal(openModal);
            }
        }
    });
}

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (!modal) return;

    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';

    // Focus first input in modal
    const firstInput = modal.querySelector('input, select, textarea');
    if (firstInput) {
        setTimeout(() => firstInput.focus(), 100);
    }
}

function closeModal(modal) {
    if (typeof modal === 'string') {
        modal = document.getElementById(modal);
    }

    if (!modal) return;

    modal.style.display = 'none';
    document.body.style.overflow = '';
}

/**
 * Appointment Detail Modal
 *
 * Opens and populates the appointment detail modal.
 */
function openAppointmentModal(appointmentId) {
    // For Phase 8, we'll use a simple implementation
    // In a future phase, this would fetch appointment data via AJAX
    const modal = document.getElementById('appointmentModal');
    if (!modal) return;

    const modalBody = modal.querySelector('#appointmentModalBody');
    if (modalBody) {
        modalBody.innerHTML = `
            <div class="loading">
                <p>Loading appointment details...</p>
            </div>
        `;

        // In a real implementation, fetch appointment data here
        // For now, show a placeholder
        setTimeout(() => {
            modalBody.innerHTML = `
                <div class="appointment-details">
                    <h4>Appointment #${appointmentId}</h4>
                    <p><strong>Client:</strong> John Doe</p>
                    <p><strong>Service:</strong> Lawn Mowing</p>
                    <p><strong>Date:</strong> June 15, 2023</p>
                    <p><strong>Time:</strong> 10:00 AM</p>
                    <p><strong>Address:</strong> 123 Main St, St. Louis, MO</p>
                    <p><strong>Status:</strong> <span class="status-badge status-confirmed">Confirmed</span></p>

                    <div class="form-group">
                        <label for="appointment-status">Update Status:</label>
                        <select id="appointment-status">
                            <option value="pending">Pending</option>
                            <option value="confirmed" selected>Confirmed</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="admin-notes">Admin Notes:</label>
                        <textarea id="admin-notes" rows="3" placeholder="Add internal notes..."></textarea>
                    </div>
                </div>
            `;
        }, 500);
    }

    openModal('appointmentModal');
}

function closeAppointmentModal() {
    closeModal('appointmentModal');
}

/**
 * Status Update (AJAX)
 *
 * Updates appointment status via AJAX to avoid page reload.
 */
function updateAppointmentStatus(appointmentId, newStatus, actualCost = null, adminNotes = '') {
    const csrfToken = document.getElementById('global-csrf-token')?.value ||
                      document.querySelector('input[name="csrf_token"]')?.value;

    if (!csrfToken) {
        console.error('CSRF token not found');
        showFlashMessage('Security token not found. Please refresh the page.', 'error');
        return;
    }

    // Find and disable the update button
    const updateButton = document.querySelector(`#update-status-btn-${appointmentId}`) ||
                         document.querySelector('.btn-update-status');

    if (updateButton) {
        updateButton.disabled = true;
        updateButton.classList.add('loading');
        updateButton.innerHTML = '<span class="loading-spinner"></span> Updating...';
    }

    const formData = new FormData();
    formData.append('action', 'update_status');
    formData.append('appointment_id', appointmentId);
    formData.append('new_status', newStatus);
    formData.append('csrf_token', csrfToken);

    if (actualCost !== null) {
        formData.append('actual_cost', actualCost);
    }

    if (adminNotes) {
        formData.append('admin_notes', adminNotes);
    }

    // Add timeout for the request
    const controller = new AbortController();
    const timeoutId = setTimeout(() => controller.abort(), 10000); // 10 second timeout

    fetch('/admin/api/update-appointment-status.php', {
        method: 'POST',
        body: formData,
        signal: controller.signal
    })
    .then(response => {
        clearTimeout(timeoutId);

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Show success message
            showFlashMessage(data.message || 'Status updated successfully', 'success');

            // Update UI without page refresh if possible
            updateAppointmentUI(appointmentId, newStatus, actualCost, adminNotes);
        } else {
            // Show error message
            showFlashMessage(data.error || 'Failed to update status', 'error');
        }
    })
    .catch(error => {
        clearTimeout(timeoutId);

        if (error.name === 'AbortError') {
            showFlashMessage('Request timed out. Please try again.', 'error');
        } else {
            console.error('Error updating appointment status:', error);
            showFlashMessage('An error occurred while updating the appointment. Please try again.', 'error');
        }
    })
    .finally(() => {
        // Restore button state
        if (updateButton) {
            updateButton.disabled = false;
            updateButton.classList.remove('loading');
            updateButton.innerHTML = 'Update Status';
        }
    });
}

/**
 * Update appointment UI without page refresh
 */
function updateAppointmentUI(appointmentId, newStatus, actualCost, adminNotes) {
    // Update status badge
    const statusBadge = document.querySelector(`#status-${appointmentId}`);
    if (statusBadge) {
        statusBadge.className = `status-badge status-${newStatus}`;
        statusBadge.textContent = formatStatusText(newStatus);
    }

    // Update actual cost if provided
    if (actualCost !== null) {
        const costElement = document.querySelector(`#cost-${appointmentId}`);
        if (costElement) {
            costElement.textContent = `$${parseFloat(actualCost).toFixed(2)}`;
        }
    }

    // Update admin notes if provided
    if (adminNotes) {
        const notesElement = document.querySelector(`#notes-${appointmentId}`);
        if (notesElement) {
            notesElement.textContent = adminNotes;
        }
    }

    // Close modal if open
    const modal = document.getElementById('appointmentModal');
    if (modal && modal.style.display === 'flex') {
        closeModal(modal);
    }
}

/**
 * Format status text for display
 */
function formatStatusText(status) {
    const statusMap = {
        'pending': 'Pending',
        'confirmed': 'Confirmed',
        'in_progress': 'In Progress',
        'completed': 'Completed',
        'cancelled': 'Cancelled'
    };
    return statusMap[status] || status;
}

/**
 * Service Reordering (Drag and Drop)
 *
 * Allows dragging service rows to reorder them.
 */
function initServiceReordering() {
    const servicesList = document.getElementById('services-list');
    if (!servicesList) return;

    let draggedElement = null;

    // Add drag handlers to service rows
    const serviceRows = servicesList.querySelectorAll('.table-row');
    serviceRows.forEach(row => {
        const dragHandle = row.querySelector('.drag-handle');
        if (dragHandle) {
            dragHandle.addEventListener('mousedown', (e) => {
                draggedElement = row;
                row.draggable = true;
            });

            dragHandle.addEventListener('mouseup', () => {
                row.draggable = false;
            });
        }

        row.addEventListener('dragstart', (e) => {
            if (draggedElement === row) {
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/html', row.innerHTML);
                row.classList.add('dragging');
            }
        });

        row.addEventListener('dragend', () => {
            row.classList.remove('dragging');
            draggedElement = null;
        });

        row.addEventListener('dragover', (e) => {
            e.preventDefault();
            if (draggedElement && draggedElement !== row) {
                const rect = row.getBoundingClientRect();
                const midpoint = rect.top + rect.height / 2;

                if (e.clientY < midpoint) {
                    row.parentNode.insertBefore(draggedElement, row);
                } else {
                    row.parentNode.insertBefore(draggedElement, row.nextSibling);
                }
            }
        });

        row.addEventListener('drop', (e) => {
            e.preventDefault();
            saveServiceOrder();
        });
    });
}

function saveServiceOrder() {
    const serviceRows = document.querySelectorAll('#services-list .table-row');
    const serviceOrder = Array.from(serviceRows).map(row => row.dataset.serviceId);

    const csrfToken = document.getElementById('global-csrf-token')?.value ||
                      document.querySelector('input[name="csrf_token"]')?.value;

    if (!csrfToken) {
        console.error('CSRF token not found');
        showFlashMessage('Security token not found. Please refresh the page.', 'error');
        return;
    }

    // Show loading indicator
    const saveIndicator = document.createElement('div');
    saveIndicator.className = 'save-indicator';
    saveIndicator.innerHTML = '<span class="loading-spinner"></span> Saving new order...';

    const servicesList = document.getElementById('services-list');
    if (servicesList) {
        servicesList.appendChild(saveIndicator);
    }

    const formData = new FormData();
    formData.append('action', 'reorder');
    formData.append('service_order', JSON.stringify(serviceOrder));
    formData.append('csrf_token', csrfToken);

    // Add timeout for the request
    const controller = new AbortController();
    const timeoutId = setTimeout(() => controller.abort(), 10000); // 10 second timeout

    fetch('/admin/services.php', {
        method: 'POST',
        body: formData,
        signal: controller.signal
    })
    .then(response => {
        clearTimeout(timeoutId);

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        return response.json();
    })
    .then(data => {
        if (data.success) {
            showFlashMessage('Service order updated successfully.', 'success');
        } else {
            showFlashMessage(data.error || 'Error updating service order.', 'error');
            // Optionally refresh to restore original order
            setTimeout(() => {
                window.location.reload();
            }, 2000);
        }
    })
    .catch(error => {
        clearTimeout(timeoutId);

        if (error.name === 'AbortError') {
            showFlashMessage('Request timed out. Please try again.', 'error');
        } else {
            console.error('Error saving service order:', error);
            showFlashMessage('An error occurred while updating service order. Please try again.', 'error');
        }

        // Refresh to restore original order
        setTimeout(() => {
            window.location.reload();
        }, 2000);
    })
    .finally(() => {
        // Remove loading indicator
        if (saveIndicator && saveIndicator.parentNode) {
            saveIndicator.parentNode.removeChild(saveIndicator);
        }
    });
}

/**
 * Tabs
 *
 * Handles tab navigation for pages with multiple tabs.
 */
function initTabs() {
    const tabButtons = document.querySelectorAll('.tab-btn');

    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            const tabId = button.getAttribute('onclick').match(/showTab\('([^']+)'\)/)?.[1];
            if (tabId) {
                showTab(tabId);
            }
        });
    });
}

function showTab(tabId) {
    // Hide all tabs
    const tabContents = document.querySelectorAll('.tab-content');
    tabContents.forEach(content => {
        content.classList.remove('active');
    });

    // Deactivate all tab buttons
    const tabButtons = document.querySelectorAll('.tab-btn');
    tabButtons.forEach(button => {
        button.classList.remove('active');
    });

    // Show selected tab
    const selectedTab = document.getElementById(tabId + '-tab');
    if (selectedTab) {
        selectedTab.classList.add('active');
    }

    // Activate corresponding button
    const activeButton = document.querySelector(`[onclick="showTab('${tabId}')"]`);
    if (activeButton) {
        activeButton.classList.add('active');
    }
}

/**
 * User Menu
 *
 * Handles the admin user dropdown menu.
 */
function initUserMenu() {
    const userMenuBtn = document.querySelector('.user-menu-btn');
    const userDropdown = document.getElementById('userDropdown');

    if (!userMenuBtn || !userDropdown) return;

    userMenuBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        userDropdown.classList.toggle('active');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
        if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) {
            userDropdown.classList.remove('active');
        }
    });
}

function toggleUserMenu() {
    const userDropdown = document.getElementById('userDropdown');
    if (userDropdown) {
        userDropdown.classList.toggle('active');
    }
}

/**
 * Form Validation
 *
 * Basic client-side form validation.
 */
function initFormValidation() {
    const forms = document.querySelectorAll('form');

    forms.forEach(form => {
        form.addEventListener('submit', (e) => {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('error');

                    // Remove error class on input
                    field.addEventListener('input', () => {
                        field.classList.remove('error');
                    }, { once: true });
                }
            });

            if (!isValid) {
                e.preventDefault();
                showFlashMessage('Please fill in all required fields.', 'error');
            }
        });
    });
}

/**
 * Flash Messages
 *
 * Shows flash messages to the user.
 */
function showFlashMessage(message, type = 'info') {
    // Create flash message element
    const flashMessage = document.createElement('div');
    flashMessage.className = `flash-message flash-${type}`;
    flashMessage.textContent = message;

    // Add styles
    flashMessage.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 5px;
        color: white;
        font-weight: 500;
        z-index: 3000;
        transform: translateX(100%);
        transition: transform 0.3s ease;
    `;

    // Set background color based on type
    switch (type) {
        case 'success':
            flashMessage.style.backgroundColor = '#10B981';
            break;
        case 'error':
            flashMessage.style.backgroundColor = '#EF4444';
            break;
        case 'warning':
            flashMessage.style.backgroundColor = '#F59E0B';
            break;
        default:
            flashMessage.style.backgroundColor = '#3B82F6';
    }

    // Add to page
    document.body.appendChild(flashMessage);

    // Animate in
    setTimeout(() => {
        flashMessage.style.transform = 'translateX(0)';
    }, 100);

    // Remove after 5 seconds
    setTimeout(() => {
        flashMessage.style.transform = 'translateX(100%)';
        setTimeout(() => {
            if (flashMessage.parentNode) {
                flashMessage.parentNode.removeChild(flashMessage);
            }
        }, 300);
    }, 5000);
}

/**
 * Modal Functions for Specific Pages
 *
 * These functions are called from the HTML onclick attributes.
 */

// Service Management
function openAddServiceModal() {
    openModal('addServiceModal');
}

function closeAddServiceModal() {
    closeModal('addServiceModal');
}

function openEditServiceModal(service) {
    const modal = document.getElementById('editServiceModal');
    if (!modal) return;

    // Populate form with service data
    document.getElementById('edit_service_id').value = service.id;
    document.getElementById('edit_name').value = service.name;
    document.getElementById('edit_description').value = service.description || '';
    document.getElementById('edit_base_price').value = service.base_price;
    document.getElementById('edit_duration_minutes').value = service.duration_minutes || '';
    document.getElementById('edit_display_order').value = service.display_order;
    document.getElementById('edit_active').checked = service.active === 1;

    openModal('editServiceModal');
}

function closeEditServiceModal() {
    closeModal('editServiceModal');
}

function openDeleteServiceModal(serviceId, serviceName) {
    const modal = document.getElementById('deleteServiceModal');
    if (!modal) return;

    document.getElementById('delete_service_id').value = serviceId;

    // Update modal content with service name
    const serviceNameElement = modal.querySelector('strong');
    if (serviceNameElement) {
        serviceNameElement.textContent = serviceName;
    }

    openModal('deleteServiceModal');
}

function closeDeleteServiceModal() {
    closeModal('deleteServiceModal');
}

// Client Management
function openEditClientModal() {
    openModal('editClientModal');
}

function closeEditClientModal() {
    closeModal('editClientModal');
}

// Admin User Management
function openAddAdminModal() {
    openModal('addAdminModal');
}

function closeAddAdminModal() {
    closeModal('addAdminModal');
}

function openUpdateAdminModal(admin) {
    const modal = document.getElementById('updateAdminModal');
    if (!modal) return;

    // Populate form with admin data
    document.getElementById('update_admin_id').value = admin.id;
    document.getElementById('update_admin_name').textContent = `${admin.first_name} ${admin.last_name} (${admin.email})`;
    document.getElementById('update_status').value = admin.status;

    openModal('updateAdminModal');
}

function closeUpdateAdminModal() {
    closeModal('updateAdminModal');
}

// Property Management (placeholder)
function openAddPropertyModal() {
    showFlashMessage('Property management coming soon!', 'info');
}

// Notes Management (placeholder)
function openAddNoteModal() {
    showFlashMessage('Notes feature coming soon!', 'info');
}

// Report Export (placeholder)
function exportReport() {
    showFlashMessage('PDF export coming soon!', 'info');
}

function exportCSV() {
    showFlashMessage('CSV export coming soon!', 'info');
}

/**
 * Initialize on DOMContentLoaded
 */
document.addEventListener('DOMContentLoaded', () => {
    // Only initialize admin functionality if we're on an admin page
    if (document.querySelector('.admin-layout')) {
        initAdminPanel();
    }
});
