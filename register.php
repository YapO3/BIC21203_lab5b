<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
</head>
<body>
    <h2>Register</h2>
    <?php
    require 'config.php';

    if ($_POST) {
        $matric = trim($_POST['matric']);
        $name = trim($_POST['name']);
        $password = $_POST['password'];
        $role = $_POST['role'];

        if (empty($matric) || empty($name) || empty($password) || empty($role)) {
            echo "<p style='color:red;'>All fields are required.</p>";
        } else {
            try {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)");
                $stmt->execute([$matric, $name, $hashed, $role]);
                echo "<p style='color:green;'>Registration successful!</p>";
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    echo "<p style='color:red;'>Matric number already exists.</p>";
                } else {
                    echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
                }
            }
        }
    }
    ?>

    <form method="POST">
        Matric: <input type="text" name="matric" required><br><br>
        Name: <input type="text" name="name" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        Role: 
        <select name="role" required>
            <option value="">Please select</option>
            <option value="student">Student</option>
            <option value="lecturer">Lecturer</option>
        </select><br><br>
        <button type="submit">Submit</button>
    </form>
    <p><a href="login.php">Back to Login</a></p>
</body>
</html>