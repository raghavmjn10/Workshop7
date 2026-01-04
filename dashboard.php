<?php
session_start();
$theme = $_COOKIE['theme'] ?? 'dark';

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css?v=10">
</head>
<body class="<?= $theme ?>">

<?php include "nav.php"; ?>

<div class="card">
    <h2>Dashboard</h2>
    <p>Student ID: <b><?= $_SESSION['student_id'] ?></b></p>
    <p>You are logged in using session.</p>
</div>

</body>
</html>
