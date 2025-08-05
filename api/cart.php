<?php
require_once '../config/config.php';

header('Content-Type: application/json');

session_start();
$action = $_GET['action'] ?? $_POST['action'] ?? '';

if ($action !== 'add') {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$productId = isset($data['id']) ? (int)$data['id'] : 0;
$quantity  = isset($data['quantity']) ? (int)$data['quantity'] : 1;

if (!$productId || $quantity < 1) {
    echo json_encode(['success' => false, 'message' => 'Invalid product or quantity']);
    exit;
}

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add or update
if (isset($_SESSION['cart'][$productId])) {
    $_SESSION['cart'][$productId] += $quantity;
} else {
    $_SESSION['cart'][$productId] = $quantity;
}

echo json_encode(['success' => true, 'cart' => $_SESSION['cart']]);
