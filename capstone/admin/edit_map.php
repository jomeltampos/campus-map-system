<?php
// admin/edit_map.php - ENLARGED MAP VERSION (FIXED SAVING)
require_once '../database/db_config.php';
requireAdmin();

// Get all rooms from database
$conn = new mysqli('localhost', 'root', '', 'school_campus_db');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get settings for icon size
$settings = [];
$settings_result = $conn->query("SELECT * FROM settings");
if ($settings_result) {
    while($row = $settings_result->fetch_assoc()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}

$rooms = $conn->query("SELECT * FROM rooms ORDER BY id");
if (!$rooms) {
    die("Query failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Edit Campus Map</title>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #1a2634;
            padding: 20px;
        }

        .container {
            max-width: 1800px;
            margin: 0 auto;
        }

        .header {
            background: linear-gradient(90deg, #2b3a67, #3a4a7a);
            color: white;
            padding: 15px 25px;
            border-radius: 15px 15px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header h1 {
            font-size: 2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header h1 i {
            color: #ffd966;
        }

        .admin-badge {
            background: #ffd966;
            color: #2b3a67;
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .admin-badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,217,102,0.3);
        }

        .main-layout {
            display: flex;
            gap: 20px;
            background: #1a2634;
            padding: 20px;
            border-radius: 0 0 15px 15px;
            min-height: 900px;
        }

        .map-section {
            flex: 3;
            background: #2d3a4a;
            border-radius: 15px;
            padding: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .toolbar {
            background: linear-gradient(135deg, #34495e, #2c3e50);
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 15px;
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            border: 1px solid rgba(255,217,102,0.2);
        }

        .tool-btn {
            background: rgba(255,255,255,0.1);
            border: none;
            color: white;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s;
            font-size: 0.85rem;
            border: 1px solid transparent;
        }

        .tool-btn:hover {
            background: #ffd966;
            color: #2b3a67;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,217,102,0.3);
        }

        .tool-btn.active {
            background: #27ae60;
            color: white;
            border-color: #ffd966;
        }

        .tool-btn.success {
            background: #27ae60;
        }

        .tool-btn.success:hover {
            background: #2ecc71;
        }

        .coord-badge {
            background: #2b3a67;
            color: #ffd966;
            padding: 6px 12px;
            border-radius: 50px;
            font-family: monospace;
            font-size: 0.85rem;
            margin-left: auto;
            border: 1px solid #ffd966;
        }

        .map-container {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            border: 3px solid #ffd966;
            background: #f0f0f0;
            min-height: 700px;
            max-height: 900px;
            height: auto;
            width: 100%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        #campusImage {
            width: 100%;
            height: auto;
            min-height: 700px;
            display: block;
            pointer-events: none;
            object-fit: contain;
            background: #e9ecef;
        }

        .icon-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        .admin-icon-marker {
            position: absolute;
            transform: translate(-50%, -50%);
            pointer-events: auto;
            cursor: move;
            z-index: 100;
            transition: transform 0.05s linear;
            will-change: left, top;
        }

        .admin-icon-marker.dragging {
            z-index: 1000;
            filter: drop-shadow(0 0 20px #ffd966);
            transition: none;
        }

        .admin-icon-content {
            background: white;
            border-radius: 50%;
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            border: 3px solid #ffd966;
            position: relative;
            transition: all 0.2s;
        }

        .admin-icon-content i {
            font-size: 1.8rem;
            transition: font-size 0.2s;
        }

        .icon-size-xs .admin-icon-content {
            width: 24px;
            height: 24px;
            border-width: 2px;
        }
        .icon-size-xs .admin-icon-content i {
            font-size: 0.9rem;
        }
        .icon-size-xs .icon-label {
            font-size: 0.6rem;
            top: -20px;
            padding: 2px 4px;
        }
        .icon-size-xs .icon-coords {
            font-size: 0.5rem;
            bottom: -16px;
            padding: 1px 4px;
        }

        .icon-size-small .admin-icon-content {
            width: 34px;
            height: 34px;
        }
        .icon-size-small .admin-icon-content i {
            font-size: 1.3rem;
        }

        .icon-size-medium .admin-icon-content {
            width: 46px;
            height: 46px;
        }
        .icon-size-medium .admin-icon-content i {
            font-size: 1.8rem;
        }

        .icon-size-large .admin-icon-content {
            width: 58px;
            height: 58px;
        }
        .icon-size-large .admin-icon-content i {
            font-size: 2.2rem;
        }

        .icon-size-xlarge .admin-icon-content {
            width: 70px;
            height: 70px;
        }
        .icon-size-xlarge .admin-icon-content i {
            font-size: 2.6rem;
        }

        .admin-icon-content.selected {
            border-color: #e74c3c;
            box-shadow: 0 0 0 4px rgba(231, 76, 60, 0.3);
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 4px rgba(231, 76, 60, 0.3); }
            50% { box-shadow: 0 0 0 8px rgba(231, 76, 60, 0.2); }
            100% { box-shadow: 0 0 0 4px rgba(231, 76, 60, 0.3); }
        }

        .admin-icon-content.selected::after {
            content: '✓';
            position: absolute;
            top: -5px;
            right: -5px;
            background: #27ae60;
            color: white;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
            border: 2px solid white;
            animation: bounce 0.5s;
        }

        .icon-label {
            position: absolute;
            top: -25px;
            left: 50%;
            transform: translateX(-50%);
            background: #2b3a67;
            color: white;
            padding: 3px 6px;
            border-radius: 20px;
            font-size: 0.7rem;
            white-space: nowrap;
            border: 1px solid #ffd966;
            pointer-events: none;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .icon-coords {
            position: absolute;
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0,0,0,0.8);
            color: #ffd966;
            padding: 2px 6px;
            border-radius: 12px;
            font-size: 0.6rem;
            font-family: monospace;
            white-space: nowrap;
            pointer-events: none;
            border: 1px solid #ffd966;
        }

        .grid-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            background-image: 
                linear-gradient(rgba(255,217,102,0.15) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,217,102,0.15) 1px, transparent 1px);
            background-size: 5% 5%;
            display: none;
        }

        .grid-overlay.show {
            display: block;
        }

        .status-bar {
            margin-top: 15px;
            padding: 10px 15px;
            background: linear-gradient(135deg, #34495e, #2c3e50);
            border-radius: 50px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            font-size: 0.85rem;
            border-left: 4px solid #27ae60;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .status-indicator {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #27ae60;
            animation: statusPulse 2s infinite;
        }

        @keyframes statusPulse {
            0% { opacity: 1; box-shadow: 0 0 0 0 #27ae60; }
            50% { opacity: 0.7; box-shadow: 0 0 0 5px rgba(39,174,96,0.3); }
            100% { opacity: 1; box-shadow: 0 0 0 0 #27ae60; }
        }

        .control-panel {
            flex: 1;
            background: white;
            border-radius: 15px;
            padding: 20px;
            max-height: 900px;
            overflow-y: auto;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .panel-section {
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 12px;
            border: 1px solid #e9ecef;
        }

        .panel-section:last-child {
            margin-bottom: 0;
        }

        .panel-title {
            color: #2b3a67;
            font-size: 1rem;
            font-weight: bold;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding-bottom: 8px;
            border-bottom: 2px solid #ffd966;
        }

        .panel-title i {
            color: #ffd966;
            font-size: 1.1rem;
        }

        .room-list {
            max-height: 200px;
            overflow-y: auto;
            margin-bottom: 12px;
            padding-right: 5px;
        }

        .room-list::-webkit-scrollbar {
            width: 6px;
        }

        .room-list::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .room-list::-webkit-scrollbar-thumb {
            background: #2b3a67;
            border-radius: 10px;
        }

        .room-item {
            background: white;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
            border: 2px solid transparent;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .room-item:hover {
            transform: translateX(5px);
            border-color: #ffd966;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .room-item.selected {
            background: #fff3e0;
            border-color: #e74c3c;
        }

        .room-item i {
            width: 35px;
            height: 35px;
            background: #2b3a67;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .room-info {
            flex: 1;
        }

        .room-name {
            font-weight: bold;
            color: #2b3a67;
            font-size: 0.9rem;
            margin-bottom: 2px;
        }

        .room-position {
            font-size: 0.7rem;
            color: #666;
            font-family: monospace;
            background: #f1f1f1;
            padding: 2px 6px;
            border-radius: 12px;
            display: inline-block;
        }

        .form-group {
            margin-bottom: 12px;
        }

        .form-group label {
            display: block;
            margin-bottom: 4px;
            color: #2b3a67;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: #ffd966;
            outline: none;
            box-shadow: 0 0 0 3px rgba(255,217,102,0.2);
        }

        .coord-inputs {
            display: flex;
            gap: 8px;
        }

        .coord-inputs input {
            flex: 1;
            text-align: center;
        }

        .icon-palette {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 6px;
            margin: 12px 0;
        }

        .icon-option {
            background: white;
            padding: 8px 3px;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .icon-option:hover {
            background: #fff3e0;
            border-color: #ffd966;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,217,102,0.2);
        }

        .icon-option.selected {
            background: #2b3a67;
            color: white;
            border-color: #ffd966;
        }

        .icon-option i {
            font-size: 1.3rem;
            margin-bottom: 3px;
        }

        .icon-option span {
            font-size: 0.65rem;
            display: block;
        }

        .size-selector {
            display: flex;
            gap: 4px;
            margin: 12px 0;
        }

        .size-option {
            flex: 1;
            background: white;
            padding: 8px 2px;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            font-size: 0.7rem;
        }

        .size-option:hover {
            background: #e9ecef;
            border-color: #ffd966;
            transform: translateY(-2px);
        }

        .size-option.selected {
            background: #2b3a67;
            color: white;
            border-color: #ffd966;
        }

        .size-option i {
            font-size: 0.8rem;
            display: block;
            margin-bottom: 2px;
        }

        .size-option small {
            display: block;
            font-size: 0.55rem;
        }

        .btn {
            padding: 10px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            margin-bottom: 6px;
            transition: all 0.3s;
            font-size: 0.9rem;
        }

        .btn:last-child {
            margin-bottom: 0;
        }

        .btn i {
            font-size: 0.9rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2b3a67, #1a2634);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #3a4a7a, #2b3a67);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(43,58,103,0.3);
        }

        .btn-success {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(39,174,96,0.3);
        }

        .btn-danger {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #c0392b, #e74c3c);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231,76,60,0.3);
        }

        .tips-list {
            list-style: none;
            padding: 0;
        }

        .tips-list li {
            padding: 6px 0;
            color: #666;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.8rem;
            border-bottom: 1px dashed #dee2e6;
        }

        .tips-list li:last-child {
            border-bottom: none;
        }

        .tips-list li i {
            color: #27ae60;
            width: 18px;
            font-size: 0.8rem;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.7);
            align-items: center;
            justify-content: center;
            z-index: 2000;
            backdrop-filter: blur(5px);
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            padding: 25px;
            border-radius: 20px;
            width: 450px;
            max-width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: modalSlide 0.3s;
        }

        @keyframes modalSlide {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-content h3 {
            color: #2b3a67;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.2rem;
        }

        .modal-content h3 i {
            color: #ffd966;
        }

        .modal-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .place-hint {
            background: #fff3e0;
            padding: 10px;
            border-radius: 8px;
            margin: 12px 0;
            color: #e67e22;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 8px;
            border-left: 4px solid #ffd966;
        }

        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #2b3a67;
            color: white;
            padding: 12px 20px;
            border-radius: 50px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            transform: translateX(400px);
            transition: transform 0.3s;
            z-index: 2001;
            border-left: 4px solid #ffd966;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .toast.show {
            transform: translateX(0);
        }

        .footer {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            color: rgba(255,255,255,0.7);
            font-size: 0.85rem;
            padding: 0 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-crown"></i> ADMIN MAP EDITOR</h1>
            <div style="display: flex; gap: 10px;">
                <div class="admin-badge"><i class="fas fa-crown"></i> ADMIN MODE</div>
                <a href="dashboard.php" class="admin-badge" style="background:#2b3a67; color:white; text-decoration:none;">
                    <i class="fas fa-tachometer-alt"></i> DASHBOARD
                </a>
                <a href="logout.php" class="admin-badge" style="background:#e74c3c; color:white; text-decoration:none;">
                    <i class="fas fa-sign-out-alt"></i> LOGOUT
                </a>
            </div>
        </div>

        <div class="main-layout">
            <div class="map-section">
                <div class="toolbar">
                    <button class="tool-btn" onclick="toggleDragMode()" id="dragModeBtn">
                        <i class="fas fa-arrows-alt"></i> Drag: OFF
                    </button>
                    <button class="tool-btn" onclick="toggleGrid()" id="gridBtn">
                        <i class="fas fa-border-all"></i> Grid
                    </button>
                    <button class="tool-btn" onclick="toggleSnap()" id="snapBtn">
                        <i class="fas fa-magnet"></i> Snap
                    </button>
                    <button class="tool-btn success" onclick="saveAllChanges()">
                        <i class="fas fa-save"></i> Save
                    </button>
                    <span class="coord-badge" id="coordDisplay">
                        <i class="fas fa-map-marker-alt"></i> 0%, 0%
                    </span>
                </div>

                <div class="map-container" id="mapContainer">
                    <div id="zoomableContent">
                        <img src="../school.png" id="campusImage" alt="School Campus" onerror="this.src='https://via.placeholder.com/1600x1000?text=School+Campus+Map'">
                        <div class="grid-overlay" id="gridOverlay"></div>
                        <div class="icon-overlay" id="iconOverlay">
                            <?php 
                            $colors = [
                                'school' => '#c44536',
                                'dumbbell' => '#2e86ab',
                                'book-open' => '#f4d03f',
                                'building' => '#5d6d7e',
                                'chalkboard-teacher' => '#e74c3c',
                                'laptop' => '#1e8449',
                                'users' => '#f39c12',
                                'utensils' => '#e67e22',
                                'flask' => '#8e44ad'
                            ];
                            
                            $default_size = $settings['icon_size'] ?? 'medium';
                            
                            if ($rooms && $rooms->num_rows > 0):
                                while($room = $rooms->fetch_assoc()): 
                                    $color = $colors[$room['icon_type']] ?? '#2b3a67';
                                    $icon_size = $room['icon_size'] ?? $default_size;
                            ?>
                            <div class="admin-icon-marker icon-size-<?php echo $icon_size; ?>" 
                                 data-id="<?php echo $room['id']; ?>"
                                 data-name="<?php echo htmlspecialchars($room['name']); ?>"
                                 data-icon="<?php echo $room['icon_type']; ?>"
                                 data-size="<?php echo $icon_size; ?>"
                                 style="left: <?php echo $room['position_x']; ?>%; top: <?php echo $room['position_y']; ?>%;">
                                <div class="admin-icon-content" onclick="selectRoom(<?php echo $room['id']; ?>)">
                                    <i class="fas fa-<?php echo $room['icon_type']; ?>" style="color: <?php echo $color; ?>;"></i>
                                </div>
                                <div class="icon-label"><?php echo htmlspecialchars($room['name']); ?></div>
                                <div class="icon-coords">(<?php echo $room['position_x']; ?>%, <?php echo $room['position_y']; ?>%)</div>
                            </div>
                            <?php 
                                endwhile; 
                            endif;
                            ?>
                        </div>
                    </div>
                </div>
                
                <div class="status-bar">
                    <div class="status-indicator"></div>
                    <span id="statusText">Admin Mode · <span id="roomCount">0</span> icons · Drag: OFF</span>
                </div>
            </div>

            <div class="control-panel">
                <div class="panel-section">
                    <div class="panel-title">
                        <i class="fas fa-list"></i> ROOMS
                    </div>
                    <div class="room-list" id="roomList"></div>
                    <button class="btn btn-success" onclick="openAddModal()">
                        <i class="fas fa-plus"></i> Add New
                    </button>
                </div>

                <div class="panel-section">
                    <div class="panel-title">
                        <i class="fas fa-palette"></i> ICON PALETTE
                    </div>
                    <div class="icon-palette" id="iconPalette"></div>
                </div>

                <div class="panel-section">
                    <div class="panel-title">
                        <i class="fas fa-edit"></i> EDIT SELECTED
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-tag"></i> Name</label>
                        <input type="text" id="editName" class="form-control" placeholder="Room name">
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-map-pin"></i> Position (%)</label>
                        <div class="coord-inputs">
                            <input type="number" id="editX" class="form-control" placeholder="X" step="0.1" min="0" max="100">
                            <input type="number" id="editY" class="form-control" placeholder="Y" step="0.1" min="0" max="100">
                        </div>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-arrows-alt"></i> Size</label>
                        <div class="size-selector" id="sizeSelector">
                            <div class="size-option" onclick="setIconSize('xs')" id="sizeXs">
                                <i class="fas fa-circle" style="font-size:0.6rem;"></i>
                                <small>XS</small>
                            </div>
                            <div class="size-option" onclick="setIconSize('small')" id="sizeSmall">
                                <i class="fas fa-circle" style="font-size:0.8rem;"></i>
                                <small>S</small>
                            </div>
                            <div class="size-option" onclick="setIconSize('medium')" id="sizeMedium">
                                <i class="fas fa-circle" style="font-size:1rem;"></i>
                                <small>M</small>
                            </div>
                            <div class="size-option" onclick="setIconSize('large')" id="sizeLarge">
                                <i class="fas fa-circle" style="font-size:1.2rem;"></i>
                                <small>L</small>
                            </div>
                            <div class="size-option" onclick="setIconSize('xlarge')" id="sizeXLarge">
                                <i class="fas fa-circle" style="font-size:1.4rem;"></i>
                                <small>XL</small>
                            </div>
                        </div>
                    </div>

                    <button class="btn btn-primary" onclick="updateSelectedRoom()">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <button class="btn btn-danger" onclick="deleteSelectedRoom()">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>

                <div class="panel-section">
                    <div class="panel-title">
                        <i class="fas fa-info-circle"></i> TIPS
                    </div>
                    <ul class="tips-list">
                        <li><i class="fas fa-hand-pointer"></i> Click icon to select</li>
                        <li><i class="fas fa-arrows-alt"></i> Turn ON Drag to move</li>
                        <li><i class="fas fa-border-all"></i> Use Grid for alignment</li>
                        <li><i class="fas fa-magnet"></i> Snap to grid for precision</li>
                        <li><i class="fas fa-save"></i> Don't forget to SAVE!</li>
                        <li><i class="fas fa-circle"></i> XS size available!</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="footer">
            <div><i class="far fa-copyright"></i> Admin Edit Mode · <span id="roomCount2">0</span> facilities</div>
            <div><span><i class="fas fa-clock"></i> <span id="liveTime"></span></span></div>
        </div>
    </div>

    <div class="modal" id="addModal">
        <div class="modal-content">
            <h3><i class="fas fa-plus-circle"></i> Add New Facility</h3>
            
            <div class="form-group">
                <label>Room Name</label>
                <input type="text" id="newName" class="form-control" placeholder="e.g., SCIENCE LAB">
            </div>

            <div class="form-group">
                <label>Icon Type</label>
                <select id="newIcon" class="form-control">
                    <option value="school">🏫 Main Building</option>
                    <option value="dumbbell">🏋️ Gymnasium</option>
                    <option value="book-open">📚 Library</option>
                    <option value="building">🏢 Block/Building</option>
                    <option value="chalkboard-teacher">📖 Classroom</option>
                    <option value="laptop">💻 Computer Lab</option>
                    <option value="users">👥 Admin Office</option>
                    <option value="utensils">🍽️ Canteen</option>
                    <option value="flask">🔬 Science Lab</option>
                    <option value="futbol">⚽ Sports Field</option>
                    <option value="tree">🌳 Garden</option>
                    <option value="car">🅿️ Parking</option>
                </select>
            </div>

            <div class="form-group">
                <label>Icon Size</label>
                <select id="newSize" class="form-control">
                    <option value="xs">Extra Small (24px)</option>
                    <option value="small">Small (34px)</option>
                    <option value="medium" selected>Medium (46px)</option>
                    <option value="large">Large (58px)</option>
                    <option value="xlarge">X-Large (70px)</option>
                </select>
            </div>

            <div class="place-hint">
                <i class="fas fa-mouse-pointer"></i> Click PLACE then click on map
            </div>

            <div class="modal-buttons">
                <button class="btn btn-success" onclick="startPlacing()">
                    <i class="fas fa-map-pin"></i> PLACE
                </button>
                <button class="btn btn-danger" onclick="closeModal()">
                    <i class="fas fa-times"></i> CANCEL
                </button>
            </div>
        </div>
    </div>

    <div class="toast" id="toast"></div>

    <script>
        // Global variables
        let selectedRoomId = null;
        let dragMode = false;
        let showGrid = false;
        let snapToGrid = false;
        let dragging = false;
        let currentRoom = null;
        let startX, startY;
        let rafId = null;
        let nextTempId = -1;

        // Icon colors
        const iconColors = {
            'school': '#c44536',
            'dumbbell': '#2e86ab',
            'book-open': '#f4d03f',
            'building': '#5d6d7e',
            'chalkboard-teacher': '#e74c3c',
            'laptop': '#1e8449',
            'users': '#f39c12',
            'utensils': '#e67e22',
            'flask': '#8e44ad',
            'futbol': '#27ae60',
            'tree': '#16a085',
            'car': '#7f8c8d'
        };

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            populateRoomList();
            populateIconPalette();
            setupDragListeners();
            document.getElementById('mapContainer').addEventListener('mousemove', updateCoordDisplay);
            updateRoomCount();
            startLiveTime();
        });

        function updateRoomCount() {
            const count = document.querySelectorAll('.admin-icon-marker').length;
            
            const roomCountEl = document.getElementById('roomCount');
            if (roomCountEl) {
                roomCountEl.textContent = count;
            }
            
            const roomCount2El = document.getElementById('roomCount2');
            if (roomCount2El) {
                roomCount2El.textContent = count;
            }
            
            const statusTextEl = document.getElementById('statusText');
            if (statusTextEl) {
                statusTextEl.innerHTML = `Admin Mode · ${count} icons · Drag: ${dragMode ? 'ON' : 'OFF'}`;
            }
        }

        function populateRoomList() {
            const list = document.getElementById('roomList');
            if (!list) return;
            
            const markers = document.querySelectorAll('.admin-icon-marker');
            
            list.innerHTML = '';
            
            markers.forEach(marker => {
                const id = marker.dataset.id;
                const name = marker.dataset.name;
                const icon = marker.dataset.icon;
                const left = parseFloat(marker.style.left);
                const top = parseFloat(marker.style.top);
                
                const div = document.createElement('div');
                div.className = `room-item ${selectedRoomId == id ? 'selected' : ''}`;
                div.onclick = () => selectRoom(parseInt(id));
                div.innerHTML = `
                    <i class="fas fa-${icon}" style="background: ${iconColors[icon] || '#2b3a67'};"></i>
                    <div class="room-info">
                        <div class="room-name">${name}</div>
                        <div class="room-position">${Math.round(left * 10) / 10}%, ${Math.round(top * 10) / 10}%</div>
                    </div>
                `;
                list.appendChild(div);
            });
        }

        function populateIconPalette() {
            const palette = document.getElementById('iconPalette');
            if (!palette) return;
            
            const icons = [
                ['school', 'Main'],
                ['dumbbell', 'Gym'],
                ['book-open', 'Library'],
                ['building', 'Block'],
                ['chalkboard-teacher', 'Class'],
                ['laptop', 'Computer'],
                ['users', 'Admin'],
                ['utensils', 'Canteen'],
                ['flask', 'Science'],
                ['futbol', 'Sports'],
                ['tree', 'Garden'],
                ['car', 'Parking']
            ];
            
            palette.innerHTML = '';
            icons.forEach(([icon, label]) => {
                const div = document.createElement('div');
                div.className = 'icon-option';
                div.onclick = () => selectIcon(icon, div);
                div.innerHTML = `
                    <i class="fas fa-${icon}" style="color: ${iconColors[icon]}"></i>
                    <span>${label}</span>
                `;
                palette.appendChild(div);
            });
        }

        function selectIcon(icon, element) {
            document.querySelectorAll('.icon-option').forEach(opt => opt.classList.remove('selected'));
            element.classList.add('selected');
            
            if (selectedRoomId) {
                const marker = document.querySelector(`.admin-icon-marker[data-id="${selectedRoomId}"]`);
                if (marker) {
                    marker.dataset.icon = icon;
                    const iconDiv = marker.querySelector('.admin-icon-content i');
                    iconDiv.className = `fas fa-${icon}`;
                    iconDiv.style.color = iconColors[icon] || '#2b3a67';
                    showToast('Icon updated - Click SAVE to save to database');
                }
            }
        }

        function setIconSize(size) {
            if (!selectedRoomId) {
                showToast('Please select a room first');
                return;
            }
            
            const marker = document.querySelector(`.admin-icon-marker[data-id="${selectedRoomId}"]`);
            if (!marker) return;
            
            marker.classList.remove('icon-size-xs', 'icon-size-small', 'icon-size-medium', 'icon-size-large', 'icon-size-xlarge');
            marker.classList.add(`icon-size-${size}`);
            marker.dataset.size = size;
            
            document.querySelectorAll('.size-option').forEach(opt => opt.classList.remove('selected'));
            
            const sizeMap = {
                'xs': 'sizeXs',
                'small': 'sizeSmall',
                'medium': 'sizeMedium',
                'large': 'sizeLarge',
                'xlarge': 'sizeXLarge'
            };
            
            if (sizeMap[size]) {
                const sizeEl = document.getElementById(sizeMap[size]);
                if (sizeEl) {
                    sizeEl.classList.add('selected');
                }
            }
            
            showToast(`Icon size set to ${size === 'xs' ? 'Extra Small' : size} - Click SAVE to save to database`);
        }

        function selectRoom(id) {
            selectedRoomId = id;
            
            document.querySelectorAll('.admin-icon-content').forEach(el => {
                el.classList.remove('selected');
            });
            
            const marker = document.querySelector(`.admin-icon-marker[data-id="${id}"]`);
            if (marker) {
                const iconDiv = marker.querySelector('.admin-icon-content');
                iconDiv.classList.add('selected');
                
                const editName = document.getElementById('editName');
                if (editName) editName.value = marker.dataset.name;
                
                const left = parseFloat(marker.style.left);
                const top = parseFloat(marker.style.top);
                
                const editX = document.getElementById('editX');
                const editY = document.getElementById('editY');
                if (editX) editX.value = Math.round(left * 10) / 10;
                if (editY) editY.value = Math.round(top * 10) / 10;
                
                const size = marker.dataset.size || 'medium';
                
                document.querySelectorAll('.size-option').forEach(opt => opt.classList.remove('selected'));
                
                const sizeMap = {
                    'xs': 'sizeXs',
                    'small': 'sizeSmall',
                    'medium': 'sizeMedium',
                    'large': 'sizeLarge',
                    'xlarge': 'sizeXLarge'
                };
                
                if (sizeMap[size]) {
                    const sizeEl = document.getElementById(sizeMap[size]);
                    if (sizeEl) sizeEl.classList.add('selected');
                }
                
                const icon = marker.dataset.icon;
                document.querySelectorAll('.icon-option').forEach(opt => {
                    if (opt.querySelector('i').className.includes(icon)) {
                        opt.classList.add('selected');
                    } else {
                        opt.classList.remove('selected');
                    }
                });
            }
            
            populateRoomList();
        }

        function setupDragListeners() {
            const markers = document.querySelectorAll('.admin-icon-marker');
            
            markers.forEach(marker => {
                marker.addEventListener('mousedown', startDrag);
            });
            
            document.addEventListener('mousemove', onDrag);
            document.addEventListener('mouseup', stopDrag);
        }

        function startDrag(e) {
            if (!dragMode) return;
            
            const marker = e.target.closest('.admin-icon-marker');
            if (!marker) return;
            
            e.preventDefault();
            dragging = true;
            currentRoom = marker;
            
            marker.classList.add('dragging');
            
            startX = e.clientX;
            startY = e.clientY;
            
            selectRoom(parseInt(marker.dataset.id));
        }

        function onDrag(e) {
            if (!dragging || !currentRoom || !dragMode) return;
            
            e.preventDefault();
            
            if (rafId) {
                cancelAnimationFrame(rafId);
            }
            
            rafId = requestAnimationFrame(() => {
                const container = document.getElementById('mapContainer');
                if (!container) return;
                
                const rect = container.getBoundingClientRect();
                
                const dx = e.clientX - startX;
                const dy = e.clientY - startY;
                
                let newLeft = currentRoom.offsetLeft + dx;
                let newTop = currentRoom.offsetTop + dy;
                
                let leftPercent = (newLeft / rect.width) * 100;
                let topPercent = (newTop / rect.height) * 100;
                
                if (snapToGrid) {
                    leftPercent = Math.round(leftPercent / 2.5) * 2.5;
                    topPercent = Math.round(topPercent / 2.5) * 2.5;
                }
                
                leftPercent = Math.max(0, Math.min(100, leftPercent));
                topPercent = Math.max(0, Math.min(100, topPercent));
                
                currentRoom.style.left = leftPercent + '%';
                currentRoom.style.top = topPercent + '%';
                
                const coordsDiv = currentRoom.querySelector('.icon-coords');
                if (coordsDiv) {
                    coordsDiv.textContent = `(${Math.round(leftPercent * 10) / 10}%, ${Math.round(topPercent * 10) / 10}%)`;
                }
                
                if (selectedRoomId == currentRoom.dataset.id) {
                    const editX = document.getElementById('editX');
                    const editY = document.getElementById('editY');
                    if (editX) editX.value = Math.round(leftPercent * 10) / 10;
                    if (editY) editY.value = Math.round(topPercent * 10) / 10;
                }
                
                startX = e.clientX;
                startY = e.clientY;
                
                rafId = null;
            });
        }

        function stopDrag() {
            if (dragging && currentRoom) {
                currentRoom.classList.remove('dragging');
            }
            dragging = false;
            currentRoom = null;
            populateRoomList();
            
            if (rafId) {
                cancelAnimationFrame(rafId);
                rafId = null;
            }
        }

        function toggleDragMode() {
            dragMode = !dragMode;
            const btn = document.getElementById('dragModeBtn');
            
            if (dragMode) {
                btn.innerHTML = '<i class="fas fa-check"></i> Drag: ON';
                btn.classList.add('active');
                showToast('Drag mode ON');
            } else {
                btn.innerHTML = '<i class="fas fa-arrows-alt"></i> Drag: OFF';
                btn.classList.remove('active');
                showToast('Drag mode OFF');
            }
            updateRoomCount();
        }

        function toggleGrid() {
            showGrid = !showGrid;
            const overlay = document.getElementById('gridOverlay');
            const btn = document.getElementById('gridBtn');
            
            if (overlay && btn) {
                if (showGrid) {
                    overlay.classList.add('show');
                    btn.classList.add('active');
                } else {
                    overlay.classList.remove('show');
                    btn.classList.remove('active');
                }
            }
        }

        function toggleSnap() {
            snapToGrid = !snapToGrid;
            const btn = document.getElementById('snapBtn');
            if (btn) {
                btn.classList.toggle('active');
            }
            showToast(snapToGrid ? 'Snap to grid ON' : 'Snap to grid OFF');
        }

        function updateCoordDisplay(e) {
            const container = document.getElementById('mapContainer');
            if (!container) return;
            
            const rect = container.getBoundingClientRect();
            
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            
            const coordDisplay = document.getElementById('coordDisplay');
            if (coordDisplay) {
                coordDisplay.innerHTML = `<i class="fas fa-map-marker-alt"></i> ${Math.round(x)}%, ${Math.round(y)}%`;
            }
        }

        function updateSelectedRoom() {
            if (!selectedRoomId) {
                showToast('Please select a room first');
                return;
            }
            
            const marker = document.querySelector(`.admin-icon-marker[data-id="${selectedRoomId}"]`);
            if (!marker) return;
            
            const newName = document.getElementById('editName');
            const newX = document.getElementById('editX');
            const newY = document.getElementById('editY');
            
            let updated = false;
            
            if (newName && newName.value) {
                marker.dataset.name = newName.value;
                const label = marker.querySelector('.icon-label');
                if (label) label.textContent = newName.value;
                updated = true;
            }
            
            if (newX && newY && !isNaN(parseFloat(newX.value)) && !isNaN(parseFloat(newY.value))) {
                const xVal = parseFloat(newX.value);
                const yVal = parseFloat(newY.value);
                
                marker.style.left = xVal + '%';
                marker.style.top = yVal + '%';
                
                const coords = marker.querySelector('.icon-coords');
                if (coords) coords.textContent = `(${xVal}%, ${yVal}%)`;
                updated = true;
            }
            
            const selectedIcon = document.querySelector('.icon-option.selected');
            if (selectedIcon) {
                const iconElem = selectedIcon.querySelector('i');
                if (iconElem) {
                    const iconClass = iconElem.className;
                    const iconName = iconClass.replace('fas fa-', '');
                    if (iconName && marker.dataset.icon !== iconName) {
                        marker.dataset.icon = iconName;
                        const iconDiv = marker.querySelector('.admin-icon-content i');
                        iconDiv.className = `fas fa-${iconName}`;
                        iconDiv.style.color = iconColors[iconName] || '#2b3a67';
                        updated = true;
                    }
                }
            }
            
            const selectedSize = document.querySelector('.size-option.selected');
            if (selectedSize) {
                const sizeId = selectedSize.id;
                let size = 'medium';
                if (sizeId === 'sizeXs') size = 'xs';
                else if (sizeId === 'sizeSmall') size = 'small';
                else if (sizeId === 'sizeMedium') size = 'medium';
                else if (sizeId === 'sizeLarge') size = 'large';
                else if (sizeId === 'sizeXLarge') size = 'xlarge';
                
                if (size && marker.dataset.size !== size) {
                    marker.classList.remove('icon-size-xs', 'icon-size-small', 'icon-size-medium', 'icon-size-large', 'icon-size-xlarge');
                    marker.classList.add(`icon-size-${size}`);
                    marker.dataset.size = size;
                    updated = true;
                }
            }
            
            if (updated) {
                populateRoomList();
                showToast('Room updated - Click SAVE to save to database');
            } else {
                showToast('No changes made');
            }
        }

        function deleteSelectedRoom() {
            if (!selectedRoomId) {
                showToast('Please select a room first');
                return;
            }
            
            if (confirm('Are you sure you want to delete this facility?')) {
                const marker = document.querySelector(`.admin-icon-marker[data-id="${selectedRoomId}"]`);
                if (marker) {
                    marker.remove();
                    
                    selectedRoomId = null;
                    populateRoomList();
                    updateRoomCount();
                    
                    const editName = document.getElementById('editName');
                    const editX = document.getElementById('editX');
                    const editY = document.getElementById('editY');
                    
                    if (editName) editName.value = '';
                    if (editX) editX.value = '';
                    if (editY) editY.value = '';
                    
                    document.querySelectorAll('.icon-option').forEach(opt => opt.classList.remove('selected'));
                    document.querySelectorAll('.size-option').forEach(opt => opt.classList.remove('selected'));
                    
                    showToast('Room deleted - Click SAVE to save changes');
                }
            }
        }

        function openAddModal() {
            const modal = document.getElementById('addModal');
            if (modal) {
                modal.classList.add('active');
            }
        }

        function closeModal() {
            const modal = document.getElementById('addModal');
            if (modal) {
                modal.classList.remove('active');
            }
        }

        function startPlacing() {
            const nameInput = document.getElementById('newName');
            const iconSelect = document.getElementById('newIcon');
            const sizeSelect = document.getElementById('newSize');
            
            if (!nameInput || !iconSelect || !sizeSelect) return;
            
            const name = nameInput.value;
            const icon = iconSelect.value;
            const size = sizeSelect.value;
            
            if (!name) {
                showToast('Please enter room name');
                return;
            }
            
            closeModal();
            showToast('Click on map to place the facility');
            
            const container = document.getElementById('mapContainer');
            if (!container) return;
            
            const placeHandler = (e) => {
                const rect = container.getBoundingClientRect();
                
                let x = ((e.clientX - rect.left) / rect.width) * 100;
                let y = ((e.clientY - rect.top) / rect.height) * 100;
                
                if (snapToGrid) {
                    x = Math.round(x / 2.5) * 2.5;
                    y = Math.round(y / 2.5) * 2.5;
                }
                
                x = Math.max(0, Math.min(100, x));
                y = Math.max(0, Math.min(100, y));
                
                const newId = nextTempId;
                nextTempId--;
                
                const marker = document.createElement('div');
                marker.className = `admin-icon-marker icon-size-${size}`;
                marker.dataset.id = newId;
                marker.dataset.name = name;
                marker.dataset.icon = icon;
                marker.dataset.size = size;
                marker.style.left = x + '%';
                marker.style.top = y + '%';
                
                marker.innerHTML = `
                    <div class="admin-icon-content" onclick="selectRoom(${newId})">
                        <i class="fas fa-${icon}" style="color: ${iconColors[icon] || '#2b3a67'};"></i>
                    </div>
                    <div class="icon-label">${name}</div>
                    <div class="icon-coords">(${Math.round(x * 10) / 10}%, ${Math.round(y * 10) / 10}%)</div>
                `;
                
                const iconOverlay = document.getElementById('iconOverlay');
                if (iconOverlay) {
                    iconOverlay.appendChild(marker);
                }
                
                marker.addEventListener('mousedown', startDrag);
                
                container.removeEventListener('click', placeHandler);
                showToast('Facility added! Click Save to database');
                populateRoomList();
                updateRoomCount();
                selectRoom(newId);
            };
            
            container.addEventListener('click', placeHandler, { once: true });
        }

       // Save all changes to database
function saveAllChanges() {
    const rooms = [];
    
    document.querySelectorAll('.admin-icon-marker').forEach(marker => {
        const id = parseInt(marker.dataset.id);
        const name = marker.dataset.name;
        const icon = marker.dataset.icon;
        const size = marker.dataset.size || 'medium';
        
        const left = marker.style.left;
        const top = marker.style.top;
        const x = parseFloat(left);
        const y = parseFloat(top);
        
        rooms.push({
            id: id,
            name: name,
            icon: icon,
            size: size,
            x: x,
            y: y
        });
    });
    
    console.log('Saving rooms:', rooms);
    
    showToast('Saving changes...');
    
    fetch('save_rooms.php', {
        method: 'POST',
        headers: { 
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(rooms)
    })
    .then(response => response.json())
    .then(data => {
        console.log('Response:', data);
        if (data.success) {
            showToast('✅ Saved successfully!');
            // Reload after a short delay to show updated data
            setTimeout(() => location.reload(), 1500);
        } else {
            showToast('❌ Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        showToast('❌ Error: ' + error.message);
    });
}

        function showToast(message) {
            const toast = document.getElementById('toast');
            if (toast) {
                toast.textContent = message;
                toast.classList.add('show');
                
                setTimeout(() => {
                    toast.classList.remove('show');
                }, 3000);
            }
        }

        function startLiveTime() {
            updateTime();
            setInterval(updateTime, 1000);
        }

        function updateTime() {
            const now = new Date();
            const hours = now.getHours();
            const minutes = now.getMinutes();
            const seconds = now.getSeconds();
            const ampm = hours >= 12 ? 'pm' : 'am';
            const displayHours = hours % 12 || 12;
            const displayMinutes = minutes < 10 ? '0' + minutes : minutes;
            const displaySeconds = seconds < 10 ? '0' + seconds : seconds;
            
            const timeElement = document.getElementById('liveTime');
            if (timeElement) {
                timeElement.innerHTML = `${displayHours}:${displayMinutes}:${displaySeconds} ${ampm}`;
            }
        }
    </script>
</body>
</html>