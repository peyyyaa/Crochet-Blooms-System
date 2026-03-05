<?php
ob_start();
ini_set('display_errors', 0);
error_reporting(0);
if (session_status() === PHP_SESSION_NONE) session_start();

require_once '../../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    while (ob_get_level() > 0) ob_end_clean();
    header('Content-Type: application/json');
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'summary':        getSummary($connection);        break;
    case 'chart-daily':    getChartDaily($connection);     break;
    case 'chart-category': getChartCategory($connection);  break;
    case 'top-products':   getTopProducts($connection);    break;
    case 'low-stock':      getLowStock($connection);       break;
    case 'table':          getSalesTable($connection);     break;
    case 'export':         exportCSV($connection);         break;
    default:               sendRes('error', 'Invalid action', [], 400);
}

/**
 * Build WHERE clause + params from GET filters.
 * Assumes: Orders aliased as o, Transaction LEFT JOINed as t, Product LEFT JOINed as p.
 */
function buildFilters() {
    $where  = [];
    $params = [];
    $types  = '';

    $range     = $_GET['range']          ?? '';
    $dateFrom  = trim($_GET['date_from'] ?? '');
    $dateTo    = trim($_GET['date_to']   ?? '');
    $category  = trim($_GET['category'] ?? '');
    $payStatus = trim($_GET['payment_status'] ?? '');
    $ordStatus = trim($_GET['order_status']   ?? '');

    // Date range
    if ($range === 'today') {
        $where[] = "DATE(o.Order_Date) = CURDATE()";
    } elseif ($range === '7') {
        $where[] = "o.Order_Date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
    } elseif ($range === '30') {
        $where[] = "o.Order_Date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
    } elseif ($range === '90') {
        $where[] = "o.Order_Date >= DATE_SUB(CURDATE(), INTERVAL 90 DAY)";
    } else {
        if ($dateFrom) { $where[] = "DATE(o.Order_Date) >= ?"; $params[] = $dateFrom; $types .= 's'; }
        if ($dateTo)   { $where[] = "DATE(o.Order_Date) <= ?"; $params[] = $dateTo;   $types .= 's'; }
    }

    // Category (subquery so it doesn't break GROUP BY on main queries)
    if ($category) {
        $where[]  = "EXISTS (SELECT 1 FROM Order_Product _op JOIN Product _p ON _p.Product_ID = _op.Product_ID WHERE _op.Order_ID = o.Order_ID AND LOWER(_p.Product_Category) = LOWER(?))";
        $params[] = $category;
        $types   .= 's';
    }

    // Payment status / method
    if ($payStatus === 'cod') {
        $where[] = "LOWER(t.Payment_Method) = 'cod'";
    } elseif ($payStatus) {
        $where[]  = "t.Payment_Status = ?";
        $params[] = $payStatus;
        $types   .= 's';
    }

    // Order status
    if ($ordStatus) {
        $where[]  = "o.Order_Status = ?";
        $params[] = $ordStatus;
        $types   .= 's';
    }

    return [
        'where'  => $where ? implode(' AND ', $where) : '1=1',
        'params' => $params,
        'types'  => $types,
    ];
}

function getSummary($connection) {
    $periods = [
        'today' => "DATE(o.Order_Date) = CURDATE()",
        'week'  => "o.Order_Date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)",
        'month' => "MONTH(o.Order_Date) = MONTH(CURDATE()) AND YEAR(o.Order_Date) = YEAR(CURDATE())",
        'all'   => "1=1",
    ];
    $out = [];
    foreach ($periods as $key => $cond) {
        $r = $connection->query(
            "SELECT COALESCE(SUM(Total_Amount),0) as rev, COUNT(*) as cnt
             FROM Orders o WHERE ($cond) AND o.Order_Status != 'Cancelled'"
        )->fetch_assoc();
        $out[$key] = ['revenue' => round(floatval($r['rev']), 2), 'orders' => intval($r['cnt'])];
    }
    $out['pending']   = intval($connection->query("SELECT COUNT(*) c FROM Orders WHERE Order_Status='Pending'")->fetch_assoc()['c']);
    $out['delivered'] = intval($connection->query("SELECT COUNT(*) c FROM Orders WHERE Order_Status='Delivered'")->fetch_assoc()['c']);
    sendRes('success', 'Summary', $out);
}

function getChartDaily($connection) {
    $days = max(7, min(90, intval($_GET['days'] ?? 30)));
    $f    = buildFilters();
    $extra = $f['where'] !== '1=1' ? ' AND ' . $f['where'] : '';

    if ($f['params']) {
        $sql  = "SELECT DATE(o.Order_Date) as day, COALESCE(SUM(o.Total_Amount),0) as revenue, COUNT(*) as orders
                 FROM Orders o LEFT JOIN \`Transaction\` t ON t.Order_ID = o.Order_ID
                 WHERE o.Order_Date >= DATE_SUB(CURDATE(), INTERVAL $days DAY)
                   AND o.Order_Status != 'Cancelled' $extra
                 GROUP BY DATE(o.Order_Date) ORDER BY day ASC";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param($f['types'], ...$f['params']);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    } else {
        $rows = $connection->query(
            "SELECT DATE(o.Order_Date) as day, COALESCE(SUM(o.Total_Amount),0) as revenue, COUNT(*) as orders
             FROM Orders o WHERE o.Order_Date >= DATE_SUB(CURDATE(), INTERVAL $days DAY)
               AND o.Order_Status != 'Cancelled'
             GROUP BY DATE(o.Order_Date) ORDER BY day ASC"
        )->fetch_all(MYSQLI_ASSOC);
    }

    // Fill every day in range with 0 if no sales
    $map = [];
    foreach ($rows as $r) $map[$r['day']] = $r;
    $filled = [];
    for ($i = $days - 1; $i >= 0; $i--) {
        $d        = date('Y-m-d', strtotime("-{$i} days"));
        $filled[] = $map[$d] ?? ['day' => $d, 'revenue' => 0, 'orders' => 0];
    }
    sendRes('success', 'Daily chart', $filled);
}

function getChartCategory($connection) {
    $f     = buildFilters();
    $extra = $f['where'] !== '1=1' ? ' AND ' . $f['where'] : '';
    $sql   = "SELECT COALESCE(NULLIF(p.Product_Category,''), 'Other') as category,
                     SUM(op.Quantity_Price) as revenue
              FROM Order_Product op
              JOIN Product p ON p.Product_ID = op.Product_ID
              JOIN Orders o  ON o.Order_ID   = op.Order_ID
              LEFT JOIN \`Transaction\` t ON t.Order_ID = o.Order_ID
              WHERE o.Order_Status != 'Cancelled' $extra
              GROUP BY p.Product_Category ORDER BY revenue DESC";
    if ($f['params']) {
        $stmt = $connection->prepare($sql);
        $stmt->bind_param($f['types'], ...$f['params']);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    } else {
        $rows = $connection->query($sql)->fetch_all(MYSQLI_ASSOC);
    }
    sendRes('success', 'Category chart', $rows);
}

function getTopProducts($connection) {
    $f     = buildFilters();
    $extra = $f['where'] !== '1=1' ? ' AND ' . $f['where'] : '';
    $sql   = "SELECT p.Product_ID, p.Product_Name, p.Product_Image,
                     COALESCE(NULLIF(p.Product_Category,''), 'Other') as category,
                     SUM(ROUND(op.Quantity_Price / NULLIF(p.Base_Price, 0))) as units_sold,
                     SUM(op.Quantity_Price) as revenue
              FROM Order_Product op
              JOIN Product p ON p.Product_ID = op.Product_ID
              JOIN Orders o  ON o.Order_ID   = op.Order_ID
              LEFT JOIN \`Transaction\` t ON t.Order_ID = o.Order_ID
              WHERE o.Order_Status != 'Cancelled' $extra
              GROUP BY p.Product_ID ORDER BY revenue DESC LIMIT 5";
    if ($f['params']) {
        $stmt = $connection->prepare($sql);
        $stmt->bind_param($f['types'], ...$f['params']);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    } else {
        $rows = $connection->query($sql)->fetch_all(MYSQLI_ASSOC);
    }
    sendRes('success', 'Top products', $rows);
}

function getLowStock($connection) {
    $rows = $connection->query(
        "SELECT Product_ID, Product_Name, Product_Image,
                COALESCE(NULLIF(Product_Category,''), 'Other') as category, Stock
         FROM Product WHERE Stock <= 5 ORDER BY Stock ASC LIMIT 10"
    )->fetch_all(MYSQLI_ASSOC);
    sendRes('success', 'Low stock', $rows);
}

function getSalesTable($connection) {
    $page   = max(1, intval($_GET['page'] ?? 1));
    $limit  = 20;
    $offset = ($page - 1) * $limit;
    $search = trim($_GET['search'] ?? '');

    $f      = buildFilters();
    $where  = $f['where'];
    $params = $f['params'];
    $types  = $f['types'];

    if ($search) {
        $like     = "%$search%";
        $where   .= " AND (c.Customer_Name LIKE ? OR CAST(o.Order_ID AS CHAR) LIKE ?)";
        $params[] = $like;
        $params[] = $like;
        $types   .= 'ss';
    }

    $baseSql = "FROM Orders o
                LEFT JOIN Customer c     ON c.Customer_ID = o.Customer_ID
                LEFT JOIN \`Transaction\` t ON t.Order_ID = o.Order_ID
                LEFT JOIN Order_Product op ON op.Order_ID = o.Order_ID
                LEFT JOIN Product p       ON p.Product_ID = op.Product_ID
                WHERE $where";

    $sql  = "SELECT o.Order_ID, o.Order_Date, o.Order_Status,
                    o.Total_Amount, COALESCE(c.Customer_Name,'Unknown') as Customer_Name,
                    t.Payment_Status, t.Payment_Method,
                    GROUP_CONCAT(DISTINCT p.Product_Name ORDER BY p.Product_Name SEPARATOR ', ') as products,
                    COUNT(DISTINCT op.Product_ID) as product_count
             $baseSql
             GROUP BY o.Order_ID
             ORDER BY o.Order_Date DESC LIMIT ? OFFSET ?";

    $p2   = array_merge($params, [$limit, $offset]);
    $stmt = $connection->prepare($sql);
    $stmt->bind_param($types . 'ii', ...$p2);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $cntStmt = $connection->prepare("SELECT COUNT(DISTINCT o.Order_ID) as total $baseSql");
    if ($params) $cntStmt->bind_param($types, ...$params);
    $cntStmt->execute();
    $total = intval($cntStmt->get_result()->fetch_assoc()['total']);

    sendRes('success', 'Table', [
        'rows'  => $rows,  'total' => $total,
        'page'  => $page,  'pages' => ceil($total / max(1, $limit)),
        'limit' => $limit,
    ]);
}

function exportCSV($connection) {
    $f      = buildFilters();
    $where  = $f['where'];
    $params = $f['params'];
    $types  = $f['types'];

    $sql  = "SELECT o.Order_ID, DATE(o.Order_Date) as sale_date,
                    COALESCE(c.Customer_Name,'Unknown') as customer,
                    o.Order_Status, o.Total_Amount,
                    COALESCE(t.Payment_Method,'—') as payment_method,
                    COALESCE(t.Payment_Status,'—') as payment_status,
                    GROUP_CONCAT(DISTINCT p.Product_Name ORDER BY p.Product_Name SEPARATOR '; ') as products
             FROM Orders o
             LEFT JOIN Customer c      ON c.Customer_ID = o.Customer_ID
             LEFT JOIN \`Transaction\` t ON t.Order_ID = o.Order_ID
             LEFT JOIN Order_Product op ON op.Order_ID = o.Order_ID
             LEFT JOIN Product p        ON p.Product_ID = op.Product_ID
             WHERE $where
             GROUP BY o.Order_ID ORDER BY o.Order_Date DESC";

    $stmt = $connection->prepare($sql);
    if ($params) $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    while (ob_get_level() > 0) ob_end_clean();
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="crochet_blooms_sales_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM for Excel
    fputcsv($out, ['Order ID', 'Date', 'Customer', 'Order Status', 'Total (PHP)', 'Payment Method', 'Payment Status', 'Products']);
    foreach ($rows as $r) {
        fputcsv($out, [
            '#' . $r['Order_ID'], $r['sale_date'], $r['customer'],
            $r['Order_Status'],   number_format($r['Total_Amount'], 2),
            $r['payment_method'], $r['payment_status'], $r['products'] ?? '',
        ]);
    }
    fclose($out);
    exit;
}

function sendRes($status, $message, $data = [], $code = 200) {
    while (ob_get_level() > 0) ob_end_clean();
    header('Content-Type: application/json');
    http_response_code($code);
    echo json_encode(['status' => $status, 'message' => $message, 'data' => $data]);
    exit;
}
?>
