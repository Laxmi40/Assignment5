<?php
if (isset($_COOKIE['user_color'])) {
    $color = $_COOKIE['user_color'];
    echo "Your selected color is: <strong>$color</strong>";
} else {
    echo "No color has been selected.";
}
?>
