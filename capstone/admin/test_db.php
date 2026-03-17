<?php
// admin/test_db.php
require_once '../database/db_config.php';
requireAdmin();

$conn = new mysqli('localhost', 'root', '', 'school_campus_db');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Test Tools</title>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #2b3a67, #1a2634);
            color: white;
            padding: 25px 30px;
            border-radius: 20px 20px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .header h1 {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 1.8rem;
        }

        .header h1 i {
            color: #ffd966;
            font-size: 2rem;
        }

        .nav-links {
            display: flex;
            gap: 12px;
        }

        .nav-link {
            background: rgba(255,255,255,0.1);
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            transition: all 0.3s;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .nav-link:hover {
            background: #ffd966;
            color: #2b3a67;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,217,102,0.3);
        }

        .nav-link.danger:hover {
            background: #e74c3c;
            color: white;
        }

        /* Main Content */
        .content {
            background: white;
            padding: 30px;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
        }

        /* Status Cards */
        .status-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .status-card {
            background: linear-gradient(135deg, #f8f9fa, #ffffff);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            border-left: 5px solid;
            transition: all 0.3s;
        }

        .status-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .status-card.connection {
            border-left-color: #27ae60;
        }

        .status-card.stats {
            border-left-color: #3498db;
        }

        .status-card.tools {
            border-left-color: #f39c12;
        }

        .status-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .status-header i {
            font-size: 2rem;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
        }

        .status-header .connection-icon {
            background: #d4edda;
            color: #27ae60;
        }

        .status-header .stats-icon {
            background: #e8f4fd;
            color: #3498db;
        }

        .status-header .tools-icon {
            background: #fff3e0;
            color: #f39c12;
        }

        .status-header h3 {
            color: #2c3e50;
            font-size: 1.2rem;
        }

        .status-value {
            font-size: 1.1rem;
            margin-bottom: 10px;
        }

        .status-value.success {
            color: #27ae60;
        }

        .status-value.error {
            color: #e74c3c;
        }

        .status-detail {
            color: #666;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 0;
            border-bottom: 1px dashed #dee2e6;
        }

        .status-detail:last-child {
            border-bottom: none;
        }

        /* Table */
        .table-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin: 30px 0;
            border: 1px solid #e9ecef;
        }

        .table-header {
            background: linear-gradient(135deg, #2b3a67, #1a2634);
            color: white;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table-header i {
            color: #ffd966;
        }

        .table-header h2 {
            flex: 1;
            font-size: 1.3rem;
        }

        .table-header .badge {
            background: #ffd966;
            color: #2b3a67;
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8f9fa;
            color: #2b3a67;
            font-weight: 600;
            padding: 15px;
            text-align: left;
            border-bottom: 2px solid #dee2e6;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #e9ecef;
            color: #444;
        }

        tr:hover td {
            background: #f8f9fa;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .room-id {
            font-weight: bold;
            color: #2b3a67;
            background: #e8f4fd;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 0.85rem;
            display: inline-block;
        }

        .coord-badge {
            background: #2b3a67;
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            display: inline-block;
        }

        /* Action Buttons */
        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 30px 0;
        }

        .action-btn {
            padding: 15px 20px;
            border: none;
            border-radius: 12px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 1rem;
            transition: all 0.3s;
            text-decoration: none;
            color: white;
        }

        .action-btn i {
            font-size: 1.2rem;
        }

        .btn-update {
            background: linear-gradient(135deg, #3498db, #2980b9);
        }

        .btn-update:hover {
            background: linear-gradient(135deg, #2980b9, #3498db);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(52,152,219,0.3);
        }

        .btn-insert {
            background: linear-gradient(135deg, #27ae60, #229954);
        }

        .btn-insert:hover {
            background: linear-gradient(135deg, #229954, #27ae60);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(39,174,96,0.3);
        }

        .btn-refresh {
            background: linear-gradient(135deg, #f39c12, #e67e22);
        }

        .btn-refresh:hover {
            background: linear-gradient(135deg, #e67e22, #f39c12);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(243,156,18,0.3);
        }

        .btn-fix {
            background: linear-gradient(135deg, #9b59b6, #8e44ad);
        }

        .btn-fix:hover {
            background: linear-gradient(135deg, #8e44ad, #9b59b6);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(155,89,182,0.3);
        }

        /* Alert Messages */
        .alert {
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
            display: flex;
            align-items: center;
            gap: 15px;
            animation: slideIn 0.3s;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 5px solid #27ae60;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 5px solid #e74c3c;
        }

        .alert i {
            font-size: 2rem;
        }

        .alert-content {
            flex: 1;
        }

        .alert-title {
            font-weight: bold;
            margin-bottom: 5px;
        }

        /* Quick Stats */
        .quick-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 20px;
        }

        .quick-stat {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }

        .quick-stat .label {
            color: #666;
            font-size: 0.8rem;
            margin-bottom: 5px;
        }

        .quick-stat .value {
            font-size: 1.5rem;
            font-weight: bold;
            color: #2b3a67;
        }

        /* Footer */
        .footer {
            margin-top: 30px;
            text-align: center;
            color: rgba(255,255,255,0.8);
            font-size: 0.9rem;
        }

        .footer a {
            color: white;
            text-decoration: none;
        }

        .footer a:hover {
            color: #ffd966;
        }

        /* Loading */
        .loading {
            display: none;
            text-align: center;
            padding: 30px;
        }

        .loading i {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>
                <i class="fas fa-database"></i>
                Database Test Tools
            </h1>
            <div class="nav-links">
                <a href="dashboard.php" class="nav-link">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="edit_map.php" class="nav-link">
                    <i class="fas fa-map-edit"></i> Edit Map
                </a>
                <a href="settings.php" class="nav-link">
                    <i class="fas fa-cogs"></i> Settings
                </a>
                <a href="logout.php" class="nav-link danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="content">
            <?php
            // Test database connection
            if ($conn->connect_error) {
                echo "<div class='alert alert-error'>";
                echo "<i class='fas fa-exclamation-triangle'></i>";
                echo "<div class='alert-content'>";
                echo "<div class='alert-title'>Connection Failed!</div>";
                echo "<div>" . $conn->connect_error . "</div>";
                echo "</div></div>";
            } else {
                echo "<div class='alert alert-success'>";
                echo "<i class='fas fa-check-circle'></i>";
                echo "<div class='alert-content'>";
                echo "<div class='alert-title'>✅ Database Connected Successfully!</div>";
                echo "<div>MySQL Server: localhost | Database: school_campus_db</div>";
                echo "</div></div>";
            }
            ?>

            <!-- Status Cards -->
            <div class="status-grid">
                <!-- Connection Status -->
                <div class="status-card connection">
                    <div class="status-header">
                        <i class="fas fa-plug connection-icon"></i>
                        <h3>Connection Status</h3>
                    </div>
                    <div class="status-value success">
                        <i class="fas fa-check-circle"></i> Online
                    </div>
                    <div class="status-detail">
                        <i class="fas fa-server"></i> Host: localhost
                    </div>
                    <div class="status-detail">
                        <i class="fas fa-database"></i> Database: school_campus_db
                    </div>
                    <div class="status-detail">
                        <i class="fas fa-user"></i> User: root
                    </div>
                </div>

                <!-- Database Stats -->
                <?php
                $tables = $conn->query("SHOW TABLES");
                $table_count = $tables->num_rows;
                
                $room_count = $conn->query("SELECT COUNT(*) as count FROM rooms")->fetch_assoc()['count'];
                $user_count = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
                ?>
                <div class="status-card stats">
                    <div class="status-header">
                        <i class="fas fa-chart-bar stats-icon"></i>
                        <h3>Database Stats</h3>
                    </div>
                    <div class="quick-stats">
                        <div class="quick-stat">
                            <div class="label">Tables</div>
                            <div class="value"><?php echo $table_count; ?></div>
                        </div>
                        <div class="quick-stat">
                            <div class="label">Rooms</div>
                            <div class="value"><?php echo $room_count; ?></div>
                        </div>
                        <div class="quick-stat">
                            <div class="label">Users</div>
                            <div class="value"><?php echo $user_count; ?></div>
                        </div>
                    </div>
                </div>

                <!-- Quick Tools -->
                <div class="status-card tools">
                    <div class="status-header">
                        <i class="fas fa-tools tools-icon"></i>
                        <h3>Quick Tools</h3>
                    </div>
                    <div class="status-detail">
                        <i class="fas fa-check-circle" style="color:#27ae60;"></i>
                        <a href="../database/fix_all.php" style="color:#2b3a67; text-decoration:none;">Run Database Fix</a>
                    </div>
                    <div class="status-detail">
                        <i class="fas fa-check-circle" style="color:#27ae60;"></i>
                        <a href="test_save.php" style="color:#2b3a67; text-decoration:none;">Test Save Function</a>
                    </div>
                    <div class="status-detail">
                        <i class="fas fa-check-circle" style="color:#27ae60;"></i>
                        <a href="../api/get_rooms.php" target="_blank" style="color:#2b3a67; text-decoration:none;">View API Response</a>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="?test_update=<?php echo rand(1, max(1, $room_count)); ?>" class="action-btn btn-update">
                    <i class="fas fa-edit"></i> Test Random Update
                </a>
                <a href="?test_insert=1" class="action-btn btn-insert">
                    <i class="fas fa-plus-circle"></i> Test Insert Room
                </a>
                <a href="test_db.php" class="action-btn btn-refresh">
                    <i class="fas fa-sync-alt"></i> Refresh Data
                </a>
                <a href="../database/fix_all.php" class="action-btn btn-fix">
                    <i class="fas fa-wrench"></i> Fix Database
                </a>
            </div>

            <?php
            // Handle test update
            if (isset($_GET['test_update'])) {
                $test_id = intval($_GET['test_update']);
                if ($test_id > 0) {
                    $new_x = rand(10, 90);
                    $new_y = rand(10, 90);
                    
                    $update = "UPDATE rooms SET position_x = $new_x, position_y = $new_y WHERE id = $test_id";
                    if ($conn->query($update)) {
                        echo "<div class='alert alert-success'>";
                        echo "<i class='fas fa-check-circle'></i>";
                        echo "<div class='alert-content'>";
                        echo "<div class='alert-title'>✅ Update Successful!</div>";
                        echo "<div>Room ID $test_id moved to ($new_x%, $new_y%)</div>";
                        echo "</div></div>";
                    } else {
                        echo "<div class='alert alert-error'>";
                        echo "<i class='fas fa-exclamation-circle'></i>";
                        echo "<div class='alert-content'>";
                        echo "<div class='alert-title'>❌ Update Failed</div>";
                        echo "<div>" . $conn->error . "</div>";
                        echo "</div></div>";
                    }
                }
            }

            // Handle test insert
            if (isset($_GET['test_insert'])) {
                $test_name = "TEST ROOM " . date('Y-m-d H:i:s');
                $insert = "INSERT INTO rooms (name, icon_type, icon_size, position_x, position_y) 
                          VALUES ('$test_name', 'school', 'medium', 50, 50)";
                if ($conn->query($insert)) {
                    $new_id = $conn->insert_id;
                    echo "<div class='alert alert-success'>";
                    echo "<i class='fas fa-check-circle'></i>";
                    echo "<div class='alert-content'>";
                    echo "<div class='alert-title'>✅ Insert Successful!</div>";
                    echo "<div>New Room ID: $new_id - '$test_name'</div>";
                    echo "</div></div>";
                } else {
                    echo "<div class='alert alert-error'>";
                    echo "<i class='fas fa-exclamation-circle'></i>";
                    echo "<div class='alert-content'>";
                    echo "<div class='alert-title'>❌ Insert Failed</div>";
                    echo "<div>" . $conn->error . "</div>";
                    echo "</div></div>";
                }
            }
            ?>

            <!-- Rooms Table -->
            <div class="table-container">
                <div class="table-header">
                    <i class="fas fa-building"></i>
                    <h2>Current Rooms in Database</h2>
                    <span class="badge"><?php echo $room_count; ?> records</span>
                </div>
                
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Room Name</th>
                            <th>Icon</th>
                            <th>Size</th>
                            <th>Position X</th>
                            <th>Position Y</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT id, name, icon_type, icon_size, position_x, position_y, photo FROM rooms ORDER BY id");
                        
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $has_photo = !empty($row['photo']);
                                echo "<tr>";
                                echo "<td><span class='room-id'>#" . $row['id'] . "</span></td>";
                                echo "<td><strong>" . htmlspecialchars($row['name']) . "</strong></td>";
                                echo "<td><i class='fas fa-" . $row['icon_type'] . "' style='color: #2b3a67;'></i> " . $row['icon_type'] . "</td>";
                                echo "<td>" . ($row['icon_size'] ?? 'medium') . "</td>";
                                echo "<td><span class='coord-badge'>" . $row['position_x'] . "%</span></td>";
                                echo "<td><span class='coord-badge'>" . $row['position_y'] . "%</span></td>";
                                echo "<td>";
                                if ($has_photo) {
                                    echo "<span style='color:#27ae60;'><i class='fas fa-camera'></i> Has Photo</span>";
                                } else {
                                    echo "<span style='color:#95a5a6;'><i class='fas fa-camera'></i> No Photo</span>";
                                }
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' style='text-align:center; padding:30px; color:#666;'>";
                            echo "<i class='fas fa-database' style='font-size:3rem; margin-bottom:10px; display:block;'></i>";
                            echo "No rooms found in database";
                            echo "</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- Additional Info -->
            <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-top: 20px;">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                    <i class="fas fa-info-circle" style="color: #3498db;"></i>
                    <h3 style="color: #2c3e50;">Database Information</h3>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                    <div>
                        <strong>MySQL Version:</strong><br>
                        <?php echo $conn->server_info; ?>
                    </div>
                    <div>
                        <strong>Database Size:</strong><br>
                        <?php
                        $size = $conn->query("SELECT SUM(data_length + index_length) as size 
                                             FROM information_schema.tables 
                                             WHERE table_schema = 'school_campus_db'")->fetch_assoc();
                        if ($size['size'] > 1048576) {
                            echo round($size['size'] / 1048576, 2) . ' MB';
                        } else {
                            echo round($size['size'] / 1024, 2) . ' KB';
                        }
                        ?>
                    </div>
                    <div>
                        <strong>Character Set:</strong><br>
                        <?php echo $conn->character_set_name(); ?>
                    </div>
                    <div>
                        <strong>Collation:</strong><br>
                        <?php
                        $coll = $conn->query("SELECT COLLATION('rooms') as coll")->fetch_assoc();
                        echo $coll['coll'];
                        ?>
                    </div>
                </div>
            </div>

            <!-- API Test -->
            <div style="margin-top: 30px; text-align: right;">
                <a href="../api/get_rooms.php" target="_blank" style="color: #2b3a67; text-decoration: none; padding: 10px 20px; background: #f8f9fa; border-radius: 50px; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-external-link-alt"></i>
                    Test API Response
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>
                <i class="far fa-copyright"></i> School Campus Map System · 
                <a href="../database/fix_all.php">Fix Database</a> · 
                <a href="test_db.php?refresh=1">Refresh</a>
            </p>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>