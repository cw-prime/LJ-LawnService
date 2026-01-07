/**
 * API Client for LJ Lawn Service Mobile App
 * Handles all communication with the backend REST API
 */

const API = {
    baseURL: window.location.origin + '/api/mobile',
    token: null,

    /**
     * Initialize API client
     */
    init() {
        // Load token from storage
        this.token = Utils.storage.get('auth_token');
    },

    /**
     * Set authentication token
     */
    setToken(token) {
        this.token = token;
        Utils.storage.set('auth_token', token);
    },

    /**
     * Clear authentication token
     */
    clearToken() {
        this.token = null;
        Utils.storage.remove('auth_token');
    },

    /**
     * Make API request
     */
    async request(endpoint, options = {}) {
        const url = `${this.baseURL}${endpoint}`;

        const headers = {
            ...(options.headers || {})
        };

        // Add auth token if available
        if (this.token && !options.skipAuth) {
            headers['Authorization'] = `Bearer ${this.token}`;
        }

        // Add JSON content type for non-FormData requests
        if (options.body && !(options.body instanceof FormData)) {
            headers['Content-Type'] = 'application/json';
        }

        const config = {
            method: options.method || 'GET',
            headers,
            ...(options.body && {
                body: options.body instanceof FormData
                    ? options.body
                    : JSON.stringify(options.body)
            })
        };

        try {
            const response = await fetch(url, config);

            let data = null;
            try {
                data = await response.json();
            } catch (_e) {
                data = null;
            }

            if (!response.ok) {
                const message = (data && data.error) ? data.error : `Request failed (${response.status})`;
                const err = new Error(message);
                err.status = response.status;
                err.endpoint = endpoint;

                if (response.status === 401) {
                    err.isAuthError = true;
                    // Token missing/expired: clear local auth and return user to login.
                    this.clearToken();
                    if (window.Auth && typeof window.Auth.logout === 'function') {
                        window.Auth.logout();
                    }
                }

                throw err;
            }

            return data;
        } catch (error) {
            console.error('API Error:', error);
            throw error;
        }
    },

    // ========================================================================
    // Authentication Endpoints
    // ========================================================================

    async login(email, password) {
        const data = await this.request('/auth/login', {
            method: 'POST',
            body: { email, password },
            skipAuth: true
        });

        if (data.token) {
            this.setToken(data.token);
        }

        return data;
    },

    async refreshToken() {
        const data = await this.request('/auth/refresh', {
            method: 'POST'
        });

        if (data.token) {
            this.setToken(data.token);
        }

        return data;
    },

    // ========================================================================
    // Jobs/Appointments Endpoints
    // ========================================================================

    async getTodaysJobs(date = null) {
        const query = date ? `?date=${date}` : '';
        return await this.request(`/jobs/today${query}`);
    },

    async getJobDetails(jobId) {
        return await this.request(`/jobs/${jobId}`);
    },

    async checkInToJob(jobId, latitude, longitude, accuracy) {
        return await this.request(`/jobs/${jobId}/check-in`, {
            method: 'POST',
            body: { latitude, longitude, accuracy }
        });
    },

    async completeJob(jobId, latitude, longitude, notes, actualAmount = null) {
        return await this.request(`/jobs/${jobId}/complete`, {
            method: 'POST',
            body: {
                latitude,
                longitude,
                notes,
                actual_amount: actualAmount
            }
        });
    },

    // ========================================================================
    // Notification Endpoint
    // ========================================================================

    async sendArrivalNotification(jobId, method, etaMinutes = 5) {
        return await this.request(`/jobs/${jobId}/notify-arrival`, {
            method: 'POST',
            body: { method, eta_minutes: etaMinutes }
        });
    },

    // ========================================================================
    // Photo Endpoints
    // ========================================================================

    async getJobPhotos(jobId) {
        return await this.request(`/jobs/${jobId}/photos`);
    },

    async uploadPhoto(jobId, file, caption = '', photoType = 'documentation', latitude = null, longitude = null) {
        const formData = new FormData();
        formData.append('photo', file);
        formData.append('caption', caption);
        formData.append('photo_type', photoType);

        if (latitude !== null) {
            formData.append('latitude', latitude);
        }

        if (longitude !== null) {
            formData.append('longitude', longitude);
        }

        return await this.request(`/jobs/${jobId}/photos`, {
            method: 'POST',
            body: formData
        });
    },

    async deletePhoto(photoId) {
        return await this.request(`/photos/${photoId}`, {
            method: 'DELETE'
        });
    },

    // ========================================================================
    // Invoice Endpoints
    // ========================================================================

    async getJobInvoice(jobId) {
        return await this.request(`/jobs/${jobId}/invoice`);
    },

    async createInvoice(jobId, amount, discount = 0, tax = 0, notes = '', paymentTerms = 'net-30') {
        return await this.request(`/jobs/${jobId}/invoice`, {
            method: 'POST',
            body: {
                amount,
                discount,
                tax,
                notes,
                payment_terms: paymentTerms
            }
        });
    },

    async sendInvoiceSMS(invoiceId, phone = null) {
        return await this.request(`/invoices/${invoiceId}/send-sms`, {
            method: 'POST',
            body: { phone }
        });
    },

    async sendInvoiceEmail(invoiceId, email = null, includePhotos = true) {
        return await this.request(`/invoices/${invoiceId}/send-email`, {
            method: 'POST',
            body: {
                email,
                include_photos: includePhotos
            }
        });
    },

    async getUnpaidInvoices() {
        return await this.request('/invoices/unpaid');
    },

    // ========================================================================
    // Dashboard Endpoints
    // ========================================================================

    async getDailySummary(date = null) {
        const query = date ? `?date=${date}` : '';
        return await this.request(`/dashboard/summary${query}`);
    },

    async getRevenueBreakdown(startDate = null, endDate = null) {
        const params = new URLSearchParams();
        if (startDate) params.append('start_date', startDate);
        if (endDate) params.append('end_date', endDate);
        const query = params.toString() ? `?${params}` : '';
        return await this.request(`/dashboard/revenue${query}`);
    },

    async getWeeklyOverview(weekStart = null) {
        const query = weekStart ? `?week_start=${weekStart}` : '';
        return await this.request(`/dashboard/weekly${query}`);
    },

    // ========================================================================
    // Settings Endpoint
    // ========================================================================

    async getProfile() {
        return await this.request('/settings/profile');
    }
};

// Initialize API client
API.init();

// Make API available globally
window.API = API;
