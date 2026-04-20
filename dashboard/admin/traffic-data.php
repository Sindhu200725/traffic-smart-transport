<?php
require_once '../config/db.php';
requireAdmin();
$traffic_data = getAllTrafficData();
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_sensor'])) {
    addTrafficData($_POST['sensor_id'], $_POST['location'], $_POST['density'], $_POST['average_speed'], $_POST['status']);
    header("Location: traffic-data.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traffic Data | Admin</title>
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
        .add-form { background: white; border-radius: 20px; padding: 1.5rem; margin-bottom: 2rem; border: 1px solid #ede9fe; }
        .form-row { display: flex; gap: 1rem; flex-wrap: wrap; }
        .form-group { flex: 1; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 500; }
        .form-group input, .form-group select { width: 100%; padding: 10px 14px; border: 1px solid #ede9fe; border-radius: 12px; }
        .btn-primary { background: #7c3aed; color: white; padding: 10px 24px; border: none; border-radius: 40px; cursor: pointer; }
        .data-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem; }
        .data-card { background: white; border-radius: 20px; padding: 1.5rem; border: 1px solid #ede9fe; }
        .data-card h4 { color: #7c3aed; margin-bottom: 1rem; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; }
        .badge-active { background: #d1fae5; color: #059669; }
        .badge-maintenance { background: #fed7aa; color: #c2410c; }
        @media (max-width: 768px) { .sidebar { display: none; } .dashboard-main { margin-left: 0; } }
    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        <aside class="sidebar">
            <div class="sidebar-user"><i class="fas fa-user-shield"></i><h4><?php echo htmlspecialchars($_SESSION['user_name']); ?></h4><p>Administrator</p></div>
            <nav class="sidebar-nav"><ul><li><a href="admin-dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li><li><a href="manage-users.php"><i class="fas fa-users"></i> Manage Users</a></li><li><a href="manage-reports.php"><i class="fas fa-flag-checkered"></i> Manage Reports</a></li><li><a href="traffic-data.php" class="active"><i class="fas fa-database"></i> Traffic Data</a></li><li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li></ul></nav>
        </aside>
        <main class="dashboard-main">
            <h1><i class="fas fa-database"></i> Live Traffic Data Feeds</h1>
            <div class="add-form"><h3>Add New Sensor</h3>
                <form method="POST" class="form-row">
                    <div class="form-group"><label>Sensor ID</label><input type="text" name="sensor_id" placeholder="e.g., SEN001" required></div>
                    <div class="form-group"><label>Location</label><input type="text" name="location" placeholder="e.g., Downtown" required></div>
                    <div class="form-group"><label>Density (%)</label><input type="number" name="density" min="0" max="100" required></div>
                    <div class="form-group"><label>Avg Speed (km/h)</label><input type="number" name="average_speed" min="0" required></div>
                    <div class="form-group"><label>Status</label><select name="status"><option value="active">Active</option><option value="maintenance">Maintenance</option></select></div>
                    <div class="form-group"><button type="submit" name="add_sensor" class="btn-primary">Add Sensor</button></div>
                </form>
            </div>
            <div class="data-grid">
                <?php foreach ($traffic_data as $data): ?>
                <div class="data-card"><h4><i class="fas fa-microchip"></i> <?php echo htmlspecialchars($data['sensor_id']); ?></h4><p><strong>Location:</strong> <?php echo htmlspecialchars($data['location']); ?></p><p><strong>Density:</strong> <?php echo $data['density']; ?>%</p><p><strong>Avg Speed:</strong> <?php echo $data['average_speed']; ?> km/h</p><p><strong>Status:</strong> <span class="badge badge-<?php echo $data['status']; ?>"><?php echo ucfirst($data['status']); ?></span></p><p><small>Updated: <?php echo date('M d, H:i', strtotime($data['recorded_at'])); ?></small></p></div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>
</body>
</html>