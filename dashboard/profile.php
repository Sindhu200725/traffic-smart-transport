<?php
require_once '../config/database.php';
redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $full_name = $_POST['full_name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $vehicle_type = $_POST['vehicle_type'];
        
        try {
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, vehicle_type = ? WHERE id = ?");
            $stmt->execute([$full_name, $email, $phone, $vehicle_type, $user_id]);
            $_SESSION['user_name'] = $full_name;
            $success_message = "Profile updated successfully!";
            
            // Refresh user data
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
        } catch(PDOException $e) {
            $error_message = "Error updating profile: " . $e->getMessage();
        }
    }
    
    // Handle password change
    if (isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        if (password_verify($current_password, $user['password'])) {
            if ($new_password === $confirm_password) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$hashed_password, $user_id]);
                $success_message = "Password changed successfully!";
            } else {
                $error_message = "New passwords do not match!";
            }
        } else {
            $error_message = "Current password is incorrect!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Traffic Smart Transport</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include '../components/sidebar.php'; ?>
        
        <main class="dashboard-main">
            <?php include '../components/navbar.php'; ?>
            
            <div class="dashboard-content">
                <div class="page-header">
                    <h1>My Profile</h1>
                    <p>Manage your account information and preferences</p>
                </div>
                
                <?php if($success_message): ?>
                    <div class="alert alert-success"><?php echo $success_message; ?></div>
                <?php endif; ?>
                
                <?php if($error_message): ?>
                    <div class="alert alert-error"><?php echo $error_message; ?></div>
                <?php endif; ?>
                
                <div class="profile-grid">
                    <div class="card">
                        <div class="card-header">
                            <h2>Profile Information</h2>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="" class="profile-form">
                                <div class="form-group">
                                    <label for="full_name">Full Name</label>
                                    <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="email">Email Address</label>
                                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="phone">Phone Number</label>
                                    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="vehicle_type">Preferred Vehicle Type</label>
                                    <select id="vehicle_type" name="vehicle_type">
                                        <option value="car" <?php echo ($user['vehicle_type'] ?? '') == 'car' ? 'selected' : ''; ?>>Car</option>
                                        <option value="bike" <?php echo ($user['vehicle_type'] ?? '') == 'bike' ? 'selected' : ''; ?>>Motorcycle</option>
                                        <option value="bus" <?php echo ($user['vehicle_type'] ?? '') == 'bus' ? 'selected' : ''; ?>>Bus</option>
                                        <option value="bicycle" <?php echo ($user['vehicle_type'] ?? '') == 'bicycle' ? 'selected' : ''; ?>>Bicycle</option>
                                        <option value="walk" <?php echo ($user['vehicle_type'] ?? '') == 'walk' ? 'selected' : ''; ?>>Walking</option>
                                    </select>
                                </div>
                                
                                <div class="form-actions">
                                    <button type="submit" name="update_profile" class="btn-primary">Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h2>Change Password</h2>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="" class="profile-form">
                                <div class="form-group">
                                    <label for="current_password">Current Password</label>
                                    <input type="password" id="current_password" name="current_password" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="new_password">New Password</label>
                                    <input type="password" id="new_password" name="new_password" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="confirm_password">Confirm New Password</label>
                                    <input type="password" id="confirm_password" name="confirm_password" required>
                                </div>
                                
                                <div class="form-actions">
                                    <button type="submit" name="change_password" class="btn-primary">Change Password</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h2>Account Statistics</h2>
                        </div>
                        <div class="card-body">
                            <div class="stats-list">
                                <div class="stat-item">
                                    <span class="stat-label">Member Since:</span>
                                    <span class="stat-value"><?php echo date('F j, Y', strtotime($user['created_at'])); ?></span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-label">Total Reports:</span>
                                    <span class="stat-value">
                                        <?php
                                        $stmt = $pdo->prepare("SELECT COUNT(*) FROM reports WHERE user_id = ?");
                                        $stmt->execute([$user_id]);
                                        echo $stmt->fetchColumn();
                                        ?>
                                    </span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-label">Account Status:</span>
                                    <span class="stat-value status-active">Active</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>