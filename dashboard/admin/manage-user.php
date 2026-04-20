<?php
require_once '../config/db.php';
requireAdmin();
$users = getAllUsers();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_role'])) {
        updateUserRole($_POST['user_id'], $_POST['role']);
        header("Location: manage-users.php");
        exit();
    }
    if (isset($_POST['update_status'])) {
        updateUserStatus($_POST['user_id'], $_POST['status']);
        header("Location: manage-users.php");
        exit();
    }
    if (isset($_POST['delete_user'])) {
        deleteUser($_POST['user_id']);
        header("Location: manage-users.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f8f7ff; }
        .dashboard-wrapper { display: flex; min-height: 100vh; }
        .sidebar { width: 280px; background: white; border-right: 1px solid #ede9fe; padding: 2rem 1rem; position: fixed; height: 100vh; }
        .sidebar-user { text-align: center; padding-bottom: 1.5rem; border-bottom: 1px solid #ede9fe; margin-bottom: 1.5rem; }
        .sidebar-user i { color: #7c3aed; font-size: 3rem; }
        .sidebar-nav ul { list-style: none; }
        .sidebar-nav li { margin-bottom: 0.5rem; }
        .sidebar-nav a { display: flex; align-items: center; gap: 12px; padding: 12px 16px; text-decoration: none; color: #4b5563; border-radius: 12px; transition: 0.3s; }
        .sidebar-nav a:hover, .sidebar-nav a.active { background: #ede9fe; color: #7c3aed; }
        .dashboard-main { flex: 1; margin-left: 280px; padding: 2rem; }
        .admin-table { width: 100%; background: white; border-radius: 20px; overflow: hidden; border-collapse: collapse; }
        .admin-table th, .admin-table td { padding: 1rem; text-align: left; border-bottom: 1px solid #ede9fe; }
        .admin-table th { background: #f8f7ff; font-weight: 600; }
        .btn-sm { padding: 6px 12px; border: none; border-radius: 8px; cursor: pointer; margin: 0 2px; }
        .btn-edit { background: #dbeafe; color: #2563eb; }
        .btn-delete { background: #fee2e2; color: #dc2626; }
        select { padding: 6px; border-radius: 8px; border: 1px solid #ede9fe; }
        @media (max-width: 768px) { .sidebar { display: none; } .dashboard-main { margin-left: 0; } .admin-table { display: block; overflow-x: auto; } }
    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        <aside class="sidebar">
            <div class="sidebar-user"><i class="fas fa-user-shield"></i><h4><?php echo htmlspecialchars($_SESSION['user_name']); ?></h4><p>Administrator</p></div>
            <nav class="sidebar-nav"><ul><li><a href="admin-dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li><li><a href="manage-users.php" class="active"><i class="fas fa-users"></i> Manage Users</a></li><li><a href="manage-reports.php"><i class="fas fa-flag-checkered"></i> Manage Reports</a></li><li><a href="traffic-data.php"><i class="fas fa-database"></i> Traffic Data</a></li><li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li></ul></nav>
        </aside>
        <main class="dashboard-main">
            <h1><i class="fas fa-users-cog"></i> User Management</h1>
            <table class="admin-table">
                <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td>#<?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <select name="role" onchange="this.form.submit()" <?php echo $user['id'] == $_SESSION['user_id'] ? 'disabled' : ''; ?>>
                                    <option value="user" <?php echo $user['role'] == 'user' ? 'selected' : ''; ?>>User</option>
                                    <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                </select>
                                <input type="hidden" name="update_role" value="1">
                            </form>
                        </td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <select name="status" onchange="this.form.submit()" <?php echo $user['id'] == $_SESSION['user_id'] ? 'disabled' : ''; ?>>
                                    <option value="active" <?php echo $user['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                    <option value="suspended" <?php echo $user['status'] == 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                                </select>
                                <input type="hidden" name="update_status" value="1">
                            </form>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                        <td>
                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this user?')">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <button type="submit" name="delete_user" class="btn-sm btn-delete">Delete</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>