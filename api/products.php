<?php
/**
 * PRODUCTS API
 * Handles product operations (list, search, details)
 */

header('Content-Type: application/json');

require_once '../config/database.php';
require_once '../includes/functions.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

// Handle different product actions
switch ($action) {
    case 'list':
        handleGetProducts($connection);
        break;
    case 'detail':
        handleGetProductDetail($connection);
        break;
    case 'search':
        handleSearchProducts($connection);
        break;
    case 'create':
        handleCreateProduct($connection);
        break;
    case 'update':
        handleUpdateProduct($connection);
        break;
    case 'delete':
        handleDeleteProduct($connection);
        break;
    default:
        sendResponse('error', 'Invalid action');
}

/**
 * GET ALL PRODUCTS (paginated, with optional category filter)
 */
function handleGetProducts($connection) {
    $page     = max(1, intval($_GET['page'] ?? 1));
    $limit    = isset($_GET['limit']) ? min(intval($_GET['limit']), 50) : 12;
    $offset   = ($page - 1) * $limit;
    $category = trim($_GET['category'] ?? '');

    $where  = [];
    $params = [];
    $types  = '';

    if ($category) {
        $where[]  = "LOWER(Product_Category) = LOWER(?)";
        $params[] = $category;
        $types   .= 's';
    }

    $whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $cntStmt = $connection->prepare("SELECT COUNT(*) as total FROM Product $whereSQL");
    if ($params) $cntStmt->bind_param($types, ...$params);
    $cntStmt->execute();
    $totalProducts = $cntStmt->get_result()->fetch_assoc()['total'];
    $totalPages    = ceil($totalProducts / $limit);

    $fetchParams = array_merge($params, [$limit, $offset]);
    $fetchTypes  = $types . 'ii';
    $stmt = $connection->prepare("SELECT * FROM Product $whereSQL ORDER BY Product_ID DESC LIMIT ? OFFSET ?");
    $stmt->bind_param($fetchTypes, ...$fetchParams);
    $stmt->execute();
    $products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    sendResponse('success', 'Products retrieved', [
        'products' => $products,
        'pagination' => [
            'current_page'   => $page,
            'total_pages'    => $totalPages,
            'total_products' => $totalProducts,
        ]
    ]);
}

/**
 * GET PRODUCT DETAILS
 */
function handleGetProductDetail($connection) {
    $productId = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($productId <= 0) {
        sendResponse('error', 'Product ID required');
    }
    
    $result = $connection->query("SELECT * FROM Product WHERE Product_ID = $productId");
    
    if ($result->num_rows === 0) {
        sendResponse('error', 'Product not found');
    }
    
    $product = $result->fetch_assoc();
    sendResponse('success', 'Product found', $product);
}

/**
 * SEARCH PRODUCTS
 */
function handleSearchProducts($connection) {
    $query = isset($_GET['q']) ? sanitize($_GET['q']) : '';
    
    if (empty($query)) {
        sendResponse('error', 'Search query required');
    }
    
    $result = $connection->query("SELECT * FROM Product WHERE Product_Name LIKE '%$query%' OR Description LIKE '%$query%'");
    
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    
    sendResponse('success', 'Search results', $products);
}

/**
 * CREATE PRODUCT (Admin only)
 */
function handleCreateProduct($connection) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse('error', 'POST request required');
    }
    
    // TODO: Check if user is admin
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    $name = sanitize($input['name'] ?? '');
    $price = floatval($input['price'] ?? 0);
    $description = sanitize($input['description'] ?? '');
    $stock = intval($input['stock'] ?? 0);
    
    if (empty($name) || $price <= 0 || empty($description)) {
        sendResponse('error', 'Name, price, and description required');
    }
    
    $sql = "INSERT INTO Product (Product_Name, Base_Price, Description, Stock) 
            VALUES ('$name', $price, '$description', $stock)";
    
    if ($connection->query($sql) === TRUE) {
        sendResponse('success', 'Product created', ['product_id' => $connection->insert_id]);
    } else {
        sendResponse('error', 'Product creation failed: ' . $connection->error);
    }
}

/**
 * UPDATE PRODUCT (Admin only)
 */
function handleUpdateProduct($connection) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse('error', 'POST request required');
    }
    
    // TODO: Check if user is admin
    
    $input = json_decode(file_get_contents('php://input'), true);
    $productId = intval($input['id'] ?? 0);
    
    if ($productId <= 0) {
        sendResponse('error', 'Product ID required');
    }
    
    $name = sanitize($input['name'] ?? '');
    $price = floatval($input['price'] ?? 0);
    $description = sanitize($input['description'] ?? '');
    $stock = intval($input['stock'] ?? 0);
    
    $sql = "UPDATE Product SET ";
    $updates = [];
    
    if (!empty($name)) $updates[] = "Product_Name = '$name'";
    if ($price > 0) $updates[] = "Base_Price = $price";
    if (!empty($description)) $updates[] = "Description = '$description'";
    if ($stock >= 0) $updates[] = "Stock = $stock";
    
    if (empty($updates)) {
        sendResponse('error', 'No fields to update');
    }
    
    $sql .= implode(', ', $updates) . " WHERE Product_ID = $productId";
    
    if ($connection->query($sql) === TRUE) {
        sendResponse('success', 'Product updated');
    } else {
        sendResponse('error', 'Product update failed: ' . $connection->error);
    }
}

/**
 * DELETE PRODUCT (Admin only)
 */
function handleDeleteProduct($connection) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse('error', 'POST request required');
    }
    
    // TODO: Check if user is admin
    
    $productId = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($productId <= 0) {
        sendResponse('error', 'Product ID required');
    }
    
    $sql = "DELETE FROM Product WHERE Product_ID = $productId";
    
    if ($connection->query($sql) === TRUE) {
        sendResponse('success', 'Product deleted');
    } else {
        sendResponse('error', 'Product deletion failed: ' . $connection->error);
    }
}

?>
