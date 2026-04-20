<?php
require_once '../config/db.php';
requireAdmin();
$stats = getStatistics();
$reports = getAllReports();
$users = getAllUsers();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | TrafficSmart</title>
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
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: white; padding: 1.5rem; border-radius: 20px; border: 1px solid #ede9fe; display: flex; align-items: center; gap: 1rem; }
        .stat-icon { width: 55px; height: 55px; background: #ede9fe; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: #7c3aed; }
        .stat-number { font-size: 1.8rem; font-weight: 700; color: #1f1a3e; }
        .sections-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 1.5rem; }
        .section-card { background: white; border-radius: 20px; padding: 1.5rem; border: 1px solid #ede9fe; }
        .section-card h3 { margin-bottom: 1rem; }
        .reports-list { list-style: none; }
        .report-item { padding: 0.75rem 0; border-bottom: 1px solid #ede9fe; display: flex; justify-content: space-between; align-items: center; }
        .badge-pending { background: #fed7aa; color: #c2410c; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; }
        @media (max-width: 768px) { .sidebar { display: none; } .dashboard-main { margin-left: 0; } }
    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        <aside class="sidebar">
            <div class="sidebar-user"><i class="fas fa-user-shield"></i><h4><?php echo htmlspecialchars($_SESSION['user_name']); ?></h4><p>Administrator</p></div>
            <nav class="sidebar-nav"><ul><li><a href="admin-dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li><li><a href="manage-users.php"><i class="fas fa-users"></i> Manage Users</a></li><li><a href="manage-reports.php"><i class="fas fa-flag-checkered"></i> Manage Reports</a></li><li><a href="traffic-data.php"><i class="fas fa-database"></i> Traffic Data</a></li><li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li></ul></nav>
        </aside>
        <main class="dashboard-main">
            <h1>Admin Overview</h1>
            <div class="stats-grid">
                <div class="stat-card"><div class="stat-icon"><i class="fas fa-users"></i></div><div><div class="stat-number"><?php echo $stats['total_users']; ?></div><div>Total Users</div></div></div>
                <div class="stat-card"><div class="stat-icon"><i class="fas fa-traffic-light"></i></div><div><div class="stat-number"><?php echo $stats['total_sensors']; ?></div><div>Active Sensors</div></div></div>
                <div class="stat-card"><div class="stat-icon"><i class="fas fa-flag-checkered"></i></div><div><div class="stat-number"><?php echo $stats['total_reports']; ?></div><div>Reports Filed</div></div></div>
            </div>
            <div class="sections-row">
                <div class="section-card"><h3><i class="fas fa-clock"></i> Recent Reports</h3><?php $i=0; foreach($reports as $report): if($i++>=5) break; ?><div class="report-item"><span><?php echo ucfirst($report['report_type']); ?> - <?php echo htmlspecialchars($report['location']); ?></span><span class="badge-pending"><?php echo $report['status']; ?></span></div><?php endforeach; ?></div>
            </div>
        </main>
    </div>
</body>
</html>