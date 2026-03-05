<?php
ob_start();
ini_set('display_errors', 0);
error_reporting(0);
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');

require_once '../../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    sendAdminResponse('error', 'Unauthorized', [], 401);
}

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'list':         listAllOrders($connection); break;
    case 'detail':       getOrderDetail($connection); break;
    case 'update-status': updateOrderStatus($connection); break;
    case 'stats':        getOrderStats($connection); break;
    case 'sales-chart':  getSalesChart($connection); break;
    default:             sendAdminResponse('error', 'Invalid action', [], 400);
}

function listAllOrders($connection) {
    $page   = max(1, intval($_GET['page'] ?? 1));
    $limit  = 15;
    $offset = ($page - 1) * $limit;
    $status = trim($_GET['status'] ?? '');
    $search = trim($_GET['search'] ?? '');

    $where  = [];
    $params = [];
    $types  = '';

    if ($status) {
        $where[]  = "o.Order_Status = ?";
        $params[] = $status;
        $types   .= 's';
    }
    if ($search) {
        $like     = "%$search%";
        $where[]  = "(c.Customer_Name LIKE ? OR o.Order_ID LIKE ?)";
        $params[] = $like;
        $params[] = $like;
        $types   .= 'ss';
    }

    // Always exclude orders with no items
    $where[] = "EXISTS (SELECT 1 FROM Order_Product op WHERE op.Order_ID = o.Order_ID)";
    $whereSQL = 'WHERE ' . implode(' AND ', $where);

    $sql = "SELECT o.Order_ID, o.Order_Date, o.Order_Status, o.Total_Amount,
                   c.Customer_Name, c.Customer_Email
            FROM Orders o
            JOIN Customer c ON o.Customer_ID = c.Customer_ID
            $whereSQL
            ORDER BY o.Order_Date DESC
            LIMIT ? OFFSET ?";

    $params[] = $limit;
    $params[] = $offset;
    $types   .= 'ii';

    $stmt = $connection->prepare($sql);
    if ($params) $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $cntSQL  = "SELECT COUNT(*) as total FROM Orders o JOIN Customer c ON o.Customer_ID = c.Customer_ID $whereSQL";
    $cntParams = array_slice($params, 0, -2);
    $cntTypes  = substr($types, 0, -2);
    $cntStmt = $connection->prepare($cntSQL);
    if ($cntParams) $cntStmt->bind_param($cntTypes, ...$cntParams);
    $cntStmt->execute();
    $total = $cntStmt->get_result()->fetch_assoc()['total'];

    sendAdminResponse('success', 'Orders retrieved', [
        'orders' => $orders, 'total' => $total,
        'page'   => $page,   'pages' => ceil($total / $limit),
    ]);
}

function getOrderDetail($connection) {
    $id = intval($_GET['id'] ?? 0);
    if (!$id) { sendAdminResponse('error', 'Order ID required', [], 400); return; }

    $stmt = $connection->prepare("
        SELECT o.Order_ID, o.Order_Date, o.Order_Status, o.Total_Amount,
               c.Customer_ID, c.Customer_Name, c.Customer_Email, c.Customer_Phone,
               c.Customer_Address
        FROM Orders o
        JOIN Customer c ON o.Customer_ID = c.Customer_ID
        WHERE o.Order_ID = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) { sendAdminResponse('error', 'Order not found'); return; }
    $order = $result->fetch_assoc();

    // Items — derive qty from Quantity_Price / Base_Price
    $itemStmt = $connection->prepare("
        SELECT op.Product_ID, op.Quantity_Price,
               p.Product_Name, p.Base_Price, p.Product_Image
        FROM Order_Product op
        JOIN Product p ON op.Product_ID = p.Product_ID
        WHERE op.Order_ID = ?
    ");
    $itemStmt->bind_param("i", $id);
    $itemStmt->execute();
    $items = $itemStmt->get_result()->fetch_all(MYSQLI_ASSOC);
    foreach ($items as &$item) {
        $item['Quantity'] = ($item['Base_Price'] > 0)
            ? round($item['Quantity_Price'] / $item['Base_Price'])
            : 1;
    }
    $order['items'] = $items;

    // Payment info
    $txStmt = $connection->prepare("
        SELECT Transaction_ID, Payment_Status, Payment_Method, Total_Amount, Transaction_Date
        FROM Transaction WHERE Order_ID = ? ORDER BY Transaction_ID DESC LIMIT 1
    ");
    $txStmt->bind_param("i", $id);
    $txStmt->execute();
    $order['payment'] = $txStmt->get_result()->fetch_assoc();

    sendAdminResponse('success', 'Order detail retrieved', $order);
}

function updateOrderStatus($connection) {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data || !isset($data['order_id']) || !isset($data['status'])) {
        sendAdminResponse('error', 'Order ID and status required', [], 400);
        return;
    }

    $orderId = intval($data['order_id']);
    $status  = trim($data['status']);
    $valid   = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];

    if (!in_array($status, $valid)) {
        sendAdminResponse('error', 'Invalid status', [], 400);
        return;
    }

    $stmt = $connection->prepare("UPDATE Orders SET Order_Status = ? WHERE Order_ID = ?");
    $stmt->bind_param("si", $status, $orderId);

    if ($stmt->execute()) {
        adminLog($connection, 'UPDATE', 'Orders', $orderId, "Status changed to $status");
        sendAdminResponse('success', 'Status updated', ['order_id' => $orderId, 'status' => $status]);
    } else {
        sendAdminResponse('error', 'Update failed', [], 500);
    }
}

function getOrderStats($connection) {
    $total   = $connection->query("SELECT COUNT(*) as n FROM Orders")->fetch_assoc()['n'];
    $revenue = $connection->query("SELECT COALESCE(SUM(Total_Amount),0) as r FROM Orders WHERE Order_Status != 'Cancelled'")->fetch_assoc()['r'];
    $customers = $connection->query("SELECT COUNT(*) as n FROM Customer")->fetch_assoc()['n'];

    $statusRes = $connection->query("SELECT Order_Status, COUNT(*) as cnt FROM Orders GROUP BY Order_Status");
    $statuses  = [];
    while ($row = $statusRes->fetch_assoc()) $statuses[$row['Order_Status']] = intval($row['cnt']);

    $recent = $connection->query("
        SELECT o.Order_ID, o.Order_Date, o.Order_Status, o.Total_Amount, c.Customer_Name
        FROM Orders o JOIN Customer c ON o.Customer_ID = c.Customer_ID
        ORDER BY o.Order_Date DESC LIMIT 5
    ")->fetch_all(MYSQLI_ASSOC);

    $prodCount = $connection->query("SELECT COUNT(*) as n FROM Product")->fetch_assoc()['n'];

    sendAdminResponse('success', 'Stats retrieved', [
        'total_orders'    => intval($total),
        'total_revenue'   => floatval($revenue),
        'total_customers' => intval($customers),
        'total_products'  => intval($prodCount),
        'orders_by_status'=> $statuses,
        'recent_orders'   => $recent,
    ]);
}

function getSalesChart($connection) {
    $days = intval($_GET['days'] ?? 30);
    if ($days < 7 || $days > 365) $days = 30;

    $result = $connection->query("
        SELECT DATE(Order_Date) as day, SUM(Total_Amount) as revenue, COUNT(*) as orders
        FROM Orders
        WHERE Order_Date >= DATE_SUB(CURDATE(), INTERVAL $days DAY)
          AND Order_Status != 'Cancelled'
        GROUP BY DATE(Order_Date)
        ORDER BY day ASC
    ");
    $rows = $result->fetch_all(MYSQLI_ASSOC);
    sendAdminResponse('success', 'Chart data', ['rows' => $rows]);
}

function adminLog($connection, $type, $table, $recordId, $details) {
    $stmt = $connection->prepare(
        "INSERT INTO Logs (Action_Type, Table_Name, Record_ID, Action_Details, Action_Time)
         VALUES (?, ?, ?, ?, NOW())"
    );
    $stmt->bind_param("ssis", $type, $table, $recordId, $details);
    $stmt->execute();
}

function sendAdminResponse($status, $message, $data = [], $code = 200) {
    while (ob_get_level() > 0) ob_end_clean();
    http_response_code($code);
    echo json_encode(['status' => $status, 'message' => $message, 'data' => $data]);
    exit;
}
?>
