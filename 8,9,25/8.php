
<?php

// Addition
function add($a, $b = 10) {
    return $a + $b;
}

// Factorial
function factorial($n) {
    if ($n <= 1)
        return 1;
    else
        return $n * factorial($n - 1);
}

// Swapping
function swap(&$a, &$b) {
    $temp = $a;
    $a = $b;
    $b = $temp;
}

// Prime Number
function prime($n) {
    for ($i = 2; $i < $n; $i++) {
        if ($n % $i == 0)
            return false;
    }
    return true;
}

echo "Addition = " . add(5, 3) . "<br>";
echo "Factorial = " . factorial(5) . "<br>";

$x = 10;
$y = 20;
swap($x, $y);

echo "After Swap: $x $y<br>";

$num = 17;

if (prime($num))
    echo "$num is Prime";
else
    echo "$num is Not Prime";

?>
