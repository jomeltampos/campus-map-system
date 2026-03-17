<?php
// api/get_icons.php
require_once '../database/db_config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$database = new Database();
$db = $database->connect();

try {
    $query = "SELECT id, room_name as name, icon_type as icon, position_x as x, position_y as y 
              FROM icons ORDER BY id";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $icons = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Kung walang laman, gumamit ng default
    if (empty($icons)) {
        $icons = [
            ['id' => 1, 'name' => 'MAIN BUILDING', 'icon' => 'school', 'x' => 20, 'y' => 15],
            ['id' => 2, 'name' => 'GYMNASIUM', 'icon' => 'dumbbell', 'x' => 70, 'y' => 20],
            ['id' => 3, 'name' => 'LIBRARY', 'icon' => 'book-open', 'x' => 15, 'y' => 40],
            ['id' => 4, 'name' => 'BLOCK A', 'icon' => 'building', 'x' => 25, 'y' => 55],
            ['id' => 5, 'name' => 'BLOCK B', 'icon' => 'building', 'x' => 75, 'y' => 55],
            ['id' => 6, 'name' => 'CLASSROOM 101', 'icon' => 'chalkboard-teacher', 'x' => 30, 'y' => 30],
            ['id' => 7, 'name' => 'CLASSROOM 102', 'icon' => 'chalkboard-teacher', 'x' => 40, 'y' => 30],
            ['id' => 8, 'name' => 'COMPUTER LAB', 'icon' => 'laptop', 'x' => 65, 'y' => 30],
            ['id' => 9, 'name' => 'ADMIN OFFICE', 'icon' => 'users', 'x' => 10, 'y' => 70],
            ['id' => 10, 'name' => 'CANTEEN', 'icon' => 'utensils', 'x' => 85, 'y' => 70]
        ];
    }
    
    echo json_encode([
        'success' => true,
        'data' => $icons,
        'count' => count($icons)
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>