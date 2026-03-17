<?php
// admin/edit_room.php - Edit specific room
require_once '../database/db_config.php';
requireAdmin();

$conn = new mysqli('localhost', 'root', '', 'school_campus_db');

// Get room ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$id) {
    header('Location: edit_rooms.php');
    exit();
}

// Get room data
$room = $conn->query("SELECT * FROM rooms WHERE id = $id")->fetch_assoc();

if (!$room) {
    header('Location: edit_rooms.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $icon_type = $conn->real_escape_string($_POST['icon_type']);
    $position_x = floatval($_POST['position_x']);
    $position_y = floatval($_POST['position_y']);
    $description = $conn->real_escape_string($_POST['description']);
    $schedule = $conn->real_escape_string($_POST['schedule']);
    $capacity = intval($_POST['capacity']) ?: 'NULL';
    $teacher = $conn->real_escape_string($_POST['teacher']);
    $contact = $conn->real_escape_string($_POST['contact']);
    $email = $conn->real_escape_string($_POST['email']);
    
    $update = "UPDATE rooms SET 
               name = '$name',
               icon_type = '$icon_type',
               position_x = $position_x,
               position_y = $position_y,
               description = '$description',
               schedule = '$schedule',
               capacity = $capacity,
               teacher = '$teacher',
               contact = '$contact',
               email = '$email'
               WHERE id = $id";
    
    if ($conn->query($update)) {
        header('Location: edit_rooms.php?updated=1');
        exit();
    } else {
        $error = "Error updating room: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Facility</title>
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
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .card h2 {
            color: #2b3a67;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #666;
            font-weight: bold;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            font-size: 1rem;
        }

        .form-control:focus {
            border-color: #2b3a67;
            outline: none;
        }

        .row {
            display: flex;
            gap: 20px;
        }

        .row .form-group {
            flex: 1;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-right: 10px;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #2b3a67;
            color: white;
        }

        .btn-primary:hover {
            background: #3a4a7a;
        }

        .btn-success {
            background: #27ae60;
            color: white;
        }

        .btn-success:hover {
            background: #2ecc71;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .icon-preview {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .preview-icon {
            width: 60px;
            height: 60px;
            background: #2b3a67;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-edit"></i> Edit Facility #<?php echo $id; ?></h1>
        <div class="nav-links">
            <a href="edit_rooms.php"><i class="fas fa-arrow-left"></i> Back to Facilities</a>
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h2><i class="fas fa-door-open"></i> Edit Facility Details</h2>

            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="icon-preview">
                <div class="preview-icon">
                    <i class="fas fa-<?php echo $room['icon_type']; ?>"></i>
                </div>
                <div>
                    <strong>Current Icon:</strong> <?php echo $room['icon_type']; ?>
                </div>
            </div>

            <form method="POST">
                <div class="row">
                    <div class="form-group">
                        <label>Room Name *</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($room['name']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Icon Type</label>
                        <select name="icon_type" class="form-control">
                            <option value="school" <?php echo $room['icon_type'] == 'school' ? 'selected' : ''; ?>>🏫 Main Building</option>
                            <option value="dumbbell" <?php echo $room['icon_type'] == 'dumbbell' ? 'selected' : ''; ?>>🏋️ Gymnasium</option>
                            <option value="book-open" <?php echo $room['icon_type'] == 'book-open' ? 'selected' : ''; ?>>📚 Library</option>
                            <option value="building" <?php echo $room['icon_type'] == 'building' ? 'selected' : ''; ?>>🏢 Block</option>
                            <option value="chalkboard-teacher" <?php echo $room['icon_type'] == 'chalkboard-teacher' ? 'selected' : ''; ?>>📖 Classroom</option>
                            <option value="laptop" <?php echo $room['icon_type'] == 'laptop' ? 'selected' : ''; ?>>💻 Computer Lab</option>
                            <option value="users" <?php echo $room['icon_type'] == 'users' ? 'selected' : ''; ?>>👥 Admin Office</option>
                            <option value="utensils" <?php echo $room['icon_type'] == 'utensils' ? 'selected' : ''; ?>>🍽️ Canteen</option>
                            <option value="flask" <?php echo $room['icon_type'] == 'flask' ? 'selected' : ''; ?>>🔬 Science Lab</option>
                            <option value="futbol" <?php echo $room['icon_type'] == 'futbol' ? 'selected' : ''; ?>>⚽ Sports Field</option>
                            <option value="tree" <?php echo $room['icon_type'] == 'tree' ? 'selected' : ''; ?>>🌳 Garden</option>
                            <option value="car" <?php echo $room['icon_type'] == 'car' ? 'selected' : ''; ?>>🅿️ Parking</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label>Position X (%)</label>
                        <input type="number" name="position_x" class="form-control" step="0.1" min="0" max="100" value="<?php echo $room['position_x']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Position Y (%)</label>
                        <input type="number" name="position_y" class="form-control" step="0.1" min="0" max="100" value="<?php echo $room['position_y']; ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($room['description']); ?></textarea>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label>Schedule</label>
                        <input type="text" name="schedule" class="form-control" value="<?php echo htmlspecialchars($room['schedule']); ?>" placeholder="e.g., 8:00 AM - 5:00 PM">
                    </div>

                    <div class="form-group">
                        <label>Capacity</label>
                        <input type="number" name="capacity" class="form-control" value="<?php echo $room['capacity']; ?>">
                    </div>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label>Teacher/In-charge</label>
                        <input type="text" name="teacher" class="form-control" value="<?php echo htmlspecialchars($room['teacher']); ?>">
                    </div>

                    <div class="form-group">
                        <label>Contact</label>
                        <input type="text" name="contact" class="form-control" value="<?php echo htmlspecialchars($room['contact']); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($room['email']); ?>">
                </div>

                <div style="margin-top: 30px;">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Update Facility
                    </button>
                    <a href="edit_rooms.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <a href="?delete=<?php echo $id; ?>" class="btn btn-danger" onclick="return confirm('Delete this facility?')" style="float:right;">
                        <i class="fas fa-trash"></i> Delete Facility
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>