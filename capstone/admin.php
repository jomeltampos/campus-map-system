<?php
// admin.php - Admin edit view with Line tools
require_once 'database/db_config.php';
requireAdmin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Campus Map - Admin Edit Mode</title>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        /* Line tools panel */
        .line-tools {
            margin-top: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #3498db;
        }
        
        .line-tools h4 {
            color: #2b3a67;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .path-list {
            max-height: 150px;
            overflow-y: auto;
            margin: 10px 0;
            padding: 5px;
            background: white;
            border-radius: 5px;
        }
        
        .path-item {
            padding: 8px;
            margin: 5px 0;
            background: #f0f0f0;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }
        
        .path-item:hover {
            background: #ffd966;
        }
        
        .path-item .color-dot {
            width: 15px;
            height: 15px;
            border-radius: 50%;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-map-marked-alt"></i> SCHOOL CAMPUS MAP</h1>
            <div style="display: flex; gap: 10px;">
                <div class="admin-badge"><i class="fas fa-crown"></i> ADMIN MODE</div>
                <a href="admin/dashboard.php" class="admin-badge" style="background:#2b3a67; text-decoration:none;">
                    <i class="fas fa-tachometer-alt"></i> DASHBOARD
                </a>
                <a href="admin/logout.php" class="admin-badge" style="background:#e74c3c; text-decoration:none;">
                    <i class="fas fa-sign-out-alt"></i> LOGOUT
                </a>
            </div>
        </div>
        
        <div class="main-layout">
            <div class="map-section">
                <div style="display: flex; gap: 10px; margin-bottom: 15px; flex-wrap: wrap;">
                    <button class="control-btn" onclick="zoomIn()"><i class="fas fa-search-plus"></i></button>
                    <button class="control-btn" onclick="zoomOut()"><i class="fas fa-search-minus"></i></button>
                    <button class="control-btn" onclick="resetZoom()"><i class="fas fa-undo"></i></button>
                    
                    <!-- Line Tools -->
                    <button class="control-btn" onclick="LineEditor.startDrawing()" title="Draw Path">
                        <i class="fas fa-pen"></i>
                    </button>
                    <button class="control-btn" onclick="LineEditor.clearAllPaths()" title="Clear Paths">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                    <button class="control-btn" onclick="RouteAnimation.start()" title="Start Animation">
                        <i class="fas fa-play"></i>
                    </button>
                    <button class="control-btn" onclick="RouteAnimation.stop()" title="Stop Animation">
                        <i class="fas fa-stop"></i>
                    </button>
                </div>
                
                <div class="map-container" id="mapContainer">
                    <img src="schoolcampus.png" id="campusImage" alt="School Campus">
                    <div class="icon-overlay" id="iconOverlay"></div>
                </div>
                
                <div class="status-bar">
                    <div class="status-indicator"></div>
                    <span id="statusText">Admin Mode · <span id="roomCount">0</span> icons · <span id="pathCount">0</span> paths</span>
                </div>
            </div>
            
            <div class="admin-section">
                <div class="section-title"><i class="fas fa-sliders-h"></i> ADMIN CONTROLS</div>
                
                <!-- Icon Palette -->
                <div class="icon-grid-container">
                    <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                        <span><i class="fas fa-palette"></i> ICON PALETTE</span>
                    </div>
                    <div class="icon-grid" id="iconGrid"></div>
                </div>
                
                <!-- Path List -->
                <div class="line-tools">
                    <h4><i class="fas fa-route"></i> PATHS / ROUTES</h4>
                    <div class="path-list" id="pathList"></div>
                    <div style="display: flex; gap: 5px;">
                        <button class="action-btn primary" style="flex:1; font-size:0.8rem;" onclick="LineEditor.startDrawing()">
                            <i class="fas fa-pen"></i> DRAW
                        </button>
                        <button class="action-btn success" style="flex:1; font-size:0.8rem;" onclick="LineEditor.saveToDatabase()">
                            <i class="fas fa-save"></i> SAVE
                        </button>
                    </div>
                </div>
                
                <!-- Room Icons List -->
                <div class="room-list">
                    <div class="room-stats">
                        <span><i class="fas fa-icons"></i> ROOM ICONS</span>
                        <span id="roomCountGrid">0</span>
                    </div>
                    <div class="room-grid" id="roomGrid"></div>
                </div>
                
                <!-- Action Buttons -->
                <div class="action-buttons">
                    <button class="action-btn primary" onclick="addNewIcon()"><i class="fas fa-plus"></i> ADD</button>
                    <button class="action-btn success" onclick="saveToDatabase()"><i class="fas fa-save"></i> SAVE</button>
                </div>
                
                <div class="action-buttons" style="grid-template-columns:1fr; margin-top:10px;">
                    <button class="action-btn warning" onclick="toggleEditMode()" id="editModeMainBtn">
                        <i class="fas fa-arrows-alt"></i> DRAG MODE: OFF
                    </button>
                </div>
                
                <!-- Selection Info -->
                <div style="margin-top:15px; padding:12px; background:#f0f0f0; border-radius:10px;">
                    <div>SELECTED: <span id="selectedInfo">None</span></div>
                    <div>POSITION: <span id="positionInfo">-</span></div>
                </div>
            </div>
        </div>
        
        <div class="footer">
            <div><i class="far fa-copyright"></i> Admin Edit Mode</div>
            <div><span><i class="fas fa-clock"></i> <span id="liveTime"></span></span></div>
        </div>
    </div>
    
    <!-- Add Icon Modal -->
    <div class="modal" id="addModal">
        <div class="modal-content">
            <h3><i class="fas fa-plus-circle"></i> Add New Icon</h3>
            <select id="newIconType">
                <option value="school">🏫 Main Building</option>
                <option value="dumbbell">🏋️ Gymnasium</option>
                <option value="book-open">📚 Library</option>
                <option value="building">🏢 Block</option>
                <option value="chalkboard-teacher">📖 Classroom</option>
                <option value="laptop">💻 Computer Lab</option>
                <option value="users">👥 Admin Office</option>
                <option value="utensils">🍽️ Canteen</option>
                <option value="flask">🔬 Science Lab</option>
                <option value="couch">🛋️ Student Lounge</option>
                <option value="futbol">⚽ Sports Field</option>
                <option value="tree">🌳 Playground</option>
                <option value="car">🅿️ Parking</option>
                <option value="map-signs">🚪 Main Gate</option>
            </select>
            <input type="text" id="newRoomName" placeholder="Room name">
            <p style="color:#e67e22;">Click on map to place icon</p>
            <div class="modal-buttons">
                <button class="action-btn success" onclick="startPlacingIcon()">PLACE</button>
                <button class="action-btn danger" onclick="closeModal()">CANCEL</button>
            </div>
        </div>
    </div>
    
    <div class="toast" id="toast"></div>
    
    <script>
        const adminMode = true;
    </script>
    
    <script src="assets/script.js"></script>
    <script src="assets/map-editor.js"></script>
    <script src="assets/icon-info.js"></script>
</body>
</html>