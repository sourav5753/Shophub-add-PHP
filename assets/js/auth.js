// Authentication functions
class AuthManager {
    constructor() {
        this.user = null;
        this.isAuthenticated = false;
        this.token = null;
        this.init();
    }

    init() {
        this.loadUserFromStorage();
        this.setupEventListeners();
    }

    setupEventListeners() {
        // Login form
        const loginForm = document.getElementById('loginForm');
        if (loginForm) {
            loginForm.addEventListener('submit', (e) => this.handleLogin(e));
        }

        // Register form
        const registerForm = document.getElementById('registerForm');
        if (registerForm) {
            registerForm.addEventListener('submit', (e) => this.handleRegister(e));
        }

        // Logout buttons
        document.querySelectorAll('.logout-btn').forEach(btn => {
            btn.addEventListener('click', (e) => this.handleLogout(e));
        });

        // Auth modal toggles
        document.querySelectorAll('.auth-toggle').forEach(btn => {
            btn.addEventListener('click', (e) => this.toggleAuthModal(e));
        });
    }

    async handleLogin(e) {
        e.preventDefault();
        
        const form = e.target;
        const submitBtn = form.querySelector('button[type="submit"]');
        const formData = new FormData(form);
        
        // Validation
        if (!this.validateLoginForm(formData)) {
            return;
        }

        try {
            this.setLoadingState(submitBtn, true);
            
            formData.append('action', 'login');
            const response = await fetch('api/auth.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                this.setUser(result.user);
                this.setToken(result.token);
                this.showNotification(result.message, 'success');
                
                // Redirect based on user role
                setTimeout(() => {
                    if (result.user.role === 'admin') {
                        window.location.href = 'index.php?page=admin';
                    } else {
                        window.location.href = result.redirect || 'index.php';
                    }
                }, 1500);
            } else {
                this.showNotification(result.message, 'error');
            }
        } catch (error) {
            console.error('Login error:', error);
            this.showNotification('An error occurred. Please try again.', 'error');
        } finally {
            this.setLoadingState(submitBtn, false);
        }
    }

    async handleRegister(e) {
        e.preventDefault();
        
        const form = e.target;
        const submitBtn = form.querySelector('button[type="submit"]');
        const formData = new FormData(form);
        
        // Validation
        if (!this.validateRegisterForm(formData)) {
            return;
        }

        try {
            this.setLoadingState(submitBtn, true);
            
            formData.append('action', 'register');
            // Combine first and last name
            const fullName = `${formData.get('first_name')} ${formData.get('last_name')}`;
            formData.append('full_name', fullName);
            
            const response = await fetch('api/auth.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                this.showNotification(result.message, 'success');
                setTimeout(() => {
                    window.location.href = 'index.php?page=login';
                }, 2000);
            } else {
                this.showNotification(result.message, 'error');
            }
        } catch (error) {
            console.error('Registration error:', error);
            this.showNotification('An error occurred. Please try again.', 'error');
        } finally {
            this.setLoadingState(submitBtn, false);
        }
    }

    async handleLogout(e) {
        e.preventDefault();
        
        try {
            const response = await fetch('api/auth.php?action=logout', {
                method: 'POST'
            });

            const result = await response.json();

            if (result.success) {
                this.clearUser();
                this.showNotification('Successfully logged out!', 'success');
                setTimeout(() => {
                    window.location.href = 'index.php';
                }, 1000);
            }
        } catch (error) {
            console.error('Logout error:', error);
            this.clearUser();
            window.location.href = 'index.php';
        }
    }

    validateLoginForm(formData) {
        const email = formData.get('email');
        const password = formData.get('password');

        if (!email || !password) {
            this.showNotification('Please fill in all fields', 'error');
            return false;
        }

        if (!this.isValidEmail(email)) {
            this.showNotification('Please enter a valid email address', 'error');
            return false;
        }

        return true;
    }

    validateRegisterForm(formData) {
        const requiredFields = [
            'first_name', 'last_name', 'username', 
            'email', 'phone', 'password', 'confirm_password'
        ];

        // Check required fields
        for (const field of requiredFields) {
            if (!formData.get(field)?.trim()) {
                this.showNotification(`Please fill in the ${field.replace('_', ' ')} field`, 'error');
                return false;
            }
        }

        // Email validation
        const email = formData.get('email');
        if (!this.isValidEmail(email)) {
            this.showNotification('Please enter a valid email address', 'error');
            return false;
        }

        // Password validation
        const password = formData.get('password');
        const confirmPassword = formData.get('confirm_password');

        if (password !== confirmPassword) {
            this.showNotification('Passwords do not match', 'error');
            return false;
        }

        if (!this.isStrongPassword(password)) {
            this.showNotification('Password must be at least 8 characters with uppercase, lowercase, and number', 'error');
            return false;
        }

        // Terms agreement
        if (!formData.get('agree_terms')) {
            this.showNotification('Please agree to the terms and conditions', 'error');
            return false;
        }

        return true;
    }

    isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    isStrongPassword(password) {
        const minLength = password.length >= 8;
        const hasUpper = /[A-Z]/.test(password);
        const hasLower = /[a-z]/.test(password);
        const hasNumber = /[0-9]/.test(password);
        
        return minLength && hasUpper && hasLower && hasNumber;
    }

    setUser(user) {
        this.user = user;
        this.isAuthenticated = true;
        this.saveUserToStorage();
        this.updateUI();
    }

    setToken(token) {
        this.token = token;
        localStorage.setItem('shophub_token', token);
    }

    clearUser() {
        this.user = null;
        this.isAuthenticated = false;
        this.token = null;
        this.clearUserFromStorage();
        this.updateUI();
    }

    saveUserToStorage() {
        if (this.user) {
            localStorage.setItem('shophub_user', JSON.stringify(this.user));
            localStorage.setItem('shophub_authenticated', 'true');
        }
    }

    loadUserFromStorage() {
        const savedUser = localStorage.getItem('shophub_user');
        const isAuthenticated = localStorage.getItem('shophub_authenticated');
        const token = localStorage.getItem('shophub_token');

        if (savedUser && isAuthenticated === 'true') {
            this.user = JSON.parse(savedUser);
            this.isAuthenticated = true;
            this.token = token;
            this.updateUI();
        }
    }

    clearUserFromStorage() {
        localStorage.removeItem('shophub_user');
        localStorage.removeItem('shophub_authenticated');
        localStorage.removeItem('shophub_token');
    }

    updateUI() {
        this.updateAuthButtons();
        this.updateUserInfo();
        this.updateProtectedContent();
    }

    updateAuthButtons() {
        const authBtns = document.querySelectorAll('.auth-btn');
        const userMenus = document.querySelectorAll('.user-menu');

        authBtns.forEach(btn => {
            if (this.isAuthenticated) {
                btn.style.display = 'none';
            } else {
                btn.style.display = 'flex';
            }
        });

        userMenus.forEach(menu => {
            if (this.isAuthenticated) {
                menu.style.display = 'flex';
            } else {
                menu.style.display = 'none';
            }
        });
    }

    updateUserInfo() {
        const userNameElements = document.querySelectorAll('.user-name');
        const userEmailElements = document.querySelectorAll('.user-email');

        if (this.isAuthenticated && this.user) {
            userNameElements.forEach(el => {
                el.textContent = this.user.full_name || this.user.username;
            });

            userEmailElements.forEach(el => {
                el.textContent = this.user.email;
            });
        }
    }

    updateProtectedContent() {
        const protectedElements = document.querySelectorAll('.protected-content');
        const loginRequiredElements = document.querySelectorAll('.login-required');

        protectedElements.forEach(el => {
            if (this.isAuthenticated) {
                el.style.display = 'block';
            } else {
                el.style.display = 'none';
            }
        });

        loginRequiredElements.forEach(el => {
            if (!this.isAuthenticated) {
                el.style.display = 'block';
            } else {
                el.style.display = 'none';
            }
        });
    }

    setLoadingState(button, loading) {
        if (loading) {
            button.classList.add('loading');
            button.disabled = true;
            button.setAttribute('data-original-text', button.innerHTML);
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        } else {
            button.classList.remove('loading');
            button.disabled = false;
            button.innerHTML = button.getAttribute('data-original-text') || button.innerHTML;
        }
    }

    toggleAuthModal(e) {
        e.preventDefault();
        const modal = document.getElementById('authModal');
        if (modal) {
            modal.classList.toggle('active');
            if (modal.classList.contains('active')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        }
    }

    showNotification(message, type = 'info') {
        // Remove existing notifications
        const existingNotifications = document.querySelectorAll('.notification');
        existingNotifications.forEach(notif => notif.remove());

        // Create notification
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <div class="notification-content">
                <i class="fas fa-${this.getNotificationIcon(type)}"></i>
                <span>${message}</span>
            </div>
            <button class="notification-close" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        `;

        // Add to page
        document.body.appendChild(notification);

        // Show notification
        setTimeout(() => {
            notification.classList.add('show');
        }, 100);

        // Auto-hide after 5 seconds
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 5000);
    }

    getNotificationIcon(type) {
        switch (type) {
            case 'success': return 'check-circle';
            case 'error': return 'exclamation-circle';
            case 'warning': return 'exclamation-triangle';
            default: return 'info-circle';
        }
    }

    // API helpers
    async makeAuthenticatedRequest(url, options = {}) {
        const headers = {
            'Content-Type': 'application/json',
            ...options.headers
        };

        if (this.token) {
            headers['Authorization'] = `Bearer ${this.token}`;
        }

        return fetch(url, {
            ...options,
            headers
        });
    }

    // Password strength checker
    checkPasswordStrength(password) {
        const checks = {
            length: password.length >= 8,
            uppercase: /[A-Z]/.test(password),
            lowercase: /[a-z]/.test(password),
            number: /[0-9]/.test(password),
            special: /[!@#$%^&*(),.?":{}|<>]/.test(password)
        };

        const score = Object.values(checks).filter(Boolean).length;
        let strength = 'weak';

        if (score >= 4) strength = 'strong';
        else if (score >= 3) strength = 'good';
        else if (score >= 2) strength = 'fair';

        return { strength, score, checks };
    }

    // Username availability checker
    async checkUsernameAvailability(username) {
        try {
            const response = await fetch(`api/auth.php?action=check_username&username=${encodeURIComponent(username)}`);
            const result = await response.json();
            return result.available;
        } catch (error) {
            console.error('Username check error:', error);
            return null;
        }
    }

    // Email availability checker
    async checkEmailAvailability(email) {
        try {
            const response = await fetch(`api/auth.php?action=check_email&email=${encodeURIComponent(email)}`);
            const result = await response.json();
            return result.available;
        } catch (error) {
            console.error('Email check error:', error);
            return null;
        }
    }

    // Social login handlers
    async handleSocialLogin(provider) {
        try {
            // This would integrate with actual social login APIs
            this.showNotification(`${provider} login coming soon!`, 'info');
        } catch (error) {
            console.error('Social login error:', error);
            this.showNotification('Social login failed. Please try again.', 'error');
        }
    }

    // Two-factor authentication
    async enableTwoFactor() {
        try {
            const response = await this.makeAuthenticatedRequest('api/auth.php', {
                method: 'POST',
                body: JSON.stringify({ action: 'enable_2fa' })
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.showNotification('Two-factor authentication enabled!', 'success');
                return result.qr_code;
            } else {
                this.showNotification(result.message, 'error');
            }
        } catch (error) {
            console.error('2FA enable error:', error);
            this.showNotification('Failed to enable two-factor authentication', 'error');
        }
    }

    // Password reset
    async requestPasswordReset(email) {
        try {
            const response = await fetch('api/auth.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ 
                    action: 'request_password_reset',
                    email: email 
                })
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.showNotification('Password reset email sent!', 'success');
            } else {
                this.showNotification(result.message, 'error');
            }
        } catch (error) {
            console.error('Password reset error:', error);
            this.showNotification('Failed to send password reset email', 'error');
        }
    }

    // Session management
    async refreshSession() {
        try {
            const response = await this.makeAuthenticatedRequest('api/auth.php?action=refresh');
            const result = await response.json();
            
            if (result.success) {
                this.setToken(result.token);
                return true;
            } else {
                this.clearUser();
                return false;
            }
        } catch (error) {
            console.error('Session refresh error:', error);
            this.clearUser();
            return false;
        }
    }

    // Initialize session timeout warning
    initSessionTimeout() {
        const WARNING_TIME = 5 * 60 * 1000; // 5 minutes before expiry
        const SESSION_TIME = 30 * 60 * 1000; // 30 minutes total
        
        if (this.isAuthenticated) {
            setTimeout(() => {
                this.showSessionWarning();
            }, SESSION_TIME - WARNING_TIME);
        }
    }

    showSessionWarning() {
        const modal = document.createElement('div');
        modal.className = 'session-warning-modal';
        modal.innerHTML = `
            <div class="modal-content">
                <h3>Session Expiring</h3>
                <p>Your session will expire in 5 minutes. Would you like to extend it?</p>
                <div class="modal-actions">
                    <button onclick="authManager.extendSession()" class="btn btn-primary">Extend Session</button>
                    <button onclick="authManager.handleLogout()" class="btn btn-secondary">Logout</button>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        modal.classList.add('active');
    }

    async extendSession() {
        const success = await this.refreshSession();
        const modal = document.querySelector('.session-warning-modal');
        if (modal) modal.remove();
        
        if (success) {
            this.showNotification('Session extended successfully!', 'success');
            this.initSessionTimeout();
        } else {
            this.showNotification('Failed to extend session. Please login again.', 'error');
            setTimeout(() => window.location.href = 'index.php?page=login', 2000);
        }
    }
}

// Initialize auth manager
const authManager = new AuthManager();

// Global auth functions for backward compatibility
window.auth = {
    login: (email, password) => authManager.handleLogin({ target: { email: { value: email }, password: { value: password } } }),
    logout: () => authManager.handleLogout({ preventDefault: () => {} }),
    register: (userData) => authManager.handleRegister({ target: userData }),
    isAuthenticated: () => authManager.isAuthenticated,
    getUser: () => authManager.user,
    getToken: () => authManager.token
};

// Auto-initialize session timeout if user is logged in
document.addEventListener('DOMContentLoaded', () => {
    if (authManager.isAuthenticated) {
        authManager.initSessionTimeout();
    }
});
