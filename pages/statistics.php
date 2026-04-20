
<?php require_once '../config/db.php'; $traffic_data = getAllTrafficData(); $labels = []; $data = []; foreach($traffic_data as $td){ $labels[] = $td['location']; $data[] = $td['density']; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traffic Statistics | TrafficSmart</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #fafaff; }
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 1rem 5%; background: white; box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
        .nav-brand { font-size: 1.5rem; font-weight: 700; }
        .nav-brand i { color: #7c3aed; margin-right: 8px; }
        .nav-links { display: flex; list-style: none; gap: 2rem; }
        .nav-links a { text-decoration: none; color: #2d2a3e; font-weight: 500; }
        .btn-login, .btn-signup { padding: 8px 20px; border-radius: 30px; text-decoration: none; font-weight: 600; }
        .btn-login { color: #7c3aed; border: 2px solid #7c3aed; }
        .btn-signup { background: #7c3aed; color: white; }
        .page-content { max-width: 1200px; margin: 0 auto; padding: 3rem 5%; }
        h1 { font-size: 2.5rem; margin-bottom: 2rem; color: #1f1a3e; }
        .stats-dashboard { display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem; }
        .chart-card { background: white; padding: 1.5rem; border-radius: 20px; border: 1px solid #ede9fe; }
        .stats-summary { background: white; padding: 1.5rem; border-radius: 20px; margin-top: 2rem; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 1rem; }
        .stat-item { text-align: center; padding: 1rem; background: #f8f7ff; border-radius: 12px; }
        .stat-value { font-size: 1.5rem; font-weight: 700; color: #7c3aed; }
        .footer { background: #f3f0ff; text-align: center; padding: 2rem; margin-top: 3rem; }
        @media (max-width: 768px) { .nav-links { display: none; } .stats-dashboard { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand"><i class="fas fa-traffic-light"></i><span>Traffic<span class="purple-text">Smart</span></span></div>
        <ul class="nav-links"><li><a href="../index.php">Home</a></li><li><a href="problem.php">Problem</a></li><li><a href="statistics.php">Statistics</a></li><li><a href="solutions.php">Solutions</a></li><li><a href="technology.php">Technology</a></li><li><a href="about.php">About</a></li><li><a href="contact.php">Contact</a></li></ul>
        <div class="nav-actions"><a href="../login.php" class="btn-login">Login</a><a href="../signup.php" class="btn-signup">Sign Up</a></div>
    </nav>
    <main class="page-content">
        <h1><i class="fas fa-chart-line purple-text"></i> Traffic Statistics</h1>
        <div class="stats-dashboard">
            <div class="chart-card"><h3>Congestion by Location</h3><canvas id="congestionChart"></canvas></div>
            <div class="chart-card"><h3>Traffic Patterns (24h)</h3><canvas id="patternChart"></canvas></div>
        </div>
        <div class="stats-summary"><h3>Key Insights</h3><div class="stats-grid"><div class="stat-item"><div class="stat-value">8-9 AM, 5-6 PM</div><div>Peak Congestion Hours</div></div><div class="stat-item"><div class="stat-value">34 km/h</div><div>Average Speed</div></div><div class="stat-item"><div class="stat-value">30%</div><div>Potential Reduction</div></div></div></div>
    </main>
    <footer class="footer"><p>&copy; 2025 Traffic Smart Transport. Purple & White Theme.</p></footer>
    <script>
        new Chart(document.getElementById('congestionChart'), { type: 'bar', data: { labels: <?php echo json_encode($labels); ?>, datasets: [{ label: 'Traffic Density (%)', data: <?php echo json_encode($data); ?>, backgroundColor: '#7c3aed', borderRadius: 8 }] } });
        new Chart(document.getElementById('patternChart'), { type: 'line', data: { labels: ['6AM','8AM','10AM','12PM','2PM','4PM','6PM','8PM'], datasets: [{ label: 'Traffic Volume', data: [15,85,55,45,60,88,92,65], borderColor: '#7c3aed', backgroundColor: 'rgba(124,58,237,0.1)', fill: true, tension: 0.4 }] } });
    </script>
</body>
</html>