<?php
// admin/get_room.php
require_once '../database/db_config.php';
requireAdmin();

header('Content-Type: application/json');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'No ID provided']);
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'school_campus_db');

$result = $conn->query("SELECT * FROM rooms WHERE id = $id");

if ($result && $row = $result->fetch_assoc()) {
    echo json_encode(['success' => true, 'data' => $row]);
} else {
    echo json_encode(['success' => false, 'message' => 'Room not found']);
}
?>