<?php require_once '../config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Urban Mobility Challenge | TrafficSmart</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #fafaff; }
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 1rem 5%; background: white; box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
        .nav-brand { font-size: 1.5rem; font-weight: 700; }
        .nav-brand i { color: #7c3aed; margin-right: 8px; }
        .nav-links { display: flex; list-style: none; gap: 2rem; }
        .nav-links a { text-decoration: none; color: #2d2a3e; font-weight: 500; }
        .nav-links a:hover { color: #7c3aed; }
        .btn-login, .btn-signup { padding: 8px 20px; border-radius: 30px; text-decoration: none; font-weight: 600; }
        .btn-login { color: #7c3aed; border: 2px solid #7c3aed; }
        .btn-signup { background: #7c3aed; color: white; }
        .page-content { max-width: 1200px; margin: 0 auto; padding: 3rem 5%; }
        h1 { font-size: 2.5rem; margin-bottom: 1rem; color: #1f1a3e; }
        .purple-text { color: #7c3aed; }
        .problem-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin: 3rem 0; }
        .stat-banner { background: linear-gradient(135deg, #7c3aed, #a78bfa); padding: 2rem; border-radius: 20px; text-align: center; color: white; }
        .stat-number { font-size: 3rem; font-weight: 700; display: block; }
        .problem-content { background: white; padding: 2rem; border-radius: 24px; border: 1px solid #ede9fe; margin: 2rem 0; }
        .problem-list { list-style: none; margin-top: 1rem; }
        .problem-list li { padding: 0.75rem 0; display: flex; align-items: center; gap: 1rem; border-bottom: 1px solid #ede9fe; }
        .problem-list i { color: #dc2626; width: 24px; }
        .footer { background: #f3f0ff; text-align: center; padding: 2rem; margin-top: 3rem; }
        @media (max-width: 768px) { .nav-links { display: none; } h1 { font-size: 1.8rem; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand"><i class="fas fa-traffic-light"></i><span>Traffic<span class="purple-text">Smart</span></span></div>
        <ul class="nav-links"><li><a href="../index.php">Home</a></li><li><a href="problem.php">Problem</a></li><li><a href="statistics.php">Statistics</a></li><li><a href="solutions.php">Solutions</a></li><li><a href="technology.php">Technology</a></li><li><a href="about.php">About</a></li><li><a href="contact.php">Contact</a></li></ul>
        <div class="nav-actions"><a href="../login.php" class="btn-login">Login</a><a href="../signup.php" class="btn-signup">Sign Up</a></div>
    </nav>
    <main class="page-content">
        <h1>The Urban Mobility Challenge</h1>
        <p style="font-size:1.2rem;color:#4b5563;">Understanding the crisis facing modern cities</p>
        <div class="problem-stats">
            <div class="stat-banner"><span class="stat-number">$87B</span><span>Annual congestion cost in US</span></div>
            <div class="stat-banner"><span class="stat-number">4.2B</span><span>Hours lost to traffic yearly</span></div>
            <div class="stat-banner"><span class="stat-number">30%</span><span>Urban CO₂ from transportation</span></div>
        </div>
        <div class="problem-content">
            <h2><i class="fas fa-exclamation-triangle purple-text"></i> Key Issues We're Solving</h2>
            <ul class="problem-list"><li><i class="fas fa-hourglass-half"></i> Every year, drivers waste an average of <strong>54 hours</strong> stuck in traffic</li><li><i class="fas fa-industry"></i> Idling vehicles produce <strong>30% more emissions</strong> than moving traffic</li><li><i class="fas fa-tachometer-alt"></i> Current congestion levels average <strong>34%</strong> during peak hours</li><li><i class="fas fa-bus"></i> Public transit ridership has dropped by <strong>25%</strong> due to inefficiencies</li></ul>
        </div>
    </main>
    <footer class="footer"><p>&copy; 2025 Traffic Smart Transport. Purple & White Theme.</p></footer>
</body>
</html>