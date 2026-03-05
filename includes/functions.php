<?php
/**
 * HELPER FUNCTIONS
 * Reusable functions for the entire application
 */

/**
 * Send JSON response to client
 */
function sendResponse($status, $message, $data = null) {
    // Discard any stray output (PHP errors, warnings, die() text) so JSON is clean
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    header('Content-Type: application/json');

    $response = [
        'status' => $status,
        'message' => $message
    ];

    if ($data !== null) {
        $response['data'] = $data;
    }

    echo json_encode($response);
    exit;
}

/**
 * Sanitize user input
 */
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email format
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Hash password for storage
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

/**
 * Verify password against hash
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['customer_id']) && !empty($_SESSION['customer_id']);
}

/**
 * Get current logged-in user ID
 */
function getCurrentUserId() {
    return isset($_SESSION['customer_id']) ? $_SESSION['customer_id'] : null;
}

/**
 * Format price currency
 */
function formatPrice($price) {
    return '₱' . number_format($price, 2);
}

/**
 * Get current date/time
 */
function getCurrentDateTime() {
    return date('Y-m-d H:i:s');
}

/**
 * Redirect to page
 */
function redirect($page) {
    header("Location: " . $page);
    exit;
}

?>
