<?php
session_start();
$theme = $_COOKIE['theme'] ?? 'dark';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <link rel="stylesheet" href="style.css?v=10">
</head>
<body class="<?= $theme ?>">

<?php include "nav.php"; ?>

<div class="card">
    <h2>Welcome</h2>

    <?php if (!isset($_SESSION['logged_in'])) { ?>
        <p>Please login or register to continue.</p>
    <?php } else { ?>
        <p>You are logged in as <b><?= $_SESSION['student_id'] ?></b></p>
    <?php } ?>
</div>

</body>
</html>
