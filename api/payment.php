<?php
require_once '../config/config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Login required']);
    exit;
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'process':
        processPayment();
        break;
    case 'verify':
        verifyPayment();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function processPayment() {
    global $db;
    
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'message' => 'Invalid request method']);
        return;
    }
    
    $payment_method = sanitize($_POST['payment_method'] ?? '');
    $shipping_address = sanitize($_POST['shipping_address'] ?? '');
    
    if (empty($payment_method) || empty($shipping_address)) {
        echo json_encode(['success' => false, 'message' => 'Payment method and shipping address required']);
        return;
    }
    
    // Get cart items
    $cart_items = $db->fetchAll(
        "SELECT c.*, p.name, p.price FROM cart c 
         JOIN products p ON c.product_id = p.id 
         WHERE c.user_id = ?", 
        [$_SESSION['user_id']]
    );
    
    if (empty($cart_items)) {
        echo json_encode(['success' => false, 'message' => 'Cart is empty']);
        return;
    }
    
    // Calculate total
    $total_amount = 0;
    foreach ($cart_items as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }
    
    try {
        $db->getConnection()->beginTransaction();
        
        // Create order
        $order_result = $db->query(
            "INSERT INTO orders (user_id, total_amount, payment_method, shipping_address, payment_status) 
             VALUES (?, ?, ?, ?, 'paid')",
            [$_SESSION['user_id'], $total_amount, $payment_method, $shipping_address]
        );
        
        $order_id = $db->lastInsertId();
        
        // Add order items
        foreach ($cart_items as $item) {
            $db->query(
                "INSERT INTO order_items (order_id, product_id, quantity, price, variant_data) 
                 VALUES (?, ?, ?, ?, ?)",
                [$order_id, $item['product_id'], $item['quantity'], $item['price'], $item['variant_data']]
            );
            
            // Update product stock
            $db->query(
                "UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?",
                [$item['quantity'], $item['product_id']]
            );
        }
        
        // Clear cart
        $db->query("DELETE FROM cart WHERE user_id = ?", [$_SESSION['user_id']]);
        
        $db->getConnection()->commit();
        
        echo json_encode([
            'success' => true, 
            'message' => 'Payment Successful! Your order has been placed.',
            'order_id' => $order_id
        ]);
        
    } catch (Exception $e) {
        $db->getConnection()->rollback();
        echo json_encode(['success' => false, 'message' => 'Payment failed. Please try again.']);
    }
}

function verifyPayment() {
    global $db;
    
    $order_id = (int)($_GET['order_id'] ?? 0);
    
    if (!$order_id) {
        echo json_encode(['success' => false, 'message' => 'Order ID required']);
        return;
    }
    
    $order = $db->fetch(
        "SELECT * FROM orders WHERE id = ? AND user_id = ?", 
        [$order_id, $_SESSION['user_id']]
    );
    
    if ($order) {
        echo json_encode([
            'success' => true, 
            'order' => $order,
            'status' => $order['payment_status']
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Order not found']);
    }
}
?>
