<?php
require_once '../config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Technology | TrafficSmart</title>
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
            margin-bottom: 1rem;
            color: #1f1a3e;
        }
        .purple-text {
            color: #7c3aed;
        }
        .tech-stack {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }
        .tech-category {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 20px;
            border: 1px solid #ede9fe;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .tech-category:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(124,58,237,0.1);
        }
        .tech-category i {
            font-size: 3rem;
            color: #7c3aed;
            margin-bottom: 1rem;
        }
        .tech-category h3 {
            margin-bottom: 0.5rem;
            color: #1f1a3e;
        }
        .tech-category p {
            color: #6b7280;
            line-height: 1.5;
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
            .tech-stack {
                grid-template-columns: 1fr;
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
        <h1>Behind the Scenes: <span class="purple-text">Our Technology Stack</span></h1>
        <p style="font-size:1.2rem;color:#4b5563;margin-bottom:2rem;">Cutting-edge solutions for modern urban mobility</p>
        
        <div class="tech-stack">
            <div class="tech-category">
                <i class="fas fa-microchip"></i>
                <h3>IoT Sensors</h3>
                <p>Over 10,000 connected sensors providing real-time traffic data from road networks across the city.</p>
            </div>
            <div class="tech-category">
                <i class="fas fa-brain"></i>
                <h3>Machine Learning</h3>
                <p>Predictive models trained on 5+ years of traffic patterns for 95% accuracy in congestion forecasting.</p>
            </div>
            <div class="tech-category">
                <i class="fas fa-cloud-upload-alt"></i>
                <h3>Cloud Infrastructure</h3>
                <p>AWS-powered with 99.99% uptime, auto-scaling, and sub-second response times for millions of users.</p>
            </div>
            <div class="tech-category">
                <i class="fas fa-chart-line"></i>
                <h3>Real-time Analytics</h3>
                <p>Processing 1M+ data points per minute with Apache Kafka and Spark for instant insights.</p>
            </div>
            <div class="tech-category">
                <i class="fas fa-shield-alt"></i>
                <h3>Security First</h3>
                <p>End-to-end encryption, GDPR compliant, and regular security audits to protect user data.</p>
            </div>
            <div class="tech-category">
                <i class="fas fa-mobile-alt"></i>
                <h3>Cross-Platform</h3>
                <p>Responsive web design and native mobile apps for iOS and Android with offline capabilities.</p>
            </div>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; <?php echo date('Y'); ?> Traffic Smart Transport. All rights reserved. Purple & White Theme.</p>
    </footer>

    <script>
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
    </script>
</body>
</html>