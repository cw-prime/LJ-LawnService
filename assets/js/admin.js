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
    initAdminFlashMessages();
    initAddAppointmentForm();
    initAvailabilityForm();

    const bulkClientSelect = document.querySelector('#bulk-client');
    if (bulkClientSelect) {
        bulkClientSelect.addEventListener('change', updatePropertyOptionsForBulk);
        updatePropertyOptionsForBulk();
    }
}

/**
 * Sidebar Toggle (Mobile)
 *
 * Handles opening and closing the sidebar on mobile devices.
 */
function initAdminSidebar() {
    const sidebar = document.querySelector('.admin-sidebar');

    if (!sidebar) return;

    // Ensure hamburger toggle works even if no inline handler exists.
    const toggleButtons = document.querySelectorAll('.mobile-menu-toggle');
    toggleButtons.forEach((btn) => {
        // If this button already has an inline `onclick="toggleSidebar()"`, don't double-toggle.
        if (btn.getAttribute('onclick')) return;
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            if (typeof window.toggleSidebar === 'function') {
                window.toggleSidebar();
            }
        });
    });

    const overlay = document.getElementById('sidebar-overlay');
    if (overlay) {
        overlay.addEventListener('click', () => window.closeSidebar && window.closeSidebar());
    }

    // Close sidebar when clicking outside it (mobile)
    document.addEventListener('click', (e) => {
        if (!sidebar.classList.contains('open')) return;
        const isToggleClick = e.target && e.target.closest && e.target.closest('.mobile-menu-toggle');
        if (isToggleClick) return;
        if (!sidebar.contains(e.target)) {
            window.closeSidebar && window.closeSidebar();
        }
    });

    // Close sidebar on escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && sidebar.classList.contains('open')) {
            window.closeSidebar && window.closeSidebar();
        }
    });

    // Close sidebar on navigation link click (mobile)
    const navLinks = document.querySelectorAll('.nav-item');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 1024) {
                window.closeSidebar && window.closeSidebar();
            }
        });
    });
}

// Sidebar open/close are defined inline in `includes/partials/admin-sidebar.php`.
// Guarded here for safety on any page that loads this script without the partial.
if (typeof window.openSidebar !== 'function') {
    window.openSidebar = function () {
        const sidebar = document.querySelector('.admin-sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        if (sidebar) {
            sidebar.classList.add('open');
            sidebar.style.zIndex = '1000';
        }
        if (overlay) {
            overlay.classList.add('active');
            overlay.setAttribute('aria-hidden', 'false');
        }
        document.body.style.overflow = 'hidden';
    };
}

if (typeof window.closeSidebar !== 'function') {
    window.closeSidebar = function () {
        const sidebar = document.querySelector('.admin-sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        if (sidebar) {
            sidebar.classList.remove('open');
        }
        if (overlay) {
            overlay.classList.remove('active');
            overlay.setAttribute('aria-hidden', 'true');
        }
        document.body.style.overflow = '';
    };
}

if (typeof window.toggleSidebar !== 'function') {
    window.toggleSidebar = function () {
        const sidebar = document.querySelector('.admin-sidebar');
        if (sidebar && sidebar.classList.contains('open')) {
            window.closeSidebar();
        } else {
            window.openSidebar();
        }
    };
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

    if (window.bootstrap && bootstrap.Modal) {
        const instance = bootstrap.Modal.getOrCreateInstance(modal);
        instance.show();
    } else {
        modal.classList.add('is-open');
        modal.style.display = '';
        document.body.classList.add('modal-open');
    }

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

    if (window.bootstrap && bootstrap.Modal) {
        const instance = bootstrap.Modal.getInstance(modal) || bootstrap.Modal.getOrCreateInstance(modal);
        instance.hide();
    } else {
        modal.classList.remove('is-open');
        modal.style.display = 'none';
        document.body.classList.remove('modal-open');
    }
}

const appointmentStatusTransitions = {
    pending: ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'],
    confirmed: ['confirmed', 'in_progress', 'completed', 'cancelled'],
    in_progress: ['in_progress', 'completed', 'cancelled'],
    completed: ['completed'],
    cancelled: ['cancelled']
};

const appointmentStore = (() => {
    const dataset = Array.isArray(window.AdminAppointments) ? window.AdminAppointments : [];
    const map = {};
    dataset.forEach(item => {
        if (item && typeof item.id !== 'undefined') {
            map[item.id] = item;
        }
    });

    return {
        get(id) {
            return map[id] || null;
        },
        update(id, updates) {
            if (map[id]) {
                map[id] = { ...map[id], ...updates };
            }
        }
    };
})();

function getAllowedStatuses(currentStatus) {
    const options = appointmentStatusTransitions[currentStatus] || [currentStatus];
    return Array.from(new Set(options));
}

function getStatusBadgeClass(status) {
    const map = {
        pending: 'status-pending',
        confirmed: 'status-confirmed',
        in_progress: 'status-in-progress',
        completed: 'status-completed',
        cancelled: 'status-cancelled'
    };
    return map[status] || 'status-unknown';
}

function formatDateDisplay(dateStr) {
    if (!dateStr) return '—';
    const date = new Date(dateStr + 'T00:00:00');
    if (Number.isNaN(date.getTime())) return dateStr;
    return date.toLocaleDateString(undefined, { year: 'numeric', month: 'long', day: 'numeric' });
}

function formatTimeDisplay(timeStr) {
    if (!timeStr) return '—';
    const date = new Date(`1970-01-01T${timeStr}`);
    if (Number.isNaN(date.getTime())) return timeStr;
    return date.toLocaleTimeString(undefined, { hour: 'numeric', minute: '2-digit' });
}

function escapeHtml(value) {
    if (value === null || value === undefined) return '';
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function buildAddress(appointment) {
    const parts = [appointment.address, appointment.city, appointment.state].filter(Boolean);
    return parts.join(', ');
}

/**
 * Appointment Detail Modal
 *
 * Opens and populates the appointment detail modal.
 */
function openAppointmentModal(appointmentId) {
    const modal = document.getElementById('appointmentModal');
    if (!modal) return;

    const appointment = appointmentStore.get(Number(appointmentId));
    if (!appointment) {
        showFlashMessage('Unable to load appointment details right now.', 'error');
        return;
    }

    const modalBody = modal.querySelector('#appointmentModalBody');
    let saveButton = null;

    if (modalBody) {
        const allowedStatuses = getAllowedStatuses(appointment.status);
        const statusOptions = allowedStatuses
            .map(status => `<option value="${status}" ${status === appointment.status ? 'selected' : ''}>${formatStatusText(status)}</option>`)
            .join('');

        const costValue = appointment.actual_cost !== null && appointment.actual_cost !== undefined
            ? Number(appointment.actual_cost).toFixed(2)
            : (appointment.estimated_cost ? Number(appointment.estimated_cost).toFixed(2) : '');

        const showDelete = appointment.status === 'cancelled';

        modalBody.innerHTML = `
            <div class="appointment-modal-content" data-appointment-id="${appointment.id}">
                <div class="appointment-modal-header">
                    <div>
                        <h4>Appointment #${appointment.id}</h4>
                        <p class="status-helper">Scheduled for ${formatDateDisplay(appointment.appointment_date)} at ${formatTimeDisplay(appointment.appointment_time)}</p>
                    </div>
                    <span class="status-badge ${getStatusBadgeClass(appointment.status)}">
                        ${formatStatusText(appointment.status)}
                    </span>
                </div>

                <div class="appointment-meta">
                    <div>
                        <span class="meta-label">Client</span>
                        <span class="meta-value">${escapeHtml(appointment.client_name)}</span>
                        ${appointment.phone ? `<a href="tel:${escapeHtml(appointment.phone)}" class="contact-link">${escapeHtml(appointment.phone)}</a>` : ''}
                        ${appointment.email ? `<a href="mailto:${escapeHtml(appointment.email)}" class="contact-link">${escapeHtml(appointment.email)}</a>` : ''}
                    </div>
                    <div>
                        <span class="meta-label">Service</span>
                        <span class="meta-value">${escapeHtml(appointment.service_name)}</span>
                    </div>
                    <div>
                        <span class="meta-label">Address</span>
                        <span class="meta-value">${escapeHtml(buildAddress(appointment))}</span>
                    </div>
                </div>

                <form class="appointment-update-form" id="appointmentUpdateForm">
                    <div class="appointment-update-grid">
                        <div class="form-group">
                            <label for="appointment-status">Update Status</label>
                            <select id="appointment-status" name="status">
                                ${statusOptions}
                            </select>
                            <p class="status-helper">Allowed: ${allowedStatuses.map(formatStatusText).join(', ')}</p>
                        </div>
                        <div class="form-group">
                            <label for="appointment-cost">Actual Cost</label>
                            <input type="number" step="0.01" min="0" id="appointment-cost" name="actual_cost" placeholder="Enter actual cost" value="${costValue}">
                            <p class="status-helper">Leave blank to keep the current amount.</p>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="admin-notes">Admin Notes</label>
                        <textarea id="admin-notes" name="admin_notes" placeholder="Add internal notes..."></textarea>
                    </div>
                </form>
            </div>
        `;

        const notesField = modalBody.querySelector('#admin-notes');
        if (notesField) {
            notesField.value = appointment.admin_notes || '';
        }

        const footer = document.getElementById('appointmentModalFooter');
        if (footer) {
            footer.innerHTML = `
                ${showDelete ? `<form method="POST" action="" onsubmit="return confirm('Delete this cancelled appointment?');" class="d-inline">
                    <input type="hidden" name="action" value="delete_appointment">
                    <input type="hidden" name="appointment_id" value="${appointment.id}">
                    <input type="hidden" name="csrf_token" value="${document.getElementById('global-csrf-token')?.value || ''}">
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>` : ''}
                <button type="button" class="btn btn-secondary" onclick="closeAppointmentModal()">Close</button>
                <button type="button" class="btn btn-primary" id="appointmentModalSave">Save Changes</button>
            `;
        }

        saveButton = document.getElementById('appointmentModalSave');
    }

    if (saveButton) {
        saveButton.disabled = false;
        saveButton.textContent = 'Save Changes';
        saveButton.classList.remove('loading');
        saveButton.onclick = () => {
            const statusField = modal.querySelector('#appointment-status');
            const costField = modal.querySelector('#appointment-cost');
            const notesField = modal.querySelector('#admin-notes');

            const newStatus = statusField ? statusField.value : appointment.status;
            const costValue = costField && costField.value !== '' ? parseFloat(costField.value) : null;
            const notesValue = notesField ? notesField.value.trim() : '';

            saveButton.disabled = true;
            saveButton.classList.add('loading');
            saveButton.textContent = 'Saving...';

            updateAppointmentStatus(appointment.id, newStatus, costValue, notesValue, saveButton);
        };
    }

    openModal('appointmentModal');
}

function closeAppointmentModal() {
    closeModal('appointmentModal');
}

function openAddAppointmentModal() {
    openModal('addAppointmentModal');
    updatePropertyOptionsForClient();
}

function closeAddAppointmentModal() {
    closeModal('addAppointmentModal');
}

function openBulkScheduleModal() {
    updatePropertyOptionsForBulk();
    openModal('bulkScheduleModal');
}

function closeBulkScheduleModal() {
    closeModal('bulkScheduleModal');
}

function updatePropertyOptionsForBulk() {
    const modal = document.getElementById('bulkScheduleModal');
    if (!modal) return;
    const clientSelect = modal.querySelector('#bulk-client');
    const propertySelect = modal.querySelector('#bulk-property');
    const propertyHelper = modal.querySelector('#bulk-property-helper');

    if (!clientSelect || !propertySelect) return;

    const clientId = clientSelect.value;
    const options = Array.from(propertySelect.querySelectorAll('option[data-client]'));
    let firstVisible = null;
    let visibleCount = 0;

    options.forEach(option => {
        const matches = !clientId || option.dataset.client === clientId;
        option.hidden = !matches;
        if (matches) {
            visibleCount += 1;
            if (!firstVisible) {
                firstVisible = option;
            }
        }
    });

    if (clientId && visibleCount === 0) {
        propertySelect.value = '';
        if (propertyHelper) {
            propertyHelper.textContent = 'No saved properties for this client. Add a property from the client profile first.';
        }
    } else {
        if (propertyHelper) {
            propertyHelper.textContent = 'Choose a property associated with the selected client.';
        }
        const currentOption = propertySelect.options[propertySelect.selectedIndex];
        if (!currentOption || currentOption.hidden) {
            propertySelect.value = firstVisible ? firstVisible.value : '';
        }
    }
}

function openSmsModal() {
    openModal('smsModal');
}

function closeSmsModal() {
    closeModal('smsModal');
}

/**
 * Status Update (AJAX)
 *
 * Updates appointment status via AJAX to avoid page reload.
 */
function updateAppointmentStatus(appointmentId, newStatus, actualCost = null, adminNotes = '', triggerButton = null) {
    const csrfToken = document.getElementById('global-csrf-token')?.value ||
                      document.querySelector('input[name="csrf_token"]')?.value;

    if (!csrfToken) {
        console.error('CSRF token not found');
        showFlashMessage('Security token not found. Please refresh the page.', 'error');
        return;
    }

    // Find and disable the update button
    const updateButton = triggerButton || document.querySelector(`#update-status-btn-${appointmentId}`) ||
                         document.querySelector('.btn-update-status');

    if (updateButton) {
        updateButton.disabled = true;
        updateButton.classList.add('loading');
        updateButton.innerHTML = triggerButton ? 'Saving...' : '<span class="loading-spinner"></span> Updating...';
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
            appointmentStore.update(appointmentId, {
                status: newStatus,
                status_label: formatStatusText(newStatus),
                actual_cost: actualCost,
                admin_notes: adminNotes
            });
            setTimeout(() => window.location.reload(), 600);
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
            updateButton.innerHTML = triggerButton ? 'Save Changes' : 'Update Status';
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
        statusBadge.className = `status-badge ${getStatusBadgeClass(newStatus)}`;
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

function toggleHoursRow(checkbox) {
    const row = checkbox.closest('tr');
    if (!row) return;
    const timeInputs = row.querySelectorAll('input[type="time"]');
    timeInputs.forEach(input => {
        input.disabled = checkbox.checked;
        if (checkbox.checked) {
            input.classList.add('input-disabled');
        } else {
            input.classList.remove('input-disabled');
        }
    });
}

function initAddAppointmentForm() {
    const modal = document.getElementById('addAppointmentModal');
    if (!modal) return;

    const clientSelect = modal.querySelector('#appointment-client');
    const propertySelect = modal.querySelector('#appointment-property');

    function syncProperties() {
        updatePropertyOptionsForClient();
    }

    function openIfRequested() {
        if (window.AdminAppointmentFormConfig && window.AdminAppointmentFormConfig.openOnLoad) {
            openAddAppointmentModal();
            if (window.history && window.history.replaceState) {
                try {
                    const url = new URL(window.location.href);
                    url.searchParams.delete('action');
                    window.history.replaceState({}, '', url.toString());
                } catch (error) {
                    console.warn('Unable to update URL parameters:', error);
                }
            }
        }
    }

    if (clientSelect) {
        clientSelect.addEventListener('change', syncProperties);
    }

    syncProperties();
    openIfRequested();
}

function updatePropertyOptionsForClient() {
    const modal = document.getElementById('addAppointmentModal');
    if (!modal) return;
    const clientSelect = modal.querySelector('#appointment-client');
    const propertySelect = modal.querySelector('#appointment-property');
    const propertyHelper = modal.querySelector('#appointment-property-helper');

    if (!clientSelect || !propertySelect) return;

    const clientId = clientSelect.value;
    const options = Array.from(propertySelect.querySelectorAll('option[data-client]'));
    let firstVisible = null;
    let visibleCount = 0;

    options.forEach(option => {
        const matches = !clientId || option.dataset.client === clientId;
        option.hidden = !matches;
        if (matches) {
            visibleCount += 1;
            if (!firstVisible) {
                firstVisible = option;
            }
        }
    });

    if (clientId && visibleCount === 0) {
        propertySelect.value = '';
        if (propertyHelper) {
            propertyHelper.textContent = 'No saved properties for this client. Add a property from the client profile first.';
        }
    } else {
        if (propertyHelper) {
            propertyHelper.textContent = 'Choose a property associated with the selected client.';
        }
        const currentOption = propertySelect.options[propertySelect.selectedIndex];
        if (!currentOption || currentOption.hidden) {
            propertySelect.value = firstVisible ? firstVisible.value : '';
        }
    }
}

function initAvailabilityForm() {
    const checkboxes = document.querySelectorAll('.availability-form .checkbox-toggle input');
    checkboxes.forEach(checkbox => {
        toggleHoursRow(checkbox);
    });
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
    const serviceRows = servicesList.querySelectorAll('.service-card');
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
    const serviceRows = document.querySelectorAll('#services-list .service-card');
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
            const tabId = button.dataset.tab;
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
    const activeButton = document.querySelector(`.tab-btn[data-tab="${tabId}"]`);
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
    const serviceNameElement = document.getElementById('delete_service_name') || modal.querySelector('strong');
    if (serviceNameElement) {
        serviceNameElement.textContent = serviceName;
    }

    openModal('deleteServiceModal');
}

function closeDeleteServiceModal() {
    closeModal('deleteServiceModal');
}

// Client Management
function openAddClientModal() {
    openModal('addClientModal');
}

function closeAddClientModal() {
    closeModal('addClientModal');
}

function openEditClientModal() {
    openModal('editClientModal');
}

function closeEditClientModal() {
    closeModal('editClientModal');
}

function openDeleteClientModal(clientId, clientName) {
    const modal = document.getElementById('deleteClientModal');
    if (!modal) return;

    modal.querySelector('#delete_client_id').value = clientId;
    const nameTarget = modal.querySelector('#delete_client_name');
    if (nameTarget) {
        nameTarget.textContent = clientName;
    }

    openModal('deleteClientModal');
}

function closeDeleteClientModal() {
    closeModal('deleteClientModal');
}

function openAddPropertyModal() {
    openModal('addPropertyModal');
}

function closeAddPropertyModal() {
    closeModal('addPropertyModal');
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

/**
 * Flash message auto-dismiss for admin pages
 */
function initAdminFlashMessages() {
    const messages = document.querySelectorAll('.flash-message:not([data-flash-initialized])');

    messages.forEach((message) => {
        message.setAttribute('data-flash-initialized', 'true');

        const dismiss = () => {
            message.classList.add('dismissing');
            setTimeout(() => {
                if (message.parentNode) {
                    message.parentNode.removeChild(message);
                }
            }, 300);
        };

        const timerId = setTimeout(dismiss, 5000);

        const closeButton = message.querySelector('.flash-close');
        if (closeButton) {
            closeButton.addEventListener('click', () => {
                clearTimeout(timerId);
                dismiss();
            });
        }
    });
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
