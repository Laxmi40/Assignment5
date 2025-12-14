<?php
session_start();

// Check login
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.html");
    exit();
}

// Role-based authorization
if ($_SESSION['role'] !== "admin") {
    echo "Access denied!";
    exit();
}

echo "<h2>Welcome, Admin</h2>";
echo "<p>You are authorized to view this page.</p>";
echo "<a href='logout.php'>Logout</a>";
?>
