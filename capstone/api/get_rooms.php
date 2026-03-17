<?php
// api/get_rooms.php
require_once '../database/db_config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$database = new Database();
$db = $database->connect();

try {
    // Kunin ang icon_size pati ibang columns
    $query = "SELECT id, name, icon_type, icon_size, position_x, position_y, photo, description, schedule, capacity, teacher, contact, email FROM rooms ORDER BY id";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'data' => $rooms,
        'count' => count($rooms)
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>