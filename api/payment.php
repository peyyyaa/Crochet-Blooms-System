<?php
/**
 * PAYMENT PROCESSING API
 * Handles payment methods and transaction creation
 */

ob_start();
ini_set('display_errors', 0);
error_reporting(0);

if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');

require_once '../config/database.php';
require_once '../includes/functions.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'process':
        handleProcessPayment($connection);
        break;
    case 'upload-proof':
        handleUploadPaymentProof($connection);
        break;
    case 'validate-payment':
        handleValidatePayment($connection);
        break;
    default:
        sendResponse('error', 'Invalid action');
}

/**
 * PROCESS PAYMENT AND CREATE ORDER
 */
function handleProcessPayment($connection) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse('error', 'POST request required');
    }
    
    if (!isLoggedIn()) {
        sendResponse('error', 'You must be logged in');
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    $orderId = intval($input['order_id'] ?? 0);
    $paymentMethod = sanitize($input['payment_method'] ?? '');
    $totalAmount = floatval($input['total_amount'] ?? 0);
    $transactionRef = generateTransactionReference();
    
    if ($orderId <= 0 || empty($paymentMethod) || $totalAmount <= 0) {
        sendResponse('error', 'Missing required payment information');
    }
    
    $validMethods = ['gcash', 'paymaya', 'cod', 'bank'];
    if (!in_array($paymentMethod, $validMethods)) {
        sendResponse('error', 'Invalid payment method');
    }
    
    // For COD, mark as pending
    if ($paymentMethod === 'cod') {
        $paymentStatus = 'Pending';
    } else {
        $paymentStatus = 'Pending'; // Waiting for proof
    }
    
    // Create transaction record
    $transactionDate = getCurrentDateTime();
    $sql = "INSERT INTO `Transaction` (Order_ID, Transaction_Date, Payment_Status, Total_Amount, Payment_Method)
            VALUES ($orderId, '$transactionDate', '$paymentStatus', $totalAmount, '$paymentMethod')";

    if ($connection->query($sql) === TRUE) {
        $transactionId = $connection->insert_id;

        // Update order status
        $connection->query("UPDATE Orders SET Order_Status = 'Processing' WHERE Order_ID = $orderId");

        sendResponse('success', 'Payment processed', [
            'transaction_id'  => $transactionId,
            'payment_method'  => $paymentMethod,
            'total_amount'    => $totalAmount,
            'status'          => $paymentStatus,
            'requires_proof'  => $paymentMethod !== 'cod'
        ]);
    } else {
        sendResponse('error', 'Payment processing failed: ' . $connection->error);
    }
}

/**
 * UPLOAD PAYMENT PROOF
 */
function handleUploadPaymentProof($connection) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse('error', 'POST request required');
    }
    
    if (!isLoggedIn()) {
        sendResponse('error', 'You must be logged in');
    }
    
    $transactionId = isset($_POST['transaction_id']) ? intval($_POST['transaction_id']) : 0;
    
    if ($transactionId <= 0) {
        sendResponse('error', 'Transaction ID required');
    }
    
    if (!isset($_FILES['payment_proof']) || $_FILES['payment_proof']['error'] !== UPLOAD_ERR_OK) {
        sendResponse('error', 'No file uploaded or upload error');
    }
    
    $file = $_FILES['payment_proof'];
    $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
    
    if (!in_array($file['type'], $allowedMimes)) {
        sendResponse('error', 'Invalid file type. Only images and PDF allowed');
    }
    
    if ($file['size'] > 5242880) { // 5MB
        sendResponse('error', 'File too large. Maximum 5MB');
    }
    
    // Create uploads directory if not exists
    $uploadsDir = '../uploads/payments/';
    if (!is_dir($uploadsDir)) {
        mkdir($uploadsDir, 0755, true);
    }
    
    $filename = 'proof_' . $transactionId . '_' . time() . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
    $filepath = $uploadsDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        // Update transaction with proof
        $sql = "UPDATE `Transaction` SET Payment_Proof = '$filename', Payment_Status = 'Pending' WHERE Transaction_ID = $transactionId";
        
        if ($connection->query($sql) === TRUE) {
            sendResponse('success', 'Payment proof uploaded', [
                'filename' => $filename,
                'status' => 'Submitted'
            ]);
        } else {
            sendResponse('error', 'Database update failed');
        }
    } else {
        sendResponse('error', 'File upload failed');
    }
}

/**
 * VALIDATE PAYMENT DETAILS
 */
function handleValidatePayment($connection) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse('error', 'POST request required');
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    $paymentMethod = sanitize($input['payment_method'] ?? '');
    $details = $input['details'] ?? [];
    
    if (empty($paymentMethod)) {
        sendResponse('error', 'Payment method required');
    }
    
    $validations = [];
    
    switch ($paymentMethod) {
        case 'gcash':
            $validations = validateGCash($details);
            break;
        case 'paymaya':
            $validations = validatePayMaya($details);
            break;
        case 'bank':
            $validations = validateBankTransfer($details);
            break;
        case 'cod':
            $validations = ['valid' => true, 'message' => 'COD confirmation'];
            break;
    }
    
    if ($validations['valid']) {
        sendResponse('success', $validations['message'], $validations);
    } else {
        sendResponse('error', $validations['message']);
    }
}

/**
 * VALIDATE GCASH DETAILS
 */
function validateGCash($details) {
    $mobileNumber = sanitize($details['mobile_number'] ?? '');
    $referenceNumber = sanitize($details['reference_number'] ?? '');
    
    if (empty($mobileNumber) || empty($referenceNumber)) {
        return ['valid' => false, 'message' => 'Mobile number and reference number required'];
    }
    
    if (!preg_match('/^(09|63)\d{9}$/', str_replace('-', '', $mobileNumber))) {
        return ['valid' => false, 'message' => 'Invalid mobile number format'];
    }
    
    if (strlen($referenceNumber) < 10) {
        return ['valid' => false, 'message' => 'Invalid reference number'];
    }
    
    return [
        'valid' => true,
        'message' => 'GCash payment validated',
        'mobile_number' => $mobileNumber,
        'reference_number' => $referenceNumber
    ];
}

/**
 * VALIDATE PAYMAYA DETAILS
 */
function validatePayMaya($details) {
    $cardNumber = sanitize($details['card_number'] ?? '');
    $referenceNumber = sanitize($details['reference_number'] ?? '');
    
    if (empty($cardNumber) || empty($referenceNumber)) {
        return ['valid' => false, 'message' => 'Card number and reference required'];
    }
    
    // Basic Luhn check
    if (!luhnCheck($cardNumber)) {
        return ['valid' => false, 'message' => 'Invalid card number'];
    }
    
    return [
        'valid' => true,
        'message' => 'PayMaya payment validated',
        'card_last_four' => substr($cardNumber, -4),
        'reference_number' => $referenceNumber
    ];
}

/**
 * VALIDATE BANK TRANSFER DETAILS
 */
function validateBankTransfer($details) {
    $bankName = sanitize($details['bank_name'] ?? '');
    $referenceNumber = sanitize($details['reference_number'] ?? '');
    $transferDate = sanitize($details['transfer_date'] ?? '');
    
    if (empty($bankName) || empty($referenceNumber) || empty($transferDate)) {
        return ['valid' => false, 'message' => 'Bank name, reference, and date required'];
    }
    
    return [
        'valid' => true,
        'message' => 'Bank transfer details validated',
        'bank_name' => $bankName,
        'reference_number' => $referenceNumber,
        'transfer_date' => $transferDate
    ];
}

/**
 * LUHN ALGORITHM FOR CARD VALIDATION
 */
function luhnCheck($cardNumber) {
    $cardNumber = preg_replace('/\D/', '', $cardNumber);
    $sum = 0;
    $isEven = false;
    
    for ($i = strlen($cardNumber) - 1; $i >= 0; $i--) {
        $digit = (int) $cardNumber[$i];
        
        if ($isEven) {
            $digit *= 2;
            if ($digit > 9) {
                $digit -= 9;
            }
        }
        
        $sum += $digit;
        $isEven = !$isEven;
    }
    
    return $sum % 10 === 0;
}

/**
 * GENERATE UNIQUE TRANSACTION REFERENCE
 */
function generateTransactionReference() {
    return 'TXN-' . date('YmdHis') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));
}

?>
