
<?php
$p = 1000;
$r = 10;
$t = 2;

// Simple Interest
$si = ($p * $r * $t) / 100;

// Compound Interest
$amount = $p * pow((1 + $r / 100), $t);
$ci = $amount - $p;

echo "Simple Interest = " . $si . "<br>";
echo "Compound Interest = " . $ci;
?>
