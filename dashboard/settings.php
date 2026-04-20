<?php
require_once '../config/database.php';
redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

// Fetch current settings
$stmt = $pdo->prepare("SELECT * FROM user_settings WHERE user_id = ?");
$stmt->execute([$user_id]);
$settings = $stmt->fetch();

if (!$settings) {
    // Create default settings
    $stmt = $pdo->prepare("INSERT INTO user_settings (user_id, email_notifications, push_notifications, traffic_alerts, dark_mode) VALUES (?, 1, 1, 1, 0)");
    $stmt->execute([$user_id]);
    $stmt = $pdo->prepare("SELECT * FROM user_settings WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $settings = $stmt->fetch();
}

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_notifications = isset($_POST['email_notifications']) ? 1 : 0;
    $push_notifications = isset($_POST['push_notifications']) ? 1 : 0;
    $traffic_alerts = isset($_POST['traffic_alerts']) ? 1 : 0;
    $dark_mode = isset($_POST['dark_mode']) ? 1 : 0;
    $commute_reminder_time = $_POST['commute_reminder_time'] ?? '08:00';
    $preferred_route = $_POST['preferred_route'] ?? 'fastest';
    
    try {
        $stmt = $pdo->prepare("UPDATE user_settings SET email_notifications = ?, push_notifications = ?, traffic_alerts = ?, dark_mode = ?, commute_reminder_time = ?, preferred_route = ? WHERE user_id = ?");
        $stmt->execute([$email_notifications, $push_notifications, $traffic_alerts, $dark_mode, $commute_reminder_time, $preferred_route, $user_id]);
        $success_message = "Settings saved successfully!";
        
        // Refresh settings
        $stmt = $pdo->prepare("SELECT * FROM user_settings WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $settings = $stmt->fetch();
    } catch(PDOException $e) {
        $error_message = "Error saving settings: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Traffic Smart Transport</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body class="<?php echo $settings['dark_mode'] ? 'dark-mode' : ''; ?>">
    <div class="dashboard-container">
        <?php include '../components/sidebar.php'; ?>
        
        <main class="dashboard-main">
            <?php include '../components/navbar.php'; ?>
            
            <div class="dashboard-content">
                <div class="page-header">
                    <h1>Settings</h1>
                    <p>Customize your app experience and notification preferences</p>
                </div>
                
                <?php if($success_message): ?>
                    <div class="alert alert-success"><?php echo $success_message; ?></div>
                <?php endif; ?>
                
                <?php if($error_message): ?>
                    <div class="alert alert-error"><?php echo $error_message; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="settings-grid">
                        <div class="card">
                            <div class="card-header">
                                <h2>Notification Preferences</h2>
                            </div>
                            <div class="card-body">
                                <div class="setting-item">
                                    <div class="setting-info">
                                        <h3>Email Notifications</h3>
                                        <p>Receive traffic updates and report status via email</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" name="email_notifications" <?php echo $settings['email_notifications'] ? 'checked' : ''; ?>>
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                                
                                <div class="setting-item">
                                    <div class="setting-info">
                                        <h3>Push Notifications</h3>
                                        <p>Get real-time alerts on your device</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" name="push_notifications" <?php echo $settings['push_notifications'] ? 'checked' : ''; ?>>
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                                
                                <div class="setting-item">
                                    <div class="setting-info">
                                        <h3>Traffic Alerts</h3>
                                        <p>Receive notifications about traffic jams and accidents in your area</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" name="traffic_alerts" <?php echo $settings['traffic_alerts'] ? 'checked' : ''; ?>>
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card">
                            <div class="card-header">
                                <h2>Appearance</h2>
                            </div>
                            <div class="card-body">
                                <div class="setting-item">
                                    <div class="setting-info">
                                        <h3>Dark Mode</h3>
                                        <p>Switch between light and dark theme</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" name="dark_mode" <?php echo $settings['dark_mode'] ? 'checked' : ''; ?> onchange="this.form.submit()">
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card">
                            <div class="card-header">
                                <h2>Commute Settings</h2>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="commute_reminder_time">Daily Commute Reminder Time</label>
                                    <input type="time" id="commute_reminder_time" name="commute_reminder_time" value="<?php echo $settings['commute_reminder_time']; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="preferred_route">Preferred Route Type</label>
                                    <select id="preferred_route" name="preferred_route">
                                        <option value="fastest" <?php echo ($settings['preferred_route'] ?? 'fastest') == 'fastest' ? 'selected' : ''; ?>>Fastest Route</option>
                                        <option value="shortest" <?php echo ($settings['preferred_route'] ?? '') == 'shortest' ? 'selected' : ''; ?>>Shortest Distance</option>
                                        <option value="eco" <?php echo ($settings['preferred_route'] ?? '') == 'eco' ? 'selected' : ''; ?>>Eco-Friendly (Lowest CO2)</option>
                                        <option value="scenic" <?php echo ($settings['preferred_route'] ?? '') == 'scenic' ? 'selected' : ''; ?>>Scenic Route</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card">
                            <div class="card-header">
                                <h2>Privacy & Data</h2>
                            </div>
                            <div class="card-body">
                                <div class="setting-item">
                                    <div class="setting-info">
                                        <h3>Share Anonymous Data</h3>
                                        <p>Help improve traffic predictions by sharing anonymous location data</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" name="share_data" <?php echo ($settings['share_data'] ?? 0) ? 'checked' : ''; ?>>
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                                
                                <div class="setting-actions">
                                    <button type="button" class="btn-danger" onclick="deleteAccount()">Delete Account</button>
                                    <button type="button" class="btn-secondary" onclick="exportData()">Export My Data</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions settings-actions-bottom">
                        <button type="submit" class="btn-primary">Save All Settings</button>
                        <button type="reset" class="btn-secondary">Reset to Default</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
    
    <script>
        function deleteAccount() {
            if (confirm('WARNING: This action cannot be undone. Are you sure you want to delete your account?')) {
                if (confirm('Please confirm again: All your data will be permanently removed.')) {
                    window.location.href = '../api/delete-account.php';
                }
            }
        }
        
        function exportData() {
            window.location.href = '../api/export-data.php';
        }
    </script>
</body>
</html>