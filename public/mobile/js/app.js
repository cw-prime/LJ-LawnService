/**
 * Main App Controller for LJ Lawn Service Mobile App
 * Handles all screens, navigation, and user interactions
 */

const App = {
    currentScreen: null,
    currentJob: null,
    currentInvoice: null,
    map: null,
    watchId: null,
    photoBuffer: [],
    jobTimer: null,

    /**
     * Initialize the app
     */
    async init() {
        console.log('Initializing app...');

        // Show loading screen
        this.showScreen('loading-screen');

        // Set up event listeners
        this.setupEventListeners();

        // Check authentication (and validate any stored token)
        if (API.token) {
            await Auth.checkAuth();
        }

        if (Auth.isAuthenticated()) {
            this.showScreen('dashboard-screen');
            await this.loadDashboard();
            // `loadDashboard()` may log the user out on 401; don't force dashboard after.
            if (!Auth.isAuthenticated()) {
                this.showScreen('login-screen');
            }
        } else {
            this.showScreen('login-screen');
        }

        // Hide loading screen
        setTimeout(() => {
            const loadingScreen = document.getElementById('loading-screen');
            loadingScreen.style.display = 'none';
        }, 500);
    },

    /**
     * Set up all event listeners
     */
    setupEventListeners() {
        // Login form
        document.getElementById('login-form').addEventListener('submit', (e) => {
            e.preventDefault();
            this.handleLogin();
        });

        // Bottom navigation
        document.querySelectorAll('.bottom-nav .nav-item').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const screen = e.currentTarget.dataset.screen;
                this.handleNavigation(screen);
            });
        });

        // Dashboard refresh
        document.getElementById('refresh-btn')?.addEventListener('click', () => {
            this.loadDashboard();
        });

        // Back buttons
        document.querySelectorAll('.btn-back').forEach(btn => {
            btn.addEventListener('click', () => {
                this.goBack();
            });
        });

        // Logout button
        document.getElementById('logout-btn')?.addEventListener('click', () => {
            this.handleLogout();
        });

        // Photo capture
        document.getElementById('take-photo-btn')?.addEventListener('click', () => {
            document.getElementById('photo-input').click();
        });

        document.getElementById('photo-input')?.addEventListener('change', (e) => {
            this.handlePhotoCapture(e);
        });

        // Photo modal
        document.getElementById('photo-modal-close')?.addEventListener('click', () => {
            this.closePhotoModal();
        });

        document.getElementById('photo-retake-btn')?.addEventListener('click', () => {
            this.closePhotoModal();
            document.getElementById('photo-input').click();
        });

        document.getElementById('photo-save-btn')?.addEventListener('click', () => {
            this.savePhoto();
        });

        // Job actions
        document.getElementById('complete-job-btn')?.addEventListener('click', () => {
            this.handleJobComplete();
        });

        document.getElementById('send-invoice-btn')?.addEventListener('click', () => {
            this.showSendInvoiceScreen();
        });

        document.getElementById('confirm-send-invoice-btn')?.addEventListener('click', () => {
            this.handleSendInvoice();
        });

        document.getElementById('back-to-dashboard-btn')?.addEventListener('click', () => {
            this.showScreen('dashboard-screen');
            this.loadDashboard();
        });

        // Arrival notification
        document.getElementById('notify-arrival-btn')?.addEventListener('click', () => {
            this.showArrivalNotificationScreen();
        });

        document.getElementById('confirm-notify-btn')?.addEventListener('click', () => {
            this.handleArrivalNotification();
        });

        // Client communication
        document.getElementById('call-client-btn')?.addEventListener('click', () => {
            if (this.currentJob) {
                Utils.callPhone(this.currentJob.client.phone);
            }
        });

        document.getElementById('sms-client-btn')?.addEventListener('click', () => {
            if (this.currentJob) {
                Utils.sendSMS(this.currentJob.client.phone);
            }
        });

        // Summary date picker
        document.getElementById('summary-date')?.addEventListener('change', (e) => {
            this.loadDailySummary(e.target.value);
        });

        // Invoices refresh
        document.getElementById('invoices-refresh-btn')?.addEventListener('click', () => {
            this.loadUnpaidInvoices();
        });
    },

    /**
     * Show a specific screen
     */
    showScreen(screenId) {
        // Hide all screens
        document.querySelectorAll('.screen').forEach(screen => {
            screen.classList.remove('active');
        });

        // Show target screen
        const targetScreen = document.getElementById(screenId);
        if (targetScreen) {
            targetScreen.classList.add('active');
            this.currentScreen = screenId;
        }

        this.updateBottomNavVisibility();

        // Update bottom nav active state
        document.querySelectorAll('.bottom-nav .nav-item').forEach(btn => {
            btn.classList.remove('active');
            if (btn.dataset.screen + '-screen' === screenId) {
                btn.classList.add('active');
            }
        });
    },

    updateBottomNavVisibility() {
        const bottomNav = document.querySelector('.bottom-nav');
        if (!bottomNav) return;

        const shouldShow =
            Auth.isAuthenticated() &&
            this.currentScreen !== 'login-screen' &&
            this.currentScreen !== 'loading-screen';

        bottomNav.style.display = shouldShow ? '' : 'none';
    },

    /**
     * Go back to previous screen
     */
    goBack() {
        // Simple back navigation - can be enhanced with history stack
        if (this.currentScreen === 'job-details-screen' ||
            this.currentScreen === 'job-nav-screen' ||
            this.currentScreen === 'arrival-notify-screen' ||
            this.currentScreen === 'checkin-screen' ||
            this.currentScreen === 'job-progress-screen') {
            this.showScreen('dashboard-screen');
        } else if (this.currentScreen === 'send-invoice-screen') {
            this.showScreen('job-complete-screen');
        } else {
            this.showScreen('dashboard-screen');
        }
    },

    /**
     * Handle bottom navigation
     */
    async handleNavigation(screen) {
        if (!Auth.isAuthenticated()) {
            this.showScreen('login-screen');
            Utils.showToast('Please sign in to continue', 'error');
            return;
        }

        switch (screen) {
            case 'dashboard':
                await this.loadDashboard();
                this.showScreen('dashboard-screen');
                break;
            case 'invoices':
                await this.loadUnpaidInvoices();
                this.showScreen('invoices-screen');
                break;
            case 'summary':
                await this.loadDailySummary();
                this.showScreen('summary-screen');
                break;
            case 'settings':
                await this.loadSettings();
                this.showScreen('settings-screen');
                break;
        }
    },

    // ========================================================================
    // Authentication
    // ========================================================================

    async handleLogin() {
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const rememberMe = document.getElementById('remember-me').checked;

        const errorDiv = document.getElementById('login-error');
        errorDiv.classList.remove('show');

        try {
            Utils.showLoading();

            const result = await Auth.login(email, password, rememberMe);

            if (result.success) {
                // Login successful
                this.showScreen('dashboard-screen');
                await this.loadDashboard();
                if (!Auth.isAuthenticated()) {
                    return;
                }
                Utils.showToast('Welcome back!', 'success');
            } else {
                // Login failed
                errorDiv.textContent = result.error || 'Invalid email or password';
                errorDiv.classList.add('show');
            }
        } catch (error) {
            errorDiv.textContent = 'Login failed. Please try again.';
            errorDiv.classList.add('show');
        } finally {
            Utils.hideLoading();
        }
    },

    handleLogout() {
        if (confirm('Are you sure you want to sign out?')) {
            Auth.logout();
            this.showScreen('login-screen');
            Utils.showToast('Signed out successfully', 'success');
        }
    },

    // ========================================================================
    // Dashboard
    // ========================================================================

    async loadDashboard() {
        try {
            if (!Auth.isAuthenticated()) return;
            const response = await API.getTodaysJobs();

            if (response.success) {
                this.renderJobsList(response.jobs, response.summary);
            }
        } catch (error) {
            if (error && error.isAuthError) return;
            Utils.showToast(error?.message || 'Failed to load jobs', 'error');
        }
    },

    renderJobsList(jobs, summary) {
        // Update summary stats
        document.getElementById('jobs-count').textContent = summary.total_jobs;
        document.getElementById('total-revenue').textContent = Utils.formatCurrency(summary.estimated_revenue);
        document.getElementById('completed-revenue').textContent = Utils.formatCurrency(summary.completed_revenue);

        // Render jobs list
        const jobsList = document.getElementById('jobs-list');
        jobsList.innerHTML = '';

        if (jobs.length === 0) {
            jobsList.innerHTML = `
                <div class="empty-state">
                    <div class="icon-large">📋</div>
                    <h3>No jobs scheduled for today</h3>
                    <p>Enjoy your day off!</p>
                </div>
            `;
            return;
        }

        jobs.forEach(job => {
            const jobCard = document.createElement('div');
            jobCard.className = 'job-card';
            jobCard.innerHTML = `
                <div class="job-card-header">
                    <div class="job-card-title">${job.client_name}</div>
                    <div class="job-card-status ${job.status}">${job.status.replace('_', ' ')}</div>
                </div>
                <div class="job-card-info">
                    <div class="job-card-info-item">
                        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-map-pin"></use></svg>
                        <span>${job.property_address}, ${job.property_city}</span>
                    </div>
                    <div class="job-card-info-item">
                        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-scissors"></use></svg>
                        <span>${job.service_name}</span>
                    </div>
                    <div class="job-card-info-item">
                        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-clock"></use></svg>
                        <span>${Utils.formatTime(job.scheduled_time)}</span>
                    </div>
                </div>
                <div class="job-card-footer">
                    <div class="job-card-amount">${Utils.formatCurrency(job.service_price)}</div>
                    <div class="job-card-actions">
                        <button class="btn btn-primary btn-small" onclick="App.viewJobDetails(${job.id})">
                            View
                        </button>
                    </div>
                </div>
            `;
            jobsList.appendChild(jobCard);
        });
    },

    // ========================================================================
    // Job Details
    // ========================================================================

    async viewJobDetails(jobId) {
        try {
            Utils.showLoading();

            const response = await API.getJobDetails(jobId);

            if (response.success) {
                this.currentJob = response.job;
                this.renderJobDetails(response.job);
                this.showScreen('job-details-screen');
            }
        } catch (error) {
            if (error && error.isAuthError) return;
            Utils.showToast(error?.message || 'Failed to load job details', 'error');
        } finally {
            Utils.hideLoading();
        }
    },

    renderJobDetails(job) {
        const content = document.getElementById('job-details-content');
        content.innerHTML = `
            <div class="job-detail-card">
                <div class="detail-card-header">
                    <svg class="icon icon-lg icon-primary" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-user"></use></svg>
                    <h3>Client Information</h3>
                </div>
                <div class="detail-card-content">
                    <div class="detail-item">
                        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-user"></use></svg>
                        <span><strong>Name:</strong> ${job.client.name}</span>
                    </div>
                    <div class="detail-item">
                        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-phone"></use></svg>
                        <span><strong>Phone:</strong> ${Utils.formatPhone(job.client.phone)}</span>
                    </div>
                    <div class="detail-item">
                        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-mail"></use></svg>
                        <span><strong>Email:</strong> ${job.client.email}</span>
                    </div>
                </div>
            </div>

            <div class="job-detail-card">
                <div class="detail-card-header">
                    <svg class="icon icon-lg icon-primary" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-scissors"></use></svg>
                    <h3>Service Details</h3>
                </div>
                <div class="detail-card-content">
                    <div class="detail-item">
                        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-scissors"></use></svg>
                        <span><strong>Service:</strong> ${job.service.name}</span>
                    </div>
                    <div class="detail-item">
                        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-file-text"></use></svg>
                        <span><strong>Description:</strong> ${job.service.description || 'N/A'}</span>
                    </div>
                    <div class="detail-item">
                        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-dollar-sign"></use></svg>
                        <span><strong>Price:</strong> ${Utils.formatCurrency(job.service.price)}</span>
                    </div>
                    <div class="detail-item">
                        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-clock"></use></svg>
                        <span><strong>Estimated Duration:</strong> ${Utils.formatDuration(job.service.duration_minutes)}</span>
                    </div>
                </div>
            </div>

            <div class="job-detail-card">
                <div class="detail-card-header">
                    <svg class="icon icon-lg icon-primary" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-map-pin"></use></svg>
                    <h3>Property</h3>
                </div>
                <div class="detail-card-content">
                    <div class="detail-item">
                        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-map-pin"></use></svg>
                        <span><strong>Address:</strong> ${job.property.address}</span>
                    </div>
                    <div class="detail-item">
                        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-map-pin"></use></svg>
                        <span><strong>City:</strong> ${job.property.city}, ${job.property.state} ${job.property.zip}</span>
                    </div>
                    ${job.appointment.special_instructions ? `
                    <div class="detail-item">
                        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-file-text"></use></svg>
                        <span><strong>Special Instructions:</strong> ${job.appointment.special_instructions}</span>
                    </div>
                    ` : ''}
                </div>
            </div>

            <div class="job-detail-card">
                <div class="detail-card-header">
                    <svg class="icon icon-lg icon-primary" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-calendar"></use></svg>
                    <h3>Appointment</h3>
                </div>
                <div class="detail-card-content">
                    <div class="detail-item">
                        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-calendar"></use></svg>
                        <span><strong>Date:</strong> ${Utils.formatDate(job.appointment.scheduled_date)}</span>
                    </div>
                    <div class="detail-item">
                        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-clock"></use></svg>
                        <span><strong>Time:</strong> ${Utils.formatTime(job.appointment.scheduled_time)}</span>
                    </div>
                    <div class="detail-item">
                        <svg class="icon" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-check-circle"></use></svg>
                        <span><strong>Status:</strong> <span class="job-card-status ${job.appointment.status}">${job.appointment.status.replace('_', ' ')}</span></span>
                    </div>
                </div>
            </div>

            <div class="actions">
                ${!job.appointment.check_in_time ? `
                    <button class="btn btn-primary btn-block" onclick="App.startNavigation(${job.id})">
                        <svg class="icon" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-navigation"></use></svg>
                        <span>Navigate to Job</span>
                    </button>
                ` : job.appointment.status !== 'completed' ? `
                    <button class="btn btn-primary btn-block" onclick="App.continueJob(${job.id})">
                        <svg class="icon" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-play"></use></svg>
                        <span>Continue Job</span>
                    </button>
                ` : `
                    <div class="success-message">
                        <svg class="icon" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-check-circle"></use></svg>
                        <span>Job Completed</span>
                    </div>
                `}
            </div>
        `;
    },

    // ========================================================================
    // Job Navigation
    // ========================================================================

    async startNavigation(jobId) {
        try {
            Utils.showLoading();

            const response = await API.getJobDetails(jobId);

            if (response.success) {
                this.currentJob = response.job;
                this.showScreen('job-nav-screen');
                this.initializeMap();
                this.startLocationTracking();
            }
        } catch (error) {
            if (error && error.isAuthError) return;
            Utils.showToast(error?.message || 'Failed to start navigation', 'error');
        } finally {
            Utils.hideLoading();
        }
    },

    initializeMap() {
        if (!this.currentJob || !this.currentJob.property.latitude) {
            Utils.showToast('Property location not available', 'error');
            return;
        }

        // Initialize Leaflet map
        const mapContainer = document.getElementById('map');
        mapContainer.innerHTML = ''; // Clear previous map

        this.map = L.map('map').setView(
            [this.currentJob.property.latitude, this.currentJob.property.longitude],
            15
        );

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(this.map);

        // Add marker for property
        L.marker([this.currentJob.property.latitude, this.currentJob.property.longitude])
            .addTo(this.map)
            .bindPopup(this.currentJob.property.address);

        // Render job info
        document.getElementById('nav-job-info').innerHTML = `
            <h3>${this.currentJob.client.name}</h3>
            <p>${this.currentJob.property.address}</p>
            <p>${this.currentJob.service.name} - ${Utils.formatCurrency(this.currentJob.service.price)}</p>
        `;
    },

    startLocationTracking() {
        this.watchId = Utils.watchPosition(
            (position) => {
                this.updateLocationOnMap(position);
            },
            (error) => {
                console.error('Location tracking error:', error);
                Utils.showToast('Location tracking failed', 'error');
            }
        );
    },

    updateLocationOnMap(position) {
        if (!this.map || !this.currentJob) return;

        const { latitude, longitude } = position;

        // Update user marker on map
        if (!this.userMarker) {
            this.userMarker = L.marker([latitude, longitude], {
                icon: L.divIcon({
                    className: 'user-location-marker',
                    html: '<div style="background: #3498db; width: 16px; height: 16px; border-radius: 50%; border: 3px solid white;"></div>'
                })
            }).addTo(this.map);
        } else {
            this.userMarker.setLatLng([latitude, longitude]);
        }

        // Calculate distance to property
        if (this.currentJob.property.latitude) {
            const distance = Utils.calculateDistance(
                latitude,
                longitude,
                this.currentJob.property.latitude,
                this.currentJob.property.longitude
            );

            // Format distance nicely (1 decimal for miles)
            document.getElementById('distance-value').textContent = distance.toFixed(1);

            // Auto check-in if within 0.12 miles (~200 meters)
            if (distance <= 0.12 && !this.currentJob.appointment.check_in_time) {
                this.autoCheckIn(latitude, longitude, position.accuracy);
            }
        }
    },

    stopLocationTracking() {
        if (this.watchId) {
            Utils.clearWatch(this.watchId);
            this.watchId = null;
        }
    },

    // ========================================================================
    // Arrival Notification
    // ========================================================================

    showArrivalNotificationScreen() {
        this.showScreen('arrival-notify-screen');

        // Render client info
        document.getElementById('arrival-client-info').innerHTML = `
            <h3>${this.currentJob.client.name}</h3>
            <p>Phone: ${Utils.formatPhone(this.currentJob.client.phone)}</p>
            <p>Email: ${this.currentJob.client.email}</p>
        `;

        // Update message preview when radio changes
        document.querySelectorAll('input[name="notify-method"]').forEach(radio => {
            radio.addEventListener('change', () => this.updateNotifyPreview());
        });

        this.updateNotifyPreview();
    },

    updateNotifyPreview() {
        const method = document.querySelector('input[name="notify-method"]:checked').value;
        const preview = document.getElementById('message-preview');

        if (method === 'skip') {
            preview.innerHTML = '';
            return;
        }

        const message = `Hi ${this.currentJob.client.name}! This is Lawrence Jackson Lawn Service. We're about 5 minutes away for your ${this.currentJob.service.name}. See you soon!`;

        preview.innerHTML = `
            <h4>Message Preview:</h4>
            <div class="message-box">
                ${method === 'sms' || method === 'both' ? `
                    <div class="preview-sms">
                        <strong>SMS:</strong>
                        <p>${message}</p>
                    </div>
                ` : ''}
                ${method === 'email' || method === 'both' ? `
                    <div class="preview-email">
                        <strong>Email:</strong>
                        <p>${message}</p>
                    </div>
                ` : ''}
            </div>
        `;
    },

    async handleArrivalNotification() {
        const method = document.querySelector('input[name="notify-method"]:checked').value;

        if (method === 'skip') {
            this.showScreen('checkin-screen');
            this.startAutoCheckIn();
            return;
        }

        try {
            Utils.showLoading();

            const response = await API.sendArrivalNotification(this.currentJob.id, method);

            if (response.success) {
                Utils.showToast('Notification sent successfully', 'success');
                this.showScreen('checkin-screen');
                this.startAutoCheckIn();
            }
        } catch (error) {
            if (error && error.isAuthError) return;
            Utils.showToast(error?.message || 'Failed to send notification', 'error');
        } finally {
            Utils.hideLoading();
        }
    },

    // ========================================================================
    // Auto Check-In
    // ========================================================================

    startAutoCheckIn() {
        this.showScreen('checkin-screen');

        // Continue location tracking for auto check-in
        if (!this.watchId) {
            this.startLocationTracking();
        }

        // Update check-in distance display
        this.updateCheckInDistance();
    },

    updateCheckInDistance() {
        if (!this.currentJob || !this.currentJob.property.latitude) return;

        Utils.getCurrentPosition().then(position => {
            const distance = Utils.calculateDistance(
                position.latitude,
                position.longitude,
                this.currentJob.property.latitude,
                this.currentJob.property.longitude
            );

            document.getElementById('checkin-distance').textContent = distance.toFixed(1);

            // Auto check-in if within 0.12 miles (~200 meters)
            if (distance <= 0.12) {
                this.autoCheckIn(position.latitude, position.longitude, position.accuracy);
            } else {
                // Keep checking
                setTimeout(() => this.updateCheckInDistance(), 5000);
            }
        });
    },

    async autoCheckIn(latitude, longitude, accuracy) {
        try {
            const response = await API.checkInToJob(this.currentJob.id, latitude, longitude, accuracy);

            if (response.success) {
                this.stopLocationTracking();
                Utils.showToast('Checked in successfully!', 'success');
                Utils.vibrate(100);

                // Update job data
                this.currentJob.appointment.check_in_time = response.check_in_time;

                // Show job progress screen
                this.continueJob(this.currentJob.id);
            }
        } catch (error) {
            // Ignore if already checked in
            if (error.message.includes('Already checked in')) {
                this.continueJob(this.currentJob.id);
            }
        }
    },

    // ========================================================================
    // Job In Progress
    // ========================================================================

    async continueJob(jobId) {
        try {
            Utils.showLoading();

            const response = await API.getJobDetails(jobId);

            if (response.success) {
                this.currentJob = response.job;
                this.showScreen('job-progress-screen');
                this.renderJobProgress();
                this.startJobTimer();
                await this.loadJobPhotos();
            }
        } catch (error) {
            if (error && error.isAuthError) return;
            Utils.showToast(error?.message || 'Failed to load job', 'error');
        } finally {
            Utils.hideLoading();
        }
    },

    renderJobProgress() {
        document.getElementById('progress-job-info').innerHTML = `
            <h3>${this.currentJob.client.name}</h3>
            <p>${this.currentJob.service.name} - ${Utils.formatCurrency(this.currentJob.service.price)}</p>
            <p>Checked in at: ${new Date(this.currentJob.appointment.check_in_time).toLocaleTimeString()}</p>
        `;

        // Set existing notes if any
        if (this.currentJob.appointment.owner_notes) {
            document.getElementById('job-notes').value = this.currentJob.appointment.owner_notes;
        }
    },

    startJobTimer() {
        if (this.jobTimer) {
            clearInterval(this.jobTimer);
        }

        const checkInTime = new Date(this.currentJob.appointment.check_in_time);

        this.jobTimer = setInterval(() => {
            const now = new Date();
            const elapsed = Math.floor((now - checkInTime) / 1000); // seconds

            const hours = Math.floor(elapsed / 3600);
            const minutes = Math.floor((elapsed % 3600) / 60);

            const display = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}`;
            document.getElementById('job-timer').textContent = display;
        }, 1000);
    },

    stopJobTimer() {
        if (this.jobTimer) {
            clearInterval(this.jobTimer);
            this.jobTimer = null;
        }
    },

    async loadJobPhotos() {
        try {
            const response = await API.getJobPhotos(this.currentJob.id);

            if (response.success) {
                this.renderPhotos(response.photos);
            }
        } catch (error) {
            if (error && error.isAuthError) return;
            console.error('Failed to load photos:', error);
        }
    },

    renderPhotos(photos) {
        const grid = document.getElementById('photo-grid');
        grid.innerHTML = '';

        document.getElementById('photo-count').textContent = photos.length;

        photos.forEach(photo => {
            const item = document.createElement('div');
            item.className = 'photo-item';
            item.innerHTML = `
                <img src="${photo.photo_url}" alt="${photo.caption || 'Job photo'}">
                <button class="photo-delete" onclick="App.deletePhoto(${photo.id})">×</button>
            `;
            grid.appendChild(item);
        });
    },

    // ========================================================================
    // Photo Handling
    // ========================================================================

    handlePhotoCapture(event) {
        const file = event.target.files[0];
        if (!file) return;

        // Show photo modal
        const modal = document.getElementById('photo-modal');
        const preview = document.getElementById('photo-preview');

        const reader = new FileReader();
        reader.onload = (e) => {
            preview.src = e.target.result;
            modal.classList.add('show');

            // Store file temporarily
            this.currentPhotoFile = file;
        };
        reader.readAsDataURL(file);
    },

    closePhotoModal() {
        const modal = document.getElementById('photo-modal');
        modal.classList.remove('show');
        this.currentPhotoFile = null;

        // Clear file input
        document.getElementById('photo-input').value = '';
    },

    async savePhoto() {
        if (!this.currentPhotoFile) return;

        const caption = document.getElementById('photo-caption').value;
        const photoType = document.getElementById('photo-type').value;

        try {
            Utils.showLoading();

            // Get current position for geotag
            const position = await Utils.getCurrentPosition();

            // Compress image
            const compressedFile = await Utils.compressImage(this.currentPhotoFile);

            // Upload photo
            const response = await API.uploadPhoto(
                this.currentJob.id,
                compressedFile,
                caption,
                photoType,
                position.latitude,
                position.longitude
            );

            if (response.success) {
                Utils.showToast('Photo saved successfully', 'success');
                this.closePhotoModal();
                await this.loadJobPhotos();

                // Clear form
                document.getElementById('photo-caption').value = '';
                document.getElementById('photo-type').value = 'before';
            }
        } catch (error) {
            if (error && error.isAuthError) return;
            Utils.showToast(error?.message || 'Failed to save photo', 'error');
        } finally {
            Utils.hideLoading();
        }
    },

    async deletePhoto(photoId) {
        if (!confirm('Delete this photo?')) return;

        try {
            Utils.showLoading();

            const response = await API.deletePhoto(photoId);

            if (response.success) {
                Utils.showToast('Photo deleted', 'success');
                await this.loadJobPhotos();
            }
        } catch (error) {
            if (error && error.isAuthError) return;
            Utils.showToast(error?.message || 'Failed to delete photo', 'error');
        } finally {
            Utils.hideLoading();
        }
    },

    // ========================================================================
    // Job Completion
    // ========================================================================

    async handleJobComplete() {
        const notes = document.getElementById('job-notes').value;

        if (!confirm('Mark this job as complete?')) return;

        try {
            Utils.showLoading();

            const position = await Utils.getCurrentPosition();

            const response = await API.completeJob(
                this.currentJob.id,
                position.latitude,
                position.longitude,
                notes
            );

            if (response.success) {
                this.stopJobTimer();

                // Store invoice ID
                if (response.invoice_id) {
                    this.currentInvoice = {
                        id: response.invoice_id,
                        invoice_number: response.invoice_number,
                        total_amount: response.total_amount,
                        due_date: response.due_date
                    };
                }

                // Show completion screen
                this.showScreen('job-complete-screen');
                this.renderJobCompletion(response);

                Utils.showToast('Job completed!', 'success');
                Utils.vibrate([100, 50, 100]);
            }
        } catch (error) {
            if (error && error.isAuthError) return;
            Utils.showToast(error?.message || 'Failed to complete job', 'error');
        } finally {
            Utils.hideLoading();
        }
    },

    renderJobCompletion(data) {
        document.getElementById('completion-summary').innerHTML = `
            <div class="summary-item">
                <strong>Check-In Time:</strong>
                <span>${new Date(this.currentJob.appointment.check_in_time).toLocaleTimeString()}</span>
            </div>
            <div class="summary-item">
                <strong>Check-Out Time:</strong>
                <span>${new Date(data.check_out_time).toLocaleTimeString()}</span>
            </div>
            <div class="summary-item">
                <strong>Duration:</strong>
                <span>${Utils.formatDuration(data.actual_duration_minutes)}</span>
            </div>
            <div class="summary-item">
                <strong>Invoice:</strong>
                <span>${data.invoice_number}</span>
            </div>
            <div class="summary-item">
                <strong>Amount:</strong>
                <span>${Utils.formatCurrency(data.total_amount)}</span>
            </div>
            <div class="summary-item">
                <strong>Due Date:</strong>
                <span>${Utils.formatDate(data.due_date)}</span>
            </div>
        `;

        // Pre-fill invoice amount
        document.getElementById('invoice-amount').value = data.total_amount;
    },

    // ========================================================================
    // Send Invoice
    // ========================================================================

    showSendInvoiceScreen() {
        this.showScreen('send-invoice-screen');

        // Render invoice info
        document.getElementById('invoice-info').innerHTML = `
            <div class="invoice-summary">
                <h3>Invoice ${this.currentInvoice.invoice_number}</h3>
                <p><strong>Client:</strong> ${this.currentJob.client.name}</p>
                <p><strong>Amount:</strong> ${Utils.formatCurrency(this.currentInvoice.total_amount)}</p>
                <p><strong>Due Date:</strong> ${Utils.formatDate(this.currentInvoice.due_date)}</p>
                <p><strong>Phone:</strong> ${Utils.formatPhone(this.currentJob.client.phone)}</p>
                <p><strong>Email:</strong> ${this.currentJob.client.email}</p>
            </div>
        `;
    },

    async handleSendInvoice() {
        const method = document.querySelector('input[name="invoice-method"]:checked').value;

        try {
            Utils.showLoading();

            let smsResponse, emailResponse;

            if (method === 'sms' || method === 'both') {
                smsResponse = await API.sendInvoiceSMS(this.currentInvoice.id);
            }

            if (method === 'email' || method === 'both') {
                emailResponse = await API.sendInvoiceEmail(this.currentInvoice.id);
            }

            Utils.showToast('Invoice sent successfully!', 'success');

            // Go back to dashboard
            this.showScreen('dashboard-screen');
            await this.loadDashboard();

        } catch (error) {
            if (error && error.isAuthError) return;
            Utils.showToast(error?.message || 'Failed to send invoice', 'error');
        } finally {
            Utils.hideLoading();
        }
    },

    // ========================================================================
    // Unpaid Invoices
    // ========================================================================

    async loadUnpaidInvoices() {
        try {
            const response = await API.getUnpaidInvoices();

            if (response.success) {
                this.renderUnpaidInvoices(response.invoices, response.summary);
            }
        } catch (error) {
            if (error && error.isAuthError) return;
            Utils.showToast(error?.message || 'Failed to load invoices', 'error');
        }
    },

    renderUnpaidInvoices(invoices, summary) {
        // Update summary stats
        document.getElementById('unpaid-count').textContent = summary.count;
        document.getElementById('total-unpaid').textContent = Utils.formatCurrency(summary.total_unpaid);
        document.getElementById('overdue-amount').textContent = Utils.formatCurrency(summary.overdue_amount);

        // Render invoices list
        const invoicesList = document.getElementById('invoices-list');
        invoicesList.innerHTML = '';

        if (invoices.length === 0) {
            invoicesList.innerHTML = `
                <div class="empty-state">
                    <div class="icon-large">✓</div>
                    <h3>All invoices paid!</h3>
                    <p>Great job!</p>
                </div>
            `;
            return;
        }

        invoices.forEach(invoice => {
            const invoiceCard = document.createElement('div');
            invoiceCard.className = 'invoice-card';
            invoiceCard.innerHTML = `
                <div class="invoice-header">
                    <div class="invoice-number">${invoice.invoice_number}</div>
                    ${invoice.is_overdue ? '<span class="badge-overdue">OVERDUE</span>' : ''}
                </div>
                <p><strong>${invoice.client_name}</strong></p>
                <p>${invoice.service_name}</p>
                <p>Service Date: ${Utils.formatDate(invoice.service_date)}</p>
                <p>Due Date: ${Utils.formatDate(invoice.due_date)}</p>
                ${invoice.days_overdue > 0 ? `<p class="text-danger">${invoice.days_overdue} days overdue</p>` : ''}
                <div class="invoice-footer">
                    <div class="invoice-amount">${Utils.formatCurrency(invoice.balance_due)}</div>
                    <div class="invoice-actions">
                        <button class="btn btn-small btn-secondary" onclick="Utils.callPhone('${invoice.client_phone}')">
                            <svg class="icon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-phone"></use></svg>
                            Call
                        </button>
                        <button class="btn btn-small btn-secondary" onclick="Utils.sendSMS('${invoice.client_phone}')">
                            <svg class="icon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-message-square"></use></svg>
                            Text
                        </button>
                        <button class="btn btn-small btn-secondary" onclick="Utils.sendEmail('${invoice.client_email}')">
                            <svg class="icon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><use href="#icon-mail"></use></svg>
                            Email
                        </button>
                    </div>
                </div>
            `;
            invoicesList.appendChild(invoiceCard);
        });
    },

    // ========================================================================
    // Daily Summary
    // ========================================================================

    async loadDailySummary(date = null) {
        try {
            const targetDate = date || new Date().toISOString().split('T')[0];
            document.getElementById('summary-date').value = targetDate;

            const response = await API.getDailySummary(targetDate);

            if (response.success) {
                this.renderDailySummary(response.summary);
            }
        } catch (error) {
            if (error && error.isAuthError) return;
            Utils.showToast(error?.message || 'Failed to load summary', 'error');
        }
    },

    renderDailySummary(summary) {
        document.getElementById('summary-content').innerHTML = `
            <div class="summary-card">
                <h3>Jobs</h3>
                <div class="summary-grid">
                    <div class="summary-item">
                        <div class="summary-label">Total</div>
                        <div class="summary-value">${summary.jobs_total}</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Completed</div>
                        <div class="summary-value">${summary.jobs_completed}</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">In Progress</div>
                        <div class="summary-value">${summary.jobs_in_progress}</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Pending</div>
                        <div class="summary-value">${summary.jobs_pending}</div>
                    </div>
                </div>
            </div>

            <div class="summary-card">
                <h3>Revenue</h3>
                <div class="summary-grid">
                    <div class="summary-item">
                        <div class="summary-label">Total</div>
                        <div class="summary-value">${Utils.formatCurrency(summary.revenue_total)}</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Collected</div>
                        <div class="summary-value">${Utils.formatCurrency(summary.revenue_collected)}</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Pending</div>
                        <div class="summary-value">${Utils.formatCurrency(summary.revenue_pending)}</div>
                    </div>
                </div>
            </div>

            <div class="summary-card">
                <h3>Time</h3>
                <div class="summary-grid">
                    <div class="summary-item">
                        <div class="summary-label">Hours Worked</div>
                        <div class="summary-value">${summary.hours_worked}</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Photos Taken</div>
                        <div class="summary-value">${summary.photos_taken}</div>
                    </div>
                </div>
            </div>
        `;
    },

    // ========================================================================
    // Settings
    // ========================================================================

    async loadSettings() {
        try {
            const response = await API.getProfile();

            if (response.success) {
                this.renderSettings(response.profile);
            }
        } catch (error) {
            if (error && error.isAuthError) return;
            Utils.showToast(error?.message || 'Failed to load settings', 'error');
        }
    },

    renderSettings(profile) {
        document.getElementById('profile-section').innerHTML = `
            <div class="profile-card">
                <div class="profile-avatar">${profile.name.charAt(0)}</div>
                <h3>${profile.name}</h3>
                <p>${profile.email}</p>
            </div>

            <div class="business-info">
                <h3>Business Information</h3>
                <p><strong>Business Name:</strong> ${profile.business_name}</p>
                <p><strong>Phone:</strong> ${Utils.formatPhone(profile.business_phone)}</p>
                <p><strong>Address:</strong> ${profile.business_address}</p>
            </div>
        `;
    }
};

// Initialize app when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    App.init();
});

// Make App available globally
window.App = App;
