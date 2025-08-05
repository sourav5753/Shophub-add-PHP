<?php
require_once 'config/config.php';

// Get current page from URL parameter
$page = isset($_GET['page']) ? sanitize($_GET['page']) : 'home';

// Define allowed pages
$allowed_pages = ['home', 'products', 'cart', 'checkout', 'login', 'register', 'admin'];

// Check if page is allowed
if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}

// Check admin access
if ($page === 'admin' && !isAdmin()) {
    redirect('index.php?page=login');
}

// Include header
include 'includes/header.php';

// Include navigation
include 'includes/nav.php';

// Include the requested page
$page_file = "pages/{$page}.php";
if (file_exists($page_file)) {
    include $page_file;
} else {
    include 'pages/home.php';
}

// Include footer
include 'includes/footer.php';
?>
