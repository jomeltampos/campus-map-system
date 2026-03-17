<?php
// admin/uploads.php
require_once '../database/db_config.php';
requireAdmin();

// Create uploads directory if not exists
if (!file_exists('../uploads')) {
    mkdir('../uploads', 0777, true);
}

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photo'])) {
    $room_id = $_POST['room_id'];
    $file = $_FILES['photo'];
    
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'room_' . $room_id . '_' . time() . '.' . $ext;
    $destination = '../uploads/' . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        // Update database
        $conn = new mysqli('localhost', 'root', '', 'school_campus_db');
        $conn->query("UPDATE rooms SET photo = '$filename' WHERE id = $room_id");
        $success = "Photo uploaded successfully!";
    } else {
        $error = "Failed to upload photo";
    }
}

// Get all rooms
$conn = new mysqli('localhost', 'root', '', 'school_campus_db');
$rooms = $conn->query("SELECT * FROM rooms ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Photos</title>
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

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .upload-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .upload-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .card-header {
            background: #2b3a67;
            color: white;
            padding: 15px;
            font-weight: bold;
        }

        .card-body {
            padding: 15px;
            text-align: center;
        }

        .current-photo {
            width: 100%;
            height: 150px;
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 5px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .current-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .current-photo i {
            font-size: 3rem;
            color: #aaa;
        }

        .upload-form input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
        }

        .btn {
            width: 100%;
            padding: 10px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn:hover {
            background: #2ecc71;
        }

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-images"></i> Upload Facility Photos</h1>
        <div class="nav-links">
            <a href="dashboard.php" style="color:white; text-decoration:none;">← Back to Dashboard</a>
        </div>
    </div>

    <div class="container">
        <?php if(isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if(isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="upload-grid">
            <?php while($room = $rooms->fetch_assoc()): ?>
            <div class="upload-card">
                <div class="card-header">
                    <i class="fas fa-<?php echo $room['icon_type']; ?>"></i>
                    <?php echo htmlspecialchars($room['name']); ?>
                </div>
                <div class="card-body">
                    <div class="current-photo">
                        <?php if($room['photo']): ?>
                            <img src="../uploads/<?php echo $room['photo']; ?>" alt="<?php echo $room['name']; ?>">
                        <?php else: ?>
                            <i class="fas fa-camera"></i>
                        <?php endif; ?>
                    </div>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="room_id" value="<?php echo $room['id']; ?>">
                        <input type="file" name="photo" accept="image/*" required>
                        <button type="submit" class="btn">
                            <i class="fas fa-upload"></i> Upload Photo
                        </button>
                    </form>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>