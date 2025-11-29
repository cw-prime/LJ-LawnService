<!-- Appointment Detail Modal (Bootstrap) -->
<div class="modal fade admin-modal" id="appointmentModal" tabindex="-1" aria-labelledby="appointmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="appointmentModalLabel">Appointment Details</h5>
                <button type="button" class="btn-close" aria-label="Close" onclick="closeAppointmentModal()"></button>
            </div>
            <div class="modal-body" id="appointmentModalBody">
                <!-- Content will be loaded via JavaScript -->
            </div>
            <div class="modal-footer" id="appointmentModalFooter">
                <button type="button" class="btn btn-secondary" onclick="closeAppointmentModal()">Close</button>
                <button type="button" class="btn btn-primary" id="appointmentModalSave">Save Changes</button>
            </div>
        </div>
    </div>
</div>
