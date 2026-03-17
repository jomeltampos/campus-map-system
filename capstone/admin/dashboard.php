<?php
// admin/dashboard.php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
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
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header h1 {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .header h1 i {
            color: #ffd966;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .user-info span {
            display: flex;
            align-items: center;
            gap: 5px;
            background: rgba(255,255,255,0.1);
            padding: 8px 15px;
            border-radius: 50px;
        }
        
        .logout-btn {
            background: #e74c3c;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s;
        }
        
        .logout-btn:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231,76,60,0.3);
        }
        
        .container {
            max-width: 1400px;
            margin: 20px auto;
            padding: 0 20px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .stat-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #2b3a67, #1a2634);
            color: white;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
        }
        
        .stat-info h3 {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .stat-info .number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #2b3a67;
            line-height: 1;
        }
        
        .stat-info .small-note {
            font-size: 0.8rem;
            color: #27ae60;
            margin-top: 5px;
        }
        
        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .action-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            text-decoration: none;
            color: inherit;
            transition: all 0.3s;
            border: 1px solid rgba(43,58,103,0.1);
        }
        
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(43,58,103,0.15);
            border-color: #ffd966;
        }
        
        .action-card i {
            font-size: 2.5rem;
            color: #2b3a67;
            margin-bottom: 15px;
        }
        
        .action-card h3 {
            margin-bottom: 10px;
            color: #2b3a67;
        }
        
        .action-card p {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.5;
        }
        
        .section-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 30px 0 20px;
        }
        
        .section-title h2 {
            color: #2b3a67;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .date-badge {
            background: white;
            padding: 8px 15px;
            border-radius: 50px;
            color: #2b3a67;
            font-size: 0.9rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .footer {
            margin-top: 40px;
            text-align: center;
            color: #666;
            font-size: 0.85rem;
            padding: 20px;
            border-top: 1px solid #dee2e6;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-crown"></i> Admin Dashboard</h1>
        <div class="user-info">
            <span><i class="fas fa-user-circle"></i> <?php echo $_SESSION['username']; ?></span>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
    
    <div class="container">
        <?php
        // Database connection
        $conn = new mysqli('localhost', 'root', '', 'school_campus_db');
        
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        
        // Get statistics
        $rooms_count = $conn->query("SELECT COUNT(*) as count FROM rooms")->fetch_assoc()['count'];
        
        // COUNT PHOTOS - hindi na hardcoded!
        $photos_count = $conn->query("SELECT COUNT(*) as count FROM rooms WHERE photo IS NOT NULL AND photo != ''")->fetch_assoc()['count'];
        
        $users_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'admin'")->fetch_assoc()['count'];
        
        // Get total uploads size (optional)
        $uploads_dir = '../uploads/';
        $total_size = 0;
        if (is_dir($uploads_dir)) {
            $files = glob($uploads_dir . '*');
            foreach($files as $file) {
                if(is_file($file)) {
                    $total_size += filesize($file);
                }
            }
        }
        
        // Format size
        if ($total_size > 1048576) {
            $size_display = round($total_size / 1048576, 1) . ' MB';
        } elseif ($total_size > 1024) {
            $size_display = round($total_size / 1024, 1) . ' KB';
        } else {
            $size_display = $total_size . ' bytes';
        }
        ?>
        
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-building"></i></div>
                <div class="stat-info">
                    <h3>Total Facilities</h3>
                    <div class="number"><?php echo $rooms_count; ?></div>
                    <div class="small-note">Active locations</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-images"></i></div>
                <div class="stat-info">
                    <h3>Photos Uploaded</h3>
                    <div class="number"><?php echo $photos_count; ?></div>
                    <div class="small-note"><?php echo $size_display; ?> total</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-info">
                    <h3>Admin Users</h3>
                    <div class="number"><?php echo $users_count; ?></div>
                    <div class="small-note">Active accounts</div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="section-title">
            <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
            <div class="date-badge">
                <i class="far fa-calendar-alt"></i> 
                <?php echo date('F j, Y'); ?>
            </div>
        </div>
        
        <div class="action-grid">
            <a href="edit_map.php" class="action-card">
                <i class="fas fa-map-edit"></i>
                <h3>Edit Map</h3>
                <p>Drag and drop facilities, update positions and icon sizes (XS to XL)</p>
            </a>
            
            <a href="edit_rooms.php" class="action-card">
                <i class="fas fa-door-open"></i>
                <h3>Manage Facilities</h3>
                <p>Add, edit, or delete facility information and details</p>
            </a>
            
            <a href="uploads.php" class="action-card">
                <i class="fas fa-images"></i>
                <h3>Upload Photos</h3>
                <p>Upload facility photos and images (<?php echo $photos_count; ?> uploaded)</p>
            </a>
            
            <a href="../index.php" target="_blank" class="action-card">
                <i class="fas fa-eye"></i>
                <h3>View Public Map</h3>
                <p>See how visitors see your campus map with POP animations</p>
            </a>
            
            <a href="settings.php" class="action-card">
                <i class="fas fa-cogs"></i>
                <h3>Settings</h3>
                <p>Configure system settings and change password</p>
            </a>
        </div>
        
        <!-- Recent Activity (Optional) -->
        <?php
        // Get recent rooms
        $recent = $conn->query("SELECT name, photo, updated_at FROM rooms ORDER BY updated_at DESC LIMIT 5");
        if ($recent && $recent->num_rows > 0) {
        ?>
        <div style="margin-top: 40px;">
            <h3 style="color: #2b3a67; margin-bottom: 15px;">
                <i class="fas fa-history"></i> Recent Updates
            </h3>
            <div style="background: white; border-radius: 15px; padding: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.05);">
                <?php while($row = $recent->fetch_assoc()): ?>
                <div style="display: flex; align-items: center; gap: 15px; padding: 10px; border-bottom: 1px solid #f0f0f0;">
                    <i class="fas fa-<?php echo $row['photo'] ? 'camera' : 'building'; ?>" 
                       style="color: <?php echo $row['photo'] ? '#27ae60' : '#95a5a6'; ?>;"></i>
                    <span style="flex:1;"><?php echo $row['name']; ?></span>
                    <span style="color:#666; font-size:0.85rem;">
                        <?php echo $row['photo'] ? '📸 Has photo' : 'No photo'; ?>
                    </span>
                    <span style="color:#999; font-size:0.8rem;">
                        <?php echo date('M d, h:i A', strtotime($row['updated_at'])); ?>
                    </span>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
        <?php } ?>
        
        <div class="footer">
            <i class="far fa-copyright"></i> School Campus Map System · v1.0
        </div>
        
    </div>
</body>
</html>