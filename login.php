<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

// Dummy authentication (normally from database)
if ($username === "admin" && $password === "admin123") {

    session_regenerate_id(true); // Security

    $_SESSION['logged_in'] = true;
    $_SESSION['username'] = $username;
    $_SESSION['role'] = "admin";

    header("Location: dashboard.php");
    exit();
} else {
    echo "Invalid username or password";
}
?>
