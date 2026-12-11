<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] !== 'prof') {
    if ($_SESSION['role'] == 'student') {
        header("Location: student.php");
    } elseif ($_SESSION['role'] == 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: login.php");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Professor Session Management</title>
</head>
<body>
    <h1>Welcome, Professor <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
    <p>You have authorized access to the session management page.</p>
</body>
</html>
