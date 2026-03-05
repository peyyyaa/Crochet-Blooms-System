<?php
/**
 * CART MANAGEMENT API
 * Handles cart operations (add, remove, update, get)
 */

header('Content-Type: application/json');

require_once '../config/database.php';
require_once '../includes/functions.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

// Note: Cart is managed client-side with localStorage
// These endpoints provide server-side validation and calculations

switch ($action) {
    case 'validate':
        handleValidateCart($connection);
        break;
    case 'calculate':
        handleCalculateTotal($connection);
        break;
    case 'check-stock':
        handleCheckStock($connection);
        break;
    default:
        sendResponse('error', 'Invalid action');
}

/**
 * VALIDATE CART ITEMS
 * Check stock availability for all items in cart
 */
function handleValidateCart($connection) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse('error', 'POST request required');
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    $cartItems = $input['items'] ?? [];
    
    if (empty($cartItems)) {
        sendResponse('error', 'Cart is empty');
    }
    
    $validationResults = [];
    $cartTotal = 0;
    
    foreach ($cartItems as $item) {
        $productId = intval($item['product_id']);
        $quantity = intval($item['quantity']);
        
        $result = $connection->query("SELECT Product_ID, Product_Name, Base_Price, Stock FROM Product WHERE Product_ID = $productId");
        
        if ($result->num_rows === 0) {
            $validationResults[] = [
                'product_id' => $productId,
                'valid' => false,
                'message' => 'Product not found'
            ];
            continue;
        }
        
        $product = $result->fetch_assoc();
        
        if ($product['Stock'] < $quantity) {
            $validationResults[] = [
                'product_id' => $productId,
                'valid' => false,
                'message' => "Only {$product['Stock']} in stock",
                'available_stock' => $product['Stock']
            ];
        } else {
            $validationResults[] = [
                'product_id' => $productId,
                'valid' => true,
                'product_name' => $product['Product_Name'],
                'price' => $product['Base_Price'],
                'quantity' => $quantity
            ];
            $cartTotal += $product['Base_Price'] * $quantity;
        }
    }
    
    sendResponse('success', 'Cart validation complete', [
        'items' => $validationResults,
        'subtotal' => $cartTotal
    ]);
}

/**
 * CALCULATE TOTAL WITH SHIPPING AND TAX
 */
function handleCalculateTotal($connection) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse('error', 'POST request required');
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    $subtotal = floatval($input['subtotal'] ?? 0);
    $shippingCost = floatval($input['shipping'] ?? 50);
    $taxRate = floatval($input['tax_rate'] ?? 0.12);
    
    $tax = $subtotal * $taxRate;
    $total = $subtotal + $shippingCost + $tax;
    
    sendResponse('success', 'Total calculated', [
        'subtotal' => round($subtotal, 2),
        'tax' => round($tax, 2),
        'shipping' => round($shippingCost, 2),
        'total' => round($total, 2)
    ]);
}

/**
 * CHECK STOCK FOR SINGLE PRODUCT
 */
function handleCheckStock($connection) {
    $productId = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $requestedQty = isset($_GET['qty']) ? intval($_GET['qty']) : 1;
    
    if ($productId <= 0) {
        sendResponse('error', 'Product ID required');
    }
    
    $result = $connection->query("SELECT Stock FROM Product WHERE Product_ID = $productId");
    
    if ($result->num_rows === 0) {
        sendResponse('error', 'Product not found');
    }
    
    $product = $result->fetch_assoc();
    $inStock = $product['Stock'] > 0;
    $canAdd = $product['Stock'] >= $requestedQty;
    
    sendResponse('success', 'Stock information', [
        'available_stock' => $product['Stock'],
        'in_stock' => $inStock,
        'can_add_quantity' => $canAdd,
        'max_quantity' => $product['Stock']
    ]);
}

?>
