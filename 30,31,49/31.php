
<?php
$amount = 2000;

if ($amount >= 1000) {
    $discount = $amount * 10 / 100;
} else {
    $discount = $amount * 5 / 100;
}

$net = $amount - $discount;

echo "Purchase Amount = " . $amount . "<br>";
echo "Discount = " . $discount . "<br>";
echo "Net Amount = " . $net;
?>
