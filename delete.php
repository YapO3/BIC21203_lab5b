<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}
require 'config.php';

if (isset($_GET['matric'])) {
    $matric = $_GET['matric'];
    // Prevent self-deletion (optional but good practice)
    if ($matric === $_SESSION['matric']) {
        die("You cannot delete your own account while logged in.");
    }
    $stmt = $pdo->prepare("DELETE FROM users WHERE matric = ?");
    $stmt->execute([$matric]);
}
header("Location: dashboard.php");
exit;
?>