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
    case 'list':   listReviews($connection); break;
    case 'delete': deleteReview($connection); break;
    default:       sendAdminResponse('error', 'Invalid action', [], 400);
}

function listReviews($connection) {
    $page      = max(1, intval($_GET['page'] ?? 1));
    $limit     = 20;
    $offset    = ($page - 1) * $limit;
    $productId = intval($_GET['product_id'] ?? 0);
    $rating    = intval($_GET['rating'] ?? 0);

    $where  = [];
    $params = [];
    $types  = '';

    if ($productId) {
        $where[]  = "r.Product_ID = ?";
        $params[] = $productId;
        $types   .= 'i';
    }
    if ($rating >= 1 && $rating <= 5) {
        $where[]  = "r.Rating = ?";
        $params[] = $rating;
        $types   .= 'i';
    }

    $whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $sql = "SELECT r.Review_ID, r.Rating, r.Comment, r.Created_At,
                   p.Product_ID, p.Product_Name, p.Product_Image,
                   c.Customer_ID, c.Customer_Name
            FROM Review r
            JOIN Product p ON r.Product_ID = p.Product_ID
            JOIN Customer c ON r.Customer_ID = c.Customer_ID
            $whereSQL
            ORDER BY r.Created_At DESC
            LIMIT ? OFFSET ?";

    $params[] = $limit;
    $params[] = $offset;
    $types   .= 'ii';

    $stmt = $connection->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $reviews = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $cntSQL   = "SELECT COUNT(*) as total FROM Review r
                 JOIN Product p ON r.Product_ID = p.Product_ID
                 JOIN Customer c ON r.Customer_ID = c.Customer_ID $whereSQL";
    $cntParams = array_slice($params, 0, -2);
    $cntTypes  = substr($types, 0, -2);
    $cntStmt   = $connection->prepare($cntSQL);
    if ($cntParams) $cntStmt->bind_param($cntTypes, ...$cntParams);
    $cntStmt->execute();
    $total = $cntStmt->get_result()->fetch_assoc()['total'];

    sendAdminResponse('success', 'Reviews retrieved', [
        'reviews' => $reviews, 'total' => intval($total),
        'page'    => $page,    'pages' => ceil($total / $limit),
    ]);
}

function deleteReview($connection) {
    $id = intval($_GET['id'] ?? 0);
    if (!$id) { sendAdminResponse('error', 'Review ID required', [], 400); return; }

    $stmt = $connection->prepare("DELETE FROM Review WHERE Review_ID = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        adminLog($connection, 'DELETE', 'Review', $id, "Deleted review ID $id");
        sendAdminResponse('success', 'Review deleted');
    } else {
        sendAdminResponse('error', 'Review not found or delete failed');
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
