<?php
$numbers = array(10, -5, 0, 20, -8, 0, 15);

$positive = 0;
$negative = 0;
$zero = 0;

foreach ($numbers as $num) {
    if ($num > 0) {
        $positive++;
    } elseif ($num < 0) {
        $negative++;
    } else {
        $zero++;
    }
}

echo "Positive Numbers = " . $positive . "<br>";
echo "Negative Numbers = " . $negative . "<br>";
echo "Zeroes = " . $zero;
?>
