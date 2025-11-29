<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}
require 'config.php';

if (!isset($_GET['matric'])) {
    header("Location: dashboard.php");
    exit;
}

$matric = $_GET['matric'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE matric = ?");
$stmt->execute([$matric]);
$user = $stmt->fetch();

if (!$user) {
    die("User not found.");
}

if ($_POST) {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $stmt = $pdo->prepare("UPDATE users SET name = ?, role = ? WHERE matric = ?");
    $stmt->execute([$name, $role, $matric]);
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Update User</title>
    <style>body{font-family:sans-serif;margin:40px;}</style>
</head>
<body>
    <h2>Update User</h2>
    <form method="POST">
        Matric: <input type="text" value="<?php echo htmlspecialchars($user['matric']); ?>" disabled><br><br>
        Name: <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required><br><br>
        Access Level:
        <select name="role" required>
            <option value="student" <?php echo ($user['role'] == 'student') ? 'selected' : ''; ?>>student</option>
            <option value="lecturer" <?php echo ($user['role'] == 'lecturer') ? 'selected' : ''; ?>>lecturer</option>
        </select><br><br>
        <button type="submit">Update</button>
        <a href="dashboard.php">Cancel</a>
    </form>
</body>
</html>