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
    case 'get':             getAdminProfile($connection); break;
    case 'update-info':     updateAdminInfo($connection); break;
    case 'change-password': changeAdminPassword($connection); break;
    case 'upload-avatar':   uploadAdminAvatar($connection); break;
    default:                sendAdminResponse('error', 'Invalid action', [], 400);
}

function getAdminProfile($connection) {
    $id   = intval($_SESSION['admin_id']);
    $stmt = $connection->prepare(
        "SELECT Admin_ID, Admin_Name, Admin_Email, Admin_Avatar FROM Admin WHERE Admin_ID = ?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();
    if (!$admin) { sendAdminResponse('error', 'Admin not found'); return; }
    if ($admin['Admin_Avatar']) {
        $admin['avatar_url'] = '/crochet-bloomsv2/images/avatars/' . $admin['Admin_Avatar'];
    } else {
        $admin['avatar_url'] = null;
    }
    sendAdminResponse('success', 'Profile retrieved', $admin);
}

function updateAdminInfo($connection) {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) { sendAdminResponse('error', 'No data provided', [], 400); return; }

    $id    = intval($_SESSION['admin_id']);
    $name  = trim($data['name'] ?? '');
    $email = trim($data['email'] ?? '');

    if (!$name) { sendAdminResponse('error', 'Name is required', [], 400); return; }
    if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        sendAdminResponse('error', 'Invalid email', [], 400); return;
    }

    $stmt = $connection->prepare(
        "UPDATE Admin SET Admin_Name = ?, Admin_Email = ? WHERE Admin_ID = ?"
    );
    $stmt->bind_param("ssi", $name, $email, $id);

    if ($stmt->execute()) {
        $_SESSION['admin_name']  = $name;
        $_SESSION['admin_email'] = $email;
        sendAdminResponse('success', 'Profile updated');
    } else {
        sendAdminResponse('error', 'Update failed', [], 500);
    }
}

function changeAdminPassword($connection) {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data || !isset($data['old_password']) || !isset($data['new_password'])) {
        sendAdminResponse('error', 'Old and new password required', [], 400);
        return;
    }

    $id  = intval($_SESSION['admin_id']);
    $old = $data['old_password'];
    $new = $data['new_password'];

    if (strlen($new) < 6) { sendAdminResponse('error', 'New password must be at least 6 characters', [], 400); return; }

    $stmt = $connection->prepare("SELECT Admin_Password FROM Admin WHERE Admin_ID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if (!$row || !password_verify($old, $row['Admin_Password'])) {
        sendAdminResponse('error', 'Current password is incorrect', [], 400);
        return;
    }

    $hash     = password_hash($new, PASSWORD_DEFAULT);
    $updStmt  = $connection->prepare("UPDATE Admin SET Admin_Password = ? WHERE Admin_ID = ?");
    $updStmt->bind_param("si", $hash, $id);

    if ($updStmt->execute()) {
        sendAdminResponse('success', 'Password changed successfully');
    } else {
        sendAdminResponse('error', 'Failed to change password', [], 500);
    }
}

function uploadAdminAvatar($connection) {
    $id = intval($_SESSION['admin_id']);

    if (empty($_FILES['avatar'])) {
        sendAdminResponse('error', 'No file uploaded', [], 400);
        return;
    }

    $file    = $_FILES['avatar'];
    $maxSize = 2 * 1024 * 1024;
    $allowed = ['image/jpeg', 'image/png', 'image/webp'];

    if ($file['size'] > $maxSize) { sendAdminResponse('error', 'File too large (max 2MB)', [], 400); return; }

    $finfo    = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    if (!in_array($mimeType, $allowed)) { sendAdminResponse('error', 'Invalid file type', [], 400); return; }

    $ext      = ($mimeType === 'image/png') ? 'png' : (($mimeType === 'image/webp') ? 'webp' : 'jpg');
    $filename = "admin_{$id}_" . time() . '.' . $ext;
    $destDir  = __DIR__ . '/../../images/avatars/';
    if (!is_dir($destDir)) mkdir($destDir, 0755, true);

    if (!move_uploaded_file($file['tmp_name'], $destDir . $filename)) {
        sendAdminResponse('error', 'Failed to save file', [], 500);
        return;
    }

    // Delete old avatar
    $oldRes = $connection->query("SELECT Admin_Avatar FROM Admin WHERE Admin_ID = $id");
    $oldRow = $oldRes ? $oldRes->fetch_assoc() : null;
    if ($oldRow && $oldRow['Admin_Avatar']) {
        $oldFile = $destDir . $oldRow['Admin_Avatar'];
        if (file_exists($oldFile)) unlink($oldFile);
    }

    $stmt = $connection->prepare("UPDATE Admin SET Admin_Avatar = ? WHERE Admin_ID = ?");
    $stmt->bind_param("si", $filename, $id);
    $stmt->execute();

    $_SESSION['admin_avatar'] = $filename;

    sendAdminResponse('success', 'Avatar updated', [
        'avatar_url' => '/crochet-bloomsv2/images/avatars/' . $filename,
    ]);
}

function sendAdminResponse($status, $message, $data = [], $code = 200) {
    while (ob_get_level() > 0) ob_end_clean();
    http_response_code($code);
    echo json_encode(['status' => $status, 'message' => $message, 'data' => $data]);
    exit;
}
?>
