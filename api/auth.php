<?php
/**
 * AUTHENTICATION API
 * Handles customer login, registration, logout
 */

session_start();
header('Content-Type: application/json');

require_once '../config/database.php';
require_once '../includes/functions.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

// Handle different authentication actions
switch ($action) {
    case 'register':
        handleRegister($connection);
        break;
    case 'login':
        handleLogin($connection);
        break;
    case 'admin-login':          // ← ADD THIS
        handleAdminLogin($connection);
        break;
    case 'logout':
        handleLogout();
        break;
    case 'check':
        handleCheckStatus($connection);
        break;
    default:
        sendResponse('error', 'Invalid action');
}

/**
 * REGISTER NEW CUSTOMER
 */
function handleRegister($connection) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse('error', 'POST request required');
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate input
    $name = sanitize($input['name'] ?? '');
    $email = sanitize($input['email'] ?? '');
    $password = $input['password'] ?? '';
    $phone = sanitize($input['phone'] ?? '');
    $address = sanitize($input['address'] ?? '');
    
    if (empty($name) || empty($email) || empty($password) || empty($phone) || empty($address)) {
        sendResponse('error', 'All fields are required');
    }
    
    if (!isValidEmail($email)) {
        sendResponse('error', 'Invalid email format');
    }
    
    if (strlen($password) < 6) {
        sendResponse('error', 'Password must be at least 6 characters');
    }
    
    // Check if email already exists
    $check = $connection->query("SELECT Customer_ID FROM Customer WHERE Customer_Email = '$email'");
    if ($check->num_rows > 0) {
        sendResponse('error', 'Email already registered');
    }
    
    // Hash password
    $hashedPassword = hashPassword($password);
    
    // Insert into database
    $sql = "INSERT INTO Customer (Customer_Name, Customer_Email, Customer_Phone, Customer_Address, Customer_Password) 
            VALUES ('$name', '$email', '$phone', '$address', '$hashedPassword')";
    
    if ($connection->query($sql) === TRUE) {
        $customerId = $connection->insert_id;
        $_SESSION['customer_id'] = $customerId;
        $_SESSION['customer_name'] = $name;
        
        sendResponse('success', 'Registration successful', ['customer_id' => $customerId]);
    } else {
        sendResponse('error', 'Registration failed: ' . $connection->error);
    }
}

/**
 * LOGIN CUSTOMER
 */
function handleLogin($connection) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse('error', 'POST request required');
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    $email = sanitize($input['email'] ?? '');
    $password = $input['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        sendResponse('error', 'Email and password required');
    }
    
    // Query customer
    $result = $connection->query("SELECT Customer_ID, Customer_Name, Customer_Email, Customer_Password FROM Customer WHERE Customer_Email = '$email'");
    
    if ($result->num_rows === 0) {
        sendResponse('error', 'Email or password incorrect');
    }
    
    $customer = $result->fetch_assoc();
    
    if (!verifyPassword($password, $customer['Customer_Password'])) {
        sendResponse('error', 'Email or password incorrect');
    }
    
    // Set session
    $_SESSION['customer_id'] = $customer['Customer_ID'];
    $_SESSION['customer_name'] = $customer['Customer_Name'];
    
    sendResponse('success', 'Login successful', [
        'customer_id' => $customer['Customer_ID'],
        'customer_name' => $customer['Customer_Name']
    ]);
}

/**
 * LOGOUT CUSTOMER
 */
function handleLogout() {
    session_destroy();
    sendResponse('success', 'Logout successful');
}

/**
 * CHECK LOGIN STATUS
 */
function handleCheckStatus($connection) {
    if (isLoggedIn()) {
        $id  = intval(getCurrentUserId());
        $res = $connection->query(
            "SELECT Customer_Email, Customer_Avatar FROM Customer WHERE Customer_ID = $id"
        );
        $row = $res ? $res->fetch_assoc() : [];

        sendResponse('success', 'User logged in', [
            'customer_id'     => $id,
            'customer_name'   => $_SESSION['customer_name'] ?? '',
            'customer_email'  => $row['Customer_Email'] ?? '',
            'customer_avatar' => $row['Customer_Avatar']
                ? '/crochet-bloomsv2/images/avatars/' . $row['Customer_Avatar']
                : null,
        ]);
    } else {
        sendResponse('success', 'User not logged in');
    }
}

/**
 * LOGIN ADMIN
 */
function handleAdminLogin($connection) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse('error', 'POST request required');
    }

    $input = json_decode(file_get_contents('php://input'), true);

    $email = sanitize($input['email'] ?? '');       // ← was 'username'
    $password = $input['password'] ?? '';

    if (empty($email) || empty($password)) {
        sendResponse('error', 'Email and password required');
    }

    // Query admin by email
    $result = $connection->query(
        "SELECT Admin_ID, Admin_Name, Admin_Email, Admin_Password, Admin_Role 
         FROM Admin 
         WHERE Admin_Email = '$email'"             // ← was Admin_Username
    );

    if ($result->num_rows === 0) {
        sendResponse('error', 'Email or password incorrect');
    }

    $admin = $result->fetch_assoc();

    if (!verifyPassword($password, $admin['Admin_Password'])) {   // ← plain text compare since DB isn't hashed
        sendResponse('error', 'Email or password incorrect');
    }

    $_SESSION['admin_id'] = $admin['Admin_ID'];
    $_SESSION['admin_name'] = $admin['Admin_Name'];
    $_SESSION['admin_role'] = $admin['Admin_Role'];

    sendResponse('success', 'Admin login successful', [
        'admin_id'   => $admin['Admin_ID'],
        'admin_name' => $admin['Admin_Name'],
        'admin_role' => $admin['Admin_Role']
    ]);
}

?>
