<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

// ✅ SAFE CHECK
$admin_name = isset($_SESSION['admin']) ? $_SESSION['admin'] : "Admin";
?>

<div class="topbar">
    <h3>Welcome, <?php echo $admin_name; ?> 👋</h3>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>