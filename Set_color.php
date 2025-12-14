<?php
// Set cookie when form is submitted
if (isset($_POST['color'])) {
    $color = $_POST['color'];
    setcookie("user_color", $color, time() + 3600, "/"); // 1 hour
    header("Location: show_color.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Select Color</title>
</head>
<body>

<h2>Select Your Favorite Color</h2>

<form method="POST" action="">
    <select name="color" required>
        <option value="red">Red</option>
        <option value="blue">Blue</option>
        <option value="green">Green</option>
    </select>
    <br><br>
    <button type="submit">Save Color</button>
</form>

</body>
</html>
