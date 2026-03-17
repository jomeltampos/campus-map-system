<?php
// database/fix_all.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html>
<head>
    <title>Database Fix All</title>
    <style>
        body { font-family: Arial; background: #1a2634; padding: 20px; color: #333; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 15px; }
        h1 { color: #2b3a67; border-bottom: 3px solid #ffd966; padding-bottom: 10px; }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 10px; margin: 10px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 10px; margin: 10px 0; }
        .info { background: #e7f3ff; color: #004085; padding: 15px; border-radius: 10px; margin: 10px 0; }
    </style>
</head>
<body>
<div class='container'>
    <h1>🔧 DATABASE FIX ALL</h1>";

// Connect to database
$conn = new mysqli('localhost', 'root', '', 'school_campus_db');

if ($conn->connect_error) {
    die("<div class='error'>❌ Connection failed: " . $conn->connect_error . "</div>");
}

echo "<div class='success'>✅ Connected to database</div>";

// Create database if not exists
$conn->query("CREATE DATABASE IF NOT EXISTS school_campus_db");
$conn->select_db('school_campus_db');

// 1. Create users table
echo "<h2>📋 Creating users table...</h2>";
$users_table = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    role VARCHAR(20) DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($users_table)) {
    echo "<div class='success'>✅ Users table created</div>";
} else {
    echo "<div class='error'>❌ Error: " . $conn->error . "</div>";
}

// 2. Create icons table
echo "<h2>📋 Creating icons table...</h2>";
$icons_table = "CREATE TABLE IF NOT EXISTS icons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_name VARCHAR(100) NOT NULL,
    icon_type VARCHAR(50) NOT NULL,
    position_x FLOAT NOT NULL,
    position_y FLOAT NOT NULL,
    icon_color VARCHAR(20) DEFAULT '#2b3a67',
    icon_size INT DEFAULT 48,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
)";
if ($conn->query($icons_table)) {
    echo "<div class='success'>✅ Icons table created</div>";
} else {
    echo "<div class='error'>❌ Error: " . $conn->error . "</div>";
}

// 3. Check/add missing columns
echo "<h2>📋 Checking columns...</h2>";
$columns = ['icon_color', 'icon_size'];
foreach ($columns as $column) {
    $check = $conn->query("SHOW COLUMNS FROM icons LIKE '$column'");
    if ($check->num_rows == 0) {
        $type = ($column == 'icon_size') ? 'INT DEFAULT 48' : "VARCHAR(20) DEFAULT '#2b3a67'";
        $conn->query("ALTER TABLE icons ADD COLUMN $column $type");
        echo "<div class='info'>✅ Added column: $column</div>";
    }
}

// 4. Create line_paths table
echo "<h2>📋 Creating line_paths table...</h2>";
$paths_table = "CREATE TABLE IF NOT EXISTS line_paths (
    id INT AUTO_INCREMENT PRIMARY KEY,
    path_name VARCHAR(100) NOT NULL,
    path_color VARCHAR(20) DEFAULT '#ff0000',
    path_style VARCHAR(20) DEFAULT 'solid',
    is_active BOOLEAN DEFAULT TRUE,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
)";
if ($conn->query($paths_table)) {
    echo "<div class='success'>✅ Line paths table created</div>";
}

// 5. Create path_points table
echo "<h2>📋 Creating path_points table...</h2>";
$points_table = "CREATE TABLE IF NOT EXISTS path_points (
    id INT AUTO_INCREMENT PRIMARY KEY,
    path_id INT NOT NULL,
    point_order INT NOT NULL,
    position_x FLOAT NOT NULL,
    position_y FLOAT NOT NULL,
    point_type VARCHAR(20) DEFAULT 'waypoint',
    FOREIGN KEY (path_id) REFERENCES line_paths(id) ON DELETE CASCADE
)";
if ($conn->query($points_table)) {
    echo "<div class='success'>✅ Path points table created</div>";
}

// 6. Create settings table
echo "<h2>📋 Creating settings table...</h2>";
$settings_table = "CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(50) UNIQUE NOT NULL,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
if ($conn->query($settings_table)) {
    echo "<div class='success'>✅ Settings table created</div>";
}

// 7. Insert default admin if not exists
echo "<h2>👤 Checking admin user...</h2>";
$check_admin = $conn->query("SELECT * FROM users WHERE username = 'admin'");
if ($check_admin->num_rows == 0) {
    $conn->query("INSERT INTO users (username, password, email, role) 
                  VALUES ('admin', 'admin123', 'admin@school.edu', 'admin')");
    echo "<div class='success'>✅ Admin user created (admin/admin123)</div>";
} else {
    echo "<div class='info'>✅ Admin user already exists</div>";
}

// 8. Insert default settings
echo "<h2>⚙️ Checking settings...</h2>";
$settings = [
    ['line_animation_enabled', 'false'],
    ['start_point_x', '50'],
    ['start_point_y', '50'],
    ['animation_speed', '5']
];

foreach ($settings as $setting) {
    $check = $conn->query("SELECT * FROM settings WHERE setting_key = '$setting[0]'");
    if ($check->num_rows == 0) {
        $conn->query("INSERT INTO settings (setting_key, setting_value) VALUES ('$setting[0]', '$setting[1]')");
        echo "<div class='info'>✅ Added setting: {$setting[0]}</div>";
    }
}

// 9. Insert sample icons if none exist
echo "<h2>🏫 Checking sample icons...</h2>";
$check_icons = $conn->query("SELECT * FROM icons");
if ($check_icons->num_rows == 0) {
    $sample_icons = [
        ['MAIN BUILDING', 'school', 20, 15, '#c44536'],
        ['GYMNASIUM', 'dumbbell', 70, 20, '#2e86ab'],
        ['LIBRARY', 'book-open', 15, 40, '#f4d03f'],
        ['BLOCK A', 'building', 25, 55, '#5d6d7e'],
        ['BLOCK B', 'building', 75, 55, '#5d6d7e'],
        ['CLASSROOM 101', 'chalkboard-teacher', 30, 30, '#e74c3c'],
        ['COMPUTER LAB', 'laptop', 65, 30, '#1e8449'],
        ['ADMIN OFFICE', 'users', 10, 70, '#f39c12'],
        ['CANTEEN', 'utensils', 85, 70, '#e67e22'],
        ['SCIENCE LAB', 'flask', 30, 80, '#8e44ad']
    ];
    
    $stmt = $conn->prepare("INSERT INTO icons (room_name, icon_type, position_x, position_y, icon_color) VALUES (?, ?, ?, ?, ?)");
    foreach ($sample_icons as $icon) {
        $stmt->bind_param("ssdds", $icon[0], $icon[1], $icon[2], $icon[3], $icon[4]);
        $stmt->execute();
    }
    echo "<div class='success'>✅ Added " . count($sample_icons) . " sample icons</div>";
} else {
    echo "<div class='info'>✅ Icons already exist</div>";
}

echo "<div class='success' style='margin-top:20px; font-size:1.2rem;'>
    ✅ ALL FIXES COMPLETE!<br>
    <a href='../admin/login.php' style='color:#2b3a67;'>➡️ Go to Admin Login</a>
</div>";

echo "</div></body></html>";
$conn->close();
?>