<?php
// database/create_line_tables.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html>
<head>
    <title>Create Line Tables</title>
    <style>
        body { font-family: Arial; background: #1a2634; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 15px; }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 10px; margin: 10px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 10px; margin: 10px 0; }
    </style>
</head>
<body>
<div class='container'>
    <h1>🔧 CREATING LINE/ROUTE TABLES</h1>";

$conn = new mysqli('localhost', 'root', '', 'school_campus_db');

if ($conn->connect_error) {
    die("<div class='error'>❌ Connection failed: " . $conn->connect_error . "</div>");
}

// 1. Create line_paths table
echo "<h2>📋 Creating line_paths table...</h2>";
$paths_table = "CREATE TABLE IF NOT EXISTS line_paths (
    id INT AUTO_INCREMENT PRIMARY KEY,
    path_name VARCHAR(100) NOT NULL,
    path_color VARCHAR(20) DEFAULT '#ff0000',
    path_width INT DEFAULT 3,
    path_style VARCHAR(20) DEFAULT 'solid',
    is_active BOOLEAN DEFAULT TRUE,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($paths_table)) {
    echo "<div class='success'>✅ line_paths table created</div>";
} else {
    echo "<div class='error'>❌ Error: " . $conn->error . "</div>";
}

// 2. Create path_points table
echo "<h2>📋 Creating path_points table...</h2>";
$points_table = "CREATE TABLE IF NOT EXISTS path_points (
    id INT AUTO_INCREMENT PRIMARY KEY,
    path_id INT NOT NULL,
    from_icon_id INT,
    to_icon_id INT,
    point_order INT NOT NULL,
    position_x FLOAT NOT NULL,
    position_y FLOAT NOT NULL,
    point_type VARCHAR(20) DEFAULT 'waypoint',
    is_bidirectional BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (path_id) REFERENCES line_paths(id) ON DELETE CASCADE
)";

if ($conn->query($points_table)) {
    echo "<div class='success'>✅ path_points table created</div>";
} else {
    echo "<div class='error'>❌ Error: " . $conn->error . "</div>";
}

// 3. Create icon_info table
echo "<h2>📋 Creating icon_info table...</h2>";
$info_table = "CREATE TABLE IF NOT EXISTS icon_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    icon_id INT NOT NULL,
    info_title VARCHAR(100) NOT NULL,
    info_description TEXT,
    info_image VARCHAR(255),
    contact_number VARCHAR(50),
    email VARCHAR(100),
    website VARCHAR(255),
    opening_hours TEXT,
    created_by INT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (icon_id) REFERENCES icons(id) ON DELETE CASCADE
)";

if ($conn->query($info_table)) {
    echo "<div class='success'>✅ icon_info table created</div>";
} else {
    echo "<div class='error'>❌ Error: " . $conn->error . "</div>";
}

// 4. Insert sample line
echo "<h2>📝 Inserting sample line...</h2>";
$check_lines = $conn->query("SELECT * FROM line_paths");
if ($check_lines->num_rows == 0) {
    $conn->query("INSERT INTO line_paths (path_name, path_color, path_width) VALUES ('Main Path', '#3498db', 3)");
    $path_id = $conn->insert_id;
    
    // Sample points
    $points = [
        [1, 20, 15],  // Main Building
        [2, 70, 20],  // Gymnasium
        [3, 15, 40],  // Library
        [4, 25, 55],  // Block A
        [5, 75, 55],  // Block B
        [6, 30, 30],  // Classroom
        [7, 10, 70],  // Admin
        [8, 85, 70],  // Canteen
        [9, 30, 80]   // Science Lab
    ];
    
    $stmt = $conn->prepare("INSERT INTO path_points (path_id, point_order, position_x, position_y) VALUES (?, ?, ?, ?)");
    $order = 1;
    foreach ($points as $point) {
        $stmt->bind_param("iidd", $path_id, $order, $point[1], $point[2]);
        $stmt->execute();
        $order++;
    }
    echo "<div class='success'>✅ Sample line created with " . count($points) . " points</div>";
} else {
    echo "<div class='success'>✅ Lines already exist</div>";
}

// 5. Insert sample icon info
echo "<h2>📝 Inserting sample icon information...</h2>";
$icons = $conn->query("SELECT id, room_name FROM icons");
if ($icons->num_rows > 0) {
    $info_check = $conn->query("SELECT * FROM icon_info");
    if ($info_check->num_rows == 0) {
        $stmt = $conn->prepare("INSERT INTO icon_info (icon_id, info_title, info_description, contact_number, opening_hours) VALUES (?, ?, ?, ?, ?)");
        
        $sample_info = [
            ['MAIN BUILDING', 'Main Administrative Building', '123-4567', '8:00 AM - 5:00 PM'],
            ['GYMNASIUM', 'Sports Complex and Gymnasium', '123-4568', '6:00 AM - 9:00 PM'],
            ['LIBRARY', 'School Library and Learning Commons', '123-4569', '7:00 AM - 8:00 PM'],
            ['BLOCK A', 'Academic Building - Grade School', '123-4570', '7:00 AM - 6:00 PM'],
            ['BLOCK B', 'Academic Building - High School', '123-4571', '7:00 AM - 6:00 PM'],
            ['ADMIN OFFICE', 'Registrar and Accounting Office', '123-4572', '8:00 AM - 5:00 PM'],
            ['CANTEEN', 'School Canteen and Food Court', '123-4573', '6:00 AM - 7:00 PM'],
            ['SCIENCE LAB', 'Science Laboratory Complex', '123-4574', '8:00 AM - 5:00 PM']
        ];
        
        while ($icon = $icons->fetch_assoc()) {
            foreach ($sample_info as $info) {
                if (strpos($icon['room_name'], $info[0]) !== false) {
                    $stmt->bind_param("issss", $icon['id'], $info[0], $info[1], $info[2], $info[3]);
                    $stmt->execute();
                    break;
                }
            }
        }
        echo "<div class='success'>✅ Sample icon information inserted</div>";
    } else {
        echo "<div class='success'>✅ Icon information already exists</div>";
    }
}

echo "<div class='success' style='margin-top:20px;'>
    ✅ ALL TABLES CREATED!<br>
    <a href='../admin/login.php' style='color:#2b3a67;'>Go to Admin Login</a>
</div>";

echo "</div></body></html>";
$conn->close();
?>