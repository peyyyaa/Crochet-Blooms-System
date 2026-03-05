<?php
ob_start();
ini_set('display_errors', 0);
error_reporting(0);
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');

require_once '../../config/database.php';

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'login':  handleAdminLogin($connection); break;
    case 'logout': handleAdminLogout(); break;
    case 'check':  checkAdminStatus($connection); break;
    default:       sendAdminResponse('error', 'Invalid action', [], 400);
}

function handleAdminLogin($connection) {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data || !isset($data['email']) || !isset($data['password'])) {
        sendAdminResponse('error', 'Email and password required');
        return;
    }
    $email    = trim($data['email']);
    $password = trim($data['password']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        sendAdminResponse('error', 'Invalid email format');
        return;
    }

    $stmt = $connection->prepare("SELECT Admin_ID, Admin_Email, Admin_Password, Admin_Name, Admin_Avatar FROM Admin WHERE Admin_Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        sendAdminResponse('error', 'Invalid email or password');
        return;
    }

    $admin = $result->fetch_assoc();

    if (!password_verify($password, $admin['Admin_Password'])) {
        sendAdminResponse('error', 'Invalid email or password');
        return;
    }

    $_SESSION['admin_id']     = $admin['Admin_ID'];
    $_SESSION['admin_email']  = $admin['Admin_Email'];
    $_SESSION['admin_name']   = $admin['Admin_Name'];
    $_SESSION['admin_avatar'] = $admin['Admin_Avatar'];

    sendAdminResponse('success', 'Login successful', [
        'admin_id'    => $admin['Admin_ID'],
        'admin_name'  => $admin['Admin_Name'],
        'admin_email' => $admin['Admin_Email'],
    ]);
}

function handleAdminLogout() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
    }
    session_destroy();
    sendAdminResponse('success', 'Logged out');
}

function checkAdminStatus($connection) {
    if (!isset($_SESSION['admin_id'])) {
        sendAdminResponse('error', 'Not logged in');
        return;
    }
    $id   = intval($_SESSION['admin_id']);
    $stmt = $connection->prepare("SELECT Admin_ID, Admin_Name, Admin_Email, Admin_Avatar FROM Admin WHERE Admin_ID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $avatar = ($row && $row['Admin_Avatar'])
        ? '/crochet-bloomsv2/images/avatars/' . $row['Admin_Avatar']
        : null;

    sendAdminResponse('success', 'Logged in', [
        'admin_id'     => $_SESSION['admin_id'],
        'admin_name'   => $_SESSION['admin_name'],
        'admin_email'  => $_SESSION['admin_email'],
        'admin_avatar' => $avatar,
    ]);
}

function sendAdminResponse($status, $message, $data = [], $code = 200) {
    while (ob_get_level() > 0) ob_end_clean();
    http_response_code($code);
    echo json_encode(['status' => $status, 'message' => $message, 'data' => $data]);
    exit;
}
?>
