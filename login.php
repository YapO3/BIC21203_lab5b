<?php
session_start();
if (isset($_SESSION['matric'])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login</title> 
    <style>body{font-family:sans-serif;margin:40px;}</style>
</head>
<body>
    <h2>Login</h2>

    <?php
    require 'config.php';

    if ($_POST) {
        $matric = $_POST['matric'];
        $password = $_POST['password'];

        $stmt = $pdo->prepare("SELECT * FROM users WHERE matric = ?");
        $stmt->execute([$matric]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['matric'] = $user['matric'];
            $_SESSION['role'] = $user['role'];
            header("Location: dashboard.php");
            exit;
        } else {
            echo "<p style='color:red;'>Invalid username or password, try login again.</p>";
        }
    }
    ?>

    <form method="POST">
        Matric: <input type="text" name="matric" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <button type="submit">Login</button>
    </form>

    <p><a href="register.php">Register here if you have not.</a></p>
</body>
</html>