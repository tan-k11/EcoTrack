<?php
if (session_status() === PHP_SESSION_NONE) session_start();
// Get current page name to highlight nav
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoTrack - Environmental Action Platform</title>
    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <header class="navbar">
        <div class="logo">
            <a href="index.php">
                <i class="fa-solid fa-leaf" style="color: #fbbc04;"></i>
                <span>EcoTrack</span>
            </a>
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="index.php" class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a></li>
                <li><a href="issues.php" class="<?php echo ($current_page == 'issues.php') ? 'active' : ''; ?>">Issues</a></li>
                <li><a href="initiatives.php" class="<?php echo ($current_page == 'initiatives.php') ? 'active' : ''; ?>">Initiatives</a></li>
                <li><a href="tips.php" class="<?php echo ($current_page == 'tips.php') ? 'active' : ''; ?>">Tips</a></li>
                <li><a href="aqi.php" class="<?php echo ($current_page == 'aqi.php') ? 'active' : ''; ?>">AQI Tracker</a></li>
                <li><a href="resources.php" class="<?php echo ($current_page == 'resources.php') ? 'active' : ''; ?>">Resources</a></li>

                <?php if (isset($_SESSION['member_id'])): ?>
                    <li><a href="dashboard.php" class="btn-nav-outline">Dashboard</a></li>
                    <li><a href="logout.php" class="btn-nav-solid">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="btn-nav-outline">Login</a></li>
                    <li><a href="contact.php" class="btn-nav-solid">Join Us</a></li>
                <?php endif; ?>

                <li><a href="donate.php" class="btn-donate">Donate</a></li>
            </ul>
        </nav>
    </header>
