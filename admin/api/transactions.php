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
    case 'list':          listTransactions($connection); break;
    case 'detail':        getTransactionDetail($connection); break;
    case 'update-status': updateTransactionStatus($connection); break;
    default:              sendAdminResponse('error', 'Invalid action', [], 400);
}

function listTransactions($connection) {
    $page   = max(1, intval($_GET['page'] ?? 1));
    $limit  = 20;
    $offset = ($page - 1) * $limit;
    $status = trim($_GET['status'] ?? '');
    $search = trim($_GET['search'] ?? '');

    $where  = [];
    $params = [];
    $types  = '';

    if ($status) {
        $where[]  = "t.Payment_Status = ?";
        $params[] = $status;
        $types   .= 's';
    }
    if ($search) {
        $like     = "%$search%";
        $where[]  = "(c.Customer_Name LIKE ? OR t.Transaction_ID LIKE ?)";
        $params[] = $like;
        $params[] = $like;
        $types   .= 'ss';
    }

    $whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $sql = "SELECT t.Transaction_ID, t.Order_ID, t.Transaction_Date,
                   t.Payment_Status, t.Payment_Method, t.Total_Amount,
                   t.Payment_Proof, c.Customer_Name, c.Customer_Email
            FROM `Transaction` t
            JOIN Orders o ON t.Order_ID = o.Order_ID
            JOIN Customer c ON o.Customer_ID = c.Customer_ID
            $whereSQL
            ORDER BY t.Transaction_Date DESC
            LIMIT ? OFFSET ?";

    $params[] = $limit;
    $params[] = $offset;
    $types   .= 'ii';

    $stmt = $connection->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $transactions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $cntSQL   = "SELECT COUNT(*) as total FROM `Transaction` t
                 JOIN Orders o ON t.Order_ID = o.Order_ID
                 JOIN Customer c ON o.Customer_ID = c.Customer_ID $whereSQL";
    $cntParams = array_slice($params, 0, -2);
    $cntTypes  = substr($types, 0, -2);
    $cntStmt   = $connection->prepare($cntSQL);
    if ($cntParams) $cntStmt->bind_param($cntTypes, ...$cntParams);
    $cntStmt->execute();
    $total = $cntStmt->get_result()->fetch_assoc()['total'];

    sendAdminResponse('success', 'Transactions retrieved', [
        'transactions' => $transactions, 'total' => intval($total),
        'page'         => $page,         'pages' => ceil($total / $limit),
    ]);
}

function getTransactionDetail($connection) {
    $id = intval($_GET['id'] ?? 0);
    if (!$id) { sendAdminResponse('error', 'Transaction ID required', [], 400); return; }

    $stmt = $connection->prepare("
        SELECT t.Transaction_ID, t.Order_ID, t.Transaction_Date,
               t.Payment_Status, t.Payment_Method, t.Total_Amount, t.Payment_Proof,
               c.Customer_Name, c.Customer_Email, c.Customer_Phone,
               o.Order_Status
        FROM `Transaction` t
        JOIN Orders o ON t.Order_ID = o.Order_ID
        JOIN Customer c ON o.Customer_ID = c.Customer_ID
        WHERE t.Transaction_ID = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) { sendAdminResponse('error', 'Transaction not found'); return; }
    sendAdminResponse('success', 'Transaction detail', $result->fetch_assoc());
}

function updateTransactionStatus($connection) {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data || !isset($data['transaction_id']) || !isset($data['status'])) {
        sendAdminResponse('error', 'Transaction ID and status required', [], 400);
        return;
    }

    $txId   = intval($data['transaction_id']);
    $status = trim($data['status']);
    $valid  = ['Pending', 'Verified', 'Rejected'];

    if (!in_array($status, $valid)) {
        sendAdminResponse('error', 'Invalid status', [], 400);
        return;
    }

    $stmt = $connection->prepare("UPDATE `Transaction` SET Payment_Status = ? WHERE Transaction_ID = ?");
    $stmt->bind_param("si", $status, $txId);

    if ($stmt->execute()) {
        adminLog($connection, 'UPDATE', 'Transaction', $txId, "Payment status set to $status");
        sendAdminResponse('success', 'Transaction status updated', ['status' => $status]);
    } else {
        sendAdminResponse('error', 'Update failed', [], 500);
    }
}

function adminLog($connection, $type, $table, $recordId, $details) {
    $stmt = $connection->prepare(
        "INSERT INTO Logs (Action_Type, Table_Name, Record_ID, Action_Details, Action_Time)
         VALUES (?, ?, ?, ?, NOW())"
    );
    if ($stmt) { $stmt->bind_param("ssis", $type, $table, $recordId, $details); $stmt->execute(); }
}

function sendAdminResponse($status, $message, $data = [], $code = 200) {
    while (ob_get_level() > 0) ob_end_clean();
    http_response_code($code);
    echo json_encode(['status' => $status, 'message' => $message, 'data' => $data]);
    exit;
}
?>
