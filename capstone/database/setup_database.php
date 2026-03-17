<?php
// setup_database.php - Run this once to create database and tables
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html>
<head>
    <title>Database Setup</title>
    <style>
        body { font-family: Arial; background: #1a2634; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 15px; }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 10px; margin: 10px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 10px; margin: 10px 0; }
    </style>
</head>
<body>
<div class='container'>
    <h1>🔧 DATABASE SETUP</h1>";

// Read and execute schema.sql
$sql = file_get_contents('database/schema.sql');
$conn = new mysqli('localhost', 'root', '');

if ($conn->connect_error) {
    die("<div class='error'>❌ Connection failed: " . $conn->connect_error . "</div>");
}

// Execute multi query
if ($conn->multi_query($sql)) {
    echo "<div class='success'>✅ Database and tables created successfully!</div>";
    
    // Clear results
    while ($conn->next_result()) {
        if ($result = $conn->store_result()) {
            $result->free();
        }
    }
} else {
    echo "<div class='error'>❌ Error: " . $conn->error . "</div>";
}

echo "<div class='success' style='margin-top:20px;'>
    ✅ SETUP COMPLETE!<br>
    <a href='admin/login.php' style='color:#2b3a67;'>➡️ Go to Admin Login</a><br>
    <a href='index.php' style='color:#2b3a67;'>➡️ Go to Public Map</a>
</div>";

echo "</div></body></html>";
$conn->close();
?>