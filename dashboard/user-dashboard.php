<?php
require_once '../config/database.php';
redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'User';

// Fetch real-time traffic data
$stmt = $pdo->query("SELECT * FROM traffic_data ORDER BY timestamp DESC LIMIT 10");
$traffic_data = $stmt->fetchAll();

// Fetch user reports count
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM reports WHERE user_id = ?");
$stmt->execute([$user_id]);
$user_reports = $stmt->fetch()['total'];

// Fetch traffic alerts
$stmt = $pdo->query("SELECT * FROM alerts WHERE status = 'active' ORDER BY created_at DESC LIMIT 5");
$alerts = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Traffic Smart Transport</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="dashboard-container">
        <?php include '../components/sidebar.php'; ?>
        
        <main class="dashboard-main">
            <?php include '../components/navbar.php'; ?>
            
            <div class="dashboard-content">
                <div class="welcome-section">
                    <h1>Welcome back, <?php echo htmlspecialchars($user_name); ?>!</h1>
                    <p>Here's what's happening with traffic in your area today.</p>
                </div>

                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">🚗</div>
                        <div class="stat-info">
                            <h3>Current Traffic Level</h3>
                            <div class="stat-value" id="traffic-level">72%</div>
                            <span class="stat-trend moderate">Moderate Congestion</span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">📊</div>
                        <div class="stat-info">
                            <h3>Your Reports</h3>
                            <div class="stat-value"><?php echo $user_reports; ?></div>
                            <span class="stat-trend">Total submitted</span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">⏱️</div>
                        <div class="stat-info">
                            <h3>Avg Commute Time</h3>
                            <div class="stat-value">28 min</div>
                            <span class="stat-trend positive">-5 min from yesterday</span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">🌿</div>
                        <div class="stat-info">
                            <h3>CO2 Saved</h3>
                            <div class="stat-value">124 kg</div>
                            <span class="stat-trend positive">This month</span>
                        </div>
                    </div>
                </div>

                <div class="dashboard-row">
                    <div class="card">
                        <div class="card-header">
                            <h2>Live Traffic Map</h2>
                            <button class="btn-refresh" onclick="refreshTrafficData()">Refresh</button>
                        </div>
                        <div class="card-body">
                            <div id="traffic-map" class="traffic-map-placeholder">
                                <img src="../images/traffic-map.jpg" alt="Traffic Map" style="width:100%; border-radius:8px;">
                                <div class="map-overlay">Interactive Map Loading...</div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h2>Traffic Prediction</h2>
                        </div>
                        <div class="card-body">
                            <canvas id="predictionChart" height="200"></canvas>
                        </div>
                    </div>
                </div>

                <div class="dashboard-row">
                    <div class="card">
                        <div class="card-header">
                            <h2>Recent Traffic Data</h2>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Location</th>
                                            <th>Traffic Level</th>
                                            <th>Speed (km/h)</th>
                                            <th>Time</th>
                                        </tr>
                                    </thead>
                                    <tbody id="traffic-table-body">
                                        <?php foreach($traffic_data as $data): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($data['location']); ?></td>
                                            <td>
                                                <span class="status-badge <?php echo strtolower($data['traffic_level']); ?>">
                                                    <?php echo $data['traffic_level']; ?>
                                                </span>
                                            </td>
                                            <td><?php echo $data['avg_speed']; ?></td>
                                            <td><?php echo date('H:i', strtotime($data['timestamp'])); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h2>Live Alerts</h2>
                        </div>
                        <div class="card-body">
                            <div class="alerts-list">
                                <?php foreach($alerts as $alert): ?>
                                <div class="alert-item <?php echo strtolower($alert['severity']); ?>">
                                    <div class="alert-icon">
                                        <?php echo $alert['severity'] == 'high' ? '⚠️' : 'ℹ️'; ?>
                                    </div>
                                    <div class="alert-content">
                                        <h4><?php echo htmlspecialchars($alert['title']); ?></h4>
                                        <p><?php echo htmlspecialchars($alert['description']); ?></p>
                                        <small><?php echo date('H:i', strtotime($alert['created_at'])); ?></small>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="quick-actions">
                    <h2>Quick Actions</h2>
                    <div class="action-buttons">
                        <a href="reports.php" class="action-btn primary">Report Issue</a>
                        <a href="#" class="action-btn secondary" onclick="findAlternativeRoute()">Find Alternative Route</a>
                        <a href="statistics.html" class="action-btn secondary">View Statistics</a>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../js/dashboard.js"></script>
    <script>
        // Traffic prediction chart
        const ctx = document.getElementById('predictionChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['6AM', '8AM', '10AM', '12PM', '2PM', '4PM', '6PM', '8PM'],
                datasets: [{
                    label: 'Predicted Traffic Volume',
                    data: [30, 85, 65, 55, 60, 75, 88, 45],
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            }
        });

        function refreshTrafficData() {
            fetch('../api/traffic-data.php')
                .then(response => response.json())
                .then(data => {
                    const tbody = document.getElementById('traffic-table-body');
                    tbody.innerHTML = '';
                    data.forEach(item => {
                        tbody.innerHTML += `
                            <tr>
                                <td>${item.location}</td>
                                <td><span class="status-badge ${item.traffic_level.toLowerCase()}">${item.traffic_level}</span></td>
                                <td>${item.avg_speed}</td>
                                <td>${item.time}</td>
                            </tr>
                        `;
                    });
                    document.getElementById('traffic-level').innerText = data[0]?.traffic_percentage || '72%';
                });
        }

        function findAlternativeRoute() {
            alert('Calculating best alternative route based on current traffic...');
        }

        // Auto-refresh every 30 seconds
        setInterval(refreshTrafficData, 30000);
    </script>
</body>
</html>