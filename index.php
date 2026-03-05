<?php
/**
 * MAIN ROUTER
 * Routes requests to appropriate pages or API endpoints
 */

session_start();

require_once 'config/database.php';
require_once 'includes/functions.php';

// Get the requested path
$request_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$request_path = str_replace('/crochet-bloomsv2', '', $request_path);
$request_path = rtrim($request_path, '/') ?: '/';

// Route based on path
if (strpos($request_path, '/api/') === 0) {
    // API routes
    $api_name = basename($request_path);
    $api_file = 'api/' . $api_name;
    
    if (file_exists($api_file)) {
        require $api_file;
    } else {
        header('Content-Type: application/json');
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'API endpoint not found']);
    }
} else {
    // Page routes
    switch ($request_path) {
        case '/':
            require 'pages/home.php';
            break;
        case '/products':
            require 'pages/products.php';
            break;
        case '/product':
            require 'pages/product-detail.php';
            break;
        case '/cart':
            require 'pages/cart.php';
            break;
        case '/checkout':
            require 'pages/checkout.php';
            break;
        case '/orders':
            require 'pages/orders.php';
            break;
        case '/wishlist':
            require 'pages/wishlist.php';
            break;
        case '/profile':
            require 'pages/profile.php';
            break;
        case '/shop':
            require 'pages/shop.php';
            break;
        default:
            http_response_code(404);
            echo "Page not found";
            break;
    }
}

?>
