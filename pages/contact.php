<?php require_once '../config/db.php'; $message = ''; $error = ''; if($_SERVER['REQUEST_METHOD'] == 'POST'){ $name = sanitize($_POST['name']); $email = sanitize($_POST['email']); $msg = sanitize($_POST['message']); if(addContactMessage($name, $email, $msg)){ $message = "Thank you for your message! We'll get back to you within 24 hours."; } else { $error = "Failed to send message. Please try again."; } } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | TrafficSmart</title>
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
        .page-content { max-width: 1000px; margin: 0 auto; padding: 3rem 5%; }
        h1 { font-size: 2.5rem; margin-bottom: 2rem; color: #1f1a3e; }
        .contact-wrapper { display: grid; grid-template-columns: 1fr 1.5fr; gap: 3rem; }
        .contact-info { background: white; padding: 2rem; border-radius: 24px; border: 1px solid #ede9fe; }
        .info-item { display: flex; gap: 1rem; margin-bottom: 2rem; }
        .info-item i { font-size: 1.5rem; color: #7c3aed; width: 40px; }
        .contact-form { background: white; padding: 2rem; border-radius: 24px; border: 1px solid #ede9fe; }
        .form-group { margin-bottom: 1.5rem; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px 16px; border: 1px solid #ede9fe; border-radius: 12px; font-family: inherit; }
        .btn-primary { background: #7c3aed; color: white; padding: 12px 28px; border: none; border-radius: 40px; cursor: pointer; width: 100%; }
        .alert-success { background: #d1fae5; color: #059669; padding: 1rem; border-radius: 12px; margin-bottom: 1rem; }
        .alert-error { background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 12px; margin-bottom: 1rem; }
        .footer { background: #f3f0ff; text-align: center; padding: 2rem; margin-top: 3rem; }
        @media (max-width: 768px) { .nav-links { display: none; } .contact-wrapper { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand"><i class="fas fa-traffic-light"></i><span>Traffic<span class="purple-text">Smart</span></span></div>
        <ul class="nav-links"><li><a href="../index.php">Home</a></li><li><a href="problem.php">Problem</a></li><li><a href="statistics.php">Statistics</a></li><li><a href="solutions.php">Solutions</a></li><li><a href="technology.php">Technology</a></li><li><a href="about.php">About</a></li><li><a href="contact.php">Contact</a></li></ul>
        <div class="nav-actions"><a href="../login.php" class="btn-login">Login</a><a href="../signup.php" class="btn-signup">Sign Up</a></div>
    </nav>
    <main class="page-content">
        <h1><i class="fas fa-envelope purple-text"></i> Contact Us</h1>
        <?php if ($message): ?><div class="alert-success"><?php echo $message; ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert-error"><?php echo $error; ?></div><?php endif; ?>
        <div class="contact-wrapper">
            <div class="contact-info"><div class="info-item"><i class="fas fa-building"></i><div><h4>Headquarters</h4><p>123 Innovation Drive, San Francisco, CA 94105</p></div></div><div class="info-item"><i class="fas fa-phone"></i><div><h4>Phone</h4><p>+1 (555) 123-4567</p></div></div><div class="info-item"><i class="fas fa-envelope"></i><div><h4>Email</h4><p>hello@trafficsmart.com</p></div></div></div>
            <form method="POST" class="contact-form"><div class="form-group"><input type="text" name="name" placeholder="Full Name" required></div><div class="form-group"><input type="email" name="email" placeholder="Email Address" required></div><div class="form-group"><textarea name="message" rows="5" placeholder="Your message..." required></textarea></div><button type="submit" class="btn-primary">Send Message</button></form>
        </div>
    </main>
    <footer class="footer"><p>&copy; 2025 Traffic Smart Transport. Purple & White Theme.</p></footer>
</body>
</html>