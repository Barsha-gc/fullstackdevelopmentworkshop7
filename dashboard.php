<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$theme = $_COOKIE['theme'] ?? 'light';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="<?= $theme === 'dark' ? 'dark' : '' ?>">
<div class="container">
    <h2>Welcome, <?= htmlspecialchars($_SESSION['student_name']) ?></h2>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="preference.php">Theme</a>
        <a href="logout.php">Logout</a>
    </nav>

    <p>This is your student dashboard.</p>
</div>
</body>
</html>
