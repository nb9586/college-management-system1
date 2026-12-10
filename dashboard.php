<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    die("Access denied. Student dashboard is not configured yet.");
}

$result = $conn->query("SELECT COUNT(*) AS total FROM students");
$totalStudents = $result->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
    <h2>College CMS</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="students.php">Manage Students</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <h1>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></h1>

    <div class="card">
        <h2>Total Students</h2>
        <h1><?= $totalStudents ?></h1>
    </div>

    <h2>College Management System</h2>
    <p>Manage your college information from one dashboard.</p>
</div>

</body>
</html>