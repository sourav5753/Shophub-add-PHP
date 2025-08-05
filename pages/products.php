<?php
$page_title = 'Products';

// Get category filter
$category = isset($_GET['category']) ? sanitize($_GET['category']) : '';
$search   = isset($_GET['search'])   ? sanitize($_GET['search'])   : '';

// Build query
$sql    = "SELECT p.*, c.name AS category_name
           FROM products p
           LEFT JOIN categories c ON p.category_id = c.id
           WHERE p.status = 'active'";
$params = [];

if ($category) {
    $sql        .= " AND c.name = ?";
    $params[]   = $category;
}

if ($search) {
    $sql        .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $params[]   = "%{$search}%";
    $params[]   = "%{$search}%";
}

$sql .= " ORDER BY p.created_at DESC";

$products   = $db->fetchAll($sql, $params);
$categories = $db->fetchAll("SELECT * FROM categories ORDER BY name ASC");
?>
<main class="main-content">
    <div class="container">
        <div class="products-header">
            <h1><?php echo $category
                ? ucfirst($category) . ' Products'
                : ($search
                    ? 'Search Results for "' . htmlspecialchars($search) . '"'
                    : 'All Products'
                  );
            ?></h1>
            <p>Discover our amazing collection of premium products</p>
        </div>

        <div class="products-filters">
            <div class="filter-section">
                <h3>Categories</h3>
                <div class="category-filters">
                    <a href="index.php?page=products"
                       class="filter-link <?php echo !$category ? 'active' : '' ?>">All</a>
                    <?php foreach ($categories as $cat): ?>
                        <a href="index.php?page=products&category=<?php echo strtolower($cat['name']); ?>"
                           class="filter-link <?php echo strtolower($cat['name']) === $category ? 'active' : '' ?>">
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="sort-section">
                <label for="sortBy">Sort by:</label>
                <select id="sortBy" onchange="sortProducts(this.value)">
                    <option value="newest">Newest</option>
                    <option value="price_low">Price: Low to High</option>
                    <option value="price_high">Price: High to Low</option>
                    <option value="rating">Highest Rating</option>
                    <option value="popularity">Most Popular</option>
                </select>
            </div>

            <div class="view-toggle">
                <button class="view-btn active" onclick="setView('grid')" data-view="grid">
                    <i class="fas fa-th"></i>
                </button>
                <button class="view-btn" onclick="setView('list')" data-view="list">
                    <i class="fas fa-list"></i>
                </button>
            </div>
        </div>

        <div class="products-grid" id="productsGrid">
            <?php if (empty($products)): ?>
                <div class="no-products">
                    <i class="fas fa-search"></i>
                    <h3>No products found</h3>
                    <p>Try adjusting your search or browse our categories</p>
                    <a href="index.php?page=products" class="btn btn-primary">View All Products</a>
                </div>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-card" data-product-id="<?php echo $product['id']; ?>">
                        <div class="product-badges">
                            <?php if ($product['is_featured']): ?>
                                <span class="badge featured">Featured</span>
                            <?php endif; ?>
                            <?php if ($product['original_price'] && $product['original_price'] > $product['price']): ?>
                                <span class="badge discount">
                                    <?php echo round((($product['original_price'] - $product['price']) / $product['original_price']) * 100); ?>% OFF
                                </span>
                            <?php endif; ?>
                            <?php if ($product['stock_quantity'] < 10): ?>
                                <span class="badge limited">Low Stock</span>
                            <?php endif; ?>
                        </div>

                        <div class="product-image-container">
                            <img src="<?php echo htmlspecialchars($product['image']); ?>"
                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                 class="main-image">
                            <div class="product-overlay">
                                <button class="quick-view-btn" onclick="quickView(<?php echo $product['id']; ?>)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="wishlist-btn-product" onclick="toggleWishlist(<?php echo $product['id']; ?>)">
                                    <i class="fas fa-heart"></i>
                                </button>
                                <button class="compare-btn" onclick="addToCompare(<?php echo $product['id']; ?>)">
                                    <i class="fas fa-balance-scale"></i>
                                </button>
                            </div>
                        </div>

                        <div class="product-info">
                            <div class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></div>
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 100)); ?>...</p>

                            <div class="product-rating">
                                <div class="stars">
                                    <?php
                                    $rating = $product['rating'];
                                    for ($i = 1; $i <= 5; $i++) {
                                        echo $i <= $rating
                                            ? '<i class="fas fa-star"></i>'
                                            : '<i class="far fa-star"></i>';
                                    }
                                    ?>
                                </div>
                                <span class="rating-text">(<?php echo $product['rating']; ?>) <?php echo $product['reviews_count']; ?> reviews</span>
                            </div>

                            <div class="price-container">
                                <span class="current-price"><?php echo formatPrice($product['price']); ?></span>
                                <?php if ($product['original_price']): ?>
                                    <span class="original-price"><?php echo formatPrice($product['original_price']); ?></span>
                                    <span class="savings">Save <?php echo round((($product['original_price'] - $product['price']) / $product['original_price']) * 100); ?>%</span>
                                <?php endif; ?>
                            </div>

                            <div class="stock-info">
                                <?php if ($product['stock_quantity'] > 0): ?>
                                    <span class="in-stock">
                                        <i class="fas fa-check-circle"></i>
                                        <?php echo $product['stock_quantity']; ?> in stock
                                    </span>
                                <?php else: ?>
                                    <span class="out-of-stock">
                                        <i class="fas fa-times-circle"></i>
                                        Out of stock
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="product-actions">
                                <?php if ($product['stock_quantity'] > 0): ?>
                                    <button class="add-to-cart primary" onclick="addToCart(<?php echo $product['id']; ?>)">
                                        <i class="fas fa-shopping-cart"></i> Add to Cart
                                    </button>
                                    <button class="buy-now" onclick="buyNow(<?php echo $product['id']; ?>)">
                                        Buy Now
                                    </button>
                                <?php else: ?>
                                    <button class="out-of-stock-btn" disabled>
                                        <i class="fas fa-times"></i> Out of Stock
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="pagination">
            <!-- Pagination will be implemented with JavaScript -->
        </div>
    </div>
</main>

<style>
/* (unchanged CSS from original) */
</style>

<script>
function sortProducts(sortBy) {
    const grid = document.getElementById('productsGrid');
    const products = Array.from(grid.children);

    products.sort((a, b) => {
        switch(sortBy) {
            case 'price_low':
                return getPrice(a) - getPrice(b);
            case 'price_high':
                return getPrice(b) - getPrice(a);
            case 'rating':
                return getRating(b) - getRating(a);
            default:
                return 0;
        }
    });

    products.forEach(product => grid.appendChild(product));
}

function getPrice(element) {
    const priceElement = element.querySelector('.current-price');
    return parseFloat(priceElement.textContent.replace(/[^\d.]/g, ''));
}

function getRating(element) {
    const ratingElement = element.querySelector('.rating-text');
    return parseFloat(ratingElement.textContent.match(/\(([^)]+)\)/)[1]);
}

function setView(view) {
    const grid = document.getElementById('productsGrid');
    const buttons = document.querySelectorAll('.view-btn');

    buttons.forEach(btn => btn.classList.remove('active'));
    document.querySelector(`[data-view="${view}"]`).classList.add('active');

    if (view === 'list') {
        grid.classList.add('list-view');
    } else {
        grid.classList.remove('list-view');
    }
}

function buyNow(productId) {
    addToCart(productId).then(() => {
        window.location.href = 'index.php?page=checkout';
    });
}

function addToCompare(productId) {
    showNotification('Compare feature coming soon!', 'info');
}

// NEW: define addToCart function
function addToCart(productId) {
    return fetch('api/cart.php?action=add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ id: productId, quantity: 1 })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showNotification('Added to cart', 'success');
        } else {
            showNotification(data.message || 'Failed to add to cart', 'error');
        }
        return data;
    })
    .catch(err => {
        showNotification('Error adding to cart', 'error');
        console.error(err);
    });
}

// Optional: showNotification helper
function showNotification(message, type) {
    // Simplest alert; replace with your UI notification code
    alert(message);
}
</script>
