<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}
require 'config.php';

$stmt = $pdo->query("SELECT matric, name, role FROM users");
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>User List</title>
    <style>
        body { font-family: sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .actions a { margin: 0 5px; text-decoration: none; color: blue; }
    </style>
</head>
<body>
    <h2>User Management</h2>
    <p>Welcome, <?php echo $_SESSION['matric']; ?>! 
       <a href="logout.php" style="color:red;">Logout</a></p>

    <table>
        <thead>
            <tr>
                <th>Matric</th>
                <th>Name</th>
                <th>Level</th>
                <th colspan="2">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?php echo htmlspecialchars($u['matric']); ?></td>
                <td><?php echo htmlspecialchars($u['name']); ?></td>
                <td><?php echo htmlspecialchars($u['role']); ?></td>
                <td><a href="update.php?matric=<?php echo urlencode($u['matric']); ?>">Update</a></td>
                <td><a href="delete.php?matric=<?php echo urlencode($u['matric']); ?>" 
                       onclick="return confirm('Delete this user?')">Delete</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>