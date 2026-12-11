
<?php
$a = 20;
$b = 6;

// Arithmetic Operators
echo "Arithmetic Operators<br>";
echo "Addition = " . ($a + $b) . "<br>";
echo "Subtraction = " . ($a - $b) . "<br>";
echo "Multiplication = " . ($a * $b) . "<br>";
echo "Division = " . round($a / $b, 2) . "<br>";
echo "Modulus = " . ($a % $b) . "<br>";
echo "Power = " . ($a ** $b) . "<br>";

echo "<br>Comparison Operators<br>";
echo "Greater = ";
var_export($a > $b);

echo "<br>Equal = ";
var_export($a == $b);

echo "<br><br>Logical Operators<br>";
echo "AND = ";
var_export($a > 10 && $b > 10);

echo "<br>OR = ";
var_export($a > 10 || $b > 10);

echo "<br>NOT = ";
var_export(!($a > $b));

echo "<br><br>Assignment Operator<br>";
$a += 5;
echo "After adding 5 = $a";
?>
