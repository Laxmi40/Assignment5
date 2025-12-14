<?php
session_start();

/* Reset counter if reset button is clicked */
if (isset($_GET['reset'])) {
    unset($_SESSION['visit_count']);
}

/* Initialize or update visit count */
if (!isset($_SESSION['visit_count'])) {
    $_SESSION['visit_count'] = 1;
} else {
    $_SESSION['visit_count']++;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Session Visit Counter</title>
</head>
<body>

<h2>Session Visit Counter</h2>

<p>
    You have visited this page 
    <strong><?php echo $_SESSION['visit_count']; ?></strong> 
    times in this session.
</p>

<!-- Reset button -->
<a href="visit_counter.php?reset=true">
    <button>Reset Counter</button>
</a>

</body>
</html>
