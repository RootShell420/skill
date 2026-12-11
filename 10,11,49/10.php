
<?php

date_default_timezone_set("Asia/Kolkata");

echo "Current Date = " . date("d-m-Y") . "<br>";

echo "Current Time = " . date("h:i:s A") . "<br>";

echo "Day = " . date("l") . "<br>";

echo "After 7 Days = " . date("d-m-Y", strtotime("+7 days")) . "<br>";

echo "Check Date = ";

if (checkdate(12, 11, 2026)) {
    echo "Valid Date";
} else {
    echo "Invalid Date";
}

?>
