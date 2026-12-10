<?php
require 'db.php';

$result = $conn->query("SELECT id FROM users WHERE role='admin'");

if ($result->num_rows > 0) {
    die("Admin already exists. Delete this setup file.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO users (name,email,password,role)
         VALUES (?, ?, ?, 'admin')"
    );

    $stmt->bind_param("sss", $name, $email, $password);

    if ($stmt->execute()) {
        $message = "Admin created successfully. Delete setup_admin.php now.";
    } else {
        $message = "Unable to create admin.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-box">
    <h2>Create Admin Account</h2>
    <p><?= htmlspecialchars($message) ?></p>

    <form method="POST">
        <input name="name" placeholder="Admin Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password"
               placeholder="Password (minimum 8 characters)"
               minlength="8" required>
        <button type="submit">Create Admin</button>
    </form>
</div>
</body>
</html>