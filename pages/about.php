<?php require_once '../config/db.php'; $stats = getStatistics(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | TrafficSmart</title>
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
        .btn-login, .btn-signup { padding: 8px 20px; border-radius: 30px; text-decoration: none; font-weight: 600; }
        .btn-login { color: #7c3aed; border: 2px solid #7c3aed; }
        .btn-signup { background: #7c3aed; color: white; }
        .page-content { max-width: 1200px; margin: 0 auto; padding: 3rem 5%; }
        h1 { font-size: 2.5rem; margin-bottom: 1rem; color: #1f1a3e; }
        .purple-text { color: #7c3aed; }
        .mission-section { background: white; border-radius: 24px; padding: 2rem; margin-bottom: 2rem; border: 1px solid #ede9fe; }
        .stats-showcase { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin: 3rem 0; }
        .stat-card { text-align: center; padding: 1.5rem; background: white; border-radius: 20px; border: 1px solid #ede9fe; }
        .stat-number { font-size: 2.5rem; font-weight: 700; color: #7c3aed; }
        .team-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 2rem; }
        .team-card { background: white; padding: 2rem; border-radius: 20px; text-align: center; border: 1px solid #ede9fe; }
        .team-card img { width: 120px; height: 120px; border-radius: 60px; object-fit: cover; margin: 0 auto 1rem; display: block; }
        .footer { background: #f3f0ff; text-align: center; padding: 2rem; margin-top: 3rem; }
        @media (max-width: 768px) { .nav-links { display: none; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand"><i class="fas fa-traffic-light"></i><span>Traffic<span class="purple-text">Smart</span></span></div>
        <ul class="nav-links"><li><a href="../index.php">Home</a></li><li><a href="problem.php">Problem</a></li><li><a href="statistics.php">Statistics</a></li><li><a href="solutions.php">Solutions</a></li><li><a href="technology.php">Technology</a></li><li><a href="about.php">About</a></li><li><a href="contact.php">Contact</a></li></ul>
        <div class="nav-actions"><a href="../login.php" class="btn-login">Login</a><a href="../signup.php" class="btn-signup">Sign Up</a></div>
    </nav>
    <main class="page-content">
        <h1>Our Mission: <span class="purple-text">Smarter Cities, Cleaner Air</span></h1>
        <div class="mission-section"><h2><i class="fas fa-bullseye purple-text"></i> Our Vision</h2><p>Making cities greener and commutes smarter. Founded in 2024, we're on a mission to reduce urban congestion by 40% by 2030. We believe in data-driven decisions for sustainable mobility.</p></div>
        <div class="stats-showcase"><div class="stat-card"><div class="stat-number"><?php echo $stats['total_users']; ?>+</div><p>Active Users</p></div><div class="stat-card"><div class="stat-number">25</div><p>Cities Deployed</p></div><div class="stat-card"><div class="stat-number">40%</div><p>Congestion Reduction</p></div></div>
        <div class="team-section"><h2>Meet Our Leadership</h2><div class="team-grid"><div class="team-card"><img src="https://randomuser.me/api/portraits/women/68.jpg" alt="CEO"><h4>Dr. Sarah Chen</h4><p>CEO & Co-founder</p></div><div class="team-card"><img src="https://randomuser.me/api/portraits/men/32.jpg" alt="CTO"><h4>Michael Rodriguez</h4><p>CTO</p></div><div class="team-card"><img src="https://randomuser.me/api/portraits/women/45.jpg" alt="Product"><h4>Lisa Wong</h4><p>Head of Product</p></div></div></div>
    </main>
    <footer class="footer"><p>&copy; 2025 Traffic Smart Transport. Purple & White Theme.</p></footer>
</body>
</html>