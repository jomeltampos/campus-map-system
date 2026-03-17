<?php
// admin/edit_rooms.php
require_once '../database/db_config.php';
requireAdmin();

$conn = new mysqli('localhost', 'root', '', 'school_campus_db');

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM rooms WHERE id = $id");
    header('Location: edit_rooms.php');
    exit();
}

// Get all rooms
$rooms = $conn->query("SELECT * FROM rooms ORDER BY id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Facilities</title>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f0f2f5;
        }

        .header {
            background: #2b3a67;
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-links {
            display: flex;
            gap: 15px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            background: rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .nav-links a:hover {
            background: #ffd966;
            color: #2b3a67;
        }

        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .action-bar {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-primary {
            background: #2b3a67;
            color: white;
        }

        .btn-success {
            background: #27ae60;
            color: white;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-warning {
            background: #f39c12;
            color: white;
        }

        .room-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
        }

        .room-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }

        .room-header {
            background: linear-gradient(135deg, #2b3a67, #1a2634);
            color: white;
            padding: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .room-header i {
            font-size: 2rem;
            width: 50px;
            height: 50px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .room-header h3 {
            flex: 1;
        }

        .room-body {
            padding: 15px;
        }

        .info-row {
            display: flex;
            margin-bottom: 10px;
            padding: 8px;
            background: #f8f9fa;
            border-radius: 5px;
        }

        .info-label {
            width: 100px;
            color: #666;
            font-weight: bold;
        }

        .info-value {
            flex: 1;
            color: #2b3a67;
        }

        .room-actions {
            display: flex;
            gap: 10px;
            padding: 15px;
            background: #f8f9fa;
            border-top: 1px solid #dee2e6;
        }

        .room-actions a {
            flex: 1;
            padding: 8px;
            text-align: center;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 600px;
            max-width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-content h2 {
            color: #2b3a67;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #666;
            font-weight: bold;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border: 2px solid #dee2e6;
            border-radius: 5px;
            font-size: 1rem;
        }

        .form-control:focus {
            border-color: #2b3a67;
            outline: none;
        }

        .modal-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-door-open"></i> Manage Facilities</h1>
        <div class="nav-links">
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="edit_map.php"><i class="fas fa-map-edit"></i> Edit Map</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="action-bar">
            <h2>All Facilities (<?php echo $rooms->num_rows; ?>)</h2>
            <button class="btn btn-success" onclick="openAddModal()">
                <i class="fas fa-plus"></i> Add New Facility
            </button>
        </div>

        <div class="room-grid">
            <?php while($room = $rooms->fetch_assoc()): ?>
            <div class="room-card">
                <div class="room-header">
                    <i class="fas fa-<?php echo $room['icon_type']; ?>"></i>
                    <h3><?php echo htmlspecialchars($room['name']); ?></h3>
                </div>
                <div class="room-body">
                    <div class="info-row">
                        <div class="info-label">Position:</div>
                        <div class="info-value">(<?php echo $room['position_x']; ?>%, <?php echo $room['position_y']; ?>%)</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Schedule:</div>
                        <div class="info-value"><?php echo htmlspecialchars($room['schedule'] ?: 'N/A'); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Capacity:</div>
                        <div class="info-value"><?php echo $room['capacity'] ?: 'N/A'; ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Teacher:</div>
                        <div class="info-value"><?php echo htmlspecialchars($room['teacher'] ?: 'N/A'); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Contact:</div>
                        <div class="info-value"><?php echo htmlspecialchars($room['contact'] ?: 'N/A'); ?></div>
                    </div>
                </div>
                <div class="room-actions">
                    <a href="#" onclick="openEditModal(<?php echo $room['id']; ?>)" style="background:#f39c12;">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="?delete=<?php echo $room['id']; ?>" onclick="return confirm('Delete this facility?')" style="background:#e74c3c;">
                        <i class="fas fa-trash"></i> Delete
                    </a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Add Modal -->
    <div class="modal" id="addModal">
        <div class="modal-content">
            <h2><i class="fas fa-plus-circle"></i> Add New Facility</h2>
            <form action="save_room.php" method="POST">
                <div class="form-group">
                    <label>Room Name *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Icon Type</label>
                    <select name="icon_type" class="form-control">
                        <option value="school">🏫 Main Building</option>
                        <option value="dumbbell">🏋️ Gymnasium</option>
                        <option value="book-open">📚 Library</option>
                        <option value="building">🏢 Block</option>
                        <option value="chalkboard-teacher">📖 Classroom</option>
                        <option value="laptop">💻 Computer Lab</option>
                        <option value="users">👥 Admin Office</option>
                        <option value="utensils">🍽️ Canteen</option>
                        <option value="flask">🔬 Science Lab</option>
                        <option value="futbol">⚽ Sports Field</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Position X (%)</label>
                    <input type="number" name="position_x" class="form-control" step="0.1" min="0" max="100" value="50">
                </div>

                <div class="form-group">
                    <label>Position Y (%)</label>
                    <input type="number" name="position_y" class="form-control" step="0.1" min="0" max="100" value="50">
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>

                <div class="form-group">
                    <label>Schedule</label>
                    <input type="text" name="schedule" class="form-control" placeholder="e.g., 8:00 AM - 5:00 PM">
                </div>

                <div class="form-group">
                    <label>Capacity</label>
                    <input type="number" name="capacity" class="form-control">
                </div>

                <div class="form-group">
                    <label>Teacher/In-charge</label>
                    <input type="text" name="teacher" class="form-control">
                </div>

                <div class="form-group">
                    <label>Contact</label>
                    <input type="text" name="contact" class="form-control">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control">
                </div>

                <div class="modal-buttons">
                    <button type="submit" class="btn btn-success">Save Facility</button>
                    <button type="button" class="btn btn-danger" onclick="closeModal('addModal')">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addModal').classList.add('active');
        }

        function openEditModal(id) {
            // Load room data via AJAX and show edit modal
            window.location.href = 'edit_room.php?id=' + id;
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }
    </script>
</body>
</html>