<?php
$page_title = 'Manage Products';

if (!isAdmin()) {
    redirect('index.php?page=login');
}

// Get categories for dropdown
$categories = $db->fetchAll("SELECT * FROM categories ORDER BY name ASC");

// Get products with pagination
$page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? sanitize($_GET['category']) : '';
$status_filter = isset($_GET['status']) ? sanitize($_GET['status']) : '';

// Build query
$sql = "SELECT p.*, c.name as category_name FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id WHERE 1=1";
$params = [];

if ($search) {
    $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
}

if ($category_filter) {
    $sql .= " AND p.category_id = ?";
    $params[] = $category_filter;
}

if ($status_filter) {
    $sql .= " AND p.status = ?";
    $params[] = $status_filter;
}

$sql .= " ORDER BY p.created_at DESC LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;

$products = $db->fetchAll($sql, $params);

// Get total count for pagination
$count_sql = str_replace("SELECT p.*, c.name as category_name FROM products p 
                          LEFT JOIN categories c ON p.category_id = c.id", 
                          "SELECT COUNT(*) as total FROM products p", $sql);
$count_sql = str_replace(" LIMIT ? OFFSET ?", "", $count_sql);
array_pop($params); // Remove offset
array_pop($params); // Remove limit
$total_products = $db->fetch($count_sql, $params)['total'];
$total_pages = ceil($total_products / $limit);
?>

<main class="main-content">
    <div class="container">
        <div class="admin-header">
            <div class="admin-title">
                <h1><i class="fas fa-box"></i> Manage Products</h1>
                <p>Add, edit, and manage your products</p>
            </div>
            <div class="admin-actions">
                <button class="btn btn-primary" onclick="openProductModal()">
                    <i class="fas fa-plus"></i> Add Product
                </button>
                <button class="btn btn-secondary" onclick="exportProducts()">
                    <i class="fas fa-download"></i> Export
                </button>
                <div class="file-upload">
                    <input type="file" id="importFile" accept=".csv,.xlsx" onchange="importProducts(this)">
                    <label for="importFile" class="btn btn-outline">
                        <i class="fas fa-upload"></i> Import
                    </label>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="admin-filters">
            <form method="GET" class="filters-form">
                <input type="hidden" name="page" value="admin">
                <input type="hidden" name="section" value="products">
                
                <div class="filter-group">
                    <input type="text" 
                           name="search" 
                           placeholder="Search products..." 
                           value="<?php echo htmlspecialchars($search); ?>"
                           class="form-control">
                </div>
                
                <div class="filter-group">
                    <select name="category" class="form-control">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>" 
                                    <?php echo $category_filter == $category['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="filter-group">
                    <select name="status" class="form-control">
                        <option value="">All Status</option>
                        <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo $status_filter === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Filter
                </button>
                
                <a href="index.php?page=admin&section=products" class="btn btn-outline">
                    <i class="fas fa-times"></i> Clear
                </a>
            </form>
        </div>

        <!-- Bulk Actions -->
        <div class="bulk-actions">
            <div class="bulk-select-all">
                <input type="checkbox" id="selectAll" onchange="toggleSelectAll(this)">
                <label for="selectAll">Select All</label>
            </div>
            <div class="bulk-actions-controls">
                <select id="bulkAction" class="form-control">
                    <option value="">Bulk Actions</option>
                    <option value="activate">Activate</option>
                    <option value="deactivate">Deactivate</option>
                    <option value="delete">Delete</option>
                    <option value="feature">Feature</option>
                    <option value="unfeature">Remove Feature</option>
                </select>
                <button class="btn btn-secondary" onclick="performBulkAction()">Apply</button>
            </div>
            <div class="bulk-info">
                <span id="selectedCount">0</span> items selected
            </div>
        </div>

        <!-- Products Table -->
        <div class="admin-table-container">
            <table class="admin-table" id="productsTable">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="selectAllHeader"></th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Rating</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="9" class="no-data">
                                <div class="empty-state">
                                    <i class="fas fa-box-open"></i>
                                    <h3>No products found</h3>
                                    <p>Start by adding your first product</p>
                                    <button class="btn btn-primary" onclick="openProductModal()">
                                        <i class="fas fa-plus"></i> Add Product
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <tr data-product-id="<?php echo $product['id']; ?>">
                                <td>
                                    <input type="checkbox" class="product-select" value="<?php echo $product['id']; ?>">
                                </td>
                                <td>
                                    <div class="product-info">
                                        <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                             class="product-thumb">
                                        <div class="product-details">
                                            <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                                            <small>ID: <?php echo $product['id']; ?></small>
                                            <?php if ($product['is_featured']): ?>
                                                <span class="featured-badge">Featured</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="category-badge">
                                        <?php echo htmlspecialchars($product['category_name'] ?: 'Uncategorized'); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="price-info">
                                        <strong><?php echo formatPrice($product['price']); ?></strong>
                                        <?php if ($product['original_price']): ?>
                                            <small class="original-price"><?php echo formatPrice($product['original_price']); ?></small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="stock-badge <?php echo $product['stock_quantity'] < 10 ? 'low-stock' : ''; ?>">
                                        <?php echo $product['stock_quantity']; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge <?php echo $product['status']; ?>">
                                        <?php echo ucfirst($product['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="rating-info">
                                        <div class="stars">
                                            <?php
                                            $rating = $product['rating'];
                                            for ($i = 1; $i <= 5; $i++) {
                                                echo $i <= $rating ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                                            }
                                            ?>
                                        </div>
                                        <small>(<?php echo $product['reviews_count']; ?>)</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="date-info">
                                        <?php echo date('M j, Y', strtotime($product['created_at'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-primary" 
                                                onclick="editProduct(<?php echo $product['id']; ?>)"
                                                title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-info" 
                                                onclick="viewProduct(<?php echo $product['id']; ?>)"
                                                title="View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-success" 
                                                onclick="duplicateProduct(<?php echo $product['id']; ?>)"
                                                title="Duplicate">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" 
                                                onclick="deleteProduct(<?php echo $product['id']; ?>)"
                                                title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <div class="pagination-container">
                <div class="pagination-info">
                    Showing <?php echo $offset + 1; ?> to <?php echo min($offset + $limit, $total_products); ?> 
                    of <?php echo $total_products; ?> products
                </div>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=admin&section=products&p=<?php echo $page - 1; ?>&<?php echo http_build_query($_GET); ?>" 
                           class="pagination-btn">
                            <i class="fas fa-chevron-left"></i> Previous
                        </a>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                        <a href="?page=admin&section=products&p=<?php echo $i; ?>&<?php echo http_build_query($_GET); ?>" 
                           class="pagination-btn <?php echo $i === $page ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                    
                    <?php if ($page < $total_pages): ?>
                        <a href="?page=admin&section=products&p=<?php echo $page + 1; ?>&<?php echo http_build_query($_GET); ?>" 
                           class="pagination-btn">
                            Next <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<!-- Product Modal -->
<div class="modal" id="productModal">
    <div class="modal-content product-modal">
        <div class="modal-header">
            <h3 id="productModalTitle">Add Product</h3>
            <button class="modal-close" onclick="closeProductModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form id="productForm" enctype="multipart/form-data">
            <input type="hidden" name="product_id" id="productId">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="productName">Product Name *</label>
                        <input type="text" name="name" id="productName" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="productCategory">Category *</label>
                        <select name="category_id" id="productCategory" class="form-control" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>">
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="productPrice">Price *</label>
                        <input type="number" name="price" id="productPrice" 
                               class="form-control" step="0.01" min="0" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="productOriginalPrice">Original Price</label>
                        <input type="number" name="original_price" id="productOriginalPrice" 
                               class="form-control" step="0.01" min="0">
                        <small class="form-text">Leave empty if no discount</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="productStock">Stock Quantity *</label>
                        <input type="number" name="stock_quantity" id="productStock" 
                               class="form-control" min="0" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="productStatus">Status *</label>
                        <select name="status" id="productStatus" class="form-control" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="productDescription">Description</label>
                    <textarea name="description" id="productDescription" 
                              class="form-control" rows="4"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="productImage">Product Image</label>
                    <input type="file" name="image" id="productImage" 
                           class="form-control" accept="image/*">
                    <div class="image-preview" id="imagePreview"></div>
                </div>
                
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_featured" id="productFeatured">
                        <span class="checkmark"></span>
                        Featured Product
                    </label>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeProductModal()">
                    Cancel
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Product
                </button>
            </div>
        </form>
    </div>
</div>

<style>
.admin-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 2rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.admin-title h1 {
    font-size: 2rem;
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 0.5rem;
}

.admin-title p {
    color: #718096;
    font-size: 1rem;
}

.admin-actions {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.file-upload {
    position: relative;
}

.file-upload input[type="file"] {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}

.admin-filters {
    background: white;
    padding: 1.5rem;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    margin-bottom: 2rem;
}

.filters-form {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr auto auto;
    gap: 1rem;
    align-items: end;
}

.bulk-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f8fafc;
    padding: 1rem 1.5rem;
    border-radius: 8px;
    margin-bottom: 1rem;
}

.bulk-select-all {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.bulk-actions-controls {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.bulk-actions-controls select {
    min-width: 150px;
}

.bulk-info {
    font-size: 0.9rem;
    color: #718096;
}

.admin-table-container {
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    margin-bottom: 2rem;
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
}

.admin-table th {
    background: #f8fafc;
    padding: 1rem;
    text-align: left;
    font-weight: 600;
    color: #2d3748;
    border-bottom: 1px solid #e2e8f0;
}

.admin-table td {
    padding: 1rem;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}

.admin-table tr:hover {
    background: #f8fafc;
}

.product-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.product-thumb {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 8px;
}

.product-details strong {
    display: block;
    color: #1a202c;
    margin-bottom: 0.25rem;
}

.product-details small {
    color: #718096;
    font-size: 0.8rem;
}

.featured-badge {
    background: linear-gradient(135deg, #38a169 0%, #2f855a 100%);
    color: white;
    padding: 0.125rem 0.5rem;
    border-radius: 12px;
    font-size: 0.7rem;
    font-weight: 600;
    margin-left: 0.5rem;
}

.category-badge {
    background: #ebf8ff;
    color: #3182ce;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
}

.price-info strong {
    display: block;
    color: #1a202c;
    font-size: 1rem;
}

.original-price {
    color: #a0aec0;
    text-decoration: line-through;
    font-size: 0.85rem;
}

.stock-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    background: #c6f6d5;
    color: #2f855a;
}

.stock-badge.low-stock {
    background: #fed7aa;
    color: #c05621;
}

.status-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.status-badge.active {
    background: #c6f6d5;
    color: #2f855a;
}

.status-badge.inactive {
    background: #fed7d7;
    color: #c53030;
}

.rating-info {
    text-align: center;
}

.rating-info .stars {
    display: flex;
    gap: 0.125rem;
    justify-content: center;
    margin-bottom: 0.25rem;
}

.rating-info .stars i {
    color: #f6ad55;
    font-size: 0.8rem;
}

.rating-info small {
    color: #718096;
    font-size: 0.75rem;
}

.date-info {
    color: #718096;
    font-size: 0.9rem;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.no-data {
    text-align: center;
    padding: 4rem 2rem;
}

.empty-state {
    color: #718096;
}

.empty-state i {
    font-size: 3rem;
    color: #cbd5e0;
    margin-bottom: 1rem;
}

.empty-state h3 {
    font-size: 1.5rem;
    color: #2d3748;
    margin-bottom: 0.5rem;
}

.pagination-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 0;
}

.pagination-info {
    color: #718096;
    font-size: 0.9rem;
}

.pagination {
    display: flex;
    gap: 0.5rem;
}

.pagination-btn {
    padding: 0.5rem 1rem;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    text-decoration: none;
    color: #4a5568;
    transition: all 0.3s ease;
}

.pagination-btn:hover {
    border-color: #3182ce;
    color: #3182ce;
}

.pagination-btn.active {
    background: #3182ce;
    border-color: #3182ce;
    color: white;
}

.product-modal .modal-content {
    max-width: 800px;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.image-preview {
    margin-top: 1rem;
    text-align: center;
}

.image-preview img {
    max-width: 200px;
    max-height: 200px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
}

@media (max-width: 768px) {
    .admin-header {
        flex-direction: column;
        align-items: stretch;
    }
    
    .admin-actions {
        justify-content: space-between;
    }
    
    .filters-form {
        grid-template-columns: 1fr;
    }
    
    .bulk-actions {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
    }
    
    .admin-table-container {
        overflow-x: auto;
    }
    
    .admin-table {
        min-width: 800px;
    }
    
    .form-grid {
        grid-template-columns: 1fr;
    }
    
    .pagination-container {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
}
</style>

<script>
let selectedProducts = [];

function openProductModal() {
    document.getElementById('productModalTitle').textContent = 'Add Product';
    document.getElementById('productForm').reset();
    document.getElementById('productId').value = '';
    document.getElementById('imagePreview').innerHTML = '';
    document.getElementById('productModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeProductModal() {
    document.getElementById('productModal').classList.remove('active');
    document.body.style.overflow = '';
}

function editProduct(productId) {
    fetch(`api/admin.php?action=get_product&id=${productId}`)
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                const product = result.product;
                document.getElementById('productModalTitle').textContent = 'Edit Product';
                document.getElementById('productId').value = product.id;
                document.getElementById('productName').value = product.name;
                document.getElementById('productCategory').value = product.category_id;
                document.getElementById('productPrice').value = product.price;
                document.getElementById('productOriginalPrice').value = product.original_price || '';
                document.getElementById('productStock').value = product.stock_quantity;
                document.getElementById('productStatus').value = product.status;
                document.getElementById('productDescription').value = product.description || '';
                document.getElementById('productFeatured').checked = product.is_featured == 1;
                
                if (product.image) {
                    document.getElementById('imagePreview').innerHTML = 
                        `<img src="${product.image}" alt="Product Image">`;
                }
                
                document.getElementById('productModal').classList.add('active');
                document.body.style.overflow = 'hidden';
            } else {
                showNotification(result.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Failed to load product', 'error');
        });
}

function deleteProduct(productId) {
    if (!confirm('Are you sure you want to delete this product?')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('action', 'delete_product');
    formData.append('product_id', productId);
    
    fetch('api/admin.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            showNotification('Product deleted successfully!', 'success');
            location.reload();
        } else {
            showNotification(result.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Failed to delete product', 'error');
    });
}

function duplicateProduct(productId) {
    const formData = new FormData();
    formData.append('action', 'duplicate_product');
    formData.append('product_id', productId);
    
    fetch('api/admin.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            showNotification('Product duplicated successfully!', 'success');
            location.reload();
        } else {
            showNotification(result.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Failed to duplicate product', 'error');
    });
}

function viewProduct(productId) {
    window.open(`index.php?page=product&id=${productId}`, '_blank');
}

function toggleSelectAll(checkbox) {
    const productCheckboxes = document.querySelectorAll('.product-select');
    productCheckboxes.forEach(cb => {
        cb.checked = checkbox.checked;
    });
    updateSelectedCount();
}

function updateSelectedCount() {
    const selectedCheckboxes = document.querySelectorAll('.product-select:checked');
    selectedProducts = Array.from(selectedCheckboxes).map(cb => cb.value);
    document.getElementById('selectedCount').textContent = selectedProducts.length;
}

function performBulkAction() {
    const action = document.getElementById('bulkAction').value;
    
    if (!action) {
        showNotification('Please select an action', 'warning');
        return;
    }
    
    if (selectedProducts.length === 0) {
        showNotification('Please select products first', 'warning');
        return;
    }
    
    if (!confirm(`Are you sure you want to ${action} ${selectedProducts.length} product(s)?`)) {
        return;
    }
    
    const formData = new FormData();
    formData.append('action', 'bulk_action');
    formData.append('bulk_action', action);
    formData.append('product_ids', JSON.stringify(selectedProducts));
    
    fetch('api/admin.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            showNotification(`Bulk action completed: ${result.affected} products updated`, 'success');
            location.reload();
        } else {
            showNotification(result.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Failed to perform bulk action', 'error');
    });
}

function exportProducts() {
    window.open('api/admin.php?action=export_products&format=csv', '_blank');
}

function importProducts(input) {
    const file = input.files[0];
    if (!file) return;
    
    const formData = new FormData();
    formData.append('action', 'import_products');
    formData.append('file', file);
    
    fetch('api/admin.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            showNotification(`Imported ${result.count} products successfully!`, 'success');
            location.reload();
        } else {
            showNotification(result.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Failed to import products', 'error');
    })
    .finally(() => {
        input.value = '';
    });
}

// Product form submission
document.getElementById('productForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    submitBtn.disabled = true;
    
    const formData = new FormData(this);
    const isEdit = formData.get('product_id');
    formData.append('action', isEdit ? 'update_product' : 'create_product');
    
    fetch('api/admin.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            showNotification(
                isEdit ? 'Product updated successfully!' : 'Product created successfully!',
                'success'
            );
            closeProductModal();
            location.reload();
        } else {
            showNotification(result.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Failed to save product', 'error');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});

// Image preview
document.getElementById('productImage').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    
    if (!file.type.startsWith('image/')) {
        showNotification('Please select an image file', 'error');
        return;
    }
    
    if (file.size > 5 * 1024 * 1024) {
        showNotification('Image size must be less than 5MB', 'error');
        return;
    }
    
    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('imagePreview').innerHTML = 
            `<img src="${e.target.result}" alt="Preview">`;
    };
    reader.readAsDataURL(file);
});

// Update selected count when checkboxes change
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('product-select')) {
        updateSelectedCount();
    }
});

// Close modal when clicking outside
document.getElementById('productModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeProductModal();
    }
});

function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notif => notif.remove());

    // Create notification
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas fa-${getNotificationIcon(type)}"></i>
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

function getNotificationIcon(type) {
    switch (type) {
        case 'success': return 'check-circle';
        case 'error': return 'exclamation-circle';
        case 'warning': return 'exclamation-triangle';
        default: return 'info-circle';
    }
}
</script>
