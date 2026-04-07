<?php
// Shared navigation auth buttons — included by every page
if (session_status() === PHP_SESSION_NONE) session_start();

if (isset($_SESSION['member_id'])):
?>
    <div class="nav-auth">
        <a href="dashboard.php" class="btn-nav-outline">Dashboard</a>
        <a href="logout.php"    class="btn-nav-solid">Logout</a>
    </div>
<?php else: ?>
    <div class="nav-auth">
        <a href="login.php"   class="btn-nav-outline">Login</a>
        <a href="contact.php" class="btn-nav-solid">Join Us</a>
    </div>
<?php endif; ?>
