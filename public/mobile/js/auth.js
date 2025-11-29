/**
 * Authentication Module for LJ Lawn Service Mobile App
 */

const Auth = {
    user: null,

    /**
     * Initialize auth module
     */
    init() {
        // Load user from storage
        this.user = Utils.storage.get('user');

        // Check if token exists and is valid
        if (API.token) {
            this.checkAuth();
        }
    },

    /**
     * Check authentication status
     */
    async checkAuth() {
        try {
            // Try to get profile to verify token is valid
            const response = await API.getProfile();
            this.user = response.profile;
            Utils.storage.set('user', this.user);
            return true;
        } catch (error) {
            console.error('Auth check failed:', error);
            this.logout();
            return false;
        }
    },

    /**
     * Login with email and password
     */
    async login(email, password, rememberMe = false) {
        try {
            const response = await API.login(email, password);

            if (response.success && response.user) {
                this.user = response.user;

                // Store user data
                Utils.storage.set('user', this.user);

                // Store remember me preference
                if (rememberMe) {
                    Utils.storage.set('remember_me', true);
                }

                return { success: true, user: this.user };
            } else {
                throw new Error('Login failed');
            }
        } catch (error) {
            console.error('Login error:', error);
            return { success: false, error: error.message };
        }
    },

    /**
     * Logout
     */
    logout() {
        // Clear token and user data
        API.clearToken();
        this.user = null;
        Utils.storage.remove('user');

        // Keep remember_me flag if it exists
        // Utils.storage.remove('remember_me');

        // Redirect to login
        if (window.App) {
            window.App.showScreen('login-screen');
        }
    },

    /**
     * Check if user is authenticated
     */
    isAuthenticated() {
        return !!API.token && !!this.user;
    },

    /**
     * Get current user
     */
    getUser() {
        return this.user;
    },

    /**
     * Refresh auth token
     */
    async refreshToken() {
        try {
            await API.refreshToken();
            return true;
        } catch (error) {
            console.error('Token refresh failed:', error);
            this.logout();
            return false;
        }
    }
};

// Initialize auth module
Auth.init();

// Make Auth available globally
window.Auth = Auth;
