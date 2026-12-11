<?php
$dbLocalhost = mysqli_connect("localhost", "root", "")
    or die("Could not connect: " . mysqli_error($dbLocalhost));

mysqli_select_db($dbLocalhost, "attendance")
    or die("Could not find database: " . mysqli_error($dbLocalhost));

if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = mysqli_real_escape_string($dbLocalhost, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM user_account WHERE username = '$username'";
    $dbRecords = mysqli_query($dbLocalhost, $query)
        or die("Problem reading table: " . mysqli_error($dbLocalhost));

    if (mysqli_num_rows($dbRecords) == 1) {
        $row = mysqli_fetch_assoc($dbRecords);

        if (password_verify($password, $row['password'])) {
            session_start();
            session_regenerate_id(true);

            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            if ($row['role'] == 'student') {
                header("Location: student.php");
                exit();
            } elseif ($row['role'] == 'prof') {
                header("Location: professor.php");
                exit();
            } elseif ($row['role'] == 'admin') {
                header("Location: admin.php");
                exit();
            }
        } else {
            echo "<p>Error: Incorrect username or password.</p>";
        }
    } else {
        echo "<p>Error: Incorrect username or password.</p>";
    }
}
?>
