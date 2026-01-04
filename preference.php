<?php
session_start();
$theme = $_COOKIE['theme'] ?? 'dark';

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
}

if (isset($_POST['theme'])) {
    setcookie("theme", $_POST['theme'], time() + 86400 * 30);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Theme Preference</title>
    <link rel="stylesheet" href="style.css?v=10">
</head>
<body class="<?= $theme ?>">

<?php include "nav.php"; ?>

<div class="card">
    <h2>Select Theme</h2>

    <form method="POST">
        <select name="theme">
            <option value="light">Light Mode</option>
            <option value="dark">Dark Mode</option>
        </select>
        <button>Save</button>
    </form>
</div>

</body>
</html>
