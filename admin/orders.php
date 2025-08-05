<?php
// admin/orders.php
$page_title = 'Manage Orders';
require_once __DIR__ . '/../includes/admin_header.php';

if (!isAdmin()) {
    redirect('index.php?page=login');
}

// Sanitize input
$search         = $_GET['search'] ?? '';
$status_filter  = $_GET['status'] ?? '';
$payment_filter = $_GET['payment'] ?? '';
$date_from      = $_GET['date_from'] ?? '';
$date_to        = $_GET['date_to'] ?? '';
$page           = max(1, intval($_GET['p'] ?? 1));
$limit          = 20;
$offset         = ($page - 1) * $limit;

// Build base query
$whereClauses = ['1=1'];
$params       = [];

if ($search) {
    $whereClauses[] = "(o.id LIKE ? OR u.full_name LIKE ? OR u.email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($status_filter) {
    $whereClauses[] = "o.status = ?";
    $params[] = $status_filter;
}
if ($payment_filter) {
    $whereClauses[] = "o.payment_status = ?";
    $params[] = $payment_filter;
}
if ($date_from) {
    $whereClauses[] = "DATE(o.created_at) >= ?";
    $params[] = $date_from;
}
if ($date_to) {
    $whereClauses[] = "DATE(o.created_at) <= ?";
    $params[] = $date_to;
}

$where = implode(' AND ', $whereClauses);

// Fetch orders
$sql = "
    SELECT 
        o.id, o.created_at, o.status, o.payment_status, o.total_amount,
        u.full_name AS customer_name, u.email AS customer_email, u.phone AS customer_phone,
        COUNT(oi.id) AS item_count
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    LEFT JOIN order_items oi ON o.id = oi.order_id
    WHERE $where
    GROUP BY o.id
    ORDER BY o.created_at DESC
    LIMIT ? OFFSET ?
";
$paramsForFetch = array_merge($params, [$limit, $offset]);
$orders = $db->fetchAll($sql, $paramsForFetch);

// Total count
$countSql = "
    SELECT COUNT(DISTINCT o.id) AS total
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    WHERE $where
";
$total_orders = $db->fetch($countSql, $params)['total'];
$total_pages  = ceil($total_orders / $limit);

// Stats (last 30 days)
$stats = $db->fetch("
    SELECT
      COUNT(*) AS total_orders,
      SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending_orders,
      SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END) AS processing_orders,
      SUM(CASE WHEN status = 'shipped' THEN 1 ELSE 0 END) AS shipped_orders,
      SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) AS delivered_orders,
      SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) AS cancelled_orders,
      SUM(CASE WHEN payment_status = 'paid' THEN total_amount ELSE 0 END) AS total_revenue
    FROM orders
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
");
?>

<main class="main-content">
  <div class="container">
    <div class="admin-header">
      <div class="admin-title">
        <h1><i class="fas fa-shopping-cart"></i> Manage Orders</h1>
        <p>Track and manage customer orders</p>
      </div>
      <div class="admin-actions">
        <button class="btn btn-secondary" onclick="exportOrders()">
          <i class="fas fa-download"></i> Export Orders
        </button>
        <button class="btn btn-primary" onclick="location.reload()">
          <i class="fas fa-sync-alt"></i> Refresh
        </button>
      </div>
    </div>

    <div class="stats-grid">
      <div class="stat-card"><i class="fas fa-shopping-cart"></i>
        <div><h3><?php echo number_format($stats['total_orders']); ?></h3><p>Total Orders</p></div>
      </div>
      <div class="stat-card"><i class="fas fa-clock"></i>
        <div><h3><?php echo number_format($stats['pending_orders']); ?></h3><p>Pending</p></div>
      </div>
      <div class="stat-card"><i class="fas fa-cog"></i>
        <div><h3><?php echo number_format($stats['processing_orders']); ?></h3><p>Processing</p></div>
      </div>
      <div class="stat-card"><i class="fas fa-truck"></i>
        <div><h3><?php echo number_format($stats['shipped_orders']); ?></h3><p>Shipped</p></div>
      </div>
      <div class="stat-card"><i class="fas fa-check-circle"></i>
        <div><h3><?php echo number_format($stats['delivered_orders']); ?></h3><p>Delivered</p></div>
      </div>
      <div class="stat-card"><i class="fas fa-dollar-sign"></i>
        <div><h3><?php echo formatPrice($stats['total_revenue']); ?></h3><p>Revenue</p></div>
      </div>
    </div>

    <div class="admin-filters">
      <form method="GET" class="filters-form">
        <input type="hidden" name="page" value="admin">
        <input type="hidden" name="section" value="orders">
        <input class="form-control" type="text" name="search" placeholder="Search orders..."
               value="<?php echo htmlspecialchars($search); ?>">
        <select class="form-control" name="status">
          <option value="">All Status</option>
          <?php foreach (['pending','processing','shipped','delivered','cancelled'] as $st): ?>
            <option value="<?php echo $st; ?>" <?php if($status_filter==$st) echo 'selected'; ?>>
              <?php echo ucfirst($st); ?></option>
          <?php endforeach; ?>
        </select>
        <select class="form-control" name="payment">
          <option value="">All Payments</option>
          <?php foreach (['pending','paid','refunded'] as $pm): ?>
            <option value="<?php echo $pm; ?>" <?php if($payment_filter==$pm) echo 'selected'; ?>>
              <?php echo ucfirst($pm); ?></option>
          <?php endforeach; ?>
        </select>
        <input class="form-control" type="date" name="date_from" value="<?php echo $date_from; ?>">
        <input class="form-control" type="date" name="date_to" value="<?php echo $date_to; ?>">
        <button class="btn btn-primary"><i class="fas fa-search"></i> Filter</button>
        <a class="btn btn-outline" href="index.php?page=admin&section=orders"><i class="fas fa-times"></i> Clear</a>
      </form>
    </div>

    <div class="admin-table-container">
      <table class="admin-table" id="ordersTable">
        <thead>
          <tr>
            <th>Order</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
            <th>Payment</th>
            <th>Date</th>
            <th>Items</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($orders)): ?>
            <tr><td colspan="8" class="no-data">
              <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <h3>No orders found</h3>
              </div>
            </td></tr>
          <?php else: foreach ($orders as $o): ?>
            <tr>
              <td>#<?php echo $o['id']; ?></td>
              <td>
                <?php echo htmlspecialchars($o['customer_name']); ?><br>
                <small><?php echo htmlspecialchars($o['customer_email']); ?></small>
              </td>
              <td><?php echo formatPrice($o['total_amount']); ?></td>
              <td>
                <select class="order-status-select" data-order-id="<?php echo $o['id']; ?>"
                        onchange="updateOrderStatus(this.dataset.orderId,this.value)">
                  <?php foreach (['pending','processing','shipped','delivered','cancelled'] as $st): ?>
                    <option value="<?php echo $st; ?>" <?php if($o['status']==$st) echo 'selected'; ?>>
                      <?php echo ucfirst($st); ?></option>
                  <?php endforeach; ?>
                </select>
              </td>
              <td>
                <span class="payment-badge <?php echo $o['payment_status']; ?>">
                  <?php echo ucfirst($o['payment_status']); ?>
                </span>
              </td>
              <td><?php echo date('M j, Y', strtotime($o['created_at'])); ?></td>
              <td><?php echo $o['item_count']; ?></td>
              <td>
                <button class="btn btn-sm btn-primary" onclick="viewOrder(<?php echo $o['id']; ?>)">
                  <i class="fas fa-eye"></i>
                </button>
                <button class="btn btn-sm btn-secondary" onclick="printInvoice(<?php echo $o['id']; ?>)">
                  <i class="fas fa-print"></i>
                </button>
              </td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>

    <?php if ($total_pages > 1): ?>
      <div class="pagination-container">
        <div class="pagination-info">
          Showing <?php echo $offset+1; ?>–<?php echo min($offset+$limit,$total_orders); ?>
          of <?php echo $total_orders; ?>
        </div>
        <div class="pagination">
          <?php if ($page>1): ?>
            <a class="pagination-btn" href="?page=admin&section=orders&p=<?php echo $page-1; ?>">‹ Prev</a>
          <?php endif; ?>
          <?php for($i=1;$i<=$total_pages;$i++): ?>
            <a class="pagination-btn <?php echo $i===$page?'active':''; ?>"
               href="?page=admin&section=orders&p=<?php echo $i; ?>"><?php echo $i; ?></a>
          <?php endfor; ?>
          <?php if ($page<$total_pages): ?>
            <a class="pagination-btn" href="?page=admin&section=orders&p=<?php echo $page+1; ?>">Next ›</a>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</main>

<script>
function updateOrderStatus(id, status) {
  fetch('api/admin.php', {
    method: 'POST',
    body: new URLSearchParams({ action:'update_order_status', order_id:id, status })
  })
  .then(r=>r.json()).then(res=>{
    if(res.success) alert('Status updated');
    else alert(res.message);
  });
}
function viewOrder(id){ window.open(`index.php?page=admin&section=order_view&id=${id}`, '_blank'); }
function printInvoice(id){ window.open(`api/admin.php?action=print_invoice&order_id=${id}`, '_blank'); }
function exportOrders(){ window.open('api/admin.php?action=export_orders&format=csv','_blank'); }
</script>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
