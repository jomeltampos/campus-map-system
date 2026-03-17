<?php
// admin/save_icon_info.php
require_once '../database/db_config.php';
requireAdmin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid method']);
    exit();
}

$icon_id = isset($_POST['icon_id']) ? intval($_POST['icon_id']) : 0;
$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$contact = $_POST['contact'] ?? '';
$email = $_POST['email'] ?? '';
$website = $_POST['website'] ?? '';
$hours = $_POST['hours'] ?? '';

if (!$icon_id || !$title) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit();
}

$database = new Database();
$db = $database->connect();

try {
    // Check if info exists
    $check = $db->prepare("SELECT id FROM icon_info WHERE icon_id = :icon_id");
    $check->execute([':icon_id' => $icon_id]);
    
    if ($check->rowCount() > 0) {
        // Update
        $query = "UPDATE icon_info SET 
                  info_title = :title,
                  info_description = :description,
                  contact_number = :contact,
                  email = :email,
                  website = :website,
                  opening_hours = :hours
                  WHERE icon_id = :icon_id";
    } else {
        // Insert
        $query = "INSERT INTO icon_info (icon_id, info_title, info_description, contact_number, email, website, opening_hours, created_by)
                  VALUES (:icon_id, :title, :description, :contact, :email, :website, :hours, :user_id)";
    }
    
    $stmt = $db->prepare($query);
    $params = [
        ':icon_id' => $icon_id,
        ':title' => $title,
        ':description' => $description,
        ':contact' => $contact,
        ':email' => $email,
        ':website' => $website,
        ':hours' => $hours
    ];
    
    if (!isset($_SESSION['user_id'])) {
        $params[':user_id'] = $_SESSION['user_id'];
    }
    
    $stmt->execute($params);
    
    echo json_encode(['success' => true, 'message' => 'Information saved successfully']);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>