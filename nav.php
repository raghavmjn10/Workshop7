<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="navbar">
    <h2> Student Portal</h2>
    <div>
        <a href="index.php">Home</a>

        <?php if (!isset($_SESSION['logged_in'])) { ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php } else { ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="preference.php">Theme</a>
            <a href="logout.php">Logout</a>
        <?php } ?>
    </div>
</div>
