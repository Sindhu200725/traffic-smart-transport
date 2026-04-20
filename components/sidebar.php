<?php
$current_page = basename($_SERVER['PHP_SELF']);
$userName = $_SESSION['user_name'] ?? 'Guest';
$userEmail = $_SESSION['user_email'] ?? 'user@example.com';
?>
<aside class="sidebar">
    <div class="sidebar-user">
        <i class="fas fa-user-circle fa-3x"></i>
        <h4><?php echo htmlspecialchars($userName); ?></h4>
        <p><?php echo htmlspecialchars($userEmail); ?></p>
    </div>
    <ul>
        <li>
            <a href="user-dashboard.php" class="<?php echo $current_page == 'user-dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="profile.php" class="<?php echo $current_page == 'profile.php' ? 'active' : ''; ?>">
                <i class="fas fa-user"></i> Profile
            </a>
        </li>
        <li>
            <a href="reports.php" class="<?php echo $current_page == 'reports.php' ? 'active' : ''; ?>">
                <i class="fas fa-chart-bar"></i> Reports
            </a>
        </li>
        <li>
            <a href="settings.php" class="<?php echo $current_page == 'settings.php' ? 'active' : ''; ?>">
                <i class="fas fa-cog"></i> Settings
            </a>
        </li>
        <li>
            <a href="../logout.php" class="logout-link">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</aside>
<style>
.sidebar-user{text-align:center;padding:1.5rem;border-bottom:1px solid #ede9fe;margin-bottom:1rem}
.sidebar-user i{color:#7c3aed;margin-bottom:0.5rem}
.sidebar-user h4{margin:0.5rem 0 0.25rem;color:#1f1a3e}
.sidebar-user p{font-size:0.8rem;color:#6b7280}
.sidebar ul{list-style:none;padding:0}
.sidebar li{margin-bottom:0.5rem}
.sidebar a{display:flex;align-items:center;gap:12px;padding:12px 16px;text-decoration:none;color:#4b5563;border-radius:12px;transition:all 0.3s}
.sidebar a:hover{background:#ede9fe;color:#7c3aed}
.sidebar a.active{background:#7c3aed;color:white}
.sidebar a.active i{color:white}
.logout-link{margin-top:2rem;border-top:1px solid #ede9fe;padding-top:1rem;color:#dc2626 !important}
.logout-link:hover{background:#fee2e2 !important;color:#dc2626 !important}
</style>