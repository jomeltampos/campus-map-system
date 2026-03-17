<?php
// admin/save_rooms.php
require_once '../database/db_config.php';
requireAdmin();

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// Log the request
error_log("Save rooms request received");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    error_log("Invalid method: " . $_SERVER['REQUEST_METHOD']);
    echo json_encode(['success' => false, 'message' => 'Invalid method']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    error_log("Invalid data received");
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit();
}

error_log("Data received: " . json_encode($data));

$conn = new mysqli('localhost', 'root', '', 'school_campus_db');

if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->connect_error]);
    exit();
}

try {
    $conn->begin_transaction();
    
    // Get existing rooms
    $existing_ids = [];
    $result = $conn->query("SELECT id FROM rooms");
    while($row = $result->fetch_assoc()) {
        $existing_ids[] = $row['id'];
    }
    
    $processed_ids = [];
    
    foreach ($data as $room) {
        $id = $room['id'];
        $name = $conn->real_escape_string($room['name']);
        $icon = $conn->real_escape_string($room['icon']);
        $size = $conn->real_escape_string($room['size'] ?? 'medium');
        $x = floatval($room['x']);
        $y = floatval($room['y']);
        
        $processed_ids[] = $id;
        
        error_log("Processing room: ID=$id, Name=$name, Icon=$icon, Size=$size, X=$x, Y=$y");
        
        // Check if new room (temporary ID)
        if (is_numeric($id) && strlen((string)$id) > 10) {
            // Insert new room
            $sql = "INSERT INTO rooms (name, icon_type, icon_size, position_x, position_y, created_by) 
                    VALUES ('$name', '$icon', '$size', $x, $y, {$_SESSION['user_id']})";
            error_log("Insert SQL: " . $sql);
            
            if (!$conn->query($sql)) {
                throw new Exception("Insert failed: " . $conn->error);
            }
        } else {
            // Update existing room
            $sql = "UPDATE rooms SET 
                    name = '$name',
                    icon_type = '$icon',
                    icon_size = '$size',
                    position_x = $x,
                    position_y = $y
                    WHERE id = $id";
            error_log("Update SQL: " . $sql);
            
            if (!$conn->query($sql)) {
                throw new Exception("Update failed: " . $conn->error);
            }
        }
    }
    
    // Delete rooms that are no longer in the map
    foreach ($existing_ids as $existing_id) {
        if (!in_array($existing_id, $processed_ids)) {
            $sql = "DELETE FROM rooms WHERE id = $existing_id";
            error_log("Delete SQL: " . $sql);
            $conn->query($sql);
        }
    }
    
    $conn->commit();
    error_log("Transaction committed successfully");
    echo json_encode(['success' => true, 'message' => 'Rooms saved successfully']);
    
} catch (Exception $e) {
    $conn->rollback();
    error_log("Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>