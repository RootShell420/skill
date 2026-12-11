
<?php

echo "For Loop<br>";
for ($i = 1; $i <= 5; $i++) {
    echo $i . "<br>";
}

echo "While Loop<br>";
$i = 1;
while ($i <= 5) {
    echo $i . "<br>";
    $i++;
}

echo "Do While Loop<br>";
$i = 1;
do {
    echo $i . "<br>";
    $i++;
} while ($i <= 5);

echo "Foreach Loop<br>";
$colors = array("Red", "Green", "Blue");

foreach ($colors as $color) {
    echo $color . "<br>";
}

?>
