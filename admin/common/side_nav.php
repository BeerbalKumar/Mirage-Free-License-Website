<?php
// Get the current script name to determine the active page
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="admin-layout">
    <nav class="sidebar">
        <div class="logo">Admin Panel</div>
        <ul>
            <li class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            </li>
            <li class="<?php echo ($current_page == 'feedback.php') ? 'active' : ''; ?>">
                <a href="feedback.php"><i class="fa-regular fa-message"></i> Feedback</a>
            </li>
        </ul>
    </nav>
    <button class="sidebar-toggle d-lg-none" onclick="toggleSidebar()">☰</button>
</div>
