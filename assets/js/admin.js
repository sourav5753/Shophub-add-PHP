// Admin Dashboard Management System
class AdminManager {
    constructor() {
        this.currentPage = 'dashboard';
        this.products = [];
        this.orders = [];
        this.users = [];
        this.stats = {};
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.loadDashboardData();
        this.initializeCharts();
        this.setupDataTables();
    }

    setupEventListeners() {
        // Sidebar navigation
        document.querySelectorAll('.admin-nav a').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const page = link.dataset.page;
                this.navigateToPage(page);
            });
        });

        // Product form submission
        const productForm = document.getElementById('productForm');
        if (productForm) {
            productForm.addEventListener('submit', (e) => this.handleProductSubmit(e));
        }

        // Order status updates
        document.addEventListener('change', (e) => {
            if (e.target.matches('.order-status-select')) {
                this.updateOrderStatus(e.target.dataset.orderId, e.target.value);
            }
        });

        // Bulk actions
        document.getElementById('bulkActionBtn')?.addEventListener('click', () => {
            this.handleBulkAction();
        });

        // Search functionality
        document.getElementById('adminSearch')?.addEventListener('input', (e) => {
            this.handleSearch(e.target.value);
        });

        // File upload for product images
        document.getElementById('productImage')?.addEventListener('change', (e) => {
            this.handleImageUpload(e);
        });

        // Quick stats refresh
        document.getElementById('refreshStats')?.addEventListener('click', () => {
            this.refreshDashboardStats();
        });
    }

    navigateToPage(page) {
        // Update active nav item
        document.querySelectorAll('.admin-nav a').forEach(link => {
            link.classList.remove('active');
        });
        document.querySelector(`[data-page="${page}"]`)?.classList.add('active');

        // Hide all content sections
        document.querySelectorAll('.admin-content-section').forEach(section => {
            section.style.display = 'none';
        });

        // Show selected section
        document.getElementById(`${page}Section`)?.style.setProperty('display', 'block');

        this.currentPage = page;
        this.loadPageData(page);
    }

    async loadDashboardData() {
        try {
            const response = await fetch('api/admin.php?action=dashboard_stats');
            const result = await response.json();
            
            if (result.success) {
                this.stats = result.stats;
                this.updateDashboardStats();
            }
        } catch (error) {
            console.error('Dashboard data load error:', error);
            this.showNotification('Failed to load dashboard data', 'error');
        }
    }

    async loadPageData(page) {
        switch (page) {
            case 'products':
                await this.loadProducts();
                break;
            case 'orders':
                await this.loadOrders();
                break;
            case 'users':
                await this.loadUsers();
                break;
            case 'analytics':
                await this.loadAnalytics();
                break;
        }
    }

    async loadProducts() {
        try {
            const response = await fetch('api/admin.php?action=get_products');
            const result = await response.json();
            
            if (result.success) {
                this.products = result.products;
                this.updateProductsTable();
            }
        } catch (error) {
            console.error('Products load error:', error);
            this.showNotification('Failed to load products', 'error');
        }
    }

    async loadOrders() {
        try {
            const response = await fetch('api/admin.php?action=get_orders');
            const result = await response.json();
            
            if (result.success) {
                this.orders = result.orders;
                this.updateOrdersTable();
            }
        } catch (error) {
            console.error('Orders load error:', error);
            this.showNotification('Failed to load orders', 'error');
        }
    }

    async loadUsers() {
        try {
            const response = await fetch('api/admin.php?action=get_users');
            const result = await response.json();
            
            if (result.success) {
                this.users = result.users;
                this.updateUsersTable();
            }
        } catch (error) {
            console.error('Users load error:', error);
            this.showNotification('Failed to load users', 'error');
        }
    }

    updateDashboardStats() {
        document.getElementById('totalOrders')?.textContent = this.stats.total_orders || 0;
        document.getElementById('totalRevenue')?.textContent = this.formatPrice(this.stats.total_revenue || 0);
        document.getElementById('totalProducts')?.textContent = this.stats.total_products || 0;
        document.getElementById('totalUsers')?.textContent = this.stats.total_users || 0;
        document.getElementById('pendingOrders')?.textContent = this.stats.pending_orders || 0;
        document.getElementById('lowStockProducts')?.textContent = this.stats.low_stock || 0;
    }

    updateProductsTable() {
        const tbody = document.querySelector('#productsTable tbody');
        if (!tbody) return;

        tbody.innerHTML = this.products.map(product => `
            <tr>
                <td>
                    <input type="checkbox" class="bulk-select" value="${product.id}">
                </td>
                <td>
                    <div class="product-cell">
                        <img src="${product.image}" alt="${product.name}" class="product-thumb">
                        <div>
                            <strong>${product.name}</strong>
                            <br>
                            <small>ID: ${product.id}</small>
                        </div>
                    </div>
                </td>
                <td>${product.category_name || 'Uncategorized'}</td>
                <td>${this.formatPrice(product.price)}</td>
                <td>
                    <span class="stock-badge ${product.stock_quantity < 10 ? 'low-stock' : ''}">
                        ${product.stock_quantity}
                    </span>
                </td>
                <td>
                    <span class="status-badge ${product.status}">${product.status}</span>
                </td>
                <td>
                    <div class="action-buttons">
                        <button onclick="adminManager.editProduct(${product.id})" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="adminManager.deleteProduct(${product.id})" class="btn btn-sm btn-danger">
                            <i class="fas fa-trash"></i>
                        </button>
                        <button onclick="adminManager.duplicateProduct(${product.id})" class="btn btn-sm btn-secondary">
                            <i class="fas fa-copy"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    updateOrdersTable() {
        const tbody = document.querySelector('#ordersTable tbody');
        if (!tbody) return;

        tbody.innerHTML = this.orders.map(order => `
            <tr>
                <td>
                    <strong>#${order.id}</strong>
                    <br>
                    <small>${this.formatDate(order.created_at)}</small>
                </td>
                <td>
                    <div class="customer-cell">
                        <strong>${order.customer_name}</strong>
                        <br>
                        <small>${order.customer_email}</small>
                    </div>
                </td>
                <td>${this.formatPrice(order.total_amount)}</td>
                <td>
                    <select class="order-status-select" data-order-id="${order.id}">
                        <option value="pending" ${order.status === 'pending' ? 'selected' : ''}>Pending</option>
                        <option value="processing" ${order.status === 'processing' ? 'selected' : ''}>Processing</option>
                        <option value="shipped" ${order.status === 'shipped' ? 'selected' : ''}>Shipped</option>
                        <option value="delivered" ${order.status === 'delivered' ? 'selected' : ''}>Delivered</option>
                        <option value="cancelled" ${order.status === 'cancelled' ? 'selected' : ''}>Cancelled</option>
                    </select>
                </td>
                <td>
                    <span class="payment-badge ${order.payment_status}">
                        ${order.payment_status}
                    </span>
                </td>
                <td>
                    <div class="action-buttons">
                        <button onclick="adminManager.viewOrder(${order.id})" class="btn btn-sm btn-primary">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button onclick="adminManager.printInvoice(${order.id})" class="btn btn-sm btn-secondary">
                            <i class="fas fa-print"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    updateUsersTable() {
        const tbody = document.querySelector('#usersTable tbody');
        if (!tbody) return;

        tbody.innerHTML = this.users.map(user => `
            <tr>
                <td>
                    <div class="user-cell">
                        <div class="user-avatar">
                            ${user.full_name.charAt(0).toUpperCase()}
                        </div>
                        <div>
                            <strong>${user.full_name}</strong>
                            <br>
                            <small>@${user.username}</small>
                        </div>
                    </div>
                </td>
                <td>${user.email}</td>
                <td>${user.phone || 'N/A'}</td>
                <td>
                    <span class="role-badge ${user.role}">${user.role}</span>
                </td>
                <td>${this.formatDate(user.created_at)}</td>
                <td>
                    <div class="action-buttons">
                        <button onclick="adminManager.editUser(${user.id})" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="adminManager.deleteUser(${user.id})" class="btn btn-sm btn-danger">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    async handleProductSubmit(e) {
        e.preventDefault();
        
        const form = e.target;
        const submitBtn = form.querySelector('button[type="submit"]');
        const formData = new FormData(form);
        
        try {
            this.setLoadingState(submitBtn, true);
            
            const isEdit = formData.get('product_id');
            formData.append('action', isEdit ? 'update_product' : 'create_product');
            
            const response = await fetch('api/admin.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.showNotification(
                    isEdit ? 'Product updated successfully!' : 'Product created successfully!',
                    'success'
                );
                this.closeModal('productModal');
                this.loadProducts();
                form.reset();
            } else {
                this.showNotification(result.message, 'error');
            }
        } catch (error) {
            console.error('Product submit error:', error);
            this.showNotification('Failed to save product', 'error');
        } finally {
            this.setLoadingState(submitBtn, false);
        }
    }

    async updateOrderStatus(orderId, status) {
        try {
            const formData = new FormData();
            formData.append('action', 'update_order_status');
            formData.append('order_id', orderId);
            formData.append('status', status);
            
            const response = await fetch('api/admin.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.showNotification('Order status updated!', 'success');
                this.loadOrders();
            } else {
                this.showNotification(result.message, 'error');
            }
        } catch (error) {
            console.error('Order status update error:', error);
            this.showNotification('Failed to update order status', 'error');
        }
    }

    async deleteProduct(productId) {
        if (!confirm('Are you sure you want to delete this product?')) {
            return;
        }
        
        try {
            const formData = new FormData();
            formData.append('action', 'delete_product');
            formData.append('product_id', productId);
            
            const response = await fetch('api/admin.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.showNotification('Product deleted successfully!', 'success');
                this.loadProducts();
            } else {
                this.showNotification(result.message, 'error');
            }
        } catch (error) {
            console.error('Product delete error:', error);
            this.showNotification('Failed to delete product', 'error');
        }
    }

    async editProduct(productId) {
        try {
            const response = await fetch(`api/admin.php?action=get_product&id=${productId}`);
            const result = await response.json();
            
            if (result.success) {
                this.populateProductForm(result.product);
                this.openModal('productModal');
            } else {
                this.showNotification(result.message, 'error');
            }
        } catch (error) {
            console.error('Product edit error:', error);
            this.showNotification('Failed to load product', 'error');
        }
    }

    populateProductForm(product) {
        const form = document.getElementById('productForm');
        if (!form) return;
        
        form.querySelector('[name="product_id"]').value = product.id;
        form.querySelector('[name="name"]').value = product.name;
        form.querySelector('[name="description"]').value = product.description;
        form.querySelector('[name="price"]').value = product.price;
        form.querySelector('[name="original_price"]').value = product.original_price || '';
        form.querySelector('[name="category_id"]').value = product.category_id;
        form.querySelector('[name="stock_quantity"]').value = product.stock_quantity;
        form.querySelector('[name="status"]').value = product.status;
        
        if (product.image) {
            const preview = form.querySelector('.image-preview');
            if (preview) {
                preview.innerHTML = `<img src="${product.image}" alt="Product Image">`;
            }
        }
    }

    async duplicateProduct(productId) {
        try {
            const formData = new FormData();
            formData.append('action', 'duplicate_product');
            formData.append('product_id', productId);
            
            const response = await fetch('api/admin.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.showNotification('Product duplicated successfully!', 'success');
                this.loadProducts();
            } else {
                this.showNotification(result.message, 'error');
            }
        } catch (error) {
            console.error('Product duplicate error:', error);
            this.showNotification('Failed to duplicate product', 'error');
        }
    }

    async viewOrder(orderId) {
        try {
            const response = await fetch(`api/admin.php?action=get_order&id=${orderId}`);
            const result = await response.json();
            
            if (result.success) {
                this.showOrderDetails(result.order);
            } else {
                this.showNotification(result.message, 'error');
            }
        } catch (error) {
            console.error('Order view error:', error);
            this.showNotification('Failed to load order', 'error');
        }
    }

    showOrderDetails(order) {
        const modal = document.createElement('div');
        modal.className = 'modal active';
        modal.innerHTML = `
            <div class="modal-content order-details-modal">
                <div class="modal-header">
                    <h3>Order #${order.id}</h3>
                    <button class="modal-close" onclick="this.closest('.modal').remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="order-info-grid">
                        <div class="order-customer">
                            <h4>Customer Information</h4>
                            <p><strong>Name:</strong> ${order.customer_name}</p>
                            <p><strong>Email:</strong> ${order.customer_email}</p>
                            <p><strong>Phone:</strong> ${order.customer_phone}</p>
                        </div>
                        <div class="order-details">
                            <h4>Order Details</h4>
                            <p><strong>Date:</strong> ${this.formatDate(order.created_at)}</p>
                            <p><strong>Status:</strong> <span class="status-badge ${order.status}">${order.status}</span></p>
                            <p><strong>Payment:</strong> <span class="payment-badge ${order.payment_status}">${order.payment_status}</span></p>
                            <p><strong>Total:</strong> ${this.formatPrice(order.total_amount)}</p>
                        </div>
                    </div>
                    <div class="order-items">
                        <h4>Order Items</h4>
                        <table class="order-items-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${order.items.map(item => `
                                    <tr>
                                        <td>
                                            <div class="order-item-product">
                                                <img src="${item.image}" alt="${item.name}">
                                                <span>${item.name}</span>
                                            </div>
                                        </td>
                                        <td>${this.formatPrice(item.price)}</td>
                                        <td>${item.quantity}</td>
                                        <td>${this.formatPrice(item.price * item.quantity)}</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                    <div class="shipping-address">
                        <h4>Shipping Address</h4>
                        <p>${order.shipping_address}</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button onclick="adminManager.printInvoice(${order.id})" class="btn btn-primary">
                        <i class="fas fa-print"></i> Print Invoice
                    </button>
                    <button onclick="this.closest('.modal').remove()" class="btn btn-secondary">Close</button>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
    }

    printInvoice(orderId) {
        window.open(`api/admin.php?action=print_invoice&order_id=${orderId}`, '_blank');
    }

    handleBulkAction() {
        const selectedItems = document.querySelectorAll('.bulk-select:checked');
        const action = document.getElementById('bulkAction')?.value;
        
        if (selectedItems.length === 0) {
            this.showNotification('Please select items first', 'warning');
            return;
        }
        
        if (!action) {
            this.showNotification('Please select an action', 'warning');
            return;
        }
        
        const ids = Array.from(selectedItems).map(item => item.value);
        this.performBulkAction(action, ids);
    }

    async performBulkAction(action, ids) {
        try {
            const formData = new FormData();
            formData.append('action', 'bulk_action');
            formData.append('bulk_action', action);
            formData.append('ids', JSON.stringify(ids));
            
            const response = await fetch('api/admin.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                this.showNotification(`Bulk action completed: ${result.affected} items updated`, 'success');
                this.loadPageData(this.currentPage);
            } else {
                this.showNotification(result.message, 'error');
            }
        } catch (error) {
            console.error('Bulk action error:', error);
            this.showNotification('Failed to perform bulk action', 'error');
        }
    }

    handleSearch(query) {
        if (query.length < 2) {
            this.loadPageData(this.currentPage);
            return;
        }
        
        // Implement search based on current page
        switch (this.currentPage) {
            case 'products':
                this.searchProducts(query);
                break;
            case 'orders':
                this.searchOrders(query);
                break;
            case 'users':
                this.searchUsers(query);
                break;
        }
    }

    searchProducts(query) {
        const filtered = this.products.filter(product => 
            product.name.toLowerCase().includes(query.toLowerCase()) ||
            product.description.toLowerCase().includes(query.toLowerCase())
        );
        
        this.products = filtered;
        this.updateProductsTable();
    }

    searchOrders(query) {
        const filtered = this.orders.filter(order => 
            order.id.toString().includes(query) ||
            order.customer_name.toLowerCase().includes(query.toLowerCase()) ||
            order.customer_email.toLowerCase().includes(query.toLowerCase())
        );
        
        this.orders = filtered;
        this.updateOrdersTable();
    }

    searchUsers(query) {
        const filtered = this.users.filter(user => 
            user.full_name.toLowerCase().includes(query.toLowerCase()) ||
            user.email.toLowerCase().includes(query.toLowerCase()) ||
            user.username.toLowerCase().includes(query.toLowerCase())
        );
        
        this.users = filtered;
        this.updateUsersTable();
    }

    handleImageUpload(e) {
        const file = e.target.files[0];
        if (!file) return;
        
        // Validate file type
        if (!file.type.startsWith('image/')) {
            this.showNotification('Please select an image file', 'error');
            return;
        }
        
        // Validate file size (5MB max)
        if (file.size > 5 * 1024 * 1024) {
            this.showNotification('Image size must be less than 5MB', 'error');
            return;
        }
        
        // Show preview
        const reader = new FileReader();
        reader.onload = (e) => {
            const preview = document.querySelector('.image-preview');
            if (preview) {
                preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
            }
        };
        reader.readAsDataURL(file);
    }

    async refreshDashboardStats() {
        const refreshBtn = document.getElementById('refreshStats');
        if (refreshBtn) {
            refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        }
        
        await this.loadDashboardData();
        
        if (refreshBtn) {
            refreshBtn.innerHTML = '<i class="fas fa-sync-alt"></i> Refresh';
        }
    }

    initializeCharts() {
        // Sales chart
        this.initSalesChart();
        
        // Orders chart
        this.initOrdersChart();
        
        // Products chart
        this.initProductsChart();
    }

    initSalesChart() {
        const ctx = document.getElementById('salesChart');
        if (!ctx) return;
        
        // This would use Chart.js or another charting library
        // For now, we'll create a simple placeholder
        ctx.innerHTML = '<p>Sales Chart Placeholder</p>';
    }

    initOrdersChart() {
        const ctx = document.getElementById('ordersChart');
        if (!ctx) return;
        
        ctx.innerHTML = '<p>Orders Chart Placeholder</p>';
    }

    initProductsChart() {
        const ctx = document.getElementById('productsChart');
        if (!ctx) return;
        
        ctx.innerHTML = '<p>Products Chart Placeholder</p>';
    }

    setupDataTables() {
        // Initialize data tables with sorting, pagination, etc.
        const tables = document.querySelectorAll('.data-table');
        tables.forEach(table => {
            // Add sorting functionality
            this.addTableSorting(table);
            // Add pagination
            this.addTablePagination(table);
        });
    }

    addTableSorting(table) {
        const headers = table.querySelectorAll('th[data-sort]');
        headers.forEach(header => {
            header.style.cursor = 'pointer';
            header.addEventListener('click', () => {
                const column = header.dataset.sort;
                this.sortTable(table, column);
            });
        });
    }

    sortTable(table, column) {
        // Implement table sorting logic
        console.log('Sorting table by:', column);
    }

    addTablePagination(table) {
        // Implement pagination logic
        console.log('Adding pagination to table');
    }

    openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    }

    closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('active');
            document.body.style.overflow = '';
        }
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

    formatPrice(price) {
        return `৳${parseFloat(price).toLocaleString('bn-BD')}`;
    }

    formatDate(dateString) {
        return new Date(dateString).toLocaleString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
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

    // Export functions
    exportProducts() {
        window.open('api/admin.php?action=export_products&format=csv', '_blank');
    }

    exportOrders() {
        window.open('api/admin.php?action=export_orders&format=csv', '_blank');
    }

    exportUsers() {
        window.open('api/admin.php?action=export_users&format=csv', '_blank');
    }

    // Import functions
    importProducts(file) {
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
                this.showNotification(`Imported ${result.count} products successfully!`, 'success');
                this.loadProducts();
            } else {
                this.showNotification(result.message, 'error');
            }
        })
        .catch(error => {
            console.error('Import error:', error);
            this.showNotification('Failed to import products', 'error');
        });
    }
}

// Initialize admin manager
const adminManager = new AdminManager();

// Global admin functions
window.admin = {
    editProduct: (id) => adminManager.editProduct(id),
    deleteProduct: (id) => adminManager.deleteProduct(id),
    viewOrder: (id) => adminManager.viewOrder(id),
    updateOrderStatus: (id, status) => adminManager.updateOrderStatus(id, status),
    exportProducts: () => adminManager.exportProducts(),
    exportOrders: () => adminManager.exportOrders()
};
