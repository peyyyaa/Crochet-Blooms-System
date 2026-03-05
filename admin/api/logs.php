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

$action = $_GET['action'] ?? 'list';

switch ($action) {
    case 'list': listLogs($connection); break;
    default:     sendAdminResponse('error', 'Invalid action', [], 400);
}

function listLogs($connection) {
    $page      = max(1, intval($_GET['page'] ?? 1));
    $limit     = 30;
    $offset    = ($page - 1) * $limit;
    $type      = trim($_GET['type'] ?? '');
    $table     = trim($_GET['table'] ?? '');

    $where  = [];
    $params = [];
    $types  = '';

    if ($type) {
        $where[]  = "Action_Type = ?";
        $params[] = $type;
        $types   .= 's';
    }
    if ($table) {
        $where[]  = "Table_Name = ?";
        $params[] = $table;
        $types   .= 's';
    }

    $whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $sql = "SELECT Log_ID, Action_Type, Table_Name, Record_ID, Action_Details, Action_Time
            FROM Logs $whereSQL
            ORDER BY Action_Time DESC
            LIMIT ? OFFSET ?";

    $params[] = $limit;
    $params[] = $offset;
    $types   .= 'ii';

    $stmt = $connection->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $logs = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $cntSQL   = "SELECT COUNT(*) as total FROM Logs $whereSQL";
    $cntParams = array_slice($params, 0, -2);
    $cntTypes  = substr($types, 0, -2);
    $cntStmt   = $connection->prepare($cntSQL);
    if ($cntParams) $cntStmt->bind_param($cntTypes, ...$cntParams);
    $cntStmt->execute();
    $total = $cntStmt->get_result()->fetch_assoc()['total'];

    sendAdminResponse('success', 'Logs retrieved', [
        'logs'  => $logs,  'total' => intval($total),
        'page'  => $page,  'pages' => ceil($total / $limit),
    ]);
}

function sendAdminResponse($status, $message, $data = [], $code = 200) {
    while (ob_get_level() > 0) ob_end_clean();
    http_response_code($code);
    echo json_encode(['status' => $status, 'message' => $message, 'data' => $data]);
    exit;
}
?>
