<?php
session_start();
include "db.php";
$theme = $_COOKIE['theme'] ?? 'dark';

if (isset($_POST['login'])) {
    $id = $_POST['student_id'];
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT password FROM students WHERE student_id=?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($hash);
    $stmt->fetch();

    if ($stmt->num_rows > 0 && password_verify($pass, $hash)) {
        $_SESSION['logged_in'] = true;
        $_SESSION['student_id'] = $id;
        header("Location: index.php");
    } else {
        $error = "Invalid login details";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css?v=10">
</head>
<body class="<?= $theme ?>">

<?php include "nav.php"; ?>

<div class="card">
    <h2>Login</h2>

    <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <input name="student_id" placeholder="Student ID" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>
</div>

</body>
</html>
