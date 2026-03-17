<?php
// admin/save_icons.php
require_once '../database/db_config.php';

if (!isAdmin()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid method']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit();
}

$database = new Database();
$db = $database->connect();

try {
    $db->beginTransaction();
    
    // Clear existing icons
    $db->exec("DELETE FROM icons");
    
    // Insert new icons
    $query = "INSERT INTO icons (room_name, icon_type, position_x, position_y) 
              VALUES (:name, :icon, :x, :y)";
    $stmt = $db->prepare($query);
    
    foreach ($data as $icon) {
        $stmt->execute([
            ':name' => $icon['name'],
            ':icon' => $icon['icon'],
            ':x' => $icon['x'],
            ':y' => $icon['y']
        ]);
    }
    
    $db->commit();
    echo json_encode(['success' => true, 'message' => 'Icons saved successfully']);
    
} catch (Exception $e) {
    $db->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>