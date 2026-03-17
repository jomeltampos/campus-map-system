<?php
// database/test_connection.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔍 TESTING DATABASE CONNECTION</h1>";

// Test MySQLi
echo "<h2>Testing MySQLi:</h2>";
$conn = new mysqli('localhost', 'root', '', 'school_campus_db');

if ($conn->connect_error) {
    echo "<p style='color:red'>❌ MySQLi Failed: " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color:green'>✅ MySQLi Connected Successfully!</p>";
    
    // Check users table
    $result = $conn->query("SELECT * FROM users");
    echo "<p>Users found: " . $result->num_rows . "</p>";
    
    // Check icons table
    $result = $conn->query("SELECT * FROM icons");
    echo "<p>Icons found: " . $result->num_rows . "</p>";
}

echo "<h2>Testing PDO:</h2>";
try {
    $pdo = new PDO("mysql:host=localhost;dbname=school_campus_db", "root", "");
    echo "<p style='color:green'>✅ PDO Connected Successfully!</p>";
} catch(PDOException $e) {
    echo "<p style='color:red'>❌ PDO Failed: " . $e->getMessage() . "</p>";
}

echo "<p><a href='fix_all.php'>Run Database Fix All</a></p>";
?>