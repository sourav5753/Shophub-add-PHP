<?php
$page_title = 'Register';

if (isLoggedIn()) {
    redirect('index.php');
}
?>

<style>
/* Main Content & Container */
.main-content {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem 0;
    position: relative;
    overflow: hidden;
}

.main-content::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="%23ffffff" opacity="0.05"/><circle cx="50" cy="10" r="0.5" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>') repeat;
    opacity: 0.3;
    z-index: 1;
}

.container {
    max-width: 500px;
    margin: 0 auto;
    padding: 0 1rem;
    position: relative;
    z-index: 2;
}

.auth-container {
    width: 100%;
}

/* Auth Card */
.auth-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 24px;
    box-shadow: 
        0 32px 64px rgba(0, 0, 0, 0.2),
        0 0 0 1px rgba(255, 255, 255, 0.1),
        inset 0 1px 0 rgba(255, 255, 255, 0.4);
    padding: 2.5rem;
    position: relative;
    overflow: hidden;
    animation: slideUp 0.8s ease-out;
}

.auth-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #667eea, #764ba2, #f093fb, #f5576c);
    background-size: 400% 100%;
    animation: gradientShift 3s ease-in-out infinite;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes gradientShift {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}

/* Auth Header */
.auth-header {
    text-align: center;
    margin-bottom: 2rem;
}

.auth-logo {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    box-shadow: 0 16px 32px rgba(102, 126, 234, 0.3);
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.auth-logo i {
    font-size: 2rem;
    color: white;
}

.auth-header h2 {
    font-size: 2rem;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 0.5rem;
    background: linear-gradient(135deg, #2d3748, #4a5568);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.auth-header p {
    color: #718096;
    font-size: 1.1rem;
    font-weight: 500;
}

/* Form Styles */
.auth-form {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.form-group {
    position: relative;
    animation: fadeInUp 0.6s ease-out backwards;
}

.form-group:nth-child(1) { animation-delay: 0.1s; }
.form-group:nth-child(2) { animation-delay: 0.2s; }
.form-group:nth-child(3) { animation-delay: 0.3s; }
.form-group:nth-child(4) { animation-delay: 0.4s; }
.form-group:nth-child(5) { animation-delay: 0.5s; }

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.form-group label {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 0.75rem;
    font-size: 0.95rem;
    transition: color 0.3s ease;
}

.form-group.focused label {
    color: #667eea;
}

.form-group label i {
    font-size: 1rem;
    color: #667eea;
    width: 16px;
    text-align: center;
}

/* Input Styles */
.form-group input {
    width: 100%;
    padding: 1rem 1.25rem;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 1rem;
    background: white;
    transition: all 0.3s ease;
    outline: none;
}

.form-group input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    transform: translateY(-2px);
}

.form-group input:valid {
    border-color: #38a169;
}

.form-group input::placeholder {
    color: #a0aec0;
    transition: opacity 0.3s ease;
}

.form-group input:focus::placeholder {
    opacity: 0.5;
}

/* Password Input */
.password-input {
    position: relative;
}

.password-toggle {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #718096;
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 6px;
    transition: all 0.3s ease;
}

.password-toggle:hover {
    color: #667eea;
    background: rgba(102, 126, 234, 0.1);
}

/* Input Help & Status */
.input-help {
    margin-top: 0.5rem;
}

.status-text {
    font-size: 0.85rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.status-text.valid {
    color: #38a169;
}

.status-text.valid::before {
    content: '✓';
    color: #38a169;
    font-weight: 700;
}

.status-text.invalid {
    color: #e53e3e;
}

.status-text.invalid::before {
    content: '✗';
    color: #e53e3e;
    font-weight: 700;
}

/* Password Strength */
.password-strength {
    margin-top: 0.75rem;
}

.strength-bar {
    height: 6px;
    background: #e2e8f0;
    border-radius: 3px;
    overflow: hidden;
    margin-bottom: 0.5rem;
    position: relative;
}

.strength-fill {
    height: 100%;
    width: 0%;
    transition: all 0.5s ease;
    border-radius: 3px;
    position: relative;
    overflow: hidden;
}

.strength-fill::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    animation: shimmer 2s infinite;
}

@keyframes shimmer {
    0% { left: -100%; }
    100% { left: 100%; }
}

.strength-fill.weak {
    width: 25%;
    background: linear-gradient(90deg, #e53e3e, #fc8181);
}

.strength-fill.fair {
    width: 50%;
    background: linear-gradient(90deg, #f56500, #ff9500);
}

.strength-fill.good {
    width: 75%;
    background: linear-gradient(90deg, #3182ce, #63b3ed);
}

.strength-fill.strong {
    width: 100%;
    background: linear-gradient(90deg, #38a169, #68d391);
}

.strength-text {
    font-size: 0.85rem;
    font-weight: 600;
    color: #718096;
    transition: color 0.3s ease;
}

.strength-text.weak { color: #e53e3e; }
.strength-text.fair { color: #f56500; }
.strength-text.good { color: #3182ce; }
.strength-text.strong { color: #38a169; }

/* Password Requirements */
.password-requirements {
    margin-top: 0.75rem;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.5rem;
}

.requirement {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.85rem;
    color: #718096;
    transition: all 0.3s ease;
    padding: 0.25rem;
    border-radius: 6px;
}

.requirement i {
    width: 12px;
    font-size: 0.75rem;
    color: #e53e3e;
    transition: all 0.3s ease;
}

.requirement.valid {
    color: #38a169;
    background: rgba(56, 161, 105, 0.1);
}

.requirement.valid i {
    color: #38a169;
}

.requirement.valid i::before {
    content: '\f00c';
}

/* Checkbox Styles */
.checkbox-label {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    cursor: pointer;
    font-size: 0.95rem;
    line-height: 1.5;
    color: #4a5568;
}

.checkbox-label input[type="checkbox"] {
    display: none;
}

.checkmark {
    width: 20px;
    height: 20px;
    border: 2px solid #e2e8f0;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    flex-shrink: 0;
    margin-top: 2px;
}

.checkbox-label input[type="checkbox"]:checked + .checkmark {
    background: #667eea;
    border-color: #667eea;
    transform: scale(1.1);
}

.checkbox-label input[type="checkbox"]:checked + .checkmark::after {
    content: '✓';
    color: white;
    font-size: 0.75rem;
    font-weight: 700;
}

.checkbox-label a {
    color: #667eea;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.checkbox-label a:hover {
    color: #5a67d8;
    text-decoration: underline;
}

/* Buttons */
.auth-btn {
    width: 100%;
    padding: 1rem 1.5rem;
    border: none;
    border-radius: 12px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    position: relative;
    overflow: hidden;
}

.auth-btn.primary {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
}

.auth-btn.primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
}

.auth-btn.primary:active {
    transform: translateY(0);
}

.auth-btn.loading {
    opacity: 0.8;
    cursor: not-allowed;
}

.auth-btn.loading::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    animation: loading 1.5s infinite;
}

@keyframes loading {
    0% { left: -100%; }
    100% { left: 100%; }
}

/* Divider */
.auth-divider {
    position: relative;
    text-align: center;
    margin: 2rem 0;
}

.auth-divider::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
}

.auth-divider span {
    background: white;
    color: #718096;
    padding: 0 1rem;
    font-size: 0.9rem;
    font-weight: 500;
}

/* Social Login */
.social-login {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.social-btn {
    flex: 1;
    padding: 0.875rem 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    background: white;
    color: #4a5568;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.social-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.social-btn.google:hover {
    border-color: #ea4335;
    color: #ea4335;
}

.social-btn.facebook:hover {
    border-color: #1877f2;
    color: #1877f2;
}

/* Footer */
.auth-footer {
    text-align: center;
    color: #718096;
    font-size: 0.95rem;
}

.auth-footer a {
    color: #667eea;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.auth-footer a:hover {
    color: #5a67d8;
    text-decoration: underline;
}

/* Responsive Design */
@media (max-width: 768px) {
    .main-content {
        padding: 1rem 0;
        min-height: 100vh;
    }
    
    .auth-card {
        padding: 2rem 1.5rem;
        border-radius: 20px;
        margin: 1rem;
    }
    
    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }
    
    .password-requirements {
        grid-template-columns: 1fr;
    }
    
    .social-login {
        flex-direction: column;
    }
    
    .auth-header h2 {
        font-size: 1.75rem;
    }
    
    .auth-logo {
        width: 70px;
        height: 70px;
    }
    
    .auth-logo i {
        font-size: 1.75rem;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 0 0.5rem;
    }
    
    .auth-card {
        padding: 1.5rem 1rem;
        border-radius: 16px;
    }
    
    .auth-header h2 {
        font-size: 1.5rem;
    }
    
    .auth-header p {
        font-size: 1rem;
    }
    
    .form-group input {
        padding: 0.875rem 1rem;
        font-size: 0.95rem;
    }
    
    .auth-btn {
        padding: 0.875rem 1rem;
        font-size: 1rem;
    }
    
    .checkbox-label {
        font-size: 0.9rem;
    }
}

@media (max-width: 360px) {
    .auth-card {
        margin: 0.5rem;
        padding: 1rem;
    }
    
    .auth-logo {
        width: 60px;
        height: 60px;
    }
    
    .auth-logo i {
        font-size: 1.5rem;
    }
}

/* Loading States & Animations */
.form-group.loading input {
    background: #f7fafc;
    animation: pulse-input 1.5s ease-in-out infinite;
}

@keyframes pulse-input {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}

/* Focus States */
.form-group input:focus {
    animation: focusGlow 0.3s ease-out;
}

@keyframes focusGlow {
    0% { box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.5); }
    100% { box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1); }
}
</style>

<main class="main-content">
    <div class="container">
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-header">
                    <div class="auth-logo">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h2>Create Account</h2>
                    <p>Join ShopHub and start shopping!</p>
                </div>
                
                <form id="registerForm" class="auth-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="firstName">
                                <i class="fas fa-user"></i>
                                First Name
                            </label>
                            <input type="text" id="firstName" name="first_name" required 
                                   placeholder="Enter your first name">
                        </div>
                        <div class="form-group">
                            <label for="lastName">
                                <i class="fas fa-user"></i>
                                Last Name
                            </label>
                            <input type="text" id="lastName" name="last_name" required 
                                   placeholder="Enter your last name">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="username">
                            <i class="fas fa-at"></i>
                            Username
                        </label>
                        <input type="text" id="username" name="username" required 
                               placeholder="Choose a username">
                        <div class="input-help">
                            <span id="usernameStatus" class="status-text"></span>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">
                            <i class="fas fa-envelope"></i>
                            Email Address
                        </label>
                        <input type="email" id="email" name="email" required 
                               placeholder="Enter your email address">
                        <div class="input-help">
                            <span id="emailStatus" class="status-text"></span>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">
                            <i class="fas fa-phone"></i>
                            Phone Number
                        </label>
                        <input type="tel" id="phone" name="phone" required 
                               placeholder="Enter your phone number">
                    </div>
                    
                    <div class="form-group">
                        <label for="password">
                            <i class="fas fa-lock"></i>
                            Password
                        </label>
                        <div class="password-input">
                            <input type="password" id="password" name="password" required 
                                   placeholder="Create a strong password">
                            <button type="button" class="password-toggle" onclick="togglePassword('password')">
                                <i class="fas fa-eye" id="passwordToggleIcon"></i>
                            </button>
                        </div>
                        <div class="password-strength">
                            <div class="strength-bar">
                                <div class="strength-fill" id="strengthFill"></div>
                            </div>
                            <span class="strength-text" id="strengthText">Password strength</span>
                        </div>
                        <div class="password-requirements">
                            <div class="requirement" id="length">
                                <i class="fas fa-times"></i>
                                At least 8 characters
                            </div>
                            <div class="requirement" id="uppercase">
                                <i class="fas fa-times"></i>
                                One uppercase letter
                            </div>
                            <div class="requirement" id="lowercase">
                                <i class="fas fa-times"></i>
                                One lowercase letter
                            </div>
                            <div class="requirement" id="number">
                                <i class="fas fa-times"></i>
                                One number
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirmPassword">
                            <i class="fas fa-lock"></i>
                            Confirm Password
                        </label>
                        <div class="password-input">
                            <input type="password" id="confirmPassword" name="confirm_password" required 
                                   placeholder="Confirm your password">
                            <button type="button" class="password-toggle" onclick="togglePassword('confirmPassword')">
                                <i class="fas fa-eye" id="confirmPasswordToggleIcon"></i>
                            </button>
                        </div>
                        <div class="input-help">
                            <span id="confirmPasswordStatus" class="status-text"></span>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" id="agreeTerms" name="agree_terms" required>
                            <span class="checkmark"></span>
                            I agree to the <a href="#" target="_blank">Terms of Service</a> and <a href="#" target="_blank">Privacy Policy</a>
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" id="newsletter" name="newsletter">
                            <span class="checkmark"></span>
                            Subscribe to our newsletter for updates and offers
                        </label>
                    </div>
                    
                    <button type="submit" class="auth-btn primary">
                        <i class="fas fa-user-plus"></i>
                        Create Account
                    </button>
                </form>
                
                <div class="auth-divider">
                    <span>Or sign up with</span>
                </div>
                
                <div class="social-login">
                    <button class="social-btn google" onclick="socialLogin('google')">
                        <i class="fab fa-google"></i>
                        Google
                    </button>
                    <button class="social-btn facebook" onclick="socialLogin('facebook')">
                        <i class="fab fa-facebook-f"></i>
                        Facebook
                    </button>
                </div>
                
                <div class="auth-footer">
                    <p>Already have an account? <a href="index.php?page=login">Sign In</a></p>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function togglePassword(inputId) {
    const passwordInput = document.getElementById(inputId);
    const toggleIcon = document.getElementById(inputId + 'ToggleIcon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
    }
}

function socialLogin(provider) {
    showNotification(`${provider.charAt(0).toUpperCase() + provider.slice(1)} registration coming soon!`, 'info');
}

// Username availability check
let usernameTimeout;
document.getElementById('username').addEventListener('input', function() {
    const username = this.value.trim();
    const statusElement = document.getElementById('usernameStatus');
    
    if (username.length < 3) {
        statusElement.textContent = 'Username must be at least 3 characters';
        statusElement.className = 'status-text invalid';
        return;
    }
    
    clearTimeout(usernameTimeout);
    usernameTimeout = setTimeout(() => {
        checkUsernameAvailability(username);
    }, 500);
});

async function checkUsernameAvailability(username) {
    const statusElement = document.getElementById('usernameStatus');
    
    try {
        const response = await fetch(`api/auth.php?action=check_username&username=${encodeURIComponent(username)}`);
        const result = await response.json();
        
        if (result.available) {
            statusElement.textContent = 'Username is available';
            statusElement.className = 'status-text valid';
        } else {
            statusElement.textContent = 'Username is already taken';
            statusElement.className = 'status-text invalid';
        }
    } catch (error) {
        statusElement.textContent = '';
    }
}

// Email validation
let emailTimeout;
document.getElementById('email').addEventListener('input', function() {
    const email = this.value.trim();
    const statusElement = document.getElementById('emailStatus');
    
    if (!email) {
        statusElement.textContent = '';
        return;
    }
    
    if (!isValidEmail(email)) {
        statusElement.textContent = 'Please enter a valid email address';
        statusElement.className = 'status-text invalid';
        return;
    }
    
    clearTimeout(emailTimeout);
    emailTimeout = setTimeout(() => {
        checkEmailAvailability(email);
    }, 500);
});

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

async function checkEmailAvailability(email) {
    const statusElement = document.getElementById('emailStatus');
    
    try {
        const response = await fetch(`api/auth.php?action=check_email&email=${encodeURIComponent(email)}`);
        const result = await response.json();
        
        if (result.available) {
            statusElement.textContent = 'Email is available';
            statusElement.className = 'status-text valid';
        } else {
            statusElement.textContent = 'Email is already registered';
            statusElement.className = 'status-text invalid';
        }
    } catch (error) {
        statusElement.textContent = '';
    }
}

// Password strength checker
document.getElementById('password').addEventListener('input', function() {
    const password = this.value;
    checkPasswordStrength(password);
    checkPasswordMatch();
});

function checkPasswordStrength(password) {
    const strengthFill = document.getElementById('strengthFill');
    const strengthText = document.getElementById('strengthText');
    
    const requirements = {
        length: password.length >= 8,
        lowercase: /[a-z]/.test(password),
        number: /[0-9]/.test(password)
    };
    
    // Update requirement indicators
    Object.keys(requirements).forEach(req => {
        const element = document.getElementById(req);
        if (requirements[req]) {
            element.classList.add('valid');
        } else {
            element.classList.remove('valid');
        }
    });
    
    // Calculate strength
    const score = Object.values(requirements).filter(Boolean).length;
    let strength = 'weak';
    let strengthLabel = 'Weak';
    
    if (score === 4) {
        strength = 'strong';
        strengthLabel = 'Strong';
    } else if (score === 3) {
        strength = 'good';
        strengthLabel = 'Good';
    } else if (score === 2) {
        strength = 'fair';
        strengthLabel = 'Fair';
    }
    
    strengthFill.className = `strength-fill ${strength}`;
    strengthText.textContent = `Password strength: ${strengthLabel}`;
    strengthText.className = `strength-text ${strength}`;
}

// Confirm password check
document.getElementById('confirmPassword').addEventListener('input', checkPasswordMatch);

function checkPasswordMatch() {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const statusElement = document.getElementById('confirmPasswordStatus');
    
    if (!confirmPassword) {
        statusElement.textContent = '';
        return;
    }
    
    if (password === confirmPassword) {
        statusElement.textContent = 'Passwords match';
        statusElement.className = 'status-text valid';
    } else {
        statusElement.textContent = 'Passwords do not match';
        statusElement.className = 'status-text invalid';
    }
}

// Form validation
function validateForm() {
    const form = document.getElementById('registerForm');
    const formData = new FormData(form);
    
    // Check required fields
    const requiredFields = ['first_name', 'last_name', 'username', 'email', 'phone', 'password', 'confirm_password'];
    for (const field of requiredFields) {
        if (!formData.get(field)?.trim()) {
            showNotification(`Please fill in the ${field.replace('_', ' ')} field`, 'error');
            return false;
        }
    }
    
    // Check password strength
    const password = formData.get('password');
    const requirements = {
        length: password.length >= 8,
        uppercase: /[A-Z]/.test(password),
        lowercase: /[a-z]/.test(password),
        number: /[0-9]/.test(password)
    };
    
    const score = Object.values(requirements).filter(Boolean).length;
    if (score < 3) {
        showNotification('Please create a stronger password', 'error');
        return false;
    }
    
    // Check password match
    if (password !== formData.get('confirm_password')) {
        showNotification('Passwords do not match', 'error');
        return false;
    }
    
    // Check terms agreement
    if (!formData.get('agree_terms')) {
        showNotification('Please agree to the terms and conditions', 'error');
        return false;
    }
    
    return true;
}

// Form submission
document.getElementById('registerForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    if (!validateForm()) {
        return;
    }
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Add loading state
    submitBtn.classList.add('loading');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Account...';
    
    const formData = new FormData(this);
    formData.append('action', 'register');
    
    // Combine first and last name
    const fullName = `${formData.get('first_name')} ${formData.get('last_name')}`;
    formData.append('full_name', fullName);
    
    try {
        const response = await fetch('api/auth.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification(result.message, 'success');
            setTimeout(() => {
                window.location.href = 'index.php?page=login';
            }, 2000);
        } else {
            showNotification(result.message, 'error');
            // Remove loading state
            submitBtn.classList.remove('loading');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    } catch (error) {
        showNotification('An error occurred. Please try again.', 'error');
        // Remove loading state
        submitBtn.classList.remove('loading');
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
});

// Add input animations and focus effects
document.querySelectorAll('.form-group input').forEach(input => {
    input.addEventListener('focus', function() {
        this.parentElement.classList.add('focused');
    });
    
    input.addEventListener('blur', function() {
        if (!this.value) {
            this.parentElement.classList.remove('focused');
        }
    });
    
    // Add typing animation
    input.addEventListener('input', function() {
        this.parentElement.classList.add('typing');
        clearTimeout(this.typingTimeout);
        this.typingTimeout = setTimeout(() => {
            this.parentElement.classList.remove('typing');
        }, 500);
    });
});

// Notification system
function showNotification(message, type = 'info') {
    // Remove existing notifications
    document.querySelectorAll('.notification').forEach(n => n.remove());
    
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'}"></i>
            <span>${message}</span>
        </div>
    `;
    
    // Add notification styles
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        color: white;
        font-weight: 600;
        z-index: 10000;
        animation: slideInRight 0.3s ease-out;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        backdrop-filter: blur(10px);
        max-width: 400px;
    `;
    
    // Set background color based on type
    if (type === 'success') {
        notification.style.background = 'linear-gradient(135deg, #38a169, #68d391)';
    } else if (type === 'error') {
        notification.style.background = 'linear-gradient(135deg, #e53e3e, #fc8181)';
    } else {
        notification.style.background = 'linear-gradient(135deg, #3182ce, #63b3ed)';
    }
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease-out forwards';
        setTimeout(() => notification.remove(), 300);
    }, 5000);
}

// Add notification animations
const style = document.createElement('style');
style.textContent = `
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
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
    
    .notification-content {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
`;
document.head.appendChild(style);
</script>
