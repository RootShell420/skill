
<?php
if (isset($_COOKIE['visits'])) {
    $count = $_COOKIE['visits'] + 1;
} else {
    $count = 1;
}

setcookie("visits", $count, time() + 86400);

echo "Total Visits = " . $count;
?>
