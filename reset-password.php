<?php
require_once 'config/db.php';
$error = '';
$success = '';
$token = $_GET['token'] ?? '';
if (empty($token)) {
    redirect('forgot-password.php');
}
$query = "SELECT id, email FROM users WHERE reset_token = '$token' AND reset_expires > NOW()";
$result = mysqli_query($conn, $query);
if (mysqli_num_rows($result) == 0) {
    $error = 'Invalid or expired reset token!';
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !$error) {
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    if (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters!';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match!';
    } else {
        $user = mysqli_fetch_assoc($result);
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $update = "UPDATE users SET password = '$hashed', reset_token = NULL, reset_expires = NULL WHERE id = {$user['id']}";
        if (mysqli_query($conn, $update)) {
            $success = 'Password reset successful! Redirecting to login...';
            header("refresh:2;url=login.php");
        } else {
            $error = 'Failed to reset password!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | TrafficSmart</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/auth.css">
    <style>
        .auth-icon { font-size: 3rem; color: #7c3aed; margin-bottom: 1rem; }
        .alert-error { background: #fee2e2; color: #dc2626; padding: 12px; border-radius: 8px; margin-bottom: 1rem; }
        .alert-success { background: #d1fae5; color: #059669; padding: 12px; border-radius: 8px; margin-bottom: 1rem; }
    </style>
</head>
<body class="auth-body">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <i class="fas fa-lock auth-icon"></i>
                <h2>Create New Password</h2>
                <p>Enter your new password below</p>
            </div>
            <?php if ($error): ?>
                <div class="alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if (!$error && empty($success)): ?>
                <form method="POST">
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" placeholder="New password" required>
                    </div>
                    <div class="input-group">
                        <i class="fas fa-check-circle"></i>
                        <input type="password" name="confirm_password" placeholder="Confirm new password" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-full">Reset Password</button>
                </form>
            <?php endif; ?>
            <div class="auth-footer">
                <a href="login.php"><i class="fas fa-arrow-left"></i> Back to Login</a>
            </div>
        </div>
    </div>
</body>
</html>