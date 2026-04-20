<?php
require_once '../config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Solutions | TrafficSmart</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: #fafaff;
        }
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 5%;
            background: white;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .nav-brand {
            font-size: 1.5rem;
            font-weight: 700;
        }
        .nav-brand i {
            color: #7c3aed;
            margin-right: 8px;
        }
        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
        }
        .nav-links a {
            text-decoration: none;
            color: #2d2a3e;
            font-weight: 500;
            transition: color 0.3s;
        }
        .nav-links a:hover {
            color: #7c3aed;
        }
        .nav-actions {
            display: flex;
            gap: 1rem;
        }
        .btn-login, .btn-signup {
            padding: 8px 20px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-login {
            color: #7c3aed;
            border: 2px solid #7c3aed;
        }
        .btn-login:hover {
            background: #7c3aed;
            color: white;
        }
        .btn-signup {
            background: #7c3aed;
            color: white;
        }
        .btn-signup:hover {
            background: #5b21b6;
        }
        .page-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 3rem 5%;
        }
        h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            color: #1f1a3e;
        }
        .purple-text {
            color: #7c3aed;
        }
        .solutions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }
        .solution-card {
            background: white;
            padding: 2rem;
            border-radius: 24px;
            text-align: center;
            border: 1px solid #ede9fe;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .solution-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(124,58,237,0.1);
        }
        .solution-icon {
            font-size: 3rem;
            color: #7c3aed;
            margin-bottom: 1rem;
        }
        .solution-card h3 {
            margin-bottom: 0.5rem;
            color: #1f1a3e;
        }
        .solution-card p {
            color: #6b7280;
            line-height: 1.5;
        }
        .solution-tag {
            display: inline-block;
            margin-top: 1rem;
            padding: 4px 12px;
            background: #ede9fe;
            border-radius: 20px;
            font-size: 0.75rem;
            color: #7c3aed;
            font-weight: 500;
        }
        .cta-box {
            background: linear-gradient(135deg, #7c3aed, #a78bfa);
            padding: 3rem;
            border-radius: 30px;
            text-align: center;
            color: white;
            margin-top: 3rem;
        }
        .cta-box h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
        .btn-white {
            background: white;
            color: #7c3aed;
            padding: 12px 28px;
            border-radius: 40px;
            text-decoration: none;
            display: inline-block;
            margin-top: 1rem;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        .footer {
            background: #f3f0ff;
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
        }
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #7c3aed;
        }
        @media (max-width: 768px) {
            .nav-links, .nav-actions {
                display: none;
            }
            .mobile-menu-btn {
                display: block;
            }
            h1 {
                font-size: 1.8rem;
            }
            .solutions-grid {
                grid-template-columns: 1fr;
            }
            .cta-box {
                padding: 1.5rem;
            }
            .cta-box h3 {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">
            <i class="fas fa-traffic-light"></i>
            <span>Traffic<span class="purple-text">Smart</span></span>
        </div>
        <ul class="nav-links">
            <li><a href="../index.php">Home</a></li>
            <li><a href="problem.php">Problem</a></li>
            <li><a href="statistics.php">Statistics</a></li>
            <li><a href="solutions.php">Solutions</a></li>
            <li><a href="technology.php">Technology</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
        <div class="nav-actions">
            <?php if(isset($_SESSION['user_id'])): ?>
                <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
                    <a href="../admin/admin-dashboard.php" class="btn-login">Dashboard</a>
                <?php else: ?>
                    <a href="../dashboard/user-dashboard.php" class="btn-login">Dashboard</a>
                <?php endif; ?>
                <a href="../logout.php" class="btn-signup">Logout</a>
            <?php else: ?>
                <a href="../login.php" class="btn-login">Login</a>
                <a href="../signup.php" class="btn-signup">Sign Up</a>
            <?php endif; ?>
        </div>
        <button class="mobile-menu-btn"><i class="fas fa-bars"></i></button>
    </nav>

    <main class="page-content">
        <h1>Smart Solutions for <span class="purple-text">Modern Cities</span></h1>
        <p style="color: #4b5563; margin-bottom: 2rem;">Our integrated approach to solving urban traffic challenges</p>
        
        <div class="solutions-grid">
            <div class="solution-card">
                <div class="solution-icon"><i class="fas fa-microchip"></i></div>
                <h3>AI Traffic Lights</h3>
                <p>Adaptive signal control that responds to real-time traffic flow, reducing wait times by up to 40%.</p>
                <span class="solution-tag">Active in 12 cities</span>
            </div>
            <div class="solution-card">
                <div class="solution-icon"><i class="fas fa-route"></i></div>
                <h3>Eco-routing API</h3>
                <p>Navigation that prioritizes fuel efficiency and low-emission routes for delivery fleets and commuters.</p>
                <span class="solution-tag">Beta available</span>
            </div>
            <div class="solution-card">
                <div class="solution-icon"><i class="fas fa-subway"></i></div>
                <h3>Public Transit Sync</h3>
                <p>Real-time coordination between buses, trains, and traffic signals for seamless transfers.</p>
                <span class="solution-tag">Launching Q3</span>
            </div>
            <div class="solution-card">
                <div class="solution-icon"><i class="fas fa-charging-station"></i></div>
                <h3>EV Optimization</h3>
                <p>Smart charging station integration with route planning for electric vehicles.</p>
                <span class="solution-tag">Partner program</span>
            </div>
            <div class="solution-card">
                <div class="solution-icon"><i class="fas fa-mobile-alt"></i></div>
                <h3>Mobile App Suite</h3>
                <p>Real-time alerts, route optimization, and crowd-sourced reporting for commuters.</p>
                <span class="solution-tag">iOS/Android</span>
            </div>
            <div class="solution-card">
                <div class="solution-icon"><i class="fas fa-chart-line"></i></div>
                <h3>Predictive Analytics</h3>
                <p>Machine learning models that forecast congestion patterns 24 hours in advance with 92% accuracy.</p>
                <span class="solution-tag">Enterprise</span>
            </div>
        </div>
        
        <div class="cta-box">
            <h3>Ready to implement these solutions?</h3>
            <p>Join the smart mobility revolution today</p>
            <a href="contact.php" class="btn-white">Contact our team →</a>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; <?php echo date('Y'); ?> Traffic Smart Transport. All rights reserved. Purple & White Theme.</p>
    </footer>

    <script>
        // Mobile menu toggle
        document.querySelector('.mobile-menu-btn')?.addEventListener('click', function() {
            const navLinks = document.querySelector('.nav-links');
            const navActions = document.querySelector('.nav-actions');
            
            if (navLinks) {
                navLinks.style.display = navLinks.style.display === 'flex' ? 'none' : 'flex';
                navLinks.style.flexDirection = 'column';
                navLinks.style.position = 'absolute';
                navLinks.style.top = '70px';
                navLinks.style.left = '0';
                navLinks.style.right = '0';
                navLinks.style.backgroundColor = 'white';
                navLinks.style.padding = '1rem';
                navLinks.style.boxShadow = '0 4px 6px -1px rgba(0,0,0,0.1)';
                navLinks.style.zIndex = '999';
            }
            
            if (navActions) {
                navActions.style.display = navActions.style.display === 'flex' ? 'none' : 'flex';
                navActions.style.position = 'absolute';
                navActions.style.top = '70px';
                navActions.style.right = '0';
                navActions.style.backgroundColor = 'white';
                navActions.style.padding = '1rem';
                navActions.style.borderRadius = '0 0 0 20px';
                navActions.style.boxShadow = '0 4px 6px -1px rgba(0,0,0,0.1)';
            }
        });
        
        // Close mobile menu when clicking outside (optional)
        document.addEventListener('click', function(event) {
            const navLinks = document.querySelector('.nav-links');
            const mobileBtn = document.querySelector('.mobile-menu-btn');
            
            if (navLinks && mobileBtn && navLinks.style.display === 'flex') {
                if (!navLinks.contains(event.target) && !mobileBtn.contains(event.target)) {
                    navLinks.style.display = 'none';
                    const navActions = document.querySelector('.nav-actions');
                    if (navActions) navActions.style.display = 'none';
                }
            }
        });
    </script>
</body>
</html>