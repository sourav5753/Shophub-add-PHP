<?php
require_once '../config/config.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'list':
        getProducts();
        break;
    case 'get':
        getProduct();
        break;
    case 'add':
        addProduct();
        break;
    case 'update':
        updateProduct();
        break;
    case 'delete':
        deleteProduct();
        break;
    case 'search':
        searchProducts();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function getProducts() {
    global $db;
    
    $category = $_GET['category'] ?? '';
    $limit = (int)($_GET['limit'] ?? 20);
    $offset = (int)($_GET['offset'] ?? 0);
    
    $sql = "SELECT p.*, c.name as category_name FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.status = 'active'";
    $params = [];
    
    if ($category) {
        $sql .= " AND c.name = ?";
        $params[] = $category;
    }
    
    $sql .= " ORDER BY p.created_at DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    
    $products = $db->fetchAll($sql, $params);
    
    echo json_encode(['success' => true, 'products' => $products]);
}

function getProduct() {
    global $db;
    
    $id = (int)($_GET['id'] ?? 0);
    
    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'Product ID required']);
        return;
    }
    
    $product = $db->fetch(
        "SELECT p.*, c.name as category_name FROM products p 
         LEFT JOIN categories c ON p.category_id = c.id 
         WHERE p.id = ?", 
        [$id]
    );
    
    if ($product) {
        echo json_encode(['success' => true, 'product' => $product]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
    }
}

function addProduct() {
    global $db;
    
    if (!isAdmin()) {
        echo json_encode(['success' => false, 'message' => 'Admin access required']);
        return;
    }
    
    $name = sanitize($_POST['name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $original_price = !empty($_POST['original_price']) ? (float)$_POST['original_price'] : null;
    $category_id = (int)($_POST['category_id'] ?? 0);
    $image = sanitize($_POST['image'] ?? '');
    $stock_quantity = (int)($_POST['stock_quantity'] ?? 0);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    
    if (empty($name) || !$price || !$category_id) {
        echo json_encode(['success' => false, 'message' => 'Name, price, and category are required']);
        return;
    }
    
    $result = $db->query(
        "INSERT INTO products (name, description, price, original_price, category_id, image, stock_quantity, is_featured) 
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
        [$name, $description, $price, $original_price, $category_id, $image, $stock_quantity, $is_featured]
    );
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Product added successfully', 'id' => $db->lastInsertId()]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add product']);
    }
}

function updateProduct() {
    global $db;
    
    if (!isAdmin()) {
        echo json_encode(['success' => false, 'message' => 'Admin access required']);
        return;
    }
    
    $id = (int)($_POST['id'] ?? 0);
    $name = sanitize($_POST['name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $original_price = !empty($_POST['original_price']) ? (float)$_POST['original_price'] : null;
    $category_id = (int)($_POST['category_id'] ?? 0);
    $image = sanitize($_POST['image'] ?? '');
    $stock_quantity = (int)($_POST['stock_quantity'] ?? 0);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    
    if (!$id || empty($name) || !$price || !$category_id) {
        echo json_encode(['success' => false, 'message' => 'ID, name, price, and category are required']);
        return;
    }
    
    $result = $db->query(
        "UPDATE products SET name = ?, description = ?, price = ?, original_price = ?, 
         category_id = ?, image = ?, stock_quantity = ?, is_featured = ? WHERE id = ?",
        [$name, $description, $price, $original_price, $category_id, $image, $stock_quantity, $is_featured, $id]
    );
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Product updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update product']);
    }
}

function deleteProduct() {
    global $db;
    
    if (!isAdmin()) {
        echo json_encode(['success' => false, 'message' => 'Admin access required']);
        return;
    }
    
    $id = (int)($_POST['id'] ?? 0);
    
    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'Product ID required']);
        return;
    }
    
    $result = $db->query("DELETE FROM products WHERE id = ?", [$id]);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Product deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete product']);
    }
}

function searchProducts() {
    global $db;
    
    $query = sanitize($_GET['q'] ?? '');
    
    if (empty($query)) {
        echo json_encode(['success' => false, 'message' => 'Search query required']);
        return;
    }
    
    $products = $db->fetchAll(
        "SELECT p.*, c.name as category_name FROM products p 
         LEFT JOIN categories c ON p.category_id = c.id 
         WHERE p.status = 'active' AND (p.name LIKE ? OR p.description LIKE ?) 
         ORDER BY p.name ASC LIMIT 20",
        ["%{$query}%", "%{$query}%"]
    );
    
    echo json_encode(['success' => true, 'products' => $products]);
}
?>
