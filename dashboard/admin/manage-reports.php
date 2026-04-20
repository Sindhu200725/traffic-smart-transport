<?php
require_once '../config/db.php';
requireAdmin();
$reports = getAllReports();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_status'])) {
        updateReportStatus($_POST['report_id'], $_POST['status']);
        header("Location: manage-reports.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reports | Admin</title>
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
        .badge { padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; }
        .badge-pending { background: #fed7aa; color: #c2410c; }
        .badge-approved { background: #d1fae5; color: #059669; }
        .badge-resolved { background: #dbeafe; color: #2563eb; }
        .badge-rejected { background: #fee2e2; color: #dc2626; }
        select { padding: 6px; border-radius: 8px; border: 1px solid #ede9fe; }
        @media (max-width: 768px) { .sidebar { display: none; } .dashboard-main { margin-left: 0; } .admin-table { display: block; overflow-x: auto; } }
    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        <aside class="sidebar">
            <div class="sidebar-user"><i class="fas fa-user-shield"></i><h4><?php echo htmlspecialchars($_SESSION['user_name']); ?></h4><p>Administrator</p></div>
            <nav class="sidebar-nav"><ul><li><a href="admin-dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li><li><a href="manage-users.php"><i class="fas fa-users"></i> Manage Users</a></li><li><a href="manage-reports.php" class="active"><i class="fas fa-flag-checkered"></i> Manage Reports</a></li><li><a href="traffic-data.php"><i class="fas fa-database"></i> Traffic Data</a></li><li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li></ul></nav>
        </aside>
        <main class="dashboard-main">
            <h1><i class="fas fa-flag-checkered"></i> Manage Reports</h1>
            <table class="admin-table">
                <thead><tr><th>ID</th><th>Type</th><th>Location</th><th>Reported By</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($reports as $report): ?>
                    <tr>
                        <td>#<?php echo $report['id']; ?></td>
                        <td><?php echo ucfirst($report['report_type']); ?></td>
                        <td><?php echo htmlspecialchars($report['location']); ?></td>
                        <td><?php echo htmlspecialchars($report['user_name'] ?? 'Anonymous'); ?></td>
                        <td><span class="badge badge-<?php echo $report['status']; ?>"><?php echo ucfirst($report['status']); ?></span></td>
                        <td><?php echo date('M d, Y', strtotime($report['created_at'])); ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="report_id" value="<?php echo $report['id']; ?>">
                                <select name="status" onchange="this.form.submit()">
                                    <option value="pending" <?php echo $report['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="approved" <?php echo $report['status'] == 'approved' ? 'selected' : ''; ?>>Approve</option>
                                    <option value="rejected" <?php echo $report['status'] == 'rejected' ? 'selected' : ''; ?>>Reject</option>
                                    <option value="resolved" <?php echo $report['status'] == 'resolved' ? 'selected' : ''; ?>>Resolve</option>
                                </select>
                                <input type="hidden" name="update_status" value="1">
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>