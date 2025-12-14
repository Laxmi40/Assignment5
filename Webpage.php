<!-- header.php -->
<!DOCTYPE html>
<html>
<head>
    <title>My Website</title>
</head>
<body>

<h1>Welcome to My Website</h1>

<nav>
    <a href="home.php">Home</a> |
    <a href="#">About</a> |
    <a href="#">Contact</a>
</nav>

<hr>
<!-- footer.php -->
<hr>
<p>&copy; 2025 My Website. All rights reserved.</p>

</body>
</html>

<?php
include "header.php";
?>

<h2>Home Page</h2>
<p>This is the main content of the home page.</p>
<p>Here you can display dynamic content.</p>

<?php
include "footer.php";
?>
