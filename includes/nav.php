<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Reset & Base */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.5; color: #333; }
        a { text-decoration: none; color: inherit; }

        /* Header ── fixed gradient */
        .header {
            /* fallback */
            background: #2d3748;
            /* modern gradient */
            background: linear-gradient(135deg, #4a90e2 0%, #2d3748 70%);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .header .container { display: flex; align-items: center; justify-content: space-between; padding: 1rem; max-width: 1200px; margin: 0 auto; }
        .logo h1 { font-size: 1.75rem; font-weight: 700; color: #fff; }
        .logo span { display: block; font-size: 0.875rem; color: #e2e8f0; }

        /* Nav Actions */
        .nav-actions { display: flex; align-items: center; gap: 1rem; }
        .nav-actions button, .nav-actions a.auth-btn, .nav-actions a.admin-btn {
            background: none; border: none; cursor: pointer; font-size: 1rem;
            display: flex; align-items: center; gap: 0.5rem; color: #fff;
        }
        .nav-actions .auth-btn {
            padding: 0.5rem 1rem; border: 1px solid #fff;
            border-radius: 4px; transition: background 0.2s, color 0.2s;
        }
        .nav-actions .auth-btn:hover { background: #fff; color: #2d3748; }

        .nav-actions .wishlist-btn, .nav-actions .cart-btn {
            position: relative; font-size: 1.25rem; padding: 0.5rem;
            border-radius: 50%; transition: background 0.2s; color: #fff;
        }
        .nav-actions .wishlist-btn:hover, .nav-actions .cart-btn:hover { background: rgba(255,255,255,0.15); }
        .nav-actions .wishlist-count, .nav-actions .cart-count {
            position: absolute; top: 0; right: 0; background: #e74c3c;
            color: #fff; font-size: 0.75rem; width: 1.25rem; height: 1.25rem;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
        }

        .user-menu { display: flex; align-items: center; gap: 1rem; }
        .user-menu span { font-weight: 500; }

        /* Drawer & Overlays */
        .nav-drawer, .search-overlay, .cart-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.6); opacity: 0; visibility: hidden;
            transition: opacity 0.3s, visibility 0.3s; z-index: 999;
        }
        .nav-drawer.active, .search-overlay.active, .cart-overlay.active {
            opacity: 1; visibility: visible;
        }

        /* Drawer */
        .nav-drawer .drawer-header {
            /* fallback */
            background: #63b3ed;
            /* gradient matching header */
            background: linear-gradient(135deg, #63b3ed 0%, #2d3748 80%);
            padding: 1rem; display: flex; justify-content: space-between; align-items: center;
            color: #fff;
        }
        .nav-drawer .category-list {
            list-style: none; background: #fff; padding: 1rem;
            height: calc(100% - 64px); overflow-y: auto;
        }
        .nav-drawer .category-list li { margin-bottom: 0.75rem; }
        .nav-drawer .category-list li a {
            display: flex; align-items: center; gap: 0.75rem; padding: 0.5rem;
            border-radius: 4px; transition: background 0.2s; color: #2c3e50;
        }
        .nav-drawer .category-list li a:hover { background: rgba(44,62,80,0.05); }

        /* Search */
        .search-overlay .search-container {
            position: absolute; top: 40%; left: 50%; transform: translate(-50%, -50%);
            display: flex; gap: 0.5rem; width: 90%; max-width: 500px;
        }
        .search-container input {
            flex: 1; padding: 0.75rem 1rem; border: none; border-radius: 4px; font-size: 1rem;
        }
        .search-container button {
            background: #2d3748; color: #fff; border: none; padding: 0 1rem;
            border-radius: 4px; cursor: pointer; font-size: 1.1rem;
        }

        /* Cart */
        .cart-overlay .cart-sidebar {
            position: absolute; top: 0; right: -100%; width: 320px; height: 100%;
            background: #fff; display: flex; flex-direction: column; transition: right 0.3s;
        }
        .cart-overlay.active .cart-sidebar { right: 0; }
        .cart-header {
            padding: 1rem; background: #f5f5f5; display: flex; justify-content: space-between; align-items: center;
        }
        .cart-items { flex: 1; overflow-y: auto; padding: 1rem; }
        .empty-cart { text-align: center; color: #7f8c8d; }
        .cart-footer { padding: 1rem; border-top: 1px solid #e0e0e0; }
        .cart-summary div { display: flex; justify-content: space-between; margin-bottom: 0.5rem; }
        .cart-actions { display: flex; gap: 0.5rem; margin-top: 1rem; }
        .view-cart-btn, .checkout-btn {
            flex: 1; text-align: center; padding: 0.75rem; border-radius: 4px; font-weight: 600;
        }
        .view-cart-btn { background: #f5f5f5; color: #2c3e50; }
        .checkout-btn { background: #e67e22; color: #fff; }

        /* Responsive */
        @media (max-width: 768px) {
            .header .container { flex-direction: column; align-items: flex-start; gap: 0.75rem; }
            .nav-actions { gap: 0.5rem; }
            .search-container { flex-direction: column; }
            .cart-overlay .cart-sidebar { width: 100%; }
        }
        @media (max-width: 480px) {
            .logo h1 { font-size: 1.5rem; }
            .nav-actions .auth-btn { padding: 0.4rem 0.8rem; font-size: 0.9rem; }
        }
    </style>
</head>
<body>

<header class="header">
    <div class="container">
        <div class="logo">
            <h1><a href="index.php">ShopHub</a></h1>
            <span>Premium Shopping Experience</span>
        </div>
        <div class="nav-actions">
            <button class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
                <span>Menu</span>
            </button>
            <button class="search-toggle" id="searchToggle">
                <i class="fas fa-search"></i>
            </button>
            <?php if (isLoggedIn()): ?>
                <div class="user-menu">
                    <span>Hi, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="api/auth.php?action=logout" class="auth-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </div>
            <?php else: ?>
                <a href="index.php?page=login" class="auth-btn">
                    <i class="fas fa-user"></i>
                    <span>Sign In</span>
                </a>
            <?php endif; ?>
            <button class="wishlist-btn" onclick="toggleWishlist()">
                <i class="fas fa-heart"></i>
                <span class="wishlist-count" id="wishlistCount">0</span>
            </button>
            <button class="cart-btn" id="cartBtn">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-count" id="cartCount">0</span>
            </button>
            <?php if (isAdmin()): ?>
                <a href="index.php?page=admin" class="admin-btn">
                    <i class="fas fa-cog"></i>
                    <span>Admin</span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>

<nav class="nav-drawer" id="navDrawer">
    <div class="drawer-header">
        <h3>Categories</h3>
        <button class="drawer-close" id="drawerClose">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <ul class="category-list">
        <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
        <li><a href="index.php?page=products&category=electronics"><i class="fas fa-laptop"></i> Electronics</a></li>
        <li><a href="index.php?page=products&category=fashion"><i class="fas fa-tshirt"></i> Fashion</a></li>
        <li><a href="index.php?page=products&category=home"><i class="fas fa-home"></i> Home & Garden</a></li>
        <li><a href="index.php?page=products&category=sports"><i class="fas fa-dumbbell"></i> Sports</a></li>
        <li><a href="index.php?page=products&category=books"><i class="fas fa-book"></i> Books</a></li>
        <li><a href="index.php?page=products&category=beauty"><i class="fas fa-spa"></i> Beauty</a></li>
    </ul>
</nav>

<div class="search-overlay" id="searchOverlay">
    <div class="search-container">
        <input type="text" id="searchInput" placeholder="Search products...">
        <button class="search-btn" onclick="performSearch()">
            <i class="fas fa-search"></i>
        </button>
        <button class="search-close" id="searchClose">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>

<div class="cart-overlay" id="cartOverlay">
    <div class="cart-sidebar">
        <div class="cart-header">
            <h3>Shopping Cart</h3>
            <button class="cart-close" id="cartClose">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="cart-items" id="cartItems">
            <p class="empty-cart">Your cart is empty</p>
        </div>
        <div class="cart-footer">
            <div class="cart-summary">
                <div class="cart-subtotal">
                    <span>Subtotal:</span>
                    <span id="cartSubtotal">৳0</span>
                </div>
                <div class="cart-shipping">
                    <span>Shipping:</span>
                    <span>Free</span>
                </div>
                <div class="cart-total">
                    <span>Total:</span>
                    <span id="cartTotal">৳0</span>
                </div>
            </div>
            <div class="cart-actions">
                <a href="index.php?page=cart" class="view-cart-btn">View Cart</a>
                <a href="index.php?page=checkout" class="checkout-btn">Checkout</a>
            </div>
        </div>
    </div>
</div>

<script>
    // Toggle drawer
    const menuToggle = document.getElementById('menuToggle');
    const navDrawer = document.getElementById('navDrawer');
    const drawerClose = document.getElementById('drawerClose');
    menuToggle.addEventListener('click', () => navDrawer.classList.add('active'));
    drawerClose.addEventListener('click', () => navDrawer.classList.remove('active'));

    // Search overlay
    const searchToggle = document.getElementById('searchToggle');
    const searchOverlay = document.getElementById('searchOverlay');
    const searchClose = document.getElementById('searchClose');
    searchToggle.addEventListener('click', () => searchOverlay.classList.add('active'));
    searchClose.addEventListener('click', () => searchOverlay.classList.remove('active'));
    function performSearch() {
        const query = document.getElementById('searchInput').value.trim();
        if (query) window.location.href = `index.php?page=products&search=${encodeURIComponent(query)}`;
    }

    // Cart overlay
    const cartBtn = document.getElementById('cartBtn');
    const cartOverlay = document.getElementById('cartOverlay');
    const cartClose = document.getElementById('cartClose');
    cartBtn.addEventListener('click', () => cartOverlay.classList.add('active'));
    cartClose.addEventListener('click', () => cartOverlay.classList.remove('active'));

    // Wishlist toggle (stub)
    function toggleWishlist() {
        alert('Wishlist feature coming soon!');
    }
</script>

</body>
</html>
