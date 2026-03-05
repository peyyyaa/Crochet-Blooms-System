<?php
/**
 * PROFILE API
 * Handles customer profile: get info, update info, upload avatar
 */

ob_start();
ini_set('display_errors', 0);
error_reporting(0);

if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');

require_once '../config/database.php';
require_once '../includes/functions.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'get':
        handleGetProfile($connection);
        break;
    case 'update-info':
        handleUpdateInfo($connection);
        break;
    case 'upload-avatar':
        handleUploadAvatar($connection);
        break;
    default:
        sendResponse('error', 'Invalid action');
}

/**
 * GET PROFILE INFO
 */
function handleGetProfile($connection) {
    if (!isLoggedIn()) {
        sendResponse('error', 'Not logged in');
    }

    $id  = intval(getCurrentUserId());
    $res = $connection->query(
        "SELECT Customer_Name, Customer_Email, Customer_Phone, Customer_Address,
                Customer_Avatar, Customer_Username
         FROM Customer WHERE Customer_ID = $id"
    );

    if (!$res || $res->num_rows === 0) {
        sendResponse('error', 'Customer not found');
    }

    $row = $res->fetch_assoc();
    sendResponse('success', 'Profile loaded', [
        'name'     => $row['Customer_Name'],
        'email'    => $row['Customer_Email'],
        'phone'    => $row['Customer_Phone'],
        'address'  => $row['Customer_Address'],
        'username' => $row['Customer_Username'] ?? '',
        'avatar'   => $row['Customer_Avatar']
            ? '/crochet-bloomsv2/images/avatars/' . $row['Customer_Avatar']
            : null,
    ]);
}

/**
 * UPDATE PROFILE INFO (name, username, phone, address)
 */
function handleUpdateInfo($connection) {
    if (!isLoggedIn()) {
        sendResponse('error', 'Not logged in');
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse('error', 'POST required');
    }

    $input    = json_decode(file_get_contents('php://input'), true);
    $id       = intval(getCurrentUserId());
    $name     = sanitize($input['name']     ?? '');
    $username = sanitize($input['username'] ?? '');
    $phone    = sanitize($input['phone']    ?? '');
    $address  = sanitize($input['address']  ?? '');

    if (empty($name)) {
        sendResponse('error', 'Name is required');
    }

    $connection->query(
        "UPDATE Customer
         SET Customer_Name = '$name',
             Customer_Username = '$username',
             Customer_Phone = '$phone',
             Customer_Address = '$address'
         WHERE Customer_ID = $id"
    );

    // Update session name
    $_SESSION['customer_name'] = $name;

    sendResponse('success', 'Profile updated', [
        'name'     => $name,
        'username' => $username,
    ]);
}

/**
 * UPLOAD AVATAR
 */
function handleUploadAvatar($connection) {
    if (!isLoggedIn()) {
        sendResponse('error', 'Not logged in');
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse('error', 'POST required');
    }

    if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
        sendResponse('error', 'No file uploaded or upload error');
    }

    $file     = $_FILES['avatar'];
    $maxSize  = 2 * 1024 * 1024; // 2 MB

    if ($file['size'] > $maxSize) {
        sendResponse('error', 'File too large (max 2 MB)');
    }

    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime  = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, $allowedTypes)) {
        sendResponse('error', 'Invalid file type. Only JPG, PNG, GIF, WEBP allowed');
    }

    $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
    $id       = intval(getCurrentUserId());
    $filename = 'customer_' . $id . '_' . time() . '.' . strtolower($ext);
    $dest     = __DIR__ . '/../images/avatars/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        sendResponse('error', 'Failed to save file');
    }

    // Delete old avatar file if it exists
    $old = $connection->query("SELECT Customer_Avatar FROM Customer WHERE Customer_ID = $id")->fetch_assoc();
    if (!empty($old['Customer_Avatar'])) {
        $oldPath = __DIR__ . '/../images/avatars/' . $old['Customer_Avatar'];
        if (file_exists($oldPath)) @unlink($oldPath);
    }

    $connection->query(
        "UPDATE Customer SET Customer_Avatar = '$filename' WHERE Customer_ID = $id"
    );

    sendResponse('success', 'Avatar uploaded', [
        'avatar' => '/crochet-bloomsv2/images/avatars/' . $filename,
    ]);
}
?>
