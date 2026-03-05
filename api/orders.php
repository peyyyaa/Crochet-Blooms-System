<?php
/**
 * ORDERS API
 * Handles order operations (create, update, list, status)
 */

ob_start();
ini_set('display_errors', 0);
error_reporting(0);

if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');

require_once '../config/database.php';
require_once '../includes/functions.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

// Handle different order actions
switch ($action) {
    case 'create':
        handleCreateOrder($connection);
        break;
    case 'list':
        handleGetOrders($connection);
        break;
    case 'detail':
        handleGetOrderDetail($connection);
        break;
    case 'update-status':
        handleUpdateOrderStatus($connection);
        break;
    case 'add-product':
        handleAddOrderProduct($connection);
        break;
    default:
        sendResponse('error', 'Invalid action');
}

/**
 * CREATE NEW ORDER
 */
function handleCreateOrder($connection) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse('error', 'POST request required');
    }

    if (!isLoggedIn()) {
        sendResponse('error', 'You must be logged in');
    }

    $input         = json_decode(file_get_contents('php://input'), true);
    $items         = $input['items'] ?? [];
    $frontendTotal = isset($input['total_amount']) ? floatval($input['total_amount']) : null;

    if (empty($items)) {
        sendResponse('error', 'No items in order');
    }

    $customerId = getCurrentUserId();
    $orderDate  = getCurrentDateTime();

    $sql = "INSERT INTO Orders (Order_Date, Order_Status, Quantity, Total_Amount, Customer_ID)
            VALUES ('$orderDate', 'Pending', '0', '0', $customerId)";

    if ($connection->query($sql) !== TRUE) {
        sendResponse('error', 'Order creation failed: ' . $connection->error);
    }

    $orderId     = $connection->insert_id;
    $totalQty    = 0;
    $totalAmount = 0.0;

    foreach ($items as $item) {
        $productId = intval($item['product_id'] ?? 0);
        $quantity  = intval($item['quantity'] ?? 1);
        if ($productId <= 0 || $quantity <= 0) continue;

        $res = $connection->query("SELECT Base_Price FROM Product WHERE Product_ID = $productId");
        if (!$res || $res->num_rows === 0) continue;

        $price     = floatval($res->fetch_assoc()['Base_Price']);
        $lineTotal = $price * $quantity;
        $totalAmount += $lineTotal;
        $totalQty    += $quantity;

        $connection->query(
            "INSERT INTO Order_Product (Order_ID, Product_ID, Quantity_Price)
             VALUES ($orderId, $productId, $lineTotal)"
        );
    }

    if ($totalQty === 0) {
        // No valid items were processed — remove the empty order and return error
        $connection->query("DELETE FROM Orders WHERE Order_ID = $orderId");
        sendResponse('error', 'None of the cart items were found in the product catalog');
    }

    // Use the frontend total (includes shipping + tax) if provided; fall back to item subtotal
    $finalTotal = ($frontendTotal !== null && $frontendTotal > 0) ? $frontendTotal : $totalAmount;

    $connection->query(
        "UPDATE Orders SET Quantity = $totalQty, Total_Amount = $finalTotal WHERE Order_ID = $orderId"
    );

    sendResponse('success', 'Order created', ['order_id' => $orderId]);
}

/**
 * GET ALL ORDERS FOR LOGGED-IN CUSTOMER
 */
function handleGetOrders($connection) {
    if (!isLoggedIn()) {
        sendResponse('error', 'You must be logged in');
    }
    
    $customerId = getCurrentUserId();

    // Get orders with product items for card preview
    $result = $connection->query("
        SELECT o.Order_ID, o.Order_Date, o.Order_Status, o.Total_Amount, o.Quantity,
               (SELECT GROUP_CONCAT(
                   CONCAT(p.Product_ID, '|', COALESCE(p.Product_Name,''), '|', COALESCE(p.Product_Image,''), '|', ROUND(op.Quantity_Price / NULLIF(p.Base_Price, 0)))
                   SEPARATOR ';;'
               ) FROM Order_Product op JOIN Product p ON p.Product_ID = op.Product_ID
               WHERE op.Order_ID = o.Order_ID) as items_raw
        FROM Orders o
        WHERE o.Customer_ID = $customerId
        ORDER BY o.Order_Date DESC
    ");

    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $row['items'] = [];
        if (!empty($row['items_raw'])) {
            foreach (explode(';;', $row['items_raw']) as $part) {
                $bits = explode('|', $part, 4);
                if (count($bits) === 4) {
                    $row['items'][] = [
                        'product_id'    => (int)$bits[0],
                        'product_name'  => $bits[1],
                        'product_image' => $bits[2],
                        'quantity'      => max(1, (int)$bits[3]),
                    ];
                }
            }
        }
        unset($row['items_raw']);
        $orders[] = $row;
    }

    sendResponse('success', 'Orders retrieved', $orders);
}

/**
 * GET SPECIFIC ORDER DETAILS
 */
function handleGetOrderDetail($connection) {
    if (!isLoggedIn()) {
        sendResponse('error', 'You must be logged in');
    }
    
    $orderId = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $customerId = getCurrentUserId();
    
    if ($orderId <= 0) {
        sendResponse('error', 'Order ID required');
    }
    
    // Get order (verify it belongs to user)
    $orderResult = $connection->query("SELECT * FROM Orders WHERE Order_ID = $orderId AND Customer_ID = $customerId");
    
    if ($orderResult->num_rows === 0) {
        sendResponse('error', 'Order not found');
    }
    
    $order = $orderResult->fetch_assoc();
    
    // Get order products
    $productsResult = $connection->query("
        SELECT op.*, p.Product_Name, p.Description, p.Stock, p.Base_Price, p.Product_Image
        FROM Order_Product op
        JOIN Product p ON op.Product_ID = p.Product_ID
        WHERE op.Order_ID = $orderId
    ");
    
    $products = [];
    $totalAmount = 0;
    while ($row = $productsResult->fetch_assoc()) {
        $products[] = $row;
        $totalAmount += $row['Quantity_Price'];
    }
    
    $order['products'] = $products;
    $order['total_amount'] = $totalAmount;
    
    sendResponse('success', 'Order found', $order);
}

/**
 * UPDATE ORDER STATUS
 */
function handleUpdateOrderStatus($connection) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse('error', 'POST request required');
    }
    
    // TODO: Check if user is admin
    
    $input = json_decode(file_get_contents('php://input'), true);
    $orderId = intval($input['order_id'] ?? 0);
    $status = sanitize($input['status'] ?? '');
    
    if ($orderId <= 0 || empty($status)) {
        sendResponse('error', 'Order ID and status required');
    }
    
    $validStatuses = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];
    if (!in_array($status, $validStatuses)) {
        sendResponse('error', 'Invalid status');
    }
    
    $sql = "UPDATE Orders SET Order_Status = '$status' WHERE Order_ID = $orderId";
    
    if ($connection->query($sql) === TRUE) {
        sendResponse('success', 'Order status updated');
    } else {
        sendResponse('error', 'Update failed: ' . $connection->error);
    }
}

/**
 * ADD PRODUCT TO ORDER
 */
function handleAddOrderProduct($connection) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse('error', 'POST request required');
    }
    
    if (!isLoggedIn()) {
        sendResponse('error', 'You must be logged in');
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    $orderId = intval($input['order_id'] ?? 0);
    $productId = intval($input['product_id'] ?? 0);
    $quantity = intval($input['quantity'] ?? 1);
    
    if ($orderId <= 0 || $productId <= 0 || $quantity <= 0) {
        sendResponse('error', 'Order ID, Product ID, and Quantity required');
    }
    
    // Get product price
    $productResult = $connection->query("SELECT Base_Price FROM Product WHERE Product_ID = $productId");
    if ($productResult->num_rows === 0) {
        sendResponse('error', 'Product not found');
    }
    
    $product = $productResult->fetch_assoc();
    $totalPrice = $product['Base_Price'] * $quantity;
    
    // Insert order product
    $sql = "INSERT INTO Order_Product (Order_ID, Product_ID, Quantity_Price) 
            VALUES ($orderId, $productId, $totalPrice)";
    
    if ($connection->query($sql) === TRUE) {
        sendResponse('success', 'Product added to order', ['order_product_id' => $connection->insert_id]);
    } else {
        sendResponse('error', 'Failed to add product: ' . $connection->error);
    }
}

?>
