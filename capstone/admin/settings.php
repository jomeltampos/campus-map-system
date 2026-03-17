<?php
// admin/settings.php
require_once '../database/db_config.php';
requireAdmin();

$conn = new mysqli('localhost', 'root', '', 'school_campus_db');

// Load settings
$settings = [];
$result = $conn->query("SELECT * FROM settings");
while($row = $result->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// Handle password change
$password_message = '';
if (isset($_POST['change_password'])) {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];
    
    // Get current admin password
    $user_id = $_SESSION['user_id'];
    $result = $conn->query("SELECT password FROM users WHERE id = $user_id");
    $user = $result->fetch_assoc();
    
    if ($user['password'] !== $current) {
        $password_message = '<div class="alert error">❌ Current password is incorrect!</div>';
    } elseif ($new !== $confirm) {
        $password_message = '<div class="alert error">❌ New passwords do not match!</div>';
    } elseif (strlen($new) < 6) {
        $password_message = '<div class="alert error">❌ Password must be at least 6 characters!</div>';
    } else {
        // Update password
        $conn->query("UPDATE users SET password = '$new' WHERE id = $user_id");
        $password_message = '<div class="alert success">✅ Password changed successfully!</div>';
    }
}

// Save settings
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    foreach($_POST as $key => $value) {
        if ($key != 'save_settings' && $key != 'change_password' && 
            $key != 'current_password' && $key != 'new_password' && $key != 'confirm_password') {
            $value = $conn->real_escape_string($value);
            $conn->query("INSERT INTO settings (setting_key, setting_value) 
                          VALUES ('$key', '$value')
                          ON DUPLICATE KEY UPDATE setting_value = '$value'");
        }
    }
    $success = "✅ Settings saved successfully!";
    
    // Reload settings
    $settings = [];
    $result = $conn->query("SELECT * FROM settings");
    while($row = $result->fetch_assoc()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings</title>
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
            flex-wrap: wrap;
            gap: 15px;
        }

        .header h1 {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header h1 i {
            color: #ffd966;
        }

        .nav-links {
            display: flex;
            gap: 15px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 8px;
            background: rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s;
        }

        .nav-links a:hover {
            background: #ffd966;
            color: #2b3a67;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* Two-column layout */
        .settings-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        @media (max-width: 700px) {
            .settings-grid {
                grid-template-columns: 1fr;
            }
        }

        .settings-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .settings-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .settings-card h2 {
            color: #2b3a67;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 12px;
            border-bottom: 3px solid #ffd966;
        }

        .settings-card h2 i {
            color: #ffd966;
            font-size: 1.5rem;
        }

        /* Password Change Card */
        .password-card {
            border-top: 5px solid #3498db;
        }

        .password-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .password-header i {
            font-size: 2rem;
            color: #3498db;
            background: #e8f4fd;
            padding: 15px;
            border-radius: 50%;
        }

        .password-header h3 {
            color: #2c3e50;
            font-size: 1.3rem;
        }

        .password-header p {
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #666;
            font-weight: bold;
            font-size: 0.9rem;
        }

        .form-group label i {
            width: 20px;
            color: #2b3a67;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #dee2e6;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: #2b3a67;
            outline: none;
            box-shadow: 0 0 0 3px rgba(43,58,103,0.1);
        }

        /* Password strength indicator */
        .password-strength {
            margin-top: 8px;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .strength-bar {
            height: 4px;
            flex: 1;
            background: #ecf0f1;
            border-radius: 2px;
            overflow: hidden;
        }

        .strength-bar-fill {
            height: 100%;
            width: 0%;
            transition: width 0.3s, background 0.3s;
        }

        .strength-text {
            color: #7f8c8d;
            min-width: 60px;
        }

        /* Reset disk link */
        .reset-disk-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            background: #f8f9fa;
            border-radius: 10px;
            margin: 15px 0;
            border-left: 4px solid #3498db;
            cursor: pointer;
            transition: all 0.3s;
        }

        .reset-disk-link:hover {
            background: #e8f4fd;
            transform: translateX(5px);
        }

        .reset-disk-link i {
            color: #3498db;
            font-size: 1.2rem;
        }

        .reset-disk-link span {
            flex: 1;
            color: #2c3e50;
            font-weight: 500;
        }

        .reset-disk-link small {
            color: #7f8c8d;
            font-size: 0.8rem;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s;
            font-size: 0.95rem;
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

        .btn-warning {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
        }

        .btn-warning:hover {
            background: linear-gradient(135deg, #e67e22, #f39c12);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(243,156,18,0.3);
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .button-group .btn {
            flex: 1;
        }

        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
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

        .alert.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert i {
            font-size: 1.2rem;
        }

        .info-box {
            background: #e8f4fd;
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
            border-left: 4px solid #3498db;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-box i {
            color: #3498db;
            font-size: 1.5rem;
        }

        .info-box p {
            color: #2c3e50;
            font-size: 0.9rem;
        }

        hr {
            border: none;
            border-top: 1px solid #dee2e6;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-cogs"></i> System Settings</h1>
        <div class="nav-links">
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="container">
        <?php if(isset($success)): ?>
            <div class="alert success">
                <i class="fas fa-check-circle"></i>
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <?php echo $password_message; ?>

        <!-- Two-column layout -->
        <div class="settings-grid">
            <!-- LEFT COLUMN: System Configuration -->
            <div class="settings-card">
                <h2><i class="fas fa-sliders-h"></i> System Configuration</h2>
                
                <form method="POST">
                    <div class="form-group">
                        <label><i class="fas fa-school"></i> School Name</label>
                        <input type="text" name="school_name" class="form-control" value="<?php echo $settings['school_name'] ?? 'School Campus'; ?>">
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-image"></i> Map Image Path</label>
                        <input type="text" name="map_image" class="form-control" value="<?php echo $settings['map_image'] ?? 'schoolcampus.png'; ?>">
                        <small style="color:#666; margin-top:5px; display:block;">Path relative to root folder</small>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-search-plus"></i> Default Zoom Level</label>
                        <input type="number" name="default_zoom" class="form-control" min="0.5" max="2" step="0.1" value="<?php echo $settings['default_zoom'] ?? '1'; ?>">
                    </div>

                    <!-- Inalis na ang Enable Path Animation at Animation Speed -->

                    <button type="submit" name="save_settings" class="btn btn-success" style="width:100%;">
                        <i class="fas fa-save"></i> Save Settings
                    </button>
                </form>
            </div>

            <!-- RIGHT COLUMN: Change Password -->
            <div class="settings-card password-card">
                <div class="password-header">
                    <i class="fas fa-lock"></i>
                    <div>
                        <h3>Change a password</h3>
                        <p>Update your admin account password</p>
                    </div>
                </div>

                <form method="POST" onsubmit="return validatePassword()">
                    <!-- Admin indicator -->
                    <div class="info-box">
                        <i class="fas fa-user-shield"></i>
                        <p>You are changing password for: <strong>Admin (<?php echo $_SESSION['username']; ?>)</strong></p>
                    </div>

                    <!-- Old password -->
                    <div class="form-group">
                        <label><i class="fas fa-key"></i> Old password</label>
                        <input type="password" name="current_password" id="current_password" class="form-control" placeholder="Enter current password" required>
                    </div>

                    <!-- New password -->
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> New password</label>
                        <input type="password" name="new_password" id="new_password" class="form-control" placeholder="Enter new password" required onkeyup="checkPasswordStrength()">
                        
                        <!-- Password strength indicator -->
                        <div class="password-strength">
                            <span>Strength:</span>
                            <div class="strength-bar">
                                <div class="strength-bar-fill" id="strengthBar" style="width:0%; background:#95a5a6;"></div>
                            </div>
                            <span class="strength-text" id="strengthText">Too weak</span>
                        </div>
                        
                        <small style="color:#666;">Minimum 6 characters</small>
                    </div>

                    <!-- Confirm password -->
                    <div class="form-group">
                        <label><i class="fas fa-check-circle"></i> Confirm password</label>
                        <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Confirm new password" required onkeyup="checkPasswordMatch()">
                        <small id="passwordMatchMsg" style="color:#666;">Type again to confirm</small>
                    </div>

                    <!-- Create a password reset disk -->
                    <div class="reset-disk-link" onclick="showToast('Password reset disk feature coming soon!')">
                        <i class="fas fa-save"></i>
                        <span>Create a password reset disk</span>
                        <small>Recommended</small>
                    </div>

                    <hr>

                    <!-- Cancel and Change buttons -->
                    <div class="button-group">
                        <button type="button" class="btn btn-secondary" onclick="window.location.href='dashboard.php'">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button type="submit" name="change_password" class="btn btn-warning">
                            <i class="fas fa-key"></i> Change
                        </button>
                    </div>
                </form>

                <!-- Additional info -->
                <div style="margin-top: 20px; padding: 10px; background: #f8f9fa; border-radius: 8px; font-size: 0.8rem; color: #666;">
                    <i class="fas fa-info-circle"></i> 
                    Password must be at least 6 characters long. Use a combination of letters and numbers for stronger security.
                </div>
            </div>
        </div>
    </div>

    <!-- Toast notification -->
    <div class="toast" id="toast"></div>

    <style>
        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #2b3a67;
            color: white;
            padding: 15px 25px;
            border-radius: 50px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            transform: translateX(400px);
            transition: transform 0.3s;
            z-index: 1000;
            border-left: 4px solid #ffd966;
        }
        
        .toast.show {
            transform: translateX(0);
        }
    </style>

    <script>
        // Password strength checker
        function checkPasswordStrength() {
            const password = document.getElementById('new_password').value;
            const strengthBar = document.getElementById('strengthBar');
            const strengthText = document.getElementById('strengthText');
            
            let strength = 0;
            let color = '#95a5a6';
            let text = 'Too weak';
            
            if (password.length >= 6) {
                strength += 25;
            }
            if (password.match(/[a-z]+/)) {
                strength += 25;
            }
            if (password.match(/[A-Z]+/)) {
                strength += 25;
            }
            if (password.match(/[0-9]+/)) {
                strength += 25;
            }
            
            if (strength <= 25) {
                color = '#e74c3c';
                text = 'Weak';
            } else if (strength <= 50) {
                color = '#f39c12';
                text = 'Fair';
            } else if (strength <= 75) {
                color = '#3498db';
                text = 'Good';
            } else {
                color = '#27ae60';
                text = 'Strong';
            }
            
            strengthBar.style.width = strength + '%';
            strengthBar.style.background = color;
            strengthText.innerHTML = text;
            strengthText.style.color = color;
        }
        
        // Check if passwords match
        function checkPasswordMatch() {
            const newPass = document.getElementById('new_password').value;
            const confirmPass = document.getElementById('confirm_password').value;
            const msg = document.getElementById('passwordMatchMsg');
            
            if (confirmPass.length > 0) {
                if (newPass === confirmPass) {
                    msg.innerHTML = '✅ Passwords match';
                    msg.style.color = '#27ae60';
                } else {
                    msg.innerHTML = '❌ Passwords do not match';
                    msg.style.color = '#e74c3c';
                }
            } else {
                msg.innerHTML = 'Type again to confirm';
                msg.style.color = '#666';
            }
        }
        
        // Validate before submit
        function validatePassword() {
            const newPass = document.getElementById('new_password').value;
            const confirmPass = document.getElementById('confirm_password').value;
            
            if (newPass.length < 6) {
                showToast('Password must be at least 6 characters!');
                return false;
            }
            
            if (newPass !== confirmPass) {
                showToast('Passwords do not match!');
                return false;
            }
            
            return true;
        }
        
        // Toast notification
        function showToast(message) {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.classList.add('show');
            
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }
    </script>
</body>
</html>