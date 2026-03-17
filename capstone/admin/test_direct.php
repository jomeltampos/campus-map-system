<?php
// admin/test_direct.php
$conn = new mysqli('localhost', 'root', '', 'school_campus_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h1>🔍 DIRECT DATABASE TEST</h1>";

// 1. Show all users
echo "<h2>📋 All Users in Database:</h2>";
$result = $conn->query("SELECT id, username, password, email, role FROM users");
echo "<table border='1' cellpadding='8'>";
echo "<tr><th>ID</th><th>Username</th><th>Password</th><th>Email</th><th>Role</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td><strong>" . $row['username'] . "</strong></td>";
    echo "<td>" . $row['password'] . "</td>";
    echo "<td>" . $row['email'] . "</td>";
    echo "<td>" . $row['role'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// 2. Test login with admin/admin123
echo "<h2>🔐 Testing Login: admin / admin123</h2>";
$test = $conn->query("SELECT * FROM users WHERE username = 'admin' AND password = 'admin123'");

if ($test && $test->num_rows > 0) {
    echo "<p style='color:green; font-size:20px;'>✅ LOGIN SUCCESSFUL! Database is working correctly.</p>";
} else {
    echo "<p style='color:red; font-size:20px;'>❌ LOGIN FAILED! Database has a problem.</p>";
    
    // Check if username exists
    $user_check = $conn->query("SELECT * FROM users WHERE username = 'admin'");
    if ($user_check && $user_check->num_rows > 0) {
        echo "<p>✅ Username 'admin' exists</p>";
        $user_data = $user_check->fetch_assoc();
        echo "<p>Password in DB: " . $user_data['password'] . "</p>";
    } else {
        echo "<p>❌ Username 'admin' does NOT exist</p>";
    }
}

echo "<p><a href='login.php'>← Back to login page</a></p>";
?>