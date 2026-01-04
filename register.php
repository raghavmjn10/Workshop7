<?php
include "db.php";
$theme = $_COOKIE['theme'] ?? 'dark';

if (isset($_POST['register'])) {
    $id = $_POST['student_id'];
    $name = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO students (student_id, name, password) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("sss", $id, $name, $password);
    $stmt->execute();

    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css?v=10">
</head>
<body class="<?= $theme ?>">

<?php include "nav.php"; ?>

<div class="card">
    <h2>Register</h2>

    <form method="POST">
        <input name="student_id" placeholder="Student ID" required>
        <input name="name" placeholder="Full Name" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="register">Register</button>
    </form>
</div>

</body>
</html>
