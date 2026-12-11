
<?php
$num = 153;
$temp = $num;
$sum = 0;

while ($num > 0) {
    $rem = $num % 10;
    $sum = $sum + ($rem * $rem * $rem);
    $num = (int)($num / 10);
}

if ($temp == $sum) {
    echo "Armstrong Number";
} else {
    echo "Not an Armstrong Number";
}
?>
