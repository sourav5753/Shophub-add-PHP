// Global variables
let cart = [];
let wishlist = [];
let currentUser = null;

// DOM elements
const menuToggle = document.getElementById("menuToggle");
const navDrawer = document.getElementById("navDrawer");
const drawerClose = document.getElementById("drawerClose");
const searchToggle = document.getElementById("searchToggle");
const searchOverlay = document.getElementById("searchOverlay");
const searchClose = document.getElementById("searchClose");
const cartBtn = document.getElementById("cartBtn");
const cartOverlay = document.getElementById("cartOverlay");
const cartClose = document.getElementById("cartClose");
const cartCount = document.getElementById("cartCount");
const wishlistCount = document.getElementById("wishlistCount");
const cartItems = document.getElementById("cartItems");
const cartTotal = document.getElementById("cartTotal");
const cartSubtotal = document.getElementById("cartSubtotal");

// Initialize the application
document.addEventListener("DOMContentLoaded", () => {
    initializeApp();
});

function initializeApp() {
    setupEventListeners();
    loadCart();
    updateCartCount();
    updateWishlistCount();
}

function setupEventListeners() {
    // Navigation
    menuToggle?.addEventListener("click", toggleNavDrawer);
    drawerClose?.addEventListener("click", closeNavDrawer);

    // Search
    searchToggle?.addEventListener("click", openSearchOverlay);
    searchClose?.addEventListener("click", closeSearchOverlay);

    // Cart
    cartBtn?.addEventListener("click", openCartOverlay);
    cartClose?.addEventListener("click", closeCartOverlay);

    // Close modals on outside click
    document.addEventListener("click", (e) => {
        if (e.target.classList.contains("search-overlay")) closeSearchOverlay();
        if (e.target.classList.contains("cart-overlay")) closeCartOverlay();
    });

    // Add to cart buttons
    document.querySelectorAll(".add-to-cart").forEach((btn) => {
        btn.addEventListener("click", (e) => {
            const productId = e.currentTarget.dataset.product;
            addToCart(productId);
        });
    });
}

// Navigation functions
function toggleNavDrawer() {
    navDrawer?.classList.toggle("active");
    document.body.style.overflow = navDrawer?.classList.contains("active") ? "hidden" : "";
}

function closeNavDrawer() {
    navDrawer?.classList.remove("active");
    document.body.style.overflow = "";
}

function openSearchOverlay() {
    searchOverlay?.classList.add("active");
    document.body.style.overflow = "hidden";
    document.getElementById("searchInput")?.focus();
}

function closeSearchOverlay() {
    searchOverlay?.classList.remove("active");
    document.body.style.overflow = "";
}

function openCartOverlay() {
    cartOverlay?.classList.add("active");
    document.body.style.overflow = "hidden";
    loadCart();
}

function closeCartOverlay() {
    cartOverlay?.classList.remove("active");
    document.body.style.overflow = "";
}

// Cart functions
async function addToCart(productId, quantity = 1) {
    try {
        const formData = new FormData();
        formData.append('action', 'add');
        formData.append('product_id', productId);
        formData.append('quantity', quantity);

        const response = await fetch('api/cart.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            showNotification(result.message, 'success');
            updateCartCount();
            loadCart();
        } else {
            showNotification(result.message, 'error');
        }
    } catch (error) {
        showNotification('Failed to add item to cart', 'error');
    }
}

async function removeFromCart(cartId) {
    try {
        const formData = new FormData();
        formData.append('action', 'remove');
        formData.append('cart_id', cartId);

        const response = await fetch('api/cart.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            showNotification(result.message, 'success');
            loadCart();
            updateCartCount();
        } else {
            showNotification(result.message, 'error');
        }
    } catch (error) {
        showNotification('Failed to remove item', 'error');
    }
}

async function loadCart() {
    try {
        const response = await fetch('api/cart.php?action=get');
        const result = await response.json();

        if (result.success) {
            displayCartItems(result.items);
            updateCartTotal(result.total);
            updateCartCount(result.count);
        }
    } catch (error) {
        console.error('Failed to load cart:', error);
    }
}

function displayCartItems(items) {
    if (!cartItems) return;

    if (items.length === 0) {
        cartItems.innerHTML = '<p class="empty-cart">Your cart is empty</p>';
        return;
    }

    cartItems.innerHTML = items
        .map(
            (item) => `
        <div class="cart-item">
            <img src="${item.image}" alt="${item.name}">
            <div class="cart-item-info">
                <h4>${item.name}</h4>
                <p>৳${item.price.toLocaleString("bn-BD")} x ${item.quantity}</p>
                <small>Subtotal: ৳${item.subtotal.toLocaleString("bn-BD")}</small>
            </div>
            <button class="remove-item" onclick="removeFromCart(${item.id})">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `
        )
        .join("");
}

function updateCartTotal(total) {
    if (cartTotal) cartTotal.textContent = `৳${total.toLocaleString("bn-BD")}`;
    if (cartSubtotal) cartSubtotal.textContent = `৳${total.toLocaleString("bn-BD")}`;
}

function updateCartCount(count = 0) {
    if (cartCount) cartCount.textContent = count;
}

function updateWishlistCount(count = 0) {
    if (wishlistCount) wishlistCount.textContent = count;
}

// Search function
async function performSearch() {
    const query = document.getElementById("searchInput")?.value;
    if (!query) return;

    try {
        const response = await fetch(`api/products.php?action=search&q=${encodeURIComponent(query)}`);
        const result = await response.json();

        if (result.success) {
            // Redirect to products page with search results
            window.location.href = `index.php?page=products&search=${encodeURIComponent(query)}`;
        }
    } catch (error) {
        showNotification('Search failed', 'error');
    }
}

// Wishlist functions
function toggleWishlist(productId) {
    // Implementation for wishlist functionality
    showNotification('Wishlist feature coming soon!', 'info');
}

// Quick view function
function quickView(productId) {
    // Implementation for quick view modal
    showNotification('Quick view feature coming soon!', 'info');
}

// Notification function
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    document.body.appendChild(notification);

    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);

    setTimeout(() => {
        notification.style.transform = 'translateX(400px)';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Utility functions
function formatPrice(price) {
    return `৳${price.toLocaleString("bn-BD")}`;
}

function sanitize(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}
