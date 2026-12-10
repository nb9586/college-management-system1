<?php
require 'db.php';

if (!isset($_SESSION['user_id']) ||
    $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);
    $phone = trim($_POST['phone']);

    $stmt = $conn->prepare(
        "INSERT INTO students (name,email,course,phone)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param("ssss", $name, $email, $course, $phone);

    if ($stmt->execute()) {
        $message = "Student added successfully!";
    } else {
        $message = "Unable to add student.";
    }
}

$result = $conn->query("SELECT * FROM students ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Students</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main full">
    <h1>Student Management</h1>

    <p><?= htmlspecialchars($message) ?></p>

    <div class="card">
        <h2>Add New Student</h2>

        <form method="POST">
            <input name="name" placeholder="Student Name" required>
            <input type="email" name="email"
                   placeholder="Student Email" required>
            <input name="course" placeholder="Course" required>
            <input name="phone" placeholder="Phone Number">

            <button type="submit">Add Student</button>
        </form>
    </div>

    <div class="card">
        <h2>Student Records</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Phone</th>
            </tr>

            <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['course']) ?></td>
                <td><?= htmlspecialchars($row['phone'] ?? '') ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <a href="dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>