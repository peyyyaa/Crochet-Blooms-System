<?php
ob_start();
ini_set('display_errors', 0);
error_reporting(0);
if (session_status() === PHP_SESSION_NONE) session_start();

require_once '../../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    while (ob_get_level() > 0) ob_end_clean();
    header('Content-Type: application/json');
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? '';

// upload-image uses multipart — header set after
if ($action !== 'upload-image') {
    header('Content-Type: application/json');
}

switch ($action) {
    case 'list':         listProducts($connection); break;
    case 'detail':       getProductDetail($connection); break;
    case 'create':       createProduct($connection); break;
    case 'update':       updateProduct($connection); break;
    case 'delete':       deleteProduct($connection); break;
    case 'update-stock': updateStock($connection); break;
    case 'upload-image': uploadProductImage($connection); break;
    default:             sendAdminResponse('error', 'Invalid action', [], 400);
}

function listProducts($connection) {
    $page   = max(1, intval($_GET['page'] ?? 1));
    $limit  = 15;
    $offset = ($page - 1) * $limit;
    $search   = trim($_GET['search'] ?? '');
    $category = trim($_GET['category'] ?? '');

    $where  = [];
    $params = [];
    $types  = '';

    if ($search) {
        $like     = "%$search%";
        $where[]  = "p.Product_Name LIKE ?";
        $params[] = $like;
        $types   .= 's';
    }
    if ($category) {
        $where[]  = "p.Product_Category = ?";
        $params[] = $category;
        $types   .= 's';
    }

    $whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $sql = "SELECT Product_ID, Product_Name, Description, Base_Price,
                   Product_Image, Product_Colors, Product_Category, COALESCE(Stock, 0) as Stock
            FROM Product p
            $whereSQL
            ORDER BY Product_ID DESC
            LIMIT ? OFFSET ?";

    $params[] = $limit;
    $params[] = $offset;
    $types   .= 'ii';

    $stmt = $connection->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $cntSQL  = "SELECT COUNT(*) as total FROM Product p $whereSQL";
    $cntParams = array_slice($params, 0, -2);
    $cntTypes  = substr($types, 0, -2);
    $cntStmt = $connection->prepare($cntSQL);
    if ($cntParams) $cntStmt->bind_param($cntTypes, ...$cntParams);
    $cntStmt->execute();
    $total = $cntStmt->get_result()->fetch_assoc()['total'];

    sendAdminResponse('success', 'Products retrieved', [
        'products' => $products, 'total' => intval($total),
        'page'     => $page,    'pages' => ceil($total / $limit),
    ]);
}

function getProductDetail($connection) {
    $id = intval($_GET['id'] ?? 0);
    if (!$id) { sendAdminResponse('error', 'Product ID required', [], 400); return; }

    $stmt = $connection->prepare("
        SELECT Product_ID, Product_Name, Description, Base_Price,
               Product_Image, Product_Colors, COALESCE(Stock, 0) as Stock
        FROM Product
        WHERE Product_ID = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) { sendAdminResponse('error', 'Product not found'); return; }
    sendAdminResponse('success', 'Product retrieved', $result->fetch_assoc());
}

function createProduct($connection) {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data || !isset($data['name']) || !isset($data['price'])) {
        sendAdminResponse('error', 'Missing required fields', [], 400);
        return;
    }

    $name        = trim($data['name']);
    $description = trim($data['description'] ?? '');
    $price       = floatval($data['price']);
    $stock       = intval($data['stock'] ?? 0);
    $image       = trim($data['image'] ?? '');
    $colors      = isset($data['colors']) ? json_encode(array_values($data['colors'])) : null;
    $category    = trim($data['category'] ?? '');

    if (!$name || $price <= 0) {
        sendAdminResponse('error', 'Invalid product data', [], 400);
        return;
    }

    try {
        $connection->begin_transaction();

        $stmt = $connection->prepare(
            "INSERT INTO Product (Product_Name, Description, Base_Price, Product_Image, Product_Colors, Product_Category, Stock)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssdsssi", $name, $description, $price, $image, $colors, $category, $stock);
        $stmt->execute();
        $productId = $connection->insert_id;

        $connection->commit();
        adminLog($connection, 'CREATE', 'Product', $productId, "Created product: $name");
        sendAdminResponse('success', 'Product created', ['product_id' => $productId]);
    } catch (Exception $e) {
        $connection->rollback();
        sendAdminResponse('error', 'Failed to create product', [], 500);
    }
}

function updateProduct($connection) {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data || !isset($data['id'])) {
        sendAdminResponse('error', 'Product ID required', [], 400);
        return;
    }

    $id = intval($data['id']);

    // Build dynamic update
    $sets   = [];
    $params = [];
    $types  = '';

    if (isset($data['name']) && trim($data['name'])) {
        $sets[] = "Product_Name = ?"; $params[] = trim($data['name']); $types .= 's';
    }
    if (isset($data['description'])) {
        $sets[] = "Description = ?"; $params[] = trim($data['description']); $types .= 's';
    }
    if (isset($data['price']) && floatval($data['price']) > 0) {
        $sets[] = "Base_Price = ?"; $params[] = floatval($data['price']); $types .= 'd';
    }
    if (isset($data['image'])) {
        $sets[] = "Product_Image = ?"; $params[] = trim($data['image']); $types .= 's';
    }
    if (isset($data['colors'])) {
        $sets[] = "Product_Colors = ?"; $params[] = json_encode(array_values($data['colors'])); $types .= 's';
    }
    if (isset($data['category'])) {
        $sets[] = "Product_Category = ?"; $params[] = trim($data['category']); $types .= 's';
    }

    try {
        $connection->begin_transaction();

        if ($sets) {
            $params[] = $id; $types .= 'i';
            $sql  = "UPDATE Product SET " . implode(", ", $sets) . " WHERE Product_ID = ?";
            $stmt = $connection->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
        }

        if (isset($data['stock'])) {
            $stock   = intval($data['stock']);
            $invStmt = $connection->prepare("UPDATE Product SET Stock = ? WHERE Product_ID = ?");
            $invStmt->bind_param("ii", $stock, $id);
            $invStmt->execute();
        }

        $connection->commit();
        adminLog($connection, 'UPDATE', 'Product', $id, "Updated product ID $id");
        sendAdminResponse('success', 'Product updated');
    } catch (Exception $e) {
        $connection->rollback();
        sendAdminResponse('error', 'Update failed', [], 500);
    }
}

function deleteProduct($connection) {
    $id = intval($_GET['id'] ?? 0);
    if (!$id) { sendAdminResponse('error', 'Product ID required', [], 400); return; }

    try {
        $connection->begin_transaction();

        // Get image filename to delete file
        $imgRes = $connection->query("SELECT Product_Image FROM Product WHERE Product_ID = $id");
        $imgRow = $imgRes ? $imgRes->fetch_assoc() : null;

        $connection->query("DELETE FROM Order_Product WHERE Product_ID = $id");
        $connection->query("DELETE FROM Review WHERE Product_ID = $id");
        $stmt = $connection->prepare("DELETE FROM Product WHERE Product_ID = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        if ($stmt->affected_rows === 0) {
            $connection->rollback();
            sendAdminResponse('error', 'Product not found');
            return;
        }

        $connection->commit();

        // Delete image file
        if ($imgRow && $imgRow['Product_Image']) {
            $file = __DIR__ . '/../../images/products/' . $imgRow['Product_Image'];
            if (file_exists($file)) unlink($file);
        }

        adminLog($connection, 'DELETE', 'Product', $id, "Deleted product ID $id");
        sendAdminResponse('success', 'Product deleted');
    } catch (Exception $e) {
        $connection->rollback();
        sendAdminResponse('error', 'Delete failed', [], 500);
    }
}

function updateStock($connection) {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data || !isset($data['product_id']) || !isset($data['stock'])) {
        sendAdminResponse('error', 'Product ID and stock required', [], 400);
        return;
    }

    $productId = intval($data['product_id']);
    $stock     = intval($data['stock']);
    if ($stock < 0) { sendAdminResponse('error', 'Stock cannot be negative', [], 400); return; }

    $stmt = $connection->prepare("UPDATE Product SET Stock = ? WHERE Product_ID = ?");
    $stmt->bind_param("ii", $stock, $productId);
    if ($stmt->execute()) {
        adminLog($connection, 'UPDATE', 'Product', $productId, "Stock set to $stock");
        sendAdminResponse('success', 'Stock updated');
    } else {
        sendAdminResponse('error', 'Update failed', [], 500);
    }
}

function uploadProductImage($connection) {
    header('Content-Type: application/json');
    $productId = intval($_POST['product_id'] ?? 0);

    if (empty($_FILES['image'])) {
        sendAdminResponse('error', 'No image uploaded', [], 400);
        return;
    }

    $file     = $_FILES['image'];
    $maxSize  = 5 * 1024 * 1024; // 5MB
    $allowed  = ['image/jpeg', 'image/png', 'image/webp'];

    if ($file['size'] > $maxSize) { sendAdminResponse('error', 'Image too large (max 5MB)', [], 400); return; }

    $finfo    = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    if (!in_array($mimeType, $allowed)) { sendAdminResponse('error', 'Invalid image type', [], 400); return; }

    $ext      = ($mimeType === 'image/png') ? 'png' : (($mimeType === 'image/webp') ? 'webp' : 'jpg');
    $filename = 'product_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
    $destDir  = __DIR__ . '/../../images/products/';
    if (!is_dir($destDir)) mkdir($destDir, 0755, true);
    $destPath = $destDir . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        sendAdminResponse('error', 'Failed to save image', [], 500);
        return;
    }

    // Update DB if product_id given
    if ($productId) {
        // Delete old image
        $oldRes = $connection->query("SELECT Product_Image FROM Product WHERE Product_ID = $productId");
        $oldRow = $oldRes ? $oldRes->fetch_assoc() : null;
        if ($oldRow && $oldRow['Product_Image']) {
            $oldFile = $destDir . $oldRow['Product_Image'];
            if (file_exists($oldFile)) unlink($oldFile);
        }

        $stmt = $connection->prepare("UPDATE Product SET Product_Image = ? WHERE Product_ID = ?");
        $stmt->bind_param("si", $filename, $productId);
        $stmt->execute();
    }

    sendAdminResponse('success', 'Image uploaded', [
        'filename' => $filename,
        'url'      => '/crochet-bloomsv2/images/products/' . $filename,
    ]);
}

function adminLog($connection, $type, $table, $recordId, $details) {
    $stmt = $connection->prepare(
        "INSERT INTO Logs (Action_Type, Table_Name, Record_ID, Action_Details, Action_Time)
         VALUES (?, ?, ?, ?, NOW())"
    );
    if ($stmt) $stmt->bind_param("ssis", $type, $table, $recordId, $details) && $stmt->execute();
}

function sendAdminResponse($status, $message, $data = [], $code = 200) {
    while (ob_get_level() > 0) ob_end_clean();
    header('Content-Type: application/json');
    http_response_code($code);
    echo json_encode(['status' => $status, 'message' => $message, 'data' => $data]);
    exit;
}
?>
