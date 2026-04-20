<?php
require_once 'config/db.php';
$stats = getStatistics();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traffic Smart Transport | Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Inter',sans-serif;background:#fafaff;color:#1f1a3e}
        .purple-text{color:#7c3aed}
        .btn{display:inline-block;padding:12px 28px;border-radius:40px;font-weight:600;transition:0.3s;text-decoration:none}
        .btn-primary{background:#7c3aed;color:white;border:2px solid #7c3aed}
        .btn-primary:hover{background:#5b21b6;transform:translateY(-2px)}
        .btn-outline{background:transparent;border:2px solid #7c3aed;color:#7c3aed}
        .btn-outline:hover{background:#7c3aed;color:white}
        .navbar{display:flex;justify-content:space-between;align-items:center;padding:1rem 5%;background:white;box-shadow:0 2px 15px rgba(0,0,0,0.05);position:sticky;top:0;z-index:1000}
        .nav-brand{font-size:1.5rem;font-weight:700}
        .nav-brand i{color:#7c3aed;margin-right:8px}
        .nav-links{display:flex;list-style:none;gap:2rem}
        .nav-links a{text-decoration:none;color:#2d2a3e;font-weight:500}
        .nav-links a:hover{color:#7c3aed}
        .nav-actions{display:flex;gap:1rem}
        .btn-login,.btn-signup{padding:8px 20px;border-radius:30px;text-decoration:none;font-weight:600}
        .btn-login{color:#7c3aed;border:2px solid #7c3aed}
        .btn-signup{background:#7c3aed;color:white}
        .footer{background:#f3f0ff;margin-top:4rem;padding:3rem 5% 1rem}
        .footer-content{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:2rem;max-width:1200px;margin:0 auto}
        .footer-section h4{margin-bottom:1rem}
        .footer-section a{display:block;text-decoration:none;color:#6b7280;margin-bottom:0.5rem}
        .footer-bottom{text-align:center;padding-top:2rem;margin-top:2rem;border-top:1px solid #ddd6fe}
        .hero{display:flex;align-items:center;gap:4rem;padding:4rem 5%;background:linear-gradient(135deg,#fff,#f5f0ff)}
        .hero-content{flex:1}
        .hero-content h1{font-size:3.5rem;line-height:1.2;margin-bottom:1rem}
        .hero-content p{font-size:1.2rem;color:#4b5563;margin-bottom:2rem}
        .hero-buttons{display:flex;gap:1rem}
        .hero-image{flex:1}
        .hero-image img{width:100%;border-radius:30px;box-shadow:0 20px 40px rgba(0,0,0,0.1)}
        .features{padding:4rem 5%;text-align:center}
        .features h2{font-size:2.5rem;margin-bottom:2rem}
        .feature-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:2rem;max-width:1200px;margin:0 auto}
        .feature-card{background:white;padding:2rem;border-radius:24px;box-shadow:0 10px 30px rgba(0,0,0,0.05);border:1px solid #ede9fe;transition:transform 0.3s}
        .feature-card:hover{transform:translateY(-5px)}
        .feature-card i{font-size:2.5rem;color:#7c3aed;margin-bottom:1rem}
        .stats-showcase{background:linear-gradient(135deg,#7c3aed,#5b21b6);padding:3rem 5%;margin:3rem 0}
        .stats-container{display:flex;justify-content:space-around;flex-wrap:wrap;gap:2rem;max-width:1200px;margin:0 auto}
        .stat-box{text-align:center;color:white}
        .stat-number{display:block;font-size:2.5rem;font-weight:800;margin-bottom:0.5rem}
        .cta-section{background:linear-gradient(135deg,#7c3aed,#5b21b6);padding:4rem 5%;text-align:center;color:white}
        .btn-large{background:white;color:#7c3aed}
        @media(max-width:768px){.hero{flex-direction:column;text-align:center}.hero-buttons{justify-content:center}.nav-links,.nav-actions{display:none}.hero-content h1{font-size:2rem}}
    </style>
</head>
<body>
    <?php include 'components/navbar.php'; ?>
    <main>
        <section class="hero">
            <div class="hero-content">
                <h1>Smart Traffic, <span class="purple-text">Cleaner Future</span></h1>
                <p>AI-driven insights to reduce congestion, lower emissions, and transform urban mobility for millions of commuters daily.</p>
                <div class="hero-buttons">
                    <a href="login.php" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Get Started</a>
                    <a href="pages/solutions.php" class="btn btn-outline"><i class="fas fa-lightbulb"></i> Explore Solutions</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="https://images.pexels.com/photos/210182/pexels-photo-210182.jpeg?auto=compress&cs=tinysrgb&w=800&h=500&fit=crop" alt="Smart City Traffic">
            </div>
        </section>
        <section class="features">
            <h2>Why Choose <span class="purple-text">TrafficSmart</span></h2>
            <div class="feature-grid">
                <div class="feature-card"><i class="fas fa-chart-line"></i><h3>Real-time Analytics</h3><p>Live traffic monitoring with 95% accuracy.</p></div>
                <div class="feature-card"><i class="fas fa-leaf"></i><h3>Eco-routing</h3><p>Reduce CO₂ emissions by up to 30%.</p></div>
                <div class="feature-card"><i class="fas fa-bus"></i><h3>Public Transport Sync</h3><p>Optimized bus & metro schedules.</p></div>
                <div class="feature-card"><i class="fas fa-mobile-alt"></i><h3>Mobile Integration</h3><p>Seamless app connectivity.</p></div>
            </div>
        </section>
        <section class="stats-showcase">
            <div class="stats-container">
                <div class="stat-box"><span class="stat-number">85%</span><span>Reduced Congestion</span></div>
                <div class="stat-box"><span class="stat-number"><?php echo $stats['total_users']; ?>+</span><span>Active Users</span></div>
                <div class="stat-box"><span class="stat-number">30%</span><span>Lower Emissions</span></div>
                <div class="stat-box"><span class="stat-number">24/7</span><span>Real-time Monitoring</span></div>
            </div>
        </section>
        <section class="cta-section">
            <div class="cta-content">
                <h2>Ready to Transform Your Commute?</h2>
                <p>Join thousands of smart commuters already saving time.</p>
                <a href="signup.php" class="btn btn-primary btn-large">Sign Up Now <i class="fas fa-arrow-right"></i></a>
            </div>
        </section>
    </main>
    <?php include 'components/footer.php'; ?>
    <script src="js/script.js"></script>
</body>
</html>