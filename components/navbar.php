<?php
$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin';
$userName = $_SESSION['user_name'] ?? '';
?>
<nav class="navbar">
    <div class="nav-brand">
        <i class="fas fa-traffic-light"></i>
        <span>Traffic<span class="purple-text">Smart</span></span>
    </div>
    <ul class="nav-links">
        <li><a href="<?php echo BASE_URL; ?>index.php">Home</a></li>
        <li><a href="<?php echo BASE_URL; ?>pages/problem.php">Problem</a></li>
        <li><a href="<?php echo BASE_URL; ?>pages/statistics.php">Statistics</a></li>
        <li><a href="<?php echo BASE_URL; ?>pages/solutions.php">Solutions</a></li>
        <li><a href="<?php echo BASE_URL; ?>pages/technology.php">Technology</a></li>
        <li><a href="<?php echo BASE_URL; ?>pages/about.php">About</a></li>
        <li><a href="<?php echo BASE_URL; ?>pages/contact.php">Contact</a></li>
    </ul>
    <div class="nav-actions">
        <?php if ($isLoggedIn): ?>
            <span class="welcome-text" style="color:#7c3aed;margin-right:1rem;">Hi, <?php echo htmlspecialchars($userName); ?></span>
            <?php if ($isAdmin): ?>
                <a href="<?php echo BASE_URL; ?>admin/admin-dashboard.php" class="btn-login">Dashboard</a>
            <?php else: ?>
                <a href="<?php echo BASE_URL; ?>dashboard/user-dashboard.php" class="btn-login">Dashboard</a>
            <?php endif; ?>
            <a href="<?php echo BASE_URL; ?>logout.php" class="btn-signup">Logout</a>
        <?php else: ?>
            <a href="<?php echo BASE_URL; ?>login.php" class="btn-login">Login</a>
            <a href="<?php echo BASE_URL; ?>signup.php" class="btn-signup">Sign Up</a>
        <?php endif; ?>
    </div>
    <button class="mobile-menu-btn"><i class="fas fa-bars"></i></button>
</nav>
<style>
.welcome-text{font-size:0.9rem;font-weight:500}
@media(max-width:768px){.welcome-text{display:none}}
</style>