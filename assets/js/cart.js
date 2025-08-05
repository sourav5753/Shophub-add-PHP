// Cart Management System
class CartManager {
    constructor() {
        this.cart = [];
        this.wishlist = [];
        this.isInitialized = false;
        this.init();
    }

    init() {
        this.loadCartFromStorage();
        this.loadWishlistFromStorage();
        this.setupEventListeners();
        this.updateUI();
        this.isInitialized = true;
    }

    setupEventListeners() {
        // Add to cart buttons
        document.addEventListener('click', (e) => {
            if (e.target.matches('.add-to-cart, .add-to-cart *')) {
                const button = e.target.closest('.add-to-cart');
                const productId = button?.dataset.product || button?.dataset.productId;
                if (productId) {
                    e.preventDefault();
                    this.addToCart(productId);
                }
            }
        });

        // Remove from cart buttons
        document.addEventListener('click', (e) => {
            if (e.target.matches('.remove-from-cart, .remove-from-cart *')) {
                const button = e.target.closest('.remove-from-cart');
                const productId = button?.dataset.product || button?.dataset.productId;
                if (productId) {
                    e.preventDefault();
                    this.removeFromCart(productId);
                }
            }
        });

        // Quantity change inputs
        document.addEventListener('change', (e) => {
            if (e.target.matches('.quantity-input')) {
                const productId = e.target.dataset.product || e.target.dataset.productId;
                const quantity = parseInt(e.target.value);
                if (productId && quantity > 0) {
                    this.updateQuantity(productId, quantity);
                }
            }
        });

        // Wishlist toggle buttons
        document.addEventListener('click', (e) => {
            if (e.target.matches('.wishlist-btn, .wishlist-btn *, .wishlist-btn-product, .wishlist-btn-product *')) {
                const button = e.target.closest('.wishlist-btn, .wishlist-btn-product');
                const productId = button?.dataset.product || button?.dataset.productId;
                if (productId) {
                    e.preventDefault();
                    this.toggleWishlist(productId);
                }
            }
        });

        // Cart overlay controls
        const cartBtn = document.getElementById('cartBtn');
        const cartOverlay = document.getElementById('cartOverlay');
        const cartClose = document.getElementById('cartClose');

        if (cartBtn) {
            cartBtn.addEventListener('click', () => this.openCartOverlay());
        }

        if (cartClose) {
            cartClose.addEventListener('click', () => this.closeCartOverlay());
        }

        if (cartOverlay) {
            cartOverlay.addEventListener('click', (e) => {
                if (e.target === cartOverlay) {
                    this.closeCartOverlay();
                }
            });
        }

        // Clear cart button
        document.addEventListener('click', (e) => {
            if (e.target.matches('.clear-cart-btn, .clear-cart-btn *')) {
                e.preventDefault();
                this.clearCart();
            }
        });
    }

    async addToCart(productId, quantity = 1, variants = {}) {
        try {
            // Check if user is logged in for server-side cart
            if (window.authManager && authManager.isAuthenticated) {
                await this.addToServerCart(productId, quantity, variants);
            } else {
                this.addToLocalCart(productId, quantity, variants);
            }
            
            this.updateUI();
            this.showNotification('Product added to cart!', 'success');
        } catch (error) {
            console.error('Add to cart error:', error);
            this.showNotification('Failed to add product to cart', 'error');
        }
    }

    async addToServerCart(productId, quantity, variants) {
        const formData = new FormData();
        formData.append('action', 'add');
        formData.append('product_id', productId);
        formData.append('quantity', quantity);
        formData.append('variants', JSON.stringify(variants));

        const response = await fetch('api/cart.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();
        
        if (!result.success) {
            throw new Error(result.message);
        }

        // Reload cart from server
        await this.loadCartFromServer();
    }

    addToLocalCart(productId, quantity, variants) {
        const existingItemIndex = this.cart.findIndex(item => 
            item.id === productId && 
            JSON.stringify(item.variants) === JSON.stringify(variants)
        );

        if (existingItemIndex > -1) {
            this.cart[existingItemIndex].quantity += quantity;
        } else {
            // Get product details (this would normally come from a product API)
            const product = this.getProductDetails(productId);
            if (product) {
                this.cart.push({
                    id: productId,
                    name: product.name,
                    price: product.price,
                    image: product.image,
                    variants: variants,
                    quantity: quantity
                });
            }
        }

        this.saveCartToStorage();
    }

    async removeFromCart(productId, variants = {}) {
        try {
            if (window.authManager && authManager.isAuthenticated) {
                await this.removeFromServerCart(productId, variants);
            } else {
                this.removeFromLocalCart(productId, variants);
            }
            
            this.updateUI();
            this.showNotification('Product removed from cart', 'info');
        } catch (error) {
            console.error('Remove from cart error:', error);
            this.showNotification('Failed to remove product from cart', 'error');
        }
    }

    async removeFromServerCart(productId, variants) {
        const formData = new FormData();
        formData.append('action', 'remove');
        formData.append('product_id', productId);
        formData.append('variants', JSON.stringify(variants));

        const response = await fetch('api/cart.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();
        
        if (!result.success) {
            throw new Error(result.message);
        }

        await this.loadCartFromServer();
    }

    removeFromLocalCart(productId, variants) {
        this.cart = this.cart.filter(item => 
            !(item.id === productId && 
              JSON.stringify(item.variants) === JSON.stringify(variants))
        );
        this.saveCartToStorage();
    }

    async updateQuantity(productId, quantity, variants = {}) {
        if (quantity <= 0) {
            return this.removeFromCart(productId, variants);
        }

        try {
            if (window.authManager && authManager.isAuthenticated) {
                await this.updateServerQuantity(productId, quantity, variants);
            } else {
                this.updateLocalQuantity(productId, quantity, variants);
            }
            
            this.updateUI();
        } catch (error) {
            console.error('Update quantity error:', error);
            this.showNotification('Failed to update quantity', 'error');
        }
    }

    async updateServerQuantity(productId, quantity, variants) {
        const formData = new FormData();
        formData.append('action', 'update');
        formData.append('product_id', productId);
        formData.append('quantity', quantity);
        formData.append('variants', JSON.stringify(variants));

        const response = await fetch('api/cart.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();
        
        if (!result.success) {
            throw new Error(result.message);
        }

        await this.loadCartFromServer();
    }

    updateLocalQuantity(productId, quantity, variants) {
        const itemIndex = this.cart.findIndex(item => 
            item.id === productId && 
            JSON.stringify(item.variants) === JSON.stringify(variants)
        );

        if (itemIndex > -1) {
            this.cart[itemIndex].quantity = quantity;
            this.saveCartToStorage();
        }
    }

    async clearCart() {
        if (!confirm('Are you sure you want to clear your cart?')) {
            return;
        }

        try {
            if (window.authManager && authManager.isAuthenticated) {
                await this.clearServerCart();
            } else {
                this.clearLocalCart();
            }
            
            this.updateUI();
            this.showNotification('Cart cleared', 'info');
        } catch (error) {
            console.error('Clear cart error:', error);
            this.showNotification('Failed to clear cart', 'error');
        }
    }

    async clearServerCart() {
        const response = await fetch('api/cart.php?action=clear', {
            method: 'POST'
        });

        const result = await response.json();
        
        if (!result.success) {
            throw new Error(result.message);
        }

        this.cart = [];
    }

    clearLocalCart() {
        this.cart = [];
        this.saveCartToStorage();
    }

    async toggleWishlist(productId) {
        try {
            const isInWishlist = this.isInWishlist(productId);
            
            if (window.authManager && authManager.isAuthenticated) {
                await this.toggleServerWishlist(productId);
            } else {
                this.toggleLocalWishlist(productId);
            }
            
            this.updateUI();
            
            const message = isInWishlist ? 
                'Removed from wishlist' : 
                'Added to wishlist';
            this.showNotification(message, 'info');
        } catch (error) {
            console.error('Wishlist toggle error:', error);
            this.showNotification('Failed to update wishlist', 'error');
        }
    }

    async toggleServerWishlist(productId) {
        const formData = new FormData();
        formData.append('action', 'toggle');
        formData.append('product_id', productId);

        const response = await fetch('api/wishlist.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();
        
        if (!result.success) {
            throw new Error(result.message);
        }

        await this.loadWishlistFromServer();
    }

    toggleLocalWishlist(productId) {
        const index = this.wishlist.findIndex(item => item.id === productId);
        
        if (index > -1) {
            this.wishlist.splice(index, 1);
        } else {
            const product = this.getProductDetails(productId);
            if (product) {
                this.wishlist.push({
                    id: productId,
                    name: product.name,
                    price: product.price,
                    image: product.image,
                    addedAt: new Date().toISOString()
                });
            }
        }
        
        this.saveWishlistToStorage();
    }

    isInWishlist(productId) {
        return this.wishlist.some(item => item.id === productId);
    }

    getCartCount() {
        return this.cart.reduce((total, item) => total + item.quantity, 0);
    }

    getWishlistCount() {
        return this.wishlist.length;
    }

    getCartTotal() {
        return this.cart.reduce((total, item) => total + (item.price * item.quantity), 0);
    }

    getCartSubtotal() {
        return this.getCartTotal();
    }

    getShipping() {
        const subtotal = this.getCartSubtotal();
        return subtotal > 5000 ? 0 : 500; // Free shipping over ৳5000
    }

    getTax() {
        return this.getCartSubtotal() * 0.05; // 5% tax
    }

    getFinalTotal() {
        return this.getCartSubtotal() + this.getShipping() + this.getTax();
    }

    updateUI() {
        this.updateCartCount();
        this.updateWishlistCount();
        this.updateCartDisplay();
        this.updateCartSummary();
        this.updateWishlistButtons();
    }

    updateCartCount() {
        const cartCountElements = document.querySelectorAll('.cart-count');
        const count = this.getCartCount();
        
        cartCountElements.forEach(element => {
            element.textContent = count;
            element.style.display = count > 0 ? 'flex' : 'none';
        });
    }

    updateWishlistCount() {
        const wishlistCountElements = document.querySelectorAll('.wishlist-count');
        const count = this.getWishlistCount();
        
        wishlistCountElements.forEach(element => {
            element.textContent = count;
            element.style.display = count > 0 ? 'flex' : 'none';
        });
    }

    updateCartDisplay() {
        const cartItemsContainer = document.getElementById('cartItems');
        if (!cartItemsContainer) return;

        if (this.cart.length === 0) {
            cartItemsContainer.innerHTML = '<p class="empty-cart">Your cart is empty</p>';
            return;
        }

        cartItemsContainer.innerHTML = this.cart.map((item, index) => `
            <div class="cart-item" data-product-id="${item.id}">
                <img src="${item.image}" alt="${item.name}">
                <div class="cart-item-info">
                    <h4>${item.name}</h4>
                    <p>${this.formatPrice(item.price)} x ${item.quantity}</p>
                    ${Object.keys(item.variants).length > 0 ? 
                        `<small>${Object.values(item.variants).join(', ')}</small>` : 
                        ''
                    }
                </div>
                <button class="remove-item" onclick="cartManager.removeFromCart('${item.id}', ${JSON.stringify(item.variants).replace(/"/g, '&quot;')})">
                    ×
                </button>
            </div>
        `).join('');
    }

    updateCartSummary() {
        const subtotalElements = document.querySelectorAll('#cartSubtotal, .cart-subtotal-amount');
        const shippingElements = document.querySelectorAll('#cartShipping, .cart-shipping-amount');
        const taxElements = document.querySelectorAll('#cartTax, .cart-tax-amount');
        const totalElements = document.querySelectorAll('#cartTotal, .cart-total-amount');

        const subtotal = this.getCartSubtotal();
        const shipping = this.getShipping();
        const tax = this.getTax();
        const total = this.getFinalTotal();

        subtotalElements.forEach(el => el.textContent = this.formatPrice(subtotal));
        shippingElements.forEach(el => el.textContent = shipping === 0 ? 'Free' : this.formatPrice(shipping));
        taxElements.forEach(el => el.textContent = this.formatPrice(tax));
        totalElements.forEach(el => el.textContent = this.formatPrice(total));
    }

    updateWishlistButtons() {
        const wishlistButtons = document.querySelectorAll('.wishlist-btn, .wishlist-btn-product');
        
        wishlistButtons.forEach(button => {
            const productId = button.dataset.product || button.dataset.productId;
            const icon = button.querySelector('i');
            
            if (this.isInWishlist(productId)) {
                button.classList.add('in-wishlist');
                if (icon) icon.classList.replace('far', 'fas');
            } else {
                button.classList.remove('in-wishlist');
                if (icon) icon.classList.replace('fas', 'far');
            }
        });
    }

    openCartOverlay() {
        const cartOverlay = document.getElementById('cartOverlay');
        if (cartOverlay) {
            cartOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    }

    closeCartOverlay() {
        const cartOverlay = document.getElementById('cartOverlay');
        if (cartOverlay) {
            cartOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }
    }

    async loadCartFromServer() {
        try {
            const response = await fetch('api/cart.php?action=get');
            const result = await response.json();
            
            if (result.success) {
                this.cart = result.items || [];
            }
        } catch (error) {
            console.error('Load cart from server error:', error);
        }
    }

    async loadWishlistFromServer() {
        try {
            const response = await fetch('api/wishlist.php?action=get');
            const result = await response.json();
            
            if (result.success) {
                this.wishlist = result.items || [];
            }
        } catch (error) {
            console.error('Load wishlist from server error:', error);
        }
    }

    loadCartFromStorage() {
        const savedCart = localStorage.getItem('shophub_cart');
        if (savedCart) {
            try {
                this.cart = JSON.parse(savedCart);
            } catch (error) {
                console.error('Cart parse error:', error);
                this.cart = [];
            }
        }
    }

    loadWishlistFromStorage() {
        const savedWishlist = localStorage.getItem('shophub_wishlist');
        if (savedWishlist) {
            try {
                this.wishlist = JSON.parse(savedWishlist);
            } catch (error) {
                console.error('Wishlist parse error:', error);
                this.wishlist = [];
            }
        }
    }

    saveCartToStorage() {
        localStorage.setItem('shophub_cart', JSON.stringify(this.cart));
    }

    saveWishlistToStorage() {
        localStorage.setItem('shophub_wishlist', JSON.stringify(this.wishlist));
    }

    // Merge local cart with server cart when user logs in
    async syncCartWithServer() {
        if (!this.cart.length) return;

        try {
            for (const item of this.cart) {
                await this.addToServerCart(item.id, item.quantity, item.variants);
            }
            
            // Clear local cart after syncing
            this.cart = [];
            this.saveCartToStorage();
            
            // Load updated cart from server
            await this.loadCartFromServer();
            this.updateUI();
            
            this.showNotification('Cart synced successfully!', 'success');
        } catch (error) {
            console.error('Cart sync error:', error);
            this.showNotification('Failed to sync cart', 'error');
        }
    }

    // Get product details (mock function - replace with actual API call)
    getProductDetails(productId) {
        // This should be replaced with actual product data fetching
        const mockProducts = {
            '1': { name: 'Sample Product', price: 1000, image: '/images/sample.jpg' }
        };
        
        return mockProducts[productId] || null;
    }

    formatPrice(price) {
        return `৳${price.toLocaleString('bn-BD')}`;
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

        // Auto-hide after 3 seconds
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 3000);
    }

    getNotificationIcon(type) {
        switch (type) {
            case 'success': return 'check-circle';
            case 'error': return 'exclamation-circle';
            case 'warning': return 'exclamation-triangle';
            default: return 'info-circle';
        }
    }

    // Quick add to cart with variant selection
    async quickAddToCart(productId, selectedVariants = {}) {
        const product = this.getProductDetails(productId);
        if (!product) {
            this.showNotification('Product not found', 'error');
            return;
        }

        // Check stock availability
        if (product.stock <= 0) {
            this.showNotification('Product is out of stock', 'warning');
            return;
        }

        await this.addToCart(productId, 1, selectedVariants);
    }

    // Buy now functionality
    async buyNow(productId, quantity = 1, variants = {}) {
        await this.addToCart(productId, quantity, variants);
        // Redirect to checkout
        window.location.href = 'index.php?page=checkout';
    }

    // Apply coupon code
    async applyCoupon(couponCode) {
        try {
            const response = await fetch('api/cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'apply_coupon',
                    coupon_code: couponCode
                })
            });

            const result = await response.json();
            
            if (result.success) {
                this.coupon = result.coupon;
                this.updateUI();
                this.showNotification(`Coupon applied! ${result.discount}% off`, 'success');
            } else {
                this.showNotification(result.message, 'error');
            }
        } catch (error) {
            console.error('Apply coupon error:', error);
            this.showNotification('Failed to apply coupon', 'error');
        }
    }

    // Remove coupon
    removeCoupon() {
        this.coupon = null;
        this.updateUI();
        this.showNotification('Coupon removed', 'info');
    }

    // Save for later functionality
    async saveForLater(productId, variants = {}) {
        try {
            await this.removeFromCart(productId, variants);
            // Add to saved items (implement as needed)
            this.showNotification('Item saved for later', 'info');
        } catch (error) {
            console.error('Save for later error:', error);
            this.showNotification('Failed to save item', 'error');
        }
    }
}

// Initialize cart manager
const cartManager = new CartManager();

// Global cart functions for backward compatibility
window.cart = {
    add: (productId, quantity, variants) => cartManager.addToCart(productId, quantity, variants),
    remove: (productId, variants) => cartManager.removeFromCart(productId, variants),
    update: (productId, quantity, variants) => cartManager.updateQuantity(productId, quantity, variants),
    clear: () => cartManager.clearCart(),
    toggle: () => cartManager.openCartOverlay(),
    getCount: () => cartManager.getCartCount(),
    getTotal: () => cartManager.getCartTotal()
};

// Global wishlist functions
window.wishlist = {
    toggle: (productId) => cartManager.toggleWishlist(productId),
    isInWishlist: (productId) => cartManager.isInWishlist(productId),
    getCount: () => cartManager.getWishlistCount()
};

// Sync cart when user logs in
document.addEventListener('userLoggedIn', () => {
    if (cartManager.cart.length > 0) {
        cartManager.syncCartWithServer();
    }
});
