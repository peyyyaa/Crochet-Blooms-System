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
    case 'list':   listCustomers($connection); break;
    case 'detail': getCustomerDetail($connection); break;
    default:       sendAdminResponse('error', 'Invalid action', [], 400);
}

function listCustomers($connection) {
    $page   = max(1, intval($_GET['page'] ?? 1));
    $limit  = 20;
    $offset = ($page - 1) * $limit;
    $search = trim($_GET['search'] ?? '');

    $where  = [];
    $params = [];
    $types  = '';

    if ($search) {
        $like     = "%$search%";
        $where[]  = "(c.Customer_Name LIKE ? OR c.Customer_Email LIKE ?)";
        $params[] = $like;
        $params[] = $like;
        $types   .= 'ss';
    }

    $whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $sql = "SELECT c.Customer_ID, c.Customer_Name, c.Customer_Email, c.Customer_Phone,
                   c.Customer_Address, c.Customer_Avatar, c.Customer_Username,
                   COUNT(o.Order_ID) as order_count,
                   COALESCE(SUM(o.Total_Amount),0) as total_spent
            FROM Customer c
            LEFT JOIN Orders o ON o.Customer_ID = c.Customer_ID
            $whereSQL
            GROUP BY c.Customer_ID
            ORDER BY c.Customer_ID DESC
            LIMIT ? OFFSET ?";

    $params[] = $limit;
    $params[] = $offset;
    $types   .= 'ii';

    $stmt = $connection->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $customers = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $cntSQL   = "SELECT COUNT(*) as total FROM Customer c $whereSQL";
    $cntParams = array_slice($params, 0, -2);
    $cntTypes  = substr($types, 0, -2);
    $cntStmt = $connection->prepare($cntSQL);
    if ($cntParams) $cntStmt->bind_param($cntTypes, ...$cntParams);
    $cntStmt->execute();
    $total = $cntStmt->get_result()->fetch_assoc()['total'];

    sendAdminResponse('success', 'Customers retrieved', [
        'customers' => $customers, 'total' => intval($total),
        'page'      => $page,      'pages' => ceil($total / $limit),
    ]);
}

function getCustomerDetail($connection) {
    $id = intval($_GET['id'] ?? 0);
    if (!$id) { sendAdminResponse('error', 'Customer ID required', [], 400); return; }

    $stmt = $connection->prepare("
        SELECT c.Customer_ID, c.Customer_Name, c.Customer_Email, c.Customer_Phone,
               c.Customer_Address, c.Customer_Avatar, c.Customer_Username, c.Created_At,
               COUNT(o.Order_ID) as order_count,
               COALESCE(SUM(o.Total_Amount), 0) as total_spent
        FROM Customer c
        LEFT JOIN Orders o ON o.Customer_ID = c.Customer_ID
        WHERE c.Customer_ID = ?
        GROUP BY c.Customer_ID
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) { sendAdminResponse('error', 'Customer not found'); return; }
    $customer = $result->fetch_assoc();

    $orderStmt = $connection->prepare("
        SELECT o.Order_ID, o.Order_Date, o.Order_Status,
               COALESCE(o.Total_Amount, SUM(op.Quantity_Price), 0) as Total_Amount
        FROM Orders o
        LEFT JOIN Order_Product op ON op.Order_ID = o.Order_ID
        WHERE o.Customer_ID = ?
        GROUP BY o.Order_ID
        ORDER BY o.Order_Date DESC LIMIT 10
    ");
    $orderStmt->bind_param("i", $id);
    $orderStmt->execute();
    $customer['orders'] = $orderStmt->get_result()->fetch_all(MYSQLI_ASSOC);

    sendAdminResponse('success', 'Customer detail', $customer);
}

function sendAdminResponse($status, $message, $data = [], $code = 200) {
    while (ob_get_level() > 0) ob_end_clean();
    http_response_code($code);
    echo json_encode(['status' => $status, 'message' => $message, 'data' => $data]);
    exit;
}
?>
