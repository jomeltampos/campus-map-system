<?php
// api/get_icon_info.php
require_once '../database/db_config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$database = new Database();
$db = $database->connect();

$icon_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    $query = "SELECT ii.*, i.room_name, i.icon_type, i.position_x, i.position_y
              FROM icon_info ii
              JOIN icons i ON ii.icon_id = i.id
              WHERE ii.icon_id = :id";
    
    $stmt = $db->prepare($query);
    $stmt->execute([':id' => $icon_id]);
    
    $info = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($info) {
        echo json_encode([
            'success' => true,
            'data' => $info
        ]);
    } else {
        // Return basic info if none exists
        $basic_query = "SELECT id, room_name as name, icon_type as icon FROM icons WHERE id = :id";
        $basic_stmt = $db->prepare($basic_query);
        $basic_stmt->execute([':id' => $icon_id]);
        $basic = $basic_stmt->fetch(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'data' => [
                'icon_id' => $icon_id,
                'info_title' => $basic['name'],
                'info_description' => 'No additional information available.',
                'contact_number' => 'N/A',
                'opening_hours' => 'N/A'
            ]
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>