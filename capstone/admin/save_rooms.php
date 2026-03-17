<?php
// admin/save_rooms.php
require_once '../database/db_config.php';
requireAdmin();

header('Content-Type: application/json');

try {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        throw new Exception('No data received');
    }
    
    $conn = new mysqli('localhost', 'root', '', 'school_campus_db');
    if ($conn->connect_error) {
        throw new Exception('Connection failed: ' . $conn->connect_error);
    }
    
    // Start transaction
    $conn->begin_transaction();
    
    // Get all existing IDs from database
    $existingIds = [];
    $result = $conn->query("SELECT id FROM rooms");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $existingIds[] = $row['id'];
        }
    }
    
    $processedIds = [];
    
    foreach ($data as $room) {
        $roomId = $room['id'];
        $name = $room['name'];
        $icon = $room['icon'];
        $size = $room['size'];
        $x = $room['x'];
        $y = $room['y'];
        
        // Check if this is a valid positive ID that exists in database
        if ($roomId > 0 && in_array($roomId, $existingIds)) {
            // Update existing room
            $stmt = $conn->prepare("UPDATE rooms SET name = ?, icon_type = ?, icon_size = ?, position_x = ?, position_y = ? WHERE id = ?");
            $stmt->bind_param("sssddi", $name, $icon, $size, $x, $y, $roomId);
            
            if (!$stmt->execute()) {
                throw new Exception('Failed to update room: ' . $stmt->error);
            }
            $processedIds[] = $roomId;
            $stmt->close();
        } 
        else {
            // This is a new room (negative ID or ID not in database)
            // Insert as new record - let database assign new ID
            $stmt = $conn->prepare("INSERT INTO rooms (name, icon_type, icon_size, position_x, position_y) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssdd", $name, $icon, $size, $x, $y);
            
            if (!$stmt->execute()) {
                throw new Exception('Failed to insert new room: ' . $stmt->error);
            }
            $processedIds[] = $conn->insert_id; // Store the new database-generated ID
            $stmt->close();
        }
    }
    
    // Find which existing rooms were deleted (in database but not in processed list)
    $idsToDelete = array_diff($existingIds, $processedIds);
    
    if (!empty($idsToDelete)) {
        $placeholders = implode(',', array_fill(0, count($idsToDelete), '?'));
        $types = str_repeat('i', count($idsToDelete));
        
        $deleteStmt = $conn->prepare("DELETE FROM rooms WHERE id IN ($placeholders)");
        $deleteStmt->bind_param($types, ...$idsToDelete);
        
        if (!$deleteStmt->execute()) {
            throw new Exception('Failed to delete rooms: ' . $deleteStmt->error);
        }
        $deleteStmt->close();
    }
    
    $conn->commit();
    
    echo json_encode(['success' => true, 'message' => 'Rooms saved successfully']);
    
} catch (Exception $e) {
    if (isset($conn)) {
        $conn->rollback();
    }
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>