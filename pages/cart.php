<?php
$page_title = 'Shopping Cart';

if (!isLoggedIn()) {
    redirect('index.php?page=login');
}

// Get cart items
$cart_items = $db->fetchAll(
    "SELECT c.*, p.name, p.price, p.image, p.stock_quantity FROM cart c 
     JOIN products p ON c.product_id = p.id 
     WHERE c.user_id = ? ORDER BY c.created_at DESC", 
    [$_SESSION['user_id']]
);

$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$shipping = $subtotal > 5000 ? 0 : 500; // Free shipping over ৳5000
$tax = $subtotal * 0.05; // 5% tax
$total = $subtotal + $shipping + $tax;
?>

<main class="main-content">
    <div class="container">
        <div class="cart-header">
            <h1>Shopping Cart</h1>
            <p><?php echo count($cart_items); ?> item(s) in your cart</p>
        </div>

        <?php if (empty($cart_items)): ?>
            <div class="empty-cart-page">
                <div class="empty-cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h2>Your cart is empty</h2>
                <p>Looks like you haven't added anything to your cart yet</p>
                <a href="index.php?page=products" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Continue Shopping
                </a>
            </div>
        <?php else: ?>
            <div class="cart-content">
                <div class="cart-items-section">
                    <div class="cart-items-header">
                        <h3>Items in Cart</h3>
                        <button class="clear-cart-btn" onclick="clearCart()">
                            <i class="fas fa-trash"></i> Clear Cart
                        </button>
                    </div>

                    <div class="cart-items-list">
                        <?php foreach ($cart_items as $item): ?>
                            <div class="cart-item-row" data-cart-id="<?php echo $item['id']; ?>">
                                <div class="item-image">
                                    <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($item['name']); ?>">
                                </div>

                                <div class="item-details">
                                    <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                                    <p class="item-price"><?php echo formatPrice($item['price']); ?></p>
                                    
                                    <?php if ($item['variant_data']): ?>
                                        <div class="item-variants">
                                            <?php
                                            $variants = json_decode($item['variant_data'], true);
                                            foreach ($variants as $key => $value) {
                                                echo "<span class='variant'>{$key}: {$value}</span>";
                                            }
                                            ?>
                                        </div>
                                    <?php endif; ?>

                                    <div class="stock-status">
                                        <?php if ($item['stock_quantity'] >= $item['quantity']): ?>
                                            <span class="in-stock">
                                                <i class="fas fa-check-circle"></i> In Stock
                                            </span>
                                        <?php else: ?>
                                            <span class="low-stock">
                                                <i class="fas fa-exclamation-triangle"></i> 
                                                Only <?php echo $item['stock_quantity']; ?> left
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="quantity-controls">
                                    <label>Quantity:</label>
                                    <div class="quantity-input">
                                        <button class="quantity-btn" onclick="updateQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] - 1; ?>)">-</button>
                                        <input type="number" value="<?php echo $item['quantity']; ?>" 
                                               min="1" max="<?php echo $item['stock_quantity']; ?>"
                                               onchange="updateQuantity(<?php echo $item['id']; ?>, this.value)">
                                        <button class="quantity-btn" onclick="updateQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] + 1; ?>)">+</button>
                                    </div>
                                </div>

                                <div class="item-subtotal">
                                    <span class="subtotal-label">Subtotal:</span>
                                    <span class="subtotal-amount"><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                                </div>

                                <div class="item-actions">
                                    <button class="save-later-btn" onclick="saveForLater(<?php echo $item['id']; ?>)">
                                        <i class="fas fa-heart"></i> Save for Later
                                    </button>
                                    <button class="remove-item-btn" onclick="removeFromCart(<?php echo $item['id']; ?>)">
                                        <i class="fas fa-trash"></i> Remove
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="cart-summary-section">
                    <div class="cart-summary">
                        <h3>Order Summary</h3>
                        
                        <div class="summary-row">
                            <span>Subtotal (<?php echo count($cart_items); ?> items):</span>
                            <span id="cartSubtotal"><?php echo formatPrice($subtotal); ?></span>
                        </div>
                        
                        <div class="summary-row">
                            <span>Shipping:</span>
                            <span id="cartShipping">
                                <?php echo $shipping > 0 ? formatPrice($shipping) : 'Free'; ?>
                            </span>
                        </div>
                        
                        <div class="summary-row">
                            <span>Tax (5%):</span>
                            <span id="cartTax"><?php echo formatPrice($tax); ?></span>
                        </div>
                        
                        <div class="summary-row total">
                            <span>Total:</span>
                            <span id="cartTotal"><?php echo formatPrice($total); ?></span>
                        </div>

                        <div class="promo-code">
                            <h4>Promo Code</h4>
                            <div class="promo-input">
                                <input type="text" placeholder="Enter promo code" id="promoCode">
                                <button onclick="applyPromoCode()">Apply</button>
                            </div>
                        </div>

                        <div class="cart-actions">
                            <a href="index.php?page=products" class="continue-shopping">
                                <i class="fas fa-arrow-left"></i> Continue Shopping
                            </a>
                            <a href="index.php?page=checkout" class="checkout-btn">
                                <i class="fas fa-lock"></i> Proceed to Checkout
                            </a>
                        </div>
                    </div>

                    <div class="shipping-info">
                        <h4><i class="fas fa-truck"></i> Shipping Information</h4>
                        <ul>
                            <li><i class="fas fa-check"></i> Free shipping on orders over ৳5,000</li>
                            <li><i class="fas fa-check"></i> Standard delivery: 2-5 business days</li>
                            <li><i class="fas fa-check"></i> Express delivery available</li>
                            <li><i class="fas fa-check"></i> Cash on delivery available</li>
                        </ul>
                    </div>

                    <div class="security-badges">
                        <h4><i class="fas fa-shield-alt"></i> Secure Shopping</h4>
                        <div class="badges">
                            <span class="badge-ssl">SSL Secured</span>
                            <span class="badge-money">Money Back Guarantee</span>
                            <span class="badge-support">24/7 Support</span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<style>
.cart-header {
    text-align: center;
    padding: 2rem 0;
    border-bottom: 1px solid #e2e8f0;
    margin-bottom: 3rem;
}

.cart-header h1 {
    font-size: 2.5rem;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 0.5rem;
}

.empty-cart-page {
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.empty-cart-icon i {
    font-size: 4rem;
    color: #cbd5e0;
    margin-bottom: 2rem;
}

.empty-cart-page h2 {
    font-size: 2rem;
    color: #2d3748;
    margin-bottom: 1rem;
}

.cart-content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 3rem;
}

.cart-items-section {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    overflow: hidden;
}

.cart-items-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 2rem;
    border-bottom: 1px solid #e2e8f0;
    background: #f8fafc;
}

.cart-items-header h3 {
    font-size: 1.5rem;
    font-weight: 600;
    color: #1a202c;
}

.clear-cart-btn {
    background: #e53e3e;
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.clear-cart-btn:hover {
    background: #c53030;
}

.cart-item-row {
    display: grid;
    grid-template-columns: 100px 1fr auto auto auto;
    gap: 2rem;
    padding: 2rem;
    border-bottom: 1px solid #f1f5f9;
    align-items: center;
}

.item-image img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
}

.item-details h4 {
    font-size: 1.1rem;
    font-weight: 600;
    color: #1a202c;
    margin-bottom: 0.5rem;
}

.item-price {
    font-size: 1rem;
    font-weight: 600;
    color: #3182ce;
    margin-bottom: 0.5rem;
}

.item-variants {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
}

.variant {
    background: #f1f5f9;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.8rem;
    color: #4a5568;
}

.stock-status {
    font-size: 0.9rem;
}

.in-stock {
    color: #38a169;
}

.low-stock {
    color: #f56500;
}

.quantity-controls label {
    display: block;
    font-weight: 500;
    margin-bottom: 0.5rem;
    color: #4a5568;
}

.quantity-input {
    display: flex;
    align-items: center;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    overflow: hidden;
}

.quantity-btn {
    background: #f8fafc;
    border: none;
    padding: 0.5rem;
    cursor: pointer;
    font-weight: bold;
    transition: background 0.3s ease;
}

.quantity-btn:hover {
    background: #e2e8f0;
}

.quantity-input input {
    border: none;
    text-align: center;
    width: 60px;
    padding: 0.5rem;
    font-weight: 600;
}

.item-subtotal {
    text-align: center;
}

.subtotal-label {
    display: block;
    font-size: 0.9rem;
    color: #718096;
    margin-bottom: 0.25rem;
}

.subtotal-amount {
    font-size: 1.1rem;
    font-weight: 700;
    color: #1a202c;
}

.item-actions {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.save-later-btn,
.remove-item-btn {
    background: none;
    border: none;
    color: #718096;
    cursor: pointer;
    font-size: 0.9rem;
    padding: 0.25rem;
    transition: color 0.3s ease;
}

.save-later-btn:hover {
    color: #3182ce;
}

.remove-item-btn:hover {
    color: #e53e3e;
}

.cart-summary-section {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.cart-summary {
    background: white;
    padding: 2rem;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    height: fit-content;
}

.cart-summary h3 {
    font-size: 1.5rem;
    font-weight: 600;
    color: #1a202c;
    margin-bottom: 1.5rem;
    border-bottom: 1px solid #e2e8f0;
    padding-bottom: 1rem;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 1rem;
    color: #4a5568;
}

.summary-row.total {
    font-size: 1.2rem;
    font-weight: 700;
    color: #1a202c;
    border-top: 1px solid #e2e8f0;
    padding-top: 1rem;
    margin-top: 1rem;
}

.promo-code {
    margin: 2rem 0;
    padding: 1.5rem;
    background: #f8fafc;
    border-radius: 8px;
}

.promo-code h4 {
    font-size: 1rem;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 1rem;
}

.promo-input {
    display: flex;
    gap: 0.5rem;
}

.promo-input input {
    flex: 1;
    padding: 0.75rem;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
}

.promo-input button {
    background: #3182ce;
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
}

.cart-actions {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.continue-shopping {
    text-align: center;
    padding: 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    text-decoration: none;
    color: #4a5568;
    font-weight: 500;
    transition: all 0.3s ease;
}

.continue-shopping:hover {
    border-color: #3182ce;
    color: #3182ce;
}

.checkout-btn {
    background: linear-gradient(135deg, #3182ce 0%, #2c5282 100%);
    color: white;
    text-align: center;
    padding: 1rem;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    font-size: 1.1rem;
    transition: all 0.3s ease;
}

.checkout-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(49, 130, 206, 0.4);
}

.shipping-info,
.security-badges {
    background: white;
    padding: 1.5rem;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.shipping-info h4,
.security-badges h4 {
    font-size: 1.1rem;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 1rem;
}

.shipping-info ul {
    list-style: none;
}

.shipping-info ul li {
    margin-bottom: 0.5rem;
    color: #4a5568;
}

.shipping-info ul li i {
    color: #38a169;
    margin-right: 0.5rem;
}

.badges {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.badges span {
    background: #f1f5f9;
    padding: 0.5rem;
    border-radius: 6px;
    font-size: 0.9rem;
    font-weight: 500;
    color: #4a5568;
    text-align: center;
}

@media (max-width: 1024px) {
    .cart-content {
        grid-template-columns: 1fr;
    }
    
    .cart-item-row {
        grid-template-columns: 80px 1fr;
        gap: 1rem;
    }
    
    .quantity-controls,
    .item-subtotal,
    .item-actions {
        grid-column: 1 / -1;
        margin-top: 1rem;
    }
}

@media (max-width: 768px) {
    .cart-item-row {
        grid-template-columns: 1fr;
        text-align: center;
    }
    
    .item-image {
        justify-self: center;
    }
}
</style>

<script>
async function updateQuantity(cartId, quantity) {
    if (quantity < 1) {
        removeFromCart(cartId);
        return;
    }

    try {
        const formData = new FormData();
        formData.append('action', 'update');
        formData.append('cart_id', cartId);
        formData.append('quantity', quantity);

        const response = await fetch('api/cart.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            location.reload();
        } else {
            showNotification(result.message, 'error');
        }
    } catch (error) {
        showNotification('Failed to update quantity', 'error');
    }
}

async function clearCart() {
    if (!confirm('Are you sure you want to clear your cart?')) return;

    try {
        const response = await fetch('api/cart.php?action=clear', {
            method: 'POST'
        });

        const result = await response.json();

        if (result.success) {
            location.reload();
        } else {
            showNotification(result.message, 'error');
        }
    } catch (error) {
        showNotification('Failed to clear cart', 'error');
    }
}

function saveForLater(cartId) {
    showNotification('Save for later feature coming soon!', 'info');
}

function applyPromoCode() {
    const code = document.getElementById('promoCode').value.trim();
    if (!code) {
        showNotification('Please enter a promo code', 'error');
        return;
    }
    
    showNotification('Promo code feature coming soon!', 'info');
}
</script>
