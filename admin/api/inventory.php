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
    case 'list':         listInventory($connection);   break;
    case 'create':       createMaterial($connection);  break;
    case 'update':       updateMaterial($connection);  break;
    case 'delete':       deleteMaterial($connection);  break;
    case 'adjust-stock': adjustStock($connection);     break;
    case 'get-log':      getLog($connection);          break;
    default:             sendRes('error', 'Invalid action', [], 400);
}

function listInventory($connection) {
    $search = trim($_GET['search'] ?? '');
    $status = trim($_GET['status'] ?? '');
    $where  = [];
    $params = [];
    $types  = '';

    if ($search) {
        $where[]  = 'Material_Name LIKE ?';
        $params[] = "%$search%";
        $types   .= 's';
    }
    if ($status) {
        $where[]  = 'Status = ?';
        $params[] = $status;
        $types   .= 's';
    }

    $whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';
    $stmt = $connection->prepare("SELECT * FROM Inventory $whereSQL ORDER BY Material_Name ASC");
    if ($params) $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    sendRes('success', 'Inventory retrieved', ['items' => $items, 'total' => count($items)]);
}

function createMaterial($connection) {
    $data         = json_decode(file_get_contents('php://input'), true);
    $name         = trim($data['name'] ?? '');
    $qty          = intval($data['quantity'] ?? 0);
    $minStock     = intval($data['min_stock'] ?? 0);
    $unit         = trim($data['unit'] ?? 'pcs');
    $costPrice    = floatval($data['cost_price'] ?? 0);
    $sellingPrice = floatval($data['selling_price'] ?? 0);
    $status       = in_array($data['status'] ?? 'Active', ['Active', 'Inactive']) ? $data['status'] : 'Active';

    if (!$name) { sendRes('error', 'Material name required', [], 400); return; }
    if ($qty < 0) { sendRes('error', 'Quantity cannot be negative', [], 400); return; }

    $today = date('Y-m-d');
    $stmt  = $connection->prepare(
        "INSERT INTO Inventory (Material_Name, Quantity_Available, Min_Stock, Unit, Cost_Price, Selling_Price, Status, Last_Updated)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("siisddss", $name, $qty, $minStock, $unit, $costPrice, $sellingPrice, $status, $today);
    if ($stmt->execute()) {
        $id = $connection->insert_id;
        adminLog($connection, 'CREATE', 'Inventory', $id, "Added material: $name (qty: $qty)");
        sendRes('success', 'Material added', ['id' => $id]);
    } else {
        sendRes('error', 'Failed to add material', [], 500);
    }
}

function updateMaterial($connection) {
    $data = json_decode(file_get_contents('php://input'), true);
    $id   = intval($data['id'] ?? 0);
    if (!$id) { sendRes('error', 'ID required', [], 400); return; }

    $sets   = [];
    $params = [];
    $types  = '';

    if (isset($data['name']) && trim($data['name'])) {
        $sets[] = 'Material_Name = ?'; $params[] = trim($data['name']); $types .= 's';
    }
    if (isset($data['quantity']) && intval($data['quantity']) >= 0) {
        $sets[] = 'Quantity_Available = ?'; $params[] = intval($data['quantity']); $types .= 'i';
    }
    if (isset($data['min_stock'])) {
        $sets[] = 'Min_Stock = ?'; $params[] = intval($data['min_stock']); $types .= 'i';
    }
    if (isset($data['unit'])) {
        $sets[] = 'Unit = ?'; $params[] = trim($data['unit']); $types .= 's';
    }
    if (isset($data['cost_price'])) {
        $sets[] = 'Cost_Price = ?'; $params[] = floatval($data['cost_price']); $types .= 'd';
    }
    if (isset($data['selling_price'])) {
        $sets[] = 'Selling_Price = ?'; $params[] = floatval($data['selling_price']); $types .= 'd';
    }
    if (isset($data['status']) && in_array($data['status'], ['Active', 'Inactive'])) {
        $sets[] = 'Status = ?'; $params[] = $data['status']; $types .= 's';
    }

    if (!$sets) { sendRes('error', 'Nothing to update', [], 400); return; }

    $today    = date('Y-m-d');
    $sets[]   = 'Last_Updated = ?'; $params[] = $today; $types .= 's';
    $params[] = $id; $types .= 'i';

    $stmt = $connection->prepare("UPDATE Inventory SET " . implode(', ', $sets) . " WHERE Inventory_ID = ?");
    $stmt->bind_param($types, ...$params);
    if ($stmt->execute()) {
        adminLog($connection, 'UPDATE', 'Inventory', $id, "Updated inventory ID $id");
        sendRes('success', 'Material updated');
    } else {
        sendRes('error', 'Update failed', [], 500);
    }
}

function adjustStock($connection) {
    $data    = json_decode(file_get_contents('php://input'), true);
    $id      = intval($data['inventory_id'] ?? 0);
    $type    = $data['type'] ?? ''; // 'add' or 'remove'
    $qty     = intval($data['quantity'] ?? 0);
    $reason  = trim($data['reason'] ?? '');
    $notes   = trim($data['notes'] ?? '');
    $adminId = intval($_SESSION['admin_id'] ?? 0);

    if (!$id)  { sendRes('error', 'Inventory ID required', [], 400); return; }
    if (!in_array($type, ['add', 'remove'])) { sendRes('error', 'Type must be add or remove', [], 400); return; }
    if ($qty <= 0) { sendRes('error', 'Quantity must be greater than 0', [], 400); return; }

    $connection->begin_transaction();
    try {
        if ($type === 'add') {
            $sql = "UPDATE Inventory SET Quantity_Available = Quantity_Available + ?, Last_Updated = ? WHERE Inventory_ID = ?";
        } else {
            $sql = "UPDATE Inventory SET Quantity_Available = GREATEST(0, Quantity_Available - ?), Last_Updated = ? WHERE Inventory_ID = ?";
        }
        $today = date('Y-m-d');
        $stmt  = $connection->prepare($sql);
        $stmt->bind_param("isi", $qty, $today, $id);
        $stmt->execute();

        $logStmt = $connection->prepare(
            "INSERT INTO Inventory_Log (Inventory_ID, Adjustment_Type, Quantity, Reason, Notes, Admin_ID, Adjusted_At)
             VALUES (?, ?, ?, ?, ?, ?, NOW())"
        );
        $logStmt->bind_param("isissi", $id, $type, $qty, $reason, $notes, $adminId);
        $logStmt->execute();

        // Get updated quantity
        $res = $connection->query("SELECT Quantity_Available FROM Inventory WHERE Inventory_ID = $id");
        $newQty = $res ? $res->fetch_assoc()['Quantity_Available'] : 0;

        $connection->commit();
        adminLog($connection, 'UPDATE', 'Inventory', $id, ucfirst($type) . " stock by $qty ($reason)");
        sendRes('success', 'Stock adjusted', ['new_quantity' => intval($newQty)]);
    } catch (Exception $e) {
        $connection->rollback();
        sendRes('error', 'Adjustment failed', [], 500);
    }
}

function getLog($connection) {
    $id   = intval($_GET['id'] ?? 0);
    $page = max(1, intval($_GET['page'] ?? 1));
    $limit = 10;
    $offset = ($page - 1) * $limit;

    if (!$id) { sendRes('error', 'Inventory ID required', [], 400); return; }

    $stmt = $connection->prepare(
        "SELECT * FROM Inventory_Log WHERE Inventory_ID = ? ORDER BY Adjusted_At DESC LIMIT ? OFFSET ?"
    );
    $stmt->bind_param("iii", $id, $limit, $offset);
    $stmt->execute();
    $logs = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $cnt = $connection->prepare("SELECT COUNT(*) as total FROM Inventory_Log WHERE Inventory_ID = ?");
    $cnt->bind_param("i", $id);
    $cnt->execute();
    $total = $cnt->get_result()->fetch_assoc()['total'];

    sendRes('success', 'Log retrieved', ['logs' => $logs, 'total' => intval($total)]);
}

function deleteMaterial($connection) {
    $id = intval($_GET['id'] ?? 0);
    if (!$id) { sendRes('error', 'ID required', [], 400); return; }

    $connection->begin_transaction();
    try {
        $connection->query("DELETE FROM Inventory_Log WHERE Inventory_ID = $id");
        $stmt = $connection->prepare("DELETE FROM Inventory WHERE Inventory_ID = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        if ($stmt->affected_rows === 0) {
            $connection->rollback();
            sendRes('error', 'Material not found', [], 404);
            return;
        }
        $connection->commit();
        adminLog($connection, 'DELETE', 'Inventory', $id, "Deleted inventory ID $id");
        sendRes('success', 'Material deleted');
    } catch (Exception $e) {
        $connection->rollback();
        sendRes('error', 'Delete failed', [], 500);
    }
}

function adminLog($connection, $type, $table, $recordId, $details) {
    $stmt = $connection->prepare(
        "INSERT INTO Logs (Action_Type, Table_Name, Record_ID, Action_Details, Action_Time) VALUES (?, ?, ?, ?, NOW())"
    );
    if ($stmt) $stmt->bind_param("ssis", $type, $table, $recordId, $details) && $stmt->execute();
}

function sendRes($status, $message, $data = [], $code = 200) {
    while (ob_get_level() > 0) ob_end_clean();
    header('Content-Type: application/json');
    http_response_code($code);
    echo json_encode(['status' => $status, 'message' => $message, 'data' => $data]);
    exit;
}
?>
