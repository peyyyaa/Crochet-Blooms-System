<?php
ob_start();
ini_set('display_errors', 0);
error_reporting(0);
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');

require_once '../config/database.php';
require_once '../includes/functions.php';

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'list':   listReviews($connection);   break;
    case 'submit': submitReview($connection);  break;
    case 'check':  checkReviewed($connection); break;
    default:       sendRes('error', 'Invalid action', [], 400);
}

function listReviews($connection) {
    $productId = intval($_GET['product_id'] ?? 0);
    if (!$productId) { sendRes('error', 'Product ID required', [], 400); return; }

    $stmt = $connection->prepare("
        SELECT r.Review_ID, r.Rating, r.Comment, r.Created_At,
               c.Customer_Name, c.Customer_Avatar
        FROM Review r
        JOIN Customer c ON r.Customer_ID = c.Customer_ID
        WHERE r.Product_ID = ?
        ORDER BY r.Created_At DESC
        LIMIT 50
    ");
    if (!$stmt) { sendRes('error', 'DB error', [], 500); return; }
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $reviews = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    // Build avatar URLs
    foreach ($reviews as &$r) {
        $r['avatar_url'] = $r['Customer_Avatar']
            ? '/crochet-bloomsv2/images/avatars/' . $r['Customer_Avatar']
            : null;
    }

    // Aggregate stats
    $aggStmt = $connection->prepare(
        "SELECT AVG(Rating) as avg_rating, COUNT(*) as total FROM Review WHERE Product_ID = ?"
    );
    $aggStmt->bind_param("i", $productId);
    $aggStmt->execute();
    $agg = $aggStmt->get_result()->fetch_assoc();

    sendRes('success', 'Reviews retrieved', [
        'reviews'    => $reviews,
        'avg_rating' => round(floatval($agg['avg_rating']), 1),
        'total'      => intval($agg['total']),
    ]);
}

function submitReview($connection) {
    if (!isLoggedIn()) {
        sendRes('error', 'Login required', [], 401);
        return;
    }

    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data || !isset($data['product_id']) || !isset($data['rating'])) {
        sendRes('error', 'Product ID and rating required', [], 400);
        return;
    }

    $productId  = intval($data['product_id']);
    $rating     = intval($data['rating']);
    $comment    = trim($data['comment'] ?? '');
    $customerId = intval(getCurrentUserId());

    if ($rating < 1 || $rating > 5) {
        sendRes('error', 'Rating must be 1-5', [], 400);
        return;
    }
    if (!$productId) {
        sendRes('error', 'Invalid product', [], 400);
        return;
    }

    // Check product exists
    $prodRes = $connection->query("SELECT Product_ID FROM Product WHERE Product_ID = $productId");
    if (!$prodRes || $prodRes->num_rows === 0) {
        sendRes('error', 'Product not found', [], 404);
        return;
    }

    // Check if already reviewed
    $chkStmt = $connection->prepare(
        "SELECT Review_ID FROM Review WHERE Product_ID = ? AND Customer_ID = ?"
    );
    if (!$chkStmt) {
        sendRes('error', 'Database error: ' . $connection->error, [], 500);
        return;
    }
    $chkStmt->bind_param("ii", $productId, $customerId);
    $chkStmt->execute();
    if ($chkStmt->get_result()->num_rows > 0) {
        $updStmt = $connection->prepare(
            "UPDATE Review SET Rating = ?, Comment = ?, Created_At = NOW()
             WHERE Product_ID = ? AND Customer_ID = ?"
        );
        if (!$updStmt) {
            sendRes('error', 'Database error: ' . $connection->error, [], 500);
            return;
        }
        $updStmt->bind_param("isii", $rating, $comment, $productId, $customerId);
        $updStmt->execute();
        sendRes('success', 'Review updated');
        return;
    }

    $stmt = $connection->prepare(
        "INSERT INTO Review (Product_ID, Customer_ID, Rating, Comment, Created_At)
         VALUES (?, ?, ?, ?, NOW())"
    );
    if (!$stmt) {
        sendRes('error', 'Database error: ' . $connection->error, [], 500);
        return;
    }
    $stmt->bind_param("iiis", $productId, $customerId, $rating, $comment);

    if ($stmt->execute()) {
        sendRes('success', 'Review submitted', ['review_id' => $connection->insert_id]);
    } else {
        sendRes('error', 'Failed to submit review', [], 500);
    }
}

function checkReviewed($connection) {
    if (!isLoggedIn()) {
        sendRes('success', 'ok', ['reviewed' => []]);
        return;
    }
    $customerId = intval(getCurrentUserId());
    $raw = trim($_GET['product_ids'] ?? '');
    $ids = array_filter(array_map('intval', explode(',', $raw)));
    if (empty($ids)) {
        sendRes('success', 'ok', ['reviewed' => []]);
        return;
    }
    $placeholders = implode(',', $ids);
    $result = $connection->query(
        "SELECT Product_ID FROM Review WHERE Customer_ID = $customerId AND Product_ID IN ($placeholders)"
    );
    $reviewed = [];
    while ($row = $result->fetch_assoc()) {
        $reviewed[] = intval($row['Product_ID']);
    }
    sendRes('success', 'ok', ['reviewed' => $reviewed]);
}

function sendRes($status, $message, $data = [], $code = 200) {
    while (ob_get_level() > 0) ob_end_clean();
    header('Content-Type: application/json');
    http_response_code($code);
    echo json_encode(['status' => $status, 'message' => $message, 'data' => $data]);
    exit;
}
?>
