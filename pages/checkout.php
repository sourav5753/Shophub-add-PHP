<?php
$page_title = 'Checkout';

if (!isLoggedIn()) {
    redirect('index.php?page=login');
}

// Get cart items
$cart_items = $db->fetchAll(
    "SELECT c.*, p.name, p.price, p.image FROM cart c 
     JOIN products p ON c.product_id = p.id 
     WHERE c.user_id = ?", 
    [$_SESSION['user_id']]
);

if (empty($cart_items)) {
    redirect('index.php?page=cart');
}

// Get user details
$user = $db->fetch("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);

$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$shipping = $subtotal > 5000 ? 0 : 500;
$tax = $subtotal * 0.05;
$total = $subtotal + $shipping + $tax;
?>

<main class="main-content">
    <div class="container">
        <div class="checkout-header">
            <h1>Checkout</h1>
            <div class="checkout-steps">
                <div class="step active">
                    <span class="step-number">1</span>
                    <span class="step-title">Shipping</span>
                </div>
                <div class="step">
                    <span class="step-number">2</span>
                    <span class="step-title">Payment</span>
                </div>
                <div class="step">
                    <span class="step-number">3</span>
                    <span class="step-title">Review</span>
                </div>
            </div>
        </div>

        <form id="checkoutForm" class="checkout-form">
            <div class="checkout-content">
                <div class="checkout-left">
                    <!-- Shipping Information -->
                    <div class="checkout-section" id="shipping-section">
                        <h2><i class="fas fa-shipping-fast"></i> Shipping Information</h2>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstName">First Name *</label>
                                <input type="text" id="firstName" name="first_name" 
                                       value="<?php echo htmlspecialchars(explode(' ', $user['full_name'])[0] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="lastName">Last Name *</label>
                                <input type="text" id="lastName" name="last_name" 
                                       value="<?php echo htmlspecialchars(explode(' ', $user['full_name'])[1] ?? ''); ?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($user['email']); ?>" required readonly>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" 
                                   value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="address">Street Address *</label>
                            <input type="text" id="address" name="address" 
                                   value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>" 
                                   placeholder="House number and street name" required>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">City *</label>
                                <input type="text" id="city" name="city" required>
                            </div>
                            <div class="form-group">
                                <label for="state">State/Division *</label>
                                <select id="state" name="state" required>
                                    <option value="">Select State</option>
                                    <option value="dhaka">Dhaka</option>
                                    <option value="chittagong">Chittagong</option>
                                    <option value="sylhet">Sylhet</option>
                                    <option value="khulna">Khulna</option>
                                    <option value="rajshahi">Rajshahi</option>
                                    <option value="barisal">Barisal</option>
                                    <option value="rangpur">Rangpur</option>
                                    <option value="mymensingh">Mymensingh</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="zipCode">ZIP Code</label>
                                <input type="text" id="zipCode" name="zip_code">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="notes">Order Notes (Optional)</label>
                            <textarea id="notes" name="notes" rows="3" 
                                      placeholder="Notes about your order, e.g. special delivery instructions."></textarea>
                        </div>

                        <div class="shipping-options">
                            <h3>Shipping Method</h3>
                            <div class="shipping-method">
                                <input type="radio" id="standard" name="shipping_method" value="standard" checked>
                                <label for="standard">
                                    <div class="method-info">
                                        <strong>Standard Delivery</strong>
                                        <span>2-5 business days</span>
                                    </div>
                                    <span class="method-price"><?php echo $shipping > 0 ? formatPrice($shipping) : 'Free'; ?></span>
                                </label>
                            </div>
                            <div class="shipping-method">
                                <input type="radio" id="express" name="shipping_method" value="express">
                                <label for="express">
                                    <div class="method-info">
                                        <strong>Express Delivery</strong>
                                        <span>1-2 business days</span>
                                    </div>
                                    <span class="method-price">৳1,000</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Information -->
                    <div class="checkout-section" id="payment-section" style="display: none;">
                        <h2><i class="fas fa-credit-card"></i> Payment Information</h2>
                        
                        <div class="payment-methods">
                            <div class="payment-method">
                                <input type="radio" id="card" name="payment_method" value="card" checked>
                                <label for="card">
                                    <i class="fas fa-credit-card"></i>
                                    Credit/Debit Card
                                </label>
                            </div>
                            <div class="payment-method">
                                <input type="radio" id="bkash" name="payment_method" value="bkash">
                                <label for="bkash">
                                    <i class="fas fa-mobile-alt"></i>
                                    bKash
                                </label>
                            </div>
                            <div class="payment-method">
                                <input type="radio" id="nagad" name="payment_method" value="nagad">
                                <label for="nagad">
                                    <i class="fas fa-mobile-alt"></i>
                                    Nagad
                                </label>
                            </div>
                            <div class="payment-method">
                                <input type="radio" id="cod" name="payment_method" value="cod">
                                <label for="cod">
                                    <i class="fas fa-money-bill-wave"></i>
                                    Cash on Delivery
                                </label>
                            </div>
                        </div>

                        <div id="card-details" class="payment-details">
                            <div class="form-row">
                                <div class="form-group card-number-group">
                                    <label for="cardNumber">Card Number *</label>
                                    <input type="text" id="cardNumber" name="card_number" 
                                           placeholder="1234 5678 9012 3456" maxlength="19">
                                    <div class="card-icons">
                                        <i class="fab fa-cc-visa"></i>
                                        <i class="fab fa-cc-mastercard"></i>
                                        <i class="fab fa-cc-amex"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="expiryDate">Expiry Date *</label>
                                    <input type="text" id="expiryDate" name="expiry_date" 
                                           placeholder="MM/YY" maxlength="5">
                                </div>
                                <div class="form-group">
                                    <label for="cvv">CVV *</label>
                                    <input type="text" id="cvv" name="cvv" 
                                           placeholder="123" maxlength="4">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="cardName">Cardholder Name *</label>
                                <input type="text" id="cardName" name="card_name" 
                                       placeholder="John Doe">
                            </div>
                        </div>

                        <div id="mobile-payment-details" class="payment-details" style="display: none;">
                            <div class="form-group">
                                <label for="mobileNumber">Mobile Number *</label>
                                <input type="tel" id="mobileNumber" name="mobile_number" 
                                       placeholder="01XXXXXXXXX">
                            </div>
                            <div class="mobile-payment-note">
                                <p><i class="fas fa-info-circle"></i> You will receive a payment request on your mobile.</p>
                            </div>
                        </div>

                        <div id="cod-details" class="payment-details" style="display: none;">
                            <div class="cod-note">
                                <p><i class="fas fa-money-bill-wave"></i> Pay with cash when your order is delivered.</p>
                                <p><strong>Additional COD fee: ৳50</strong></p>
                            </div>
                        </div>
                    </div>

                    <!-- Order Review -->
                    <div class="checkout-section" id="review-section" style="display: none;">
                        <h2><i class="fas fa-check-circle"></i> Review Your Order</h2>
                        
                        <div class="order-review">
                            <div class="review-items">
                                <?php foreach ($cart_items as $item): ?>
                                    <div class="review-item">
                                        <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                                             alt="<?php echo htmlspecialchars($item['name']); ?>">
                                        <div class="item-info">
                                            <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                                            <p>Quantity: <?php echo $item['quantity']; ?></p>
                                            <p>Price: <?php echo formatPrice($item['price']); ?></p>
                                        </div>
                                        <div class="item-total">
                                            <?php echo formatPrice($item['price'] * $item['quantity']); ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="shipping-review">
                                <h4>Shipping Address</h4>
                                <div id="shipping-address-review"></div>
                            </div>

                            <div class="payment-review">
                                <h4>Payment Method</h4>
                                <div id="payment-method-review"></div>
                            </div>
                        </div>

                        <div class="terms-conditions">
                            <label class="checkbox-label">
                                <input type="checkbox" id="agreeTerms" required>
                                <span class="checkmark"></span>
                                I agree to the <a href="#" target="_blank">Terms & Conditions</a> and <a href="#" target="_blank">Privacy Policy</a>
                            </label>
                        </div>
                    </div>

                    <div class="checkout-navigation">
                        <button type="button" id="prevBtn" onclick="previousStep()" style="display: none;">
                            <i class="fas fa-arrow-left"></i> Previous
                        </button>
                        <button type="button" id="nextBtn" onclick="nextStep()">
                            Next <i class="fas fa-arrow-right"></i>
                        </button>
                        <button type="submit" id="submitBtn" style="display: none;">
                            <i class="fas fa-lock"></i> Place Order
                        </button>
                    </div>
                </div>

                <div class="checkout-right">
                    <div class="order-summary">
                        <h3>Order Summary</h3>
                        
                        <div class="summary-items">
                            <?php foreach ($cart_items as $item): ?>
                                <div class="summary-item">
                                    <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($item['name']); ?>">
                                    <div class="item-details">
                                        <h5><?php echo htmlspecialchars($item['name']); ?></h5>
                                        <span>Qty: <?php echo $item['quantity']; ?></span>
                                    </div>
                                    <span class="item-price"><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="summary-totals">
                            <div class="total-row">
                                <span>Subtotal:</span>
                                <span id="orderSubtotal"><?php echo formatPrice($subtotal); ?></span>
                            </div>
                            <div class="total-row">
                                <span>Shipping:</span>
                                <span id="orderShipping"><?php echo $shipping > 0 ? formatPrice($shipping) : 'Free'; ?></span>
                            </div>
                            <div class="total-row">
                                <span>Tax:</span>
                                <span id="orderTax"><?php echo formatPrice($tax); ?></span>
                            </div>
                            <div class="total-row total">
                                <span>Total:</span>
                                <span id="orderTotal"><?php echo formatPrice($total); ?></span>
                            </div>
                        </div>

                        <div class="security-info">
                            <div class="security-item">
                                <i class="fas fa-lock"></i>
                                <span>Secure 256-bit SSL encryption</span>
                            </div>
                            <div class="security-item">
                                <i class="fas fa-shield-alt"></i>
                                <span>Your data is protected</span>
                            </div>
                            <div class="security-item">
                                <i class="fas fa-undo"></i>
                                <span>30-day money back guarantee</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</main>

<style>
.checkout-header {
    text-align: center;
    padding: 2rem 0;
    margin-bottom: 3rem;
}

.checkout-header h1 {
    font-size: 2.5rem;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 2rem;
}

.checkout-steps {
    display: flex;
    justify-content: center;
    gap: 3rem;
}

.step {
    display: flex;
    align-items: center;
    gap: 1rem;
    color: #a0aec0;
}

.step.active {
    color: #3182ce;
}

.step-number {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
}

.step.active .step-number {
    background: #3182ce;
    color: white;
}

.checkout-content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 3rem;
}

.checkout-section {
    background: white;
    padding: 2rem;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    margin-bottom: 2rem;
}

.checkout-section h2 {
    font-size: 1.5rem;
    font-weight: 600;
    color: #1a202c;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #e2e8f0;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1rem;
}

.form-row.three-cols {
    grid-template-columns: 1fr 1fr 1fr;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: #2d3748;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 0.75rem;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #3182ce;
    box-shadow: 0 0 0 3px rgba(49, 130, 206, 0.1);
}

.shipping-options {
    margin-top: 2rem;
}

.shipping-options h3 {
    font-size: 1.2rem;
    font-weight: 600;
    color: #1a202c;
    margin-bottom: 1rem;
}

.shipping-method {
    margin-bottom: 1rem;
}

.shipping-method input[type="radio"] {
    display: none;
}

.shipping-method label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.shipping-method input[type="radio"]:checked + label {
    border-color: #3182ce;
    background: #ebf8ff;
}

.method-info strong {
    display: block;
    color: #1a202c;
}

.method-info span {
    color: #718096;
    font-size: 0.9rem;
}

.method-price {
    font-weight: 600;
    color: #3182ce;
}

.payment-methods {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 2rem;
}

.payment-method input[type="radio"] {
    display: none;
}

.payment-method label {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
    padding: 1.5rem;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: center;
}

.payment-method input[type="radio"]:checked + label {
    border-color: #3182ce;
    background: #ebf8ff;
}

.payment-method label i {
    font-size: 2rem;
    color: #4a5568;
}

.payment-method input[type="radio"]:checked + label i {
    color: #3182ce;
}

.card-number-group {
    position: relative;
}

.card-icons {
    position: absolute;
    right: 1rem;
    top: 2.2rem;
    display: flex;
    gap: 0.5rem;
}

.card-icons i {
    font-size: 1.5rem;
    color: #a0aec0;
}

.mobile-payment-note,
.cod-note {
    background: #f8fafc;
    padding: 1rem;
    border-radius: 8px;
    margin-top: 1rem;
}

.mobile-payment-note p,
.cod-note p {
    margin: 0;
    color: #4a5568;
}

.review-items {
    margin-bottom: 2rem;
}

.review-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    margin-bottom: 1rem;
}

.review-item img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
}

.review-item .item-info {
    flex: 1;
}

.review-item h4 {
    font-size: 1rem;
    font-weight: 600;
    color: #1a202c;
    margin-bottom: 0.25rem;
}

.review-item p {
    font-size: 0.9rem;
    color: #718096;
    margin: 0;
}

.item-total {
    font-weight: 600;
    color: #3182ce;
}

.shipping-review,
.payment-review {
    background: #f8fafc;
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1rem;
}

.shipping-review h4,
.payment-review h4 {
    font-size: 1rem;
    font-weight: 600;
    color: #1a202c;
    margin-bottom: 0.5rem;
}

.terms-conditions {
    margin: 2rem 0;
}

.checkbox-label {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    cursor: pointer;
    color: #4a5568;
    line-height: 1.5;
}

.checkbox-label input[type="checkbox"] {
    display: none;
}

.checkmark {
    width: 20px;
    height: 20px;
    border: 2px solid #e2e8f0;
    border-radius: 4px;
    position: relative;
    flex-shrink: 0;
    margin-top: 2px;
}

.checkbox-label input[type="checkbox"]:checked + .checkmark {
    background: #3182ce;
    border-color: #3182ce;
}

.checkbox-label input[type="checkbox"]:checked + .checkmark::after {
    content: "✓";
    position: absolute;
    top: -2px;
    left: 3px;
    color: white;
    font-weight: bold;
}

.checkbox-label a {
    color: #3182ce;
    text-decoration: none;
}

.checkbox-label a:hover {
    text-decoration: underline;
}

.checkout-navigation {
    display: flex;
    justify-content: space-between;
    gap: 1rem;
    padding: 2rem;
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.checkout-navigation button {
    padding: 1rem 2rem;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

#prevBtn {
    background: #f8fafc;
    color: #4a5568;
    border: 2px solid #e2e8f0;
}

#prevBtn:hover {
    background: #e2e8f0;
}

#nextBtn,
#submitBtn {
    background: linear-gradient(135deg, #3182ce 0%, #2c5282 100%);
    color: white;
    margin-left: auto;
}

#nextBtn:hover,
#submitBtn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(49, 130, 206, 0.4);
}

.order-summary {
    background: white;
    padding: 2rem;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    height: fit-content;
    position: sticky;
    top: 2rem;
}

.order-summary h3 {
    font-size: 1.5rem;
    font-weight: 600;
    color: #1a202c;
    margin-bottom: 1.5rem;
    border-bottom: 1px solid #e2e8f0;
    padding-bottom: 1rem;
}

.summary-items {
    margin-bottom: 1.5rem;
}

.summary-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #f1f5f9;
}

.summary-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.summary-item img {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 8px;
}

.summary-item .item-details {
    flex: 1;
}

.summary-item h5 {
    font-size: 0.9rem;
    font-weight: 600;
    color: #1a202c;
    margin-bottom: 0.25rem;
}

.summary-item span {
    font-size: 0.8rem;
    color: #718096;
}

.item-price {
    font-weight: 600;
    color: #3182ce;
}

.summary-totals {
    border-top: 1px solid #e2e8f0;
    padding-top: 1rem;
}

.total-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.75rem;
    color: #4a5568;
}

.total-row.total {
    font-size: 1.2rem;
    font-weight: 700;
    color: #1a202c;
    border-top: 1px solid #e2e8f0;
    padding-top: 0.75rem;
    margin-top: 0.75rem;
}

.security-info {
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 1px solid #e2e8f0;
}

.security-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.75rem;
    color: #38a169;
    font-size: 0.9rem;
}

.security-item:last-child {
    margin-bottom: 0;
}

.security-item i {
    width: 16px;
}

@media (max-width: 1024px) {
    .checkout-content {
        grid-template-columns: 1fr;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .payment-methods {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .checkout-steps {
        gap: 1rem;
        flex-wrap: wrap;
    }
    
    .checkout-navigation {
        flex-direction: column;
    }
    
    .checkout-navigation button {
        width: 100%;
        justify-content: center;
    }
}
</style>

<script>
let currentStep = 1;
const totalSteps = 3;

function nextStep() {
    if (validateCurrentStep()) {
        if (currentStep < totalSteps) {
            currentStep++;
            updateStep();
        }
    }
}

function previousStep() {
    if (currentStep > 1) {
        currentStep--;
        updateStep();
    }
}

function updateStep() {
    // Hide all sections
    document.querySelectorAll('.checkout-section').forEach(section => {
        section.style.display = 'none';
    });
    
    // Show current section
    const currentSection = document.getElementById(`${getSectionName(currentStep)}-section`);
    if (currentSection) {
        currentSection.style.display = 'block';
    }
    
    // Update step indicators
    document.querySelectorAll('.step').forEach((step, index) => {
        if (index + 1 <= currentStep) {
            step.classList.add('active');
        } else {
            step.classList.remove('active');
        }
    });
    
    // Update navigation buttons
    document.getElementById('prevBtn').style.display = currentStep > 1 ? 'flex' : 'none';
    document.getElementById('nextBtn').style.display = currentStep < totalSteps ? 'flex' : 'none';
    document.getElementById('submitBtn').style.display = currentStep === totalSteps ? 'flex' : 'none';
    
    // Update review section if on step 3
    if (currentStep === 3) {
        updateReviewSection();
    }
}

function getSectionName(step) {
    switch(step) {
        case 1: return 'shipping';
        case 2: return 'payment';
        case 3: return 'review';
        default: return 'shipping';
    }
}

function validateCurrentStep() {
    const currentSection = document.getElementById(`${getSectionName(currentStep)}-section`);
    const requiredFields = currentSection.querySelectorAll('input[required], select[required], textarea[required]');
    
    let isValid = true;
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.style.borderColor = '#e53e3e';
            isValid = false;
        } else {
            field.style.borderColor = '#e2e8f0';
        }
    });
    
    if (!isValid) {
        showNotification('Please fill in all required fields', 'error');
    }
    
    return isValid;
}

function updateReviewSection() {
    // Update shipping address review
    const firstName = document.getElementById('firstName').value;
    const lastName = document.getElementById('lastName').value;
    const address = document.getElementById('address').value;
    const city = document.getElementById('city').value;
    const state = document.getElementById('state').value;
    
    document.getElementById('shipping-address-review').innerHTML = `
        <p><strong>${firstName} ${lastName}</strong></p>
        <p>${address}</p>
        <p>${city}, ${state}</p>
    `;
    
    // Update payment method review
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
    const paymentText = {
        'card': 'Credit/Debit Card',
        'bkash': 'bKash',
        'nagad': 'Nagad',
        'cod': 'Cash on Delivery'
    };
    
    document.getElementById('payment-method-review').innerHTML = `
        <p><strong>${paymentText[paymentMethod]}</strong></p>
    `;
}

// Payment method change handler
document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', function() {
        // Hide all payment details
        document.querySelectorAll('.payment-details').forEach(detail => {
            detail.style.display = 'none';
        });
        
        // Show relevant payment details
        const method = this.value;
        if (method === 'card') {
            document.getElementById('card-details').style.display = 'block';
        } else if (method === 'bkash' || method === 'nagad') {
            document.getElementById('mobile-payment-details').style.display = 'block';
        } else if (method === 'cod') {
            document.getElementById('cod-details').style.display = 'block';
        }
        
        // Update shipping cost for COD
        updateShippingCost(method);
    });
});

function updateShippingCost(paymentMethod) {
    const baseShipping = <?php echo $shipping; ?>;
    const codFee = paymentMethod === 'cod' ? 50 : 0;
    const totalShipping = baseShipping + codFee;
    
    document.getElementById('orderShipping').textContent = totalShipping === 0 ? 'Free' : `৳${totalShipping.toLocaleString('bn-BD')}`;
    
    // Update total
    const subtotal = <?php echo $subtotal; ?>;
    const tax = <?php echo $tax; ?>;
    const newTotal = subtotal + totalShipping + tax;
    
    document.getElementById('orderTotal').textContent = `৳${newTotal.toLocaleString('bn-BD')}`;
}

// Form submission
document.getElementById('checkoutForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    if (!document.getElementById('agreeTerms').checked) {
        showNotification('Please agree to the terms and conditions', 'error');
        return;
    }
    
    const formData = new FormData(this);
    formData.append('action', 'process');
    
    // Add shipping address
    const shippingAddress = `${formData.get('first_name')} ${formData.get('last_name')}\n${formData.get('address')}\n${formData.get('city')}, ${formData.get('state')} ${formData.get('zip_code')}`;
    formData.append('shipping_address', shippingAddress);
    
    try {
        document.getElementById('submitBtn').disabled = true;
        document.getElementById('submitBtn').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        
        const response = await fetch('api/payment.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification(result.message, 'success');
            setTimeout(() => {
                window.location.href = `index.php?page=order-success&order_id=${result.order_id}`;
            }, 2000);
        } else {
            showNotification(result.message, 'error');
            document.getElementById('submitBtn').disabled = false;
            document.getElementById('submitBtn').innerHTML = '<i class="fas fa-lock"></i> Place Order';
        }
    } catch (error) {
        showNotification('An error occurred. Please try again.', 'error');
        document.getElementById('submitBtn').disabled = false;
        document.getElementById('submitBtn').innerHTML = '<i class="fas fa-lock"></i> Place Order';
    }
});

// Card number formatting
document.getElementById('cardNumber').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
    let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
    e.target.value = formattedValue;
});

// Expiry date formatting
document.getElementById('expiryDate').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length >= 3) {
        value = value.substring(0, 2) + '/' + value.substring(2, 4);
    }
    e.target.value = value;
});

// Initialize
updateStep();
</script>
